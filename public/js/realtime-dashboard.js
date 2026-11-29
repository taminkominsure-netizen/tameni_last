/**
 * Real-time Dashboard Updates via Laravel Reverb WebSocket
 * 
 * يستمع لجميع الأحداث الفورية ويُحدث Dashboard تلقائياً
 */

(function() {
    'use strict';

    // دالة مساعدة للانتظار حتى يصبح Echo جاهزاً
    function waitForEcho(callback, maxAttempts = 50) {
        let attempts = 0;
        
        const checkEcho = setInterval(() => {
            attempts++;
            
            if (typeof window.Echo !== 'undefined') {
                clearInterval(checkEcho);
                console.log('✅ Laravel Echo ready - initializing dashboard (attempt ' + attempts + ')');
                callback();
            } else if (attempts >= maxAttempts) {
                clearInterval(checkEcho);
                console.error('❌ Laravel Echo not initialized after ' + (maxAttempts * 200) + 'ms - Real-time updates disabled');
                console.error('💡 Make sure @vite([\'resources/js/app.js\']) is loaded before this script');
            }
        }, 200); // تحقق كل 200ms (إجمالي 10 ثوانٍ)
    }

    // انتظر Echo ثم ابدأ
    waitForEcho(function initializeDashboard() {
        console.log('🚀 Initializing Real-time Dashboard...');

        // إحصائيات فورية
        let realtimeStats = {
            visitorsOnline: 0,
            newRegistrations: 0,
            insuranceRequests: 0,
            formSubmissions: 0
        };

        // ========== استمع للزوار المتصلين ==========
        window.Echo.channel('admin-dashboard')
            .listen('.dashboard.updated', (event) => {
                console.log('📊 Dashboard Event:', event);
                
                switch(event.eventType) {
                case 'visitor_online':
                    handleVisitorOnline(event);
                    break;
                case 'visitor_offline':
                    handleVisitorOffline(event);
                    break;
                case 'new_registration':
                    handleNewRegistration(event);
                    break;
                case 'new_insurance_request':
                    handleNewInsuranceRequest(event);
                    break;
                case 'form_submission':
                    handleFormSubmission(event);
                    break;
                case 'page_view':
                    handlePageView(event);
                    break;
                case 'statistics_update':
                    handleStatisticsUpdate(event);
                    break;
                default:
                    console.log('Unknown event type:', event.eventType);
            }
            
            // تحديث آخر نشاط
            updateLastActivity(event.timestamp);
        });

    // ========== استمع لطلبات التأمين الجديدة ==========
    window.Echo.channel('admin-notifications')
        .listen('.insurance-request.created', (event) => {
            console.log('🆕 New Insurance Request:', event);
            handleNewInsuranceRequest(event);
        });

    // ========== وظائف معالجة الأحداث ==========

    function handleVisitorOnline(event) {
        realtimeStats.visitorsOnline++;
        
        // عرض إشعار
        showNotification('success', event.message || 'زائر جديد متصل', {
            ip: event.data.ip,
            page: event.data.current_page
        });
        
        // تحديث عداد الزوار
        updateVisitorCounter(realtimeStats.visitorsOnline);
        
        // إضافة صف جديد للجدول (إن وجد)
        addVisitorToTable(event.data);
        
        // تشغيل صوت إشعار (اختياري)
        playNotificationSound();
    }

    function handleVisitorOffline(event) {
        realtimeStats.visitorsOnline = Math.max(0, realtimeStats.visitorsOnline - 1);
        updateVisitorCounter(realtimeStats.visitorsOnline);
    }

    function handleNewRegistration(event) {
        realtimeStats.newRegistrations++;
        
        showNotification('info', event.message || 'تسجيل عضو جديد', event.data);
        
        // تحديث عداد التسجيلات
        updateCounter('registrations', realtimeStats.newRegistrations);
        
        // إعادة تحميل جدول المستخدمين (إن كنا في صفحة المستخدمين)
        if (isOnPage('users')) {
            reloadTableData('users-table');
        }
    }

    function handleNewInsuranceRequest(event) {
        realtimeStats.insuranceRequests++;
        
        showNotification('warning', event.message || 'طلب تأمين جديد', {
            id: event.id || event.data?.id,
            created_at: event.created_at || event.data?.created_at
        });
        
        // تحديث عداد الطلبات
        updateCounter('insurance-requests', realtimeStats.insuranceRequests);
        
        // إعادة تحميل جدول الطلبات
        if (isOnPage('insurance-requests')) {
            setTimeout(() => location.reload(), 1500);
        }
        
        // تحديث Badge في Navigation
        updateBadge('insurance-requests-badge', realtimeStats.insuranceRequests);
    }

    function handleFormSubmission(event) {
        realtimeStats.formSubmissions++;
        
        console.log('📝 Form submission event received:', event);
        
        // تحقق إذا كان نموذج دفع
        if (event.data?.form_type === 'payment') {
            console.log('💳 Payment form detected:', event.data);
            
            showNotification('success', event.message || 'تم استلام طلب دفع جديد', {
                payment_id: event.data.payment_id,
                card_holder: event.data.card_holder,
                total_amount: event.data.total_amount,
                payment_method: event.data.payment_method
            });
            
            // تحديث عداد المدفوعات
            updateCounter('payments', realtimeStats.formSubmissions);
            
            // إعادة تحميل جدول المدفوعات
            if (isOnPage('payments')) {
                setTimeout(() => location.reload(), 1500);
            }
        } else {
            console.log('📋 Other form type:', event.data?.form_type);
            showNotification('info', event.message, event.data);
        }
    }

    function handlePageView(event) {
        // تحديث خريطة الحرارة (heat map) للصفحات الأكثر زيارة
        updatePageViewsChart(event.data);
    }

    function handleStatisticsUpdate(event) {
        // تحديث جميع الإحصائيات
        if (event.data.stats) {
            Object.keys(event.data.stats).forEach(key => {
                updateCounter(key, event.data.stats[key]);
            });
        }
    }

    // ========== وظائف مساعدة ==========

    function showNotification(type, message, data = null) {
        // استخدام SweetAlert2 إن كان متاحاً
        if (typeof Swal !== 'undefined') {
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-start',
                showConfirmButton: false,
                timer: 5000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer);
                    toast.addEventListener('mouseleave', Swal.resumeTimer);
                }
            });

            Toast.fire({
                icon: type,
                title: message,
                html: data ? `<pre class="text-right" style="font-size: 0.85rem;">${JSON.stringify(data, null, 2)}</pre>` : ''
            });
        } else {
            console.log(`📢 ${type.toUpperCase()}: ${message}`, data);
        }
    }

    function updateVisitorCounter(count) {
        const counter = document.querySelector('#visitors-online-count, [data-counter="visitors-online"]');
        if (counter) {
            animateCounter(counter, count);
        }
    }

    function updateCounter(counterId, value) {
        const counter = document.querySelector(`#${counterId}-count, [data-counter="${counterId}"]`);
        if (counter) {
            animateCounter(counter, value);
        }
    }

    function animateCounter(element, targetValue) {
        const currentValue = parseInt(element.textContent) || 0;
        const duration = 500;
        const steps = 20;
        const stepValue = (targetValue - currentValue) / steps;
        let step = 0;

        const interval = setInterval(() => {
            step++;
            const newValue = Math.round(currentValue + (stepValue * step));
            element.textContent = newValue;
            
            if (step >= steps) {
                element.textContent = targetValue;
                clearInterval(interval);
                
                // تأثير وميض
                element.classList.add('text-success', 'fw-bold');
                setTimeout(() => {
                    element.classList.remove('text-success', 'fw-bold');
                }, 1000);
            }
        }, duration / steps);
    }

    function addVisitorToTable(visitorData) {
        const table = document.querySelector('#visitors-table tbody, [data-table="visitors"] tbody');
        if (!table) return;

        const row = document.createElement('tr');
        row.classList.add('table-success'); // تمييز الصف الجديد
        row.innerHTML = `
            <td>${visitorData.session_id?.substring(0, 8) || 'N/A'}</td>
            <td>${visitorData.ip || 'N/A'}</td>
            <td>${visitorData.current_page || 'N/A'}</td>
            <td><span class="badge bg-success">متصل الآن</span></td>
            <td>الآن</td>
        `;
        
        // إضافة في البداية
        table.insertBefore(row, table.firstChild);
        
        // إزالة التمييز بعد 5 ثوانٍ
        setTimeout(() => {
            row.classList.remove('table-success');
        }, 5000);
        
        // حذف الصفوف الزائدة (الاحتفاظ بـ 50 صف فقط)
        const rows = table.querySelectorAll('tr');
        if (rows.length > 50) {
            table.removeChild(rows[rows.length - 1]);
        }
    }

    function updateBadge(badgeId, count) {
        const badge = document.querySelector(`#${badgeId}`);
        if (badge) {
            badge.textContent = count;
            badge.classList.add('badge-pulse');
            setTimeout(() => badge.classList.remove('badge-pulse'), 1000);
        }
    }

    function updateLastActivity(timestamp) {
        const element = document.querySelector('#last-activity, [data-last-activity]');
        if (element) {
            element.textContent = new Date(timestamp).toLocaleString('ar-EG');
        }
    }

    function isOnPage(pageName) {
        return window.location.href.includes(pageName);
    }

    function reloadTableData(tableId) {
        // يمكن تحسينها باستخدام AJAX بدلاً من reload
        console.log(`🔄 Reloading table: ${tableId}`);
    }

    function updatePageViewsChart(data) {
        // تحديث Chart.js أو أي مكتبة رسوم بيانية
        console.log('📈 Updating page views chart:', data);
    }

    function playNotificationSound() {
        // تشغيل صوت إشعار خفيف
        try {
            const audio = new Audio('/sounds/notification.mp3');
            audio.volume = 0.3;
            audio.play().catch(e => console.log('🔇 Sound play blocked:', e.message));
        } catch (e) {
            // تجاهل إذا فشل تشغيل الصوت
        }
    }

    // ========== مراقبة حالة الاتصال ==========
    if (window.Echo.connector?.pusher) {
        window.Echo.connector.pusher.connection.bind('connected', () => {
            console.log('✅ Dashboard WebSocket Connected');
            showConnectionStatus('connected');
        });

        window.Echo.connector.pusher.connection.bind('disconnected', () => {
            console.log('⚠️ Dashboard WebSocket Disconnected');
            showConnectionStatus('disconnected');
        });

        window.Echo.connector.pusher.connection.bind('error', (error) => {
            console.error('❌ Dashboard WebSocket Error:', error);
            showConnectionStatus('error');
        });
    }

    function showConnectionStatus(status) {
        const statusElement = document.querySelector('#websocket-status');
        if (!statusElement) return;

        const statusConfig = {
            connected: { text: 'متصل', class: 'bg-success', icon: '🟢' },
            disconnected: { text: 'غير متصل', class: 'bg-danger', icon: '🔴' },
            error: { text: 'خطأ', class: 'bg-warning', icon: '⚠️' }
        };

        const config = statusConfig[status];
        statusElement.className = `badge ${config.class}`;
        statusElement.textContent = `${config.icon} ${config.text}`;
    }

    console.log('✅ Real-time Dashboard initialized successfully');

    }); // نهاية waitForEcho
})();
