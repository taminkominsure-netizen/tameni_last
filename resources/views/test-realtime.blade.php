<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>اختبار WebSocket - Insurance Project</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">🔌 اختبار WebSocket Real-time</h1>
                <p class="text-gray-600">فحص اتصال Laravel Reverb والإشعارات الفورية</p>
            </div>

            <!-- Connection Status -->
            <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">📡 حالة الاتصال</h2>
                <div id="connection-status" class="flex items-center gap-3">
                    <div class="w-4 h-4 rounded-full bg-yellow-500 animate-pulse"></div>
                    <span class="text-gray-700">جارٍ الاتصال...</span>
                </div>
                <div id="connection-details" class="mt-4 text-sm text-gray-600 hidden">
                    <p><strong>Host:</strong> <span id="ws-host"></span></p>
                    <p><strong>Port:</strong> <span id="ws-port"></span></p>
                    <p><strong>وقت الاتصال:</strong> <span id="connection-time"></span></p>
                </div>
            </div>

            <!-- Test Actions -->
            <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">🧪 إجراءات الاختبار</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <button onclick="testDashboardEvent()" 
                            class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-3 px-6 rounded-lg transition">
                        📊 إرسال حدث Dashboard
                    </button>
                    <button onclick="testPaymentEvent()" 
                            class="bg-green-500 hover:bg-green-600 text-white font-bold py-3 px-6 rounded-lg transition">
                        💳 إرسال حدث دفعة جديدة
                    </button>
                    <button onclick="testVisitorEvent()" 
                            class="bg-purple-500 hover:bg-purple-600 text-white font-bold py-3 px-6 rounded-lg transition">
                        👤 إرسال حدث زائر جديد
                    </button>
                    <button onclick="clearLog()" 
                            class="bg-red-500 hover:bg-red-600 text-white font-bold py-3 px-6 rounded-lg transition">
                        🗑️ مسح السجل
                    </button>
                </div>
            </div>

            <!-- Event Log -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">📝 سجل الأحداث</h2>
                <div id="event-log" class="space-y-2 max-h-96 overflow-y-auto">
                    <div class="text-gray-500 text-center py-8">
                        في انتظار الأحداث...
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Load Laravel Echo & Pusher -->
    <script src="https://cdn.jsdelivr.net/npm/pusher-js@8.3.0/dist/web/pusher.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.15.3/dist/echo.iife.js"></script>

    <script>
        // Initialize Echo
        window.Echo = new Echo({
            broadcaster: 'reverb',
            key: '{{ config('broadcasting.connections.reverb.key') }}',
            wsHost: '{{ config('broadcasting.connections.reverb.host') }}',
            wsPort: {{ config('broadcasting.connections.reverb.port') }},
            wssPort: {{ config('broadcasting.connections.reverb.port') }},
            forceTLS: false,
            enabledTransports: ['ws', 'wss'],
            disableStats: true,
            encrypted: false,
        });

        console.log('✅ Echo initialized:', window.Echo);
    </script>

    <script>
        let connectionStartTime = null;
        const eventLog = document.getElementById('event-log');
        
        // Initialize Echo
        window.Echo.connector.pusher.connection.bind('connecting', function() {
            updateConnectionStatus('connecting', 'جارٍ الاتصال...', 'yellow');
        });

        window.Echo.connector.pusher.connection.bind('connected', function() {
            connectionStartTime = new Date();
            updateConnectionStatus('connected', 'متصل بنجاح ✅', 'green');
            document.getElementById('connection-details').classList.remove('hidden');
            document.getElementById('ws-host').textContent = '{{ config("reverb.servers.reverb.host") }}';
            document.getElementById('ws-port').textContent = '{{ config("reverb.servers.reverb.port") }}';
            document.getElementById('connection-time').textContent = connectionStartTime.toLocaleTimeString('ar-SA');
            addLog('success', 'تم الاتصال بـ WebSocket بنجاح');
        });

        window.Echo.connector.pusher.connection.bind('disconnected', function() {
            updateConnectionStatus('disconnected', 'غير متصل ❌', 'red');
            addLog('error', 'تم قطع الاتصال بـ WebSocket');
        });

        window.Echo.connector.pusher.connection.bind('unavailable', function() {
            updateConnectionStatus('unavailable', 'الخدمة غير متاحة ⚠️', 'orange');
            addLog('warning', 'خدمة WebSocket غير متاحة');
        });

        window.Echo.connector.pusher.connection.bind('failed', function() {
            updateConnectionStatus('failed', 'فشل الاتصال ❌', 'red');
            addLog('error', 'فشل الاتصال بـ WebSocket');
        });

        // Listen to admin-dashboard channel
        window.Echo.channel('admin-dashboard')
            .listen('.dashboard.updated', (e) => {
                console.log('Dashboard event received:', e);
                addLog('info', `📊 ${e.eventType}: ${e.message}`, e.data);
            });

        function updateConnectionStatus(state, message, color) {
            const statusEl = document.getElementById('connection-status');
            const colors = {
                yellow: 'bg-yellow-500',
                green: 'bg-green-500',
                red: 'bg-red-500',
                orange: 'bg-orange-500'
            };
            
            statusEl.innerHTML = `
                <div class="w-4 h-4 rounded-full ${colors[color]} ${state === 'connecting' ? 'animate-pulse' : ''}"></div>
                <span class="text-gray-700">${message}</span>
            `;
        }

        function addLog(type, message, data = null) {
            const colors = {
                success: 'bg-green-100 border-green-400 text-green-700',
                error: 'bg-red-100 border-red-400 text-red-700',
                warning: 'bg-yellow-100 border-yellow-400 text-yellow-700',
                info: 'bg-blue-100 border-blue-400 text-blue-700'
            };

            const logEntry = document.createElement('div');
            logEntry.className = `border-l-4 p-4 ${colors[type]} rounded`;
            logEntry.innerHTML = `
                <div class="flex justify-between items-start">
                    <div class="flex-1">
                        <p class="font-bold">${message}</p>
                        ${data ? `<pre class="mt-2 text-xs overflow-auto">${JSON.stringify(data, null, 2)}</pre>` : ''}
                    </div>
                    <span class="text-xs opacity-75">${new Date().toLocaleTimeString('ar-SA')}</span>
                </div>
            `;

            if (eventLog.firstChild.classList.contains('text-center')) {
                eventLog.innerHTML = '';
            }

            eventLog.insertBefore(logEntry, eventLog.firstChild);
        }

        async function testDashboardEvent() {
            try {
                const response = await fetch('/api/test-dashboard-event', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });
                const result = await response.json();
                addLog('success', 'تم إرسال حدث Dashboard', result);
            } catch (error) {
                addLog('error', 'خطأ في إرسال الحدث: ' + error.message);
            }
        }

        async function testPaymentEvent() {
            try {
                const response = await fetch('/api/test-payment-event', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });
                const result = await response.json();
                addLog('success', 'تم إرسال حدث دفعة', result);
            } catch (error) {
                addLog('error', 'خطأ في إرسال الحدث: ' + error.message);
            }
        }

        async function testVisitorEvent() {
            try {
                const response = await fetch('/api/test-visitor-event', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });
                const result = await response.json();
                addLog('success', 'تم إرسال حدث زائر', result);
            } catch (error) {
                addLog('error', 'خطأ في إرسال الحدث: ' + error.message);
            }
        }

        function clearLog() {
            eventLog.innerHTML = '<div class="text-gray-500 text-center py-8">في انتظار الأحداث...</div>';
            addLog('info', 'تم مسح السجل');
        }
    </script>
</body>
</html>
