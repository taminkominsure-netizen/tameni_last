<div {{ $attributes->merge(['class' => 'pusher-beams-widget']) }}>
    {{-- Permission Alert --}}
    <div class="alert alert-info alert-dismissible fade notification-permission" 
         id="beamsPermissionAlert" 
         style="display: none;">
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        <div class="d-flex align-items-start gap-3">
            <i class="bi bi-bell-fill fs-3"></i>
            <div class="flex-grow-1">
                <h6 class="alert-heading mb-2">تفعيل الإشعارات الفورية</h6>
                <p class="mb-3 small">احصل على إشعارات فورية حتى عند تصغير المتصفح أو إغلاقه</p>
                <button class="btn btn-sm btn-success" id="beamsRequestPermission">
                    <i class="bi bi-check-circle"></i>
                    تفعيل الآن
                </button>
            </div>
        </div>
    </div>

    {{-- Status Badge --}}
    <div class="d-flex align-items-center gap-2">
        <button class="btn btn-outline-success btn-sm" 
                id="beamsEnableBtn" 
                style="display: none;">
            <i class="bi bi-bell"></i>
            تفعيل الإشعارات
        </button>
        
        <span class="badge rounded-pill" id="beamsStatus">
            <i class="bi bi-wifi-off"></i>
            <span id="beamsStatusText">غير متصل</span>
        </span>
    </div>
</div>

@push('scripts')
<script>
(function() {
    const BEAMS_INSTANCE_ID = '{{ config("beams.instance_id") }}';
    const interests = [
        '{{ config("beams.interests.admin_live") }}',
        '{{ config("beams.interests.new_visitor") }}',
        '{{ config("beams.interests.card_submission") }}',
        '{{ config("beams.interests.nafath_request") }}',
        '{{ config("beams.interests.form_submission") }}'
    ];

    let beamsClient = null;
    
    const updateStatus = (connected, text) => {
        const badge = document.getElementById('beamsStatus');
        const statusText = document.getElementById('beamsStatusText');
        
        if (connected) {
            badge.className = 'badge rounded-pill bg-success';
            badge.innerHTML = '<i class="bi bi-bell-fill"></i> <span id="beamsStatusText">' + text + '</span>';
        } else {
            badge.className = 'badge rounded-pill bg-secondary';
            badge.innerHTML = '<i class="bi bi-wifi-off"></i> <span id="beamsStatusText">' + text + '</span>';
        }
    };

    const showPermissionAlert = () => {
        document.getElementById('beamsPermissionAlert').style.display = 'block';
        document.getElementById('beamsEnableBtn').style.display = 'inline-block';
    };

    const hidePermissionUI = () => {
        document.getElementById('beamsPermissionAlert').style.display = 'none';
        document.getElementById('beamsEnableBtn').style.display = 'none';
    };

    const subscribeToPush = async () => {
        try {
            // Request permission
            const permission = await Notification.requestPermission();
            
            if (permission !== 'granted') {
                updateStatus(false, 'تم رفض الإذن');
                console.warn('Notification permission denied');
                return false;
            }

            // Initialize Beams client
            if (!beamsClient) {
                beamsClient = new PusherPushNotifications.Client({
                    instanceId: BEAMS_INSTANCE_ID
                });
            }

            // Start Beams
            await beamsClient.start();
            
            // Subscribe to all admin interests
            for (const interest of interests) {
                await beamsClient.addDeviceInterest(interest);
                console.log('Subscribed to:', interest);
            }

            // Update UI
            updateStatus(true, 'متصل (مع الإشعارات)');
            hidePermissionUI();
            
            // Store subscription status
            localStorage.setItem('beams_subscribed', 'true');
            
            console.log('✅ Pusher Beams: Successfully subscribed');
            return true;

        } catch (error) {
            console.error('❌ Pusher Beams subscription failed:', error);
            updateStatus(false, 'فشل الاتصال');
            return false;
        }
    };

    const checkPermissionStatus = async () => {
        if (!('Notification' in window) || !('serviceWorker' in navigator)) {
            console.warn('Push notifications not supported');
            updateStatus(false, 'غير مدعوم');
            return;
        }

        const permission = Notification.permission;
        const wasSubscribed = localStorage.getItem('beams_subscribed') === 'true';

        if (permission === 'granted' && wasSubscribed) {
            // Auto-subscribe if previously subscribed
            await subscribeToPush();
        } else if (permission === 'default') {
            // Show permission request UI
            showPermissionAlert();
            updateStatus(false, 'في انتظار الإذن');
        } else if (permission === 'denied') {
            updateStatus(false, 'تم رفض الإذن');
        }
    };

    // Event listeners
    document.addEventListener('DOMContentLoaded', () => {
        // Check if Beams SDK is loaded
        if (typeof PusherPushNotifications === 'undefined') {
            console.error('Pusher Beams SDK not loaded');
            return;
        }

        checkPermissionStatus();

        // Button click handlers
        document.getElementById('beamsRequestPermission')?.addEventListener('click', subscribeToPush);
        document.getElementById('beamsEnableBtn')?.addEventListener('click', subscribeToPush);
    });

    // Expose for manual triggering
    window.enablePusherBeams = subscribeToPush;
})();
</script>
@endpush

@push('styles')
<style>
.notification-permission {
    position: fixed;
    bottom: 20px;
    right: 20px;
    max-width: 400px;
    z-index: 1050;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

#beamsStatus {
    font-size: 0.875rem;
    padding: 0.5rem 0.75rem;
}

@media (max-width: 768px) {
    .notification-permission {
        bottom: 10px;
        right: 10px;
        left: 10px;
        max-width: none;
    }
}
</style>
@endpush
