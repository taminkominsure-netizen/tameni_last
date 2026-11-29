/**
 * useVisitorTracking — Real-time client activity monitor for the admin dashboard.
 *
 * Polls `/api/dashboard/live-stats` with smart exponential back-off,
 * AbortController for in-flight cancellation, and Visibility API pause/resume.
 *
 * Designed to replace the standalone `public/js/dashboard-live.js` file
 * once the admin bundle is compiled through Vite.
 */

import { formatCurrency, getTimeSinceActivity } from './useFormatters';
import { get } from './useHttp';

// ─── Helpers ─────────────────────────────────────────────────

function hashData( data ) {
    const str = JSON.stringify( data );
    let h = 0;
    for ( let i = 0; i < str.length; i++ ) {
        h = ( ( h << 5 ) - h ) + str.charCodeAt( i );
        h |= 0;
    }
    return h;
}

// ─── Defaults ────────────────────────────────────────────────

const DEFAULT_CONFIG = {
    /** Fastest polling interval (ms) */
    minInterval: 15_000,
    /** Slowest polling interval after many idle cycles (ms) */
    maxInterval: 120_000,
    /** Starting interval (ms) */
    initialInterval: 30_000,
    /** Multiplier when data hasn't changed */
    backoffMultiplier: 1.5,
    /** Errors before aggressive back-off */
    errorThreshold: 3,
    /** API endpoint */
    endpoint: '/api/dashboard/live-stats',
    /** CSS selector for the stats overlay container */
    statsContainer: '#dashboard-stats',
    /** CSS selector for the active-clients list */
    clientsContainer: '#active-clients-list',
};

// ─── Tracker class ───────────────────────────────────────────

class VisitorTracker {
    /**
     * @param {Partial<typeof DEFAULT_CONFIG>} opts
     */
    constructor ( opts = {} ) {
        /** @type {typeof DEFAULT_CONFIG} */
        this.config = { ...DEFAULT_CONFIG, ...opts };

        this.interval = this.config.initialInterval;
        this.timer = null;
        this.abortCtrl = null;
        this.updating = false;
        this.errorCount = 0;
        this.lastHash = null;
        this.noChangeStreak = 0;
        this.running = false;

        /** Public reactive state (works with Alpine's x-data) */
        this.stats = {};
        this.activeClients = [];
        this.newClientsCount = 0;
        this.lastUpdatedAt = null;

        // Bind handlers
        this._onVisibility = this._onVisibility.bind( this );
        this._onBeforeUnload = this._stop.bind( this );
    }

    // ── Lifecycle ────────────────────────────────────────

    start() {
        if ( this.running ) return;
        this.running = true;
        document.addEventListener( 'visibilitychange', this._onVisibility );
        window.addEventListener( 'beforeunload', this._onBeforeUnload );

        this._tick(); // immediate first fetch
    }

    _stop() {
        this.running = false;
        clearTimeout( this.timer );
        this.timer = null;
        this.abortCtrl?.abort();
        this.abortCtrl = null;
    }

    destroy() {
        this._stop();
        document.removeEventListener( 'visibilitychange', this._onVisibility );
        window.removeEventListener( 'beforeunload', this._onBeforeUnload );
    }

    // ── Poll cycle ───────────────────────────────────────

    _schedule() {
        if ( !this.running ) return;
        clearTimeout( this.timer );
        this.timer = setTimeout( () => this._tick(), this.interval );
    }

    async _tick() {
        if ( this.updating ) {
            this._schedule();
            return;
        }

        this.abortCtrl?.abort();
        this.abortCtrl = new AbortController();
        this.updating = true;

        try {
            const result = await get( this.config.endpoint, {
                signal: this.abortCtrl.signal,
            } );

            if ( !result.ok ) {
                // Intentional abort — skip silently
                if ( result.error?.message === 'Request aborted' ) return;

                const status = result.error?.status ?? 0;
                // 419 CSRF expired or 401 unauthorized — stop polling
                if ( status === 419 || status === 401 ) {
                    this._stop();
                    this._notify( 'انتهت الجلسة — يرجى تسجيل الدخول مرة أخرى' );
                    return;
                }

                // Other HTTP errors — log and back off
                console.error( '[VisitorTracking] fetch error:', result.error?.message );
                this._handleError();
                return;
            }

            const data = result.data;

            const newHash = hashData( data );
            const changed = this.lastHash !== null && newHash !== this.lastHash;
            this.lastHash = newHash;

            // Update public state
            this.stats = data.stats ?? {};
            this.activeClients = data.active_clients ?? [];
            this.newClientsCount = data.new_clients_count ?? 0;
            this.lastUpdatedAt = new Date();

            // Also paint the DOM if containers exist
            this._renderStats( data.stats );
            this._renderClients( data.active_clients );

            if ( this.newClientsCount > 0 ) {
                this._notify( `${ this.newClientsCount } عميل جديد نشط الآن` );
            }

            this._adjustInterval( changed );
            this.errorCount = 0;
        } catch ( err ) {
            console.error( '[VisitorTracking] unexpected error:', err );
            this._handleError();
        } finally {
            this.updating = false;
            this.abortCtrl = null;
            this._schedule();
        }
    }

    // ── Adaptive interval ────────────────────────────────

    _adjustInterval( changed ) {
        if ( changed ) {
            this.noChangeStreak = 0;
            this.interval = Math.max( this.config.minInterval, this.interval * 0.8 );
        } else {
            this.noChangeStreak++;
            if ( this.noChangeStreak >= 3 ) {
                this.interval = Math.min(
                    this.config.maxInterval,
                    this.interval * this.config.backoffMultiplier,
                );
            }
        }
    }

