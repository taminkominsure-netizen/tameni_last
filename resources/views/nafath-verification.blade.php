@extends('layouts.app')

@php
    $locale = $locale ?? app()->getLocale();
    $isArabic = $locale === 'ar';
@endphp

@section('title', $isArabic ? 'التحقق عبر نفاذ - BCare Insurance' : 'Nafath Verification - BCare Insurance')

@section('content')
<div class="{{ $isArabic ? 'rtl' : 'ltr' }}" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header text-white text-center" style="background: linear-gradient(135deg, #146394 0%, #1a7ab8 100%);">
                    <h4 class="mb-0">
                        <svg width="24" height="24" fill="currentColor" class="{{ $isArabic ? 'ms-2' : 'me-2' }}" style="vertical-align: middle;" viewBox="0 0 16 16">
                            <path d="M8 1a2 2 0 0 1 2 2v4H6V3a2 2 0 0 1 2-2zm3 6V3a3 3 0 0 0-6 0v4a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2z"/>
                        </svg>
                        {{ $isArabic ? 'التحقق عبر نفاذ الوطني' : 'Verification via National Nafath' }}
                    </h4>
                </div>
                <div class="card-body text-center">
                    <img src="{{ asset('style_files/frontend/img/nafath-logo.png') }}"
                         alt="Nafath"
                         class="mb-4"
                         style="max-width: 150px;"
                         onerror="this.style.display='none'">

                    <h5 class="mb-3 fw-bold text-dark">{{ $isArabic ? 'رمز التحقق' : 'Verification Code' }}</h5>

                    {{-- Waiting State --}}
                    <div id="waiting-state" class="mb-4">
                        <div class="alert alert-warning" role="alert">
                            <div class="spinner-border spinner-border-sm text-warning {{ $isArabic ? 'ms-2' : 'me-2' }}" role="status">
                                <span class="visually-hidden">{{ $isArabic ? 'جاري الانتظار...' : 'Waiting...' }}</span>
                            </div>
                            <span class="fw-bold">{{ $isArabic ? 'جاري انتظار الكود من لوحة التحكم...' : 'Waiting for code from dashboard...' }}</span>
                        </div>
                        <h1 class="text-muted" style="font-size: 72px; font-weight: 900; letter-spacing: 10px;">--</h1>
                    </div>

                    {{-- Code Display State --}}
                    <div id="code-display-state" style="display: none;" class="mb-4">
                        <div class="alert alert-success" role="alert">
                            <svg width="20" height="20" fill="currentColor" class="{{ $isArabic ? 'ms-2' : 'me-2' }}" viewBox="0 0 16 16">
                                <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                            </svg>
                            <span class="fw-bold">{{ $isArabic ? 'تم استلام رمز التحقق' : 'Verification code received' }}</span>
                        </div>
                        <h1 id="nafath-code" class="text-success fw-bold mb-3" style="font-size: 72px; font-weight: 900; letter-spacing: 10px; text-shadow: 2px 2px 4px rgba(0,0,0,0.1);">
                            --
                        </h1>
                        <p class="text-muted mb-4">
                            <svg width="16" height="16" fill="currentColor" class="{{ $isArabic ? 'ms-1' : 'me-1' }}" viewBox="0 0 16 16">
                                <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                                <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"/>
                            </svg>
                            {{ $isArabic ? 'الرجاء فتح تطبيق نفاذ على جوالك وإدخال الرمز أعلاه للمتابعة' : 'Please open the Nafath app on your phone and enter the code above to continue' }}
                        </p>
                    </div>

                    <div class="spinner-border text-primary mb-3" role="status" id="verification-spinner">
                        <span class="visually-hidden">{{ $isArabic ? 'جاري الانتظار...' : 'Waiting...' }}</span>
                    </div>

                    <p class="text-muted">{{ $isArabic ? 'جاري انتظار التحقق من تطبيق نفاذ...' : 'Waiting for verification from Nafath app...' }}</p>

                    <div class="mt-4">
                        <a href="https://apps.apple.com/sa/app/nafath/id1598909871" target="_blank" class="btn btn-outline-dark mx-1">
                            <i class="fab fa-apple"></i> App Store
                        </a>
                        <a href="https://play.google.com/store/apps/details?id=sa.gov.nic.myid" target="_blank" class="btn btn-outline-dark mx-1">
                            <i class="fab fa-google-play"></i> Google Play
                        </a>
                    </div>

                    <hr class="my-4">

                    <div class="text-muted small">
                        <p class="mb-1">
                            <svg width="14" height="14" fill="currentColor" class="{{ $isArabic ? 'ms-1' : 'me-1' }}" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2v1z"/>
                                <path d="M8 4.466V.534a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384L8.41 4.658A.25.25 0 0 1 8 4.466z"/>
                            </svg>
                            {{ $isArabic ? 'يتم التحقق من الكود تلقائياً كل 3 ثواني' : 'Code is automatically verified every 3 seconds' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

@php
    $insuranceRequestId = session('insuranceRequest')['id'] ?? session('allFormData')['id'] ?? null;
@endphp

<script>
document.addEventListener('DOMContentLoaded', function() {
    const insuranceRequestId = @json($insuranceRequestId);
    const codeElement = document.getElementById('nafath-code');
    const waitingState = document.getElementById('waiting-state');
    const codeDisplayState = document.getElementById('code-display-state');

    console.log('Nafath Verification Page Loaded');
    console.log('Insurance Request ID:', insuranceRequestId);

    // Function to check for Nafath code in sessionStorage
    function checkForNafathCode() {
        if (!insuranceRequestId) {
            console.error('No insurance request ID found');
            return;
        }

        const storageKey = 'nafath_code_' + insuranceRequestId;
        const code = sessionStorage.getItem(storageKey);
        const timestamp = sessionStorage.getItem('nafath_code_timestamp');

        console.log('Checking for code with key:', storageKey);
        console.log('Found code:', code);

        if (code && code.length === 2) {
            // Code found - display it
            console.log('Displaying Nafath code:', code);

            // Update the display
            codeElement.textContent = code;

            // Hide waiting state, show code display
            waitingState.style.display = 'none';
            codeDisplayState.style.display = 'block';

            // Optional: Play success sound or show animation
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'success',
                    title: '{{ $isArabic ? "تم استلام الكود" : "Code Received" }}',
                    text: '{{ $isArabic ? "رمز التحقق: " : "Verification Code: " }}' + code,
                    timer: 2000,
                    showConfirmButton: false
                });
            }
        } else {
            // No code yet - keep waiting
            console.log('No code found yet, still waiting...');
            waitingState.style.display = 'block';
            codeDisplayState.style.display = 'none';
        }
    }

    // Check immediately on page load
    checkForNafathCode();

    // Poll every 3 seconds for new code
    const pollInterval = setInterval(checkForNafathCode, 3000);

    // Listen for storage events (when code is set in another tab/window)
    window.addEventListener('storage', function(e) {
        console.log('Storage event detected:', e.key, e.newValue);

        if (e.key && e.key.includes('nafath_code_')) {
            checkForNafathCode();
        }
    });

    // Clean up interval when page is unloaded
    window.addEventListener('beforeunload', function() {
        clearInterval(pollInterval);
    });

    console.log('Nafath verification polling started - checking every 3 seconds');
});
</script>

<style>
.card {
    border: none;
    border-radius: 15px;
    overflow: hidden;
}

.card-header {
    padding: 1.5rem;
    border: none;
}

#nafath-code {
    font-family: 'Courier New', monospace;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% {
        opacity: 1;
    }
    50% {
        opacity: 0.8;
    }
}

#waiting-state h1 {
    font-family: 'Courier New', monospace;
}

#code-display-state {
    animation: fadeIn 0.5s ease-in;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: scale(0.9);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}
</style>
@endsection
