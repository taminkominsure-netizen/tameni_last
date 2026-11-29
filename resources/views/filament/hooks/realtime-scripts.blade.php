{{-- Filament Real-time Scripts Hook --}}
{{-- This is injected at the end of body in all Filament pages --}}

@if(config('broadcasting.default') === 'reverb')
<script>
    console.log('🔌 Reverb broadcasting configured for Filament');
    
    // Wait for Echo to be loaded from Vite bundle
    let echoCheckAttempts = 0;
    const echoCheckInterval = setInterval(() => {
        echoCheckAttempts++;
        if (typeof window.Echo !== 'undefined') {
            clearInterval(echoCheckInterval);
            console.log('✅ Echo loaded successfully from Vite bundle');
        } else if (echoCheckAttempts >= 20) {
            clearInterval(echoCheckInterval);
            console.log('ℹ️ Echo not loaded - Real-time features disabled');
            console.log('💡 To enable: Start Reverb server with "php artisan reverb:start"');
        }
    }, 250);
</script>
@endif

<script src="{{ asset('js/filament-realtime.js') }}" defer></script>
