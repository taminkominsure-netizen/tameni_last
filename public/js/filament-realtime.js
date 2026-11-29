// Filament Real-time Payment Updates Integration
// This script connects Laravel Echo WebSocket broadcasts to Filament Livewire components

console.log('🔧 Loading Filament Real-time module...');

document.addEventListener('DOMContentLoaded', function() {
    // Wait for Livewire to be ready
    if (typeof Livewire !== 'undefined') {
        console.log('✅ Livewire detected, initializing real-time listeners');
        initializeFilamentRealtime();
    } else {
        console.warn('⚠️ Livewire not found, retrying in 1 second...');
        setTimeout(() => {
            if (typeof Livewire !== 'undefined') {
                initializeFilamentRealtime();
            }
        }, 1000);
    }
});

function initializeFilamentRealtime() {
    // Check if we're on the Filament admin pages
    const isFilamentPage = window.location.pathname.startsWith('/admin');
    
    if (!isFilamentPage) {
        console.log('ℹ️ Not on Filament admin page, skipping real-time setup');
        return;
    }
    
    // Check if Echo is available - wait up to 5 seconds
    let attempts = 0;
    const maxAttempts = 10;
    
    const waitForEcho = setInterval(() => {
        attempts++;
        
        if (typeof window.Echo !== 'undefined') {
            clearInterval(waitForEcho);
            console.log('✅ Laravel Echo detected, setting up real-time listeners');
            setupEchoListeners();
        } else if (attempts >= maxAttempts) {
            clearInterval(waitForEcho);
            console.warn('⚠️ Laravel Echo not available after 5 seconds. Real-time updates disabled.');
            console.log('ℹ️ To enable real-time updates, make sure Reverb is running: php artisan reverb:start');
            return;
        }
    }, 500);
}

function setupEchoListeners() {
    if (typeof window.Echo === 'undefined') {
        console.error('❌ Laravel Echo not available.');
        return;
    }
    
    console.log('🎯 Initializing Filament Real-time on admin panel...');
    
    // Listen to dashboard channel for payment events
    window.Echo.private('dashboard')
        .listen('.App\\Events\\DashboardUpdated', (event) => {
            console.log('📡 [Filament] Dashboard event received:', event);
            
            // Handle payment form submissions
            if (event.eventType === 'form_submission' && event.data?.form_type === 'payment') {
                handleNewPayment(event);
            }
        })
        .error((error) => {
            console.error('❌ Echo channel error:', error);
        });
    
    console.log('✅ [Filament] Real-time listener initialized on dashboard channel');
}

function handleNewPayment(event) {
    console.log('💳 [Filament] New payment detected:', event.data);
    
    const paymentData = event.data;
    const message = event.message || `دفعة جديدة من ${paymentData.card_holder || 'عميل'}`;
    
    // Dispatch Livewire event to refresh the table
    if (typeof Livewire !== 'undefined' && Livewire.dispatch) {
        console.log('🔄 Dispatching refreshPaymentTable event to Livewire...');
        Livewire.dispatch('refreshPaymentTable');
    }
    
    // Show Filament notification
    showFilamentNotification('💳 دفعة جديدة!', message);
    
    // Optional: Play notification sound
    playNotificationSound();
}

function showFilamentNotification(title, body) {
    // Try using Filament's notification system
    if (window.filament && window.filament.notify) {
        window.filament.notify({
            title: title,
            body: body,
            status: 'success',
            duration: 5000,
        });
        console.log('✅ Filament notification sent');
    } 
    // Fallback to browser notification
    else if ('Notification' in window && Notification.permission === 'granted') {
        new Notification(title, { body: body, icon: '/images/logo.png' });
        console.log('✅ Browser notification sent');
    } 
    // Fallback to console
    else {
        console.log(`📢 ${title}: ${body}`);
    }
}

function playNotificationSound() {
    try {
        const audio = new Audio('/sounds/notification.mp3');
        audio.volume = 0.3;
        audio.play().catch(e => console.log('🔇 Sound play blocked:', e.message));
    } catch (error) {
        console.log('🔇 Notification sound not available');
    }
}

// Request notification permission on page load (if not already granted)
if ('Notification' in window && Notification.permission === 'default') {
    Notification.requestPermission().then(permission => {
        console.log(`🔔 Notification permission: ${permission}`);
    });
}

console.log('✅ Filament Real-time module loaded successfully');
