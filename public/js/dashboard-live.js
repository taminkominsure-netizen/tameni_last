// =========================================
// Real-Time Dashboard Updates - Smart Polling with Exponential Backoff
// نظام ذكي يتكيف مع حالة الخادم والمستخدم
// =========================================

document.addEventListener( 'DOMContentLoaded', function () {
    const dashboardContainer = document.getElementById( 'dashboard-stats' );
    const activeClientsContainer = document.getElementById( 'active-clients-list' );

    if ( !dashboardContainer ) {
        return; // ليس في صفحة Dashboard
    }

    // ========================
    // Smart Polling Configuration
    // ========================
    const POLLING_CONFIG = {
        minInterval: 15000,      // 15 ثانية عند النشاط الطبيعي  
        maxInterval: 120000,     // دقيقتان عند عدم التغيير
        initialInterval: 30000,  // 30 ثانية البداية
        backoffMultiplier: 1.5,  // زيادة تدريجية
        errorThreshold: 3,       // عدد الأخطاء قبل التباطؤ
        activityBoost: true      // تسريع عند اكتشاف تغييرات
    };

    let currentInterval = POLLING_CONFIG.initialInterval;
    let updateTimeout = null;
    let isUpdating = false;
    let errorCount = 0;
    let lastDataHash = null;
    let consecutiveNoChangeCount = 0;
    let abortController = null;

    // ========================
    // CSRF Token Helper
    // ========================
    function getCsrfToken() {
        const meta = document.querySelector( 'meta[name="csrf-token"]' );
        return meta ? meta.getAttribute( 'content' ) : '';
    }

    // ========================
    // Hash function لاكتشاف التغييرات
    // ========================
    function hashData( data ) {
        const str = JSON.stringify( data );
        let hash = 0;
        for ( let i = 0; i < str.length; i++ ) {
            const char = str.charCodeAt( i );
            hash = ( ( hash << 5 ) - hash ) + char;
            hash |= 0; // Convert to 32bit integer
        }
        return hash;
    }

    // ========================
    // Smart Interval Adjustment
    // ========================
    function adjustPollingInterval( dataChanged ) {
        if ( dataChanged ) {
            // البيانات تغيرت → تسريع
            consecutiveNoChangeCount = 0;
            errorCount = 0;
            currentInterval = Math.max( POLLING_CONFIG.minInterval, currentInterval * 0.8 );
            console.log( '[Smart Poll] ⚡ البيانات تغيرت - تسريع إلى', currentInterval / 1000, 'ثانية' );
        } else {
            // البيانات لم تتغير → تباطؤ تدريجي
            consecutiveNoChangeCount++;

            if ( consecutiveNoChangeCount >= 3 ) {
                currentInterval = Math.min(
                    POLLING_CONFIG.maxInterval,
                    currentInterval * POLLING_CONFIG.backoffMultiplier
                );
                console.log( '[Smart Poll] 🐌 لا تغييرات - تباطؤ إلى', currentInterval / 1000, 'ثانية' );
            }
        }
    }

    // ========================
    // Error Handling with Backoff
    // ========================
    function handlePollingError() {
        errorCount++;

        if ( errorCount >= POLLING_CONFIG.errorThreshold ) {
            // أخطاء متكررة → زيادة الفترة بشكل كبير
            currentInterval = Math.min(
                POLLING_CONFIG.maxInterval,
                currentInterval * 2
            );
            console.warn( '[Smart Poll] ⚠️ أخطاء متكررة - زيادة الفترة إلى', currentInterval / 1000, 'ثانية' );
        }
    }

    // ========================
    // Schedule Next Poll
    // ========================
    function scheduleNextPoll() {
        if ( updateTimeout ) {
            clearTimeout( updateTimeout );
        }

        updateTimeout = setTimeout( fetchDashboardUpdates, currentInterval );
        updatePollingIndicator();
    }

    // ========================
    // Update Visual Indicator
    // ========================
    function updatePollingIndicator() {
        const indicator = document.getElementById( 'live-indicator' );
        if ( indicator ) {
            indicator.title = `التحديث التلقائي نشط (كل ${ ( currentInterval / 1000 ).toFixed( 0 ) } ثانية)`;
        }
    }

    // دالة جلب البيانات من السيرفر
    async function fetchDashboardUpdates() {
        if ( isUpdating ) {
            scheduleNextPoll(); // أعد الجدولة دون محاولة طلب متزامن
            return;
        }

        // Abort any in-flight request before starting a new one
        if ( abortController ) {
            abortController.abort();
        }
        abortController = new AbortController();

        isUpdating = true;

        try {
            const response = await fetch( '/api/dashboard/live-stats', {
                method: 'GET',
                signal: abortController.signal,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken()
                }
            } );

            if ( !response.ok ) {
                throw new Error( `HTTP ${ response.status }: ${ response.statusText }` );
            }

            const data = await response.json();

            // Smart change detection via hash
            const newHash = hashData( data );
            const dataChanged = lastDataHash !== null && newHash !== lastDataHash;
            lastDataHash = newHash;

            // تحديث الإحصائيات
            updateStats( data.stats );

            // تحديث قائمة العملاء النشطين
            updateActiveClients( data.active_clients );

            // عرض Notification إذا وُجد عملاء جدد
            if ( data.new_clients_count > 0 ) {
                showNotification( `${ data.new_clients_count } عميل جديد نشط الآن` );
            }

            // Adjust polling interval based on whether data changed
            adjustPollingInterval( dataChanged );
            errorCount = 0;

        } catch ( error ) {
            if ( error.name === 'AbortError' ) {
                console.log( '[Smart Poll] ✂️ طلب ملغي (AbortController)' );
                return; // Don't schedule — caller will start a new request
            }
            console.error( 'خطأ في جلب التحديثات:', error );
            handlePollingError();
        } finally {
            isUpdating = false;
            abortController = null;
            scheduleNextPoll();
        }
    }

    // تحديث الأرقام الإحصائية
    function updateStats( stats ) {
        if ( !stats ) return;

        // تحديث عدد العملاء الكلي
        const totalClientsEl = document.querySelector( '[data-stat="total-clients"]' );
        if ( totalClientsEl && stats.total_clients !== undefined ) {
            animateNumber( totalClientsEl, parseInt( totalClientsEl.textContent ) || 0, stats.total_clients );
        }

        // تحديث العملاء النشطين
        const activeClientsEl = document.querySelector( '[data-stat="active-clients"]' );
        if ( activeClientsEl && stats.active_clients !== undefined ) {
            animateNumber( activeClientsEl, parseInt( activeClientsEl.textContent ) || 0, stats.active_clients );
        }

        // تحديث الوثائق اليوم
        const todayPoliciesEl = document.querySelector( '[data-stat="today-policies"]' );
        if ( todayPoliciesEl && stats.today_policies !== undefined ) {
            animateNumber( todayPoliciesEl, parseInt( todayPoliciesEl.textContent ) || 0, stats.today_policies );
        }

        // تحديث الإيرادات اليومية
        const todayRevenueEl = document.querySelector( '[data-stat="today-revenue"]' );
        if ( todayRevenueEl && stats.today_revenue !== undefined ) {
            todayRevenueEl.textContent = formatCurrency( stats.today_revenue );
        }
    }

    // تحديث قائمة العملاء النشطين
    function updateActiveClients( clients ) {
        if ( !activeClientsContainer || !clients ) return;

        const currentIds = Array.from( activeClientsContainer.querySelectorAll( '[data-client-id]' ) )
            .map( el => el.getAttribute( 'data-client-id' ) );

        const newIds = clients.map( c => c.id.toString() );

        // إضافة عملاء جدد
        clients.forEach( client => {
            if ( !currentIds.includes( client.id.toString() ) ) {
                const clientEl = createClientElement( client );
                clientEl.classList.add( 'client-new-flash' ); // animation جديد
                activeClientsContainer.insertBefore( clientEl, activeClientsContainer.firstChild );

                // إزالة animation بعد ثانية
                setTimeout( () => {
                    clientEl.classList.remove( 'client-new-flash' );
                }, 1000 );
            }
        } );

        // إزالة عملاء غير نشطين
        currentIds.forEach( id => {
            if ( !newIds.includes( id ) ) {
                const clientEl = activeClientsContainer.querySelector( `[data-client-id="${ id }"]` );
                if ( clientEl ) {
                    clientEl.classList.add( 'client-leave' );
                    setTimeout( () => {
                        clientEl.remove();
                    }, 300 );
                }
            }
        } );
    }

    // إنشاء عنصر عميل
    function createClientElement( client ) {
        const div = document.createElement( 'div' );
        div.setAttribute( 'data-client-id', client.id );
        div.className = 'bg-white p-3 rounded-lg shadow-sm border border-gray-200 mb-2';
        div.innerHTML = `
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h6 class="mb-1 fw-bold">${ escapeHtml( client.national_number || 'غير محدد' ) }</h6>
                    <p class="mb-1 text-muted small">${ escapeHtml( client.phone || 'لا يوجد رقم' ) }</p>
                    <p class="mb-0 text-muted small">
                        <i class="fas fa-clock"></i> ${ formatTimeAgo( client.last_activity ) }
                    </p>
                </div>
                <div>
                    <span class="badge bg-success">نشط</span>
                </div>
            </div>
        `;
        return div;
    }

    // دالة animation للأرقام
    function animateNumber( element, from, to, duration = 500 ) {
        const range = to - from;
        const increment = range / ( duration / 16 );
        let current = from;

        const timer = setInterval( () => {
            current += increment;
            if ( ( increment > 0 && current >= to ) || ( increment < 0 && current <= to ) ) {
                current = to;
                clearInterval( timer );
            }
            element.textContent = Math.round( current );
        }, 16 );
    }

    // تنسيق العملة
    function formatCurrency( amount ) {
        return new Intl.NumberFormat( 'ar-SA', {
            style: 'currency',
            currency: 'SAR',
            minimumFractionDigits: 0
        } ).format( amount );
    }

    // تنسيق الوقت النسبي
    function formatTimeAgo( datetime ) {
        const now = new Date();
        const then = new Date( datetime );
        const seconds = Math.floor( ( now - then ) / 1000 );

        if ( seconds < 60 ) return 'الآن';
        if ( seconds < 120 ) return 'منذ دقيقة';
        if ( seconds < 3600 ) return `منذ ${ Math.floor( seconds / 60 ) } دقيقة`;
        if ( seconds < 7200 ) return 'منذ ساعة';
        if ( seconds < 86400 ) return `منذ ${ Math.floor( seconds / 3600 ) } ساعة`;
        return `منذ ${ Math.floor( seconds / 86400 ) } يوم`;
    }

    // Escape HTML لمنع XSS
    function escapeHtml( text ) {
        const div = document.createElement( 'div' );
        div.textContent = text;
        return div.innerHTML;
    }

    // عرض إشعار
    function showNotification( message ) {
        // استخدام SweetAlert الموجود
        if ( typeof Swal !== 'undefined' ) {
            Swal.fire( {
                toast: true,
                position: 'top-end',
                icon: 'info',
                title: message,
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            } );
        }
    }

    // ========================
    // Start/Stop Smart Polling
    // ========================
    function startLiveUpdates() {
        // تحديث فوري
        fetchDashboardUpdates();

        // إضافة مؤشر بصري
        const indicator = document.getElementById( 'live-indicator' );
        if ( indicator ) {
            indicator.classList.add( 'live-active' );
        }

        console.log( '[Smart Poll] ✓ بدأت التحديثات الذكية (البداية:', currentInterval / 1000, 'ثانية)' );
    }

    // إيقاف التحديثات عند مغادرة الصفحة
    function stopLiveUpdates() {
        if ( updateTimeout ) {
            clearTimeout( updateTimeout );
            updateTimeout = null;
        }

        // Cancel any in-flight fetch
        if ( abortController ) {
            abortController.abort();
            abortController = null;
        }

        const indicator = document.getElementById( 'live-indicator' );
        if ( indicator ) {
            indicator.classList.remove( 'live-active' );
        }

        console.log( '[Smart Poll] ⊗ توقفت التحديثات التلقائية' );
    }

    // ========================
    // Visibility API Integration
    // ========================
    document.addEventListener( 'visibilitychange', function () {
        if ( document.hidden ) {
            // المستخدم غادر التبويب → إيقاف كامل
            stopLiveUpdates();
            console.log( '[Smart Poll] 👁️ التبويب مخفي - إيقاف التحديثات' );
        } else {
            // المستخدم عاد للتبويب → استئناف
            console.log( '[Smart Poll] 👁️ التبويب ظاهر - استئناف التحديثات' );
            currentInterval = POLLING_CONFIG.initialInterval; // إعادة تعيين للفترة الأولية
            errorCount = 0;
            consecutiveNoChangeCount = 0;
            startLiveUpdates();
        }
    } );

    // عند مغادرة الصفحة
    window.addEventListener( 'beforeunload', stopLiveUpdates );

    // بدء التحديثات
    startLiveUpdates();
} );
