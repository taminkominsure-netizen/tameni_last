/**
 * useHttp — Shared HTTP layer for all dashboard composables.
 *
 * Single source of truth for:
 *   - CSRF token reading
 *   - JSON parsing (safe)
 *   - Per-status-code error semantics (419 → reload, 422 → validation, etc.)
 *   - get / post / put / patch / del wrappers
 */

const CSRF_SELECTOR = 'meta[name="csrf-token"]';

function csrfToken() {
    return document.querySelector( CSRF_SELECTOR )?.getAttribute( 'content' ) ?? '';
}

/**
 * Normalize a server error response into a consistent shape.
 *
 * Side-effect: 419 (CSRF expired) triggers an immediate page reload.
 *
 * @param {Response|null} res
 * @param {object|null}   data  Parsed JSON body (may be null)
 * @returns {{ status: number, message: string, errors: object|null, requestId: string|null }}
 */
export function handleHttpError( res, data = null ) {
    const status = res?.status ?? 0;

    const message =
        data?.message ??
        ( status >= 500 ? 'حدث خطأ في السيرفر' : `خطأ ${ status }` );

    const errors = data?.errors ?? null;
    const requestId = res?.headers?.get?.( 'X-Request-Id' ) ?? null;

    // ── Side-effects per status ──────────────────────────
    if ( status === 419 ) {
        // CSRF token expired — reload so Laravel issues a fresh one
        window.location.reload();
    }

    return { status, message, errors, requestId };
}

// ── Internal helpers ─────────────────────────────────────────

function buildHeaders( extra = {} ) {
    return {
        'X-CSRF-TOKEN': csrfToken(),
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        ...extra,
    };
}

async function safeJson( res ) {
    try {
        return await res.json();
    } catch {
        return null;
    }
}

// ── Core request function ────────────────────────────────────

/**
 * Low-level fetch wrapper with CSRF, JSON parsing, and error normalisation.
 *
 * @param {string} url
 * @param {object} opts
 * @param {string}             [opts.method='GET']
 * @param {object}             [opts.body]           Will be JSON.stringify'd (ignored for GET)
 * @param {AbortSignal}        [opts.signal]
 * @param {object}             [opts.headers]        Merged with defaults
 * @param {RequestCredentials} [opts.credentials='same-origin']
 * @returns {Promise<{ ok: boolean, data?: any, error?: object, res?: Response }>}
 */
export async function request( url, opts = {} ) {
    const {
        method = 'GET',
        body,
        signal,
        headers: extraHeaders,
        credentials = 'same-origin',
    } = opts;

    const init = {
        method,
        headers: buildHeaders( extraHeaders ),
        credentials,
        signal,
    };

    if ( body != null && method !== 'GET' ) {
        init.body = JSON.stringify( body );
    }

    try {
        const res = await fetch( url, init );

        // 204 No Content
        if ( res.ok && res.status === 204 ) {
            return { ok: true, data: null, res };
        }

        const data = await safeJson( res );

        if ( res.ok ) {
            return { ok: true, data, res };
        }

        // Non-2xx — normalise the error
        const error = handleHttpError( res, data );

        // 401/403: caller decides redirect target (login path can differ)
        // 422:     caller can inspect error.errors for field-level validation
        return { ok: false, error, res, data };
    } catch ( err ) {
        if ( err?.name === 'AbortError' ) {
            return {
                ok: false,
                error: { status: 0, message: 'Request aborted', errors: null, requestId: null },
                res: null,
            };
        }

        return {
            ok: false,
            error: { status: 0, message: 'خطأ في الاتصال بالسيرفر', errors: null, requestId: null },
            res: null,
        };
    }
}

// ── Convenience wrappers ─────────────────────────────────────

export const get = ( url, opts ) => request( url, { ...opts, method: 'GET' } );
export const post = ( url, body, opts ) => request( url, { ...opts, method: 'POST', body } );
export const put = ( url, body, opts ) => request( url, { ...opts, method: 'PUT', body } );
export const patch = ( url, body, opts ) => request( url, { ...opts, method: 'PATCH', body } );
export const del = ( url, opts ) => request( url, { ...opts, method: 'DELETE' } );