    _handleError() {
        this.errorCount++;
        if ( this.errorCount >= this.config.errorThreshold ) {
            this.interval = Math.min( this.config.maxInterval, this.interval * 2 );
        }
    }

    // ── Visibility API ───────────────────────────────────

    _onVisibility() {
        if ( document.hidden ) {
            this._stop();
            this.running = false; // fully pause
        } else {
            this.interval = this.config.initialInterval;
            this.errorCount = 0;
            this.noChangeStreak = 0;
            this.start();
        }
    }

    // ── DOM renderers (backward-compat with dashboard-live.js) ──

    _renderStats( stats ) {
        if ( !stats ) return;
        const map = {
            'total-clients': stats.total_clients,
            'active-clients': stats.active_clients,
            'today-policies': stats.today_policies,
        };

        for ( const [ key, value ] of Object.entries( map ) ) {
            if ( value === undefined ) continue;
            const el = document.querySelector( `[data-stat="${ key }"]` );
            if ( el ) this._animateNumber( el, parseInt( el.textContent ) || 0, value );
        }

        const revEl = document.querySelector( '[data-stat="today-revenue"]' );
        if ( revEl && stats.today_revenue !== undefined ) {
            revEl.textContent = formatCurrency( stats.today_revenue );
        }

        // Live-indicator tooltip
        const ind = document.getElementById( 'live-indicator' );
        if ( ind ) {
            ind.title = `التحديث التلقائي نشط (كل ${ ( this.interval / 1000 ).toFixed( 0 ) } ثانية)`;
            ind.classList.add( 'live-active' );
        }
    }

    _renderClients( clients ) {
        const container = document.getElementById(
            this.config.clientsContainer.replace( '#', '' ),
        );
        if ( !container || !clients ) return;

        const current = new Set(
            Array.from( container.querySelectorAll( '[data-client-id]' ) )
                .map( el => el.getAttribute( 'data-client-id' ) ),
        );
        const incoming = new Set( clients.map( c => String( c.id ) ) );

        // Add new
        for ( const client of clients ) {
            if ( !current.has( String( client.id ) ) ) {
                const el = this._createClientEl( client );
                el.classList.add( 'client-new-flash' );
                container.prepend( el );
                setTimeout( () => el.classList.remove( 'client-new-flash' ), 1000 );
            }
        }

        // Remove stale
        for ( const id of current ) {
            if ( !incoming.has( id ) ) {
                const el = container.querySelector( `[data-client-id="${ id }"]` );
                if ( el ) {
                    el.classList.add( 'client-leave' );
                    setTimeout( () => el.remove(), 300 );
                }
            }
        }
    }

    _createClientEl( client ) {
        const div = document.createElement( 'div' );
        div.setAttribute( 'data-client-id', client.id );
        div.className = 'bg-white p-3 rounded-lg shadow-sm border border-gray-200 mb-2';

        const wrapper = document.createElement( 'div' );
        wrapper.className = 'd-flex justify-content-between align-items-start';

        const info = document.createElement( 'div' );

        const h6 = document.createElement( 'h6' );
        h6.className = 'mb-1 fw-bold';
        h6.textContent = client.national_number || 'غير محدد';

        const phone = document.createElement( 'p' );
        phone.className = 'mb-1 text-muted small';
        phone.textContent = client.phone || 'لا يوجد رقم';

        const time = document.createElement( 'p' );
        time.className = 'mb-0 text-muted small';
        const icon = document.createElement( 'i' );
        icon.className = 'fas fa-clock';
        time.appendChild( icon );
        time.appendChild( document.createTextNode( ' ' + getTimeSinceActivity( client.last_activity ) ) );

        info.append( h6, phone, time );

        const badgeWrap = document.createElement( 'div' );
        const badge = document.createElement( 'span' );
        badge.className = 'badge bg-success';
        badge.textContent = 'نشط';
        badgeWrap.appendChild( badge );

        wrapper.append( info, badgeWrap );
        div.appendChild( wrapper );

        return div;
    }

    _animateNumber( el, from, to, duration = 500 ) {
        const range = to - from;
        if ( range === 0 ) return;
        const step = range / ( duration / 16 );
        let cur = from;
        const timer = setInterval( () => {
            cur += step;
            if ( ( step > 0 && cur >= to ) || ( step < 0 && cur <= to ) ) {
                cur = to;
                clearInterval( timer );
            }
            el.textContent = Math.round( cur );
        }, 16 );
    }

    _notify( message ) {
        if ( typeof window.Swal !== 'undefined' ) {
            window.Swal.fire( {
                toast: true,
                position: 'top-end',
                icon: 'info',
                title: message,
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
            } );
        }
    }
}

// ─── Factory export ──────────────────────────────────────────

/**
 * Create and (optionally) auto-start a visitor tracker.
 *
 * @param {Partial<typeof DEFAULT_CONFIG> & { autoStart?: boolean }} opts
 * @returns {VisitorTracker}
 *
 * Usage in Alpine:
 *   x-data="useVisitorTracking({ autoStart: true })"
 *   x-text="stats.total_clients"
 *
 * Usage in plain JS:
 *   const tracker = useVisitorTracking();
 *   tracker.start();
 */
export default function useVisitorTracking( opts = {} ) {
    const { autoStart = false, ...rest } = opts;
    const tracker = new VisitorTracker( rest );
    if ( autoStart ) tracker.start();
    return tracker;
}
