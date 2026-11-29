@extends('layouts.app')

@php
    $locale = $locale ?? app()->getLocale();
    $isArabic = $locale === 'ar';
@endphp

@section('title', $isArabic ? 'التحقق من رمز OTP - BCare Insurance' : 'OTP Verification - BCare Insurance')

@section('content')
<div class="{{ $isArabic ? 'rtl' : 'ltr' }}" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white text-center">
                        <h4>{{ $isArabic ? 'التحقق من رمز OTP' : 'OTP Verification' }}</h4>
                    </div>
                    <div class="card-body">
                        <p class="text-center mb-4">
                            {{ $isArabic ? 'تم إرسال رمز التحقق إلى رقم جوالك' : 'Verification code has been sent to your mobile number' }}
                        </p>

                        <form method="POST" action="{{ route('otp-verification.request') }}">
                            @csrf

                            <div class="form-group mb-4">
                                <label for="otp">{{ $isArabic ? 'رمز التحقق (OTP)' : 'Verification Code (OTP)' }}</label>
                                <input type="text"
                                       class="form-control form-control-lg text-center"
                                       id="otp"
                                       name="otp"
                                       maxlength="6"
                                       required
                                       autofocus
                                       placeholder="000000">
                            </div>

                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                {{ $isArabic ? 'تحقق' : 'Verify' }}
                            </button>

                            <div class="text-center mt-3">
                                <a href="#" class="text-muted">
                                    {{ $isArabic ? 'إعادة إرسال الرمز' : 'Resend Code' }}
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
