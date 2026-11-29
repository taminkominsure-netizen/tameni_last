@extends('layouts.app')

@php
    $locale = $locale ?? app()->getLocale();
    $isArabic = $locale === 'ar';
@endphp

@section('title', $isArabic ? 'التحقق البيومتري - BCare Insurance' : 'Biometric Verification - BCare Insurance')

@section('content')
<div class="{{ $isArabic ? 'rtl' : 'ltr' }}" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white text-center">
                        <h4>{{ $isArabic ? 'التحقق البيومتري' : 'Biometric Verification' }}</h4>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-4">
                            <!-- Biometric Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" fill="currentColor" class="text-primary mb-3" viewBox="0 0 16 16">
                                <path d="M8 1a2 2 0 0 1 2 2v4H6V3a2 2 0 0 1 2-2zm3 6V3a3 3 0 0 0-6 0v4a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2zM5 8h6a1 1 0 0 1 1 1v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V9a1 1 0 0 1 1-1z"/>
                                <path d="M8 10a1 1 0 1 0 0 2 1 1 0 0 0 0-2z"/>
                            </svg>
                            <p class="text-muted">
                                {{ $isArabic ? 'استخدم بصمة الإصبع أو التعرف على الوجه للمتابعة' : 'Use fingerprint or face recognition to continue' }}
                            </p>
                        </div>

                        <form method="POST" action="{{ route('biometric-verification.request') }}" id="biometricForm">
                            @csrf

                            <div class="alert alert-info text-center" role="alert">
                                <i class="fas fa-info-circle"></i>
                                {{ $isArabic ? 'يرجى استخدام جهازك للتحقق من هويتك' : 'Please use your device to verify your identity' }}
                            </div>

                            <button type="button" id="biometricBtn" class="btn btn-primary btn-lg w-100 mb-3">
                                <i class="fas fa-fingerprint"></i>
                                {{ $isArabic ? 'بدء التحقق البيومتري' : 'Start Biometric Verification' }}
                            </button>

                            <div class="text-center">
                                <a href="{{ route('welcome') }}" class="text-muted">
                                    {{ $isArabic ? 'إلغاء' : 'Cancel' }}
                                </a>
                            </div>
                        </form>

                        <!-- Status Messages -->
                        <div id="statusMessage" class="mt-3" style="display: none;">
                            <div class="alert alert-warning text-center" role="alert">
                                <i class="fas fa-spinner fa-spin"></i>
                                <span id="statusText"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const biometricBtn = document.getElementById('biometricBtn');
    const statusMessage = document.getElementById('statusMessage');
    const statusText = document.getElementById('statusText');
    const biometricForm = document.getElementById('biometricForm');
    const isArabic = '{{ $isArabic }}' === '1';

    biometricBtn.addEventListener('click', async function() {
        // Check if Web Authentication API is available
        if (!window.PublicKeyCredential) {
            alert(isArabic ? 'المتصفح لا يدعم المصادقة البيومترية' : 'Browser does not support biometric authentication');
            return;
        }

        // Show status
        statusMessage.style.display = 'block';
        statusText.textContent = isArabic ? 'جاري التحقق...' : 'Verifying...';
        biometricBtn.disabled = true;

        try {
            // Simulate biometric verification
            // In production, implement actual WebAuthn API
            await new Promise(resolve => setTimeout(resolve, 2000));

            // Success - submit form
            statusText.textContent = isArabic ? 'تم التحقق بنجاح!' : 'Verification successful!';
            statusMessage.querySelector('.alert').classList.remove('alert-warning');
            statusMessage.querySelector('.alert').classList.add('alert-success');
            
            setTimeout(() => {
                biometricForm.submit();
            }, 1000);

        } catch (error) {
            statusText.textContent = isArabic ? 'فشل التحقق. يرجى المحاولة مرة أخرى.' : 'Verification failed. Please try again.';
            statusMessage.querySelector('.alert').classList.remove('alert-warning');
            statusMessage.querySelector('.alert').classList.add('alert-danger');
            biometricBtn.disabled = false;
        }
    });
});
</script>
@endpush
@endsection
