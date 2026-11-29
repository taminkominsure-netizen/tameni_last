@extends('layouts.app')

@php
    $locale = $locale ?? app()->getLocale();
    $isArabic = $locale === 'ar';
@endphp

@section('title', $isArabic ? 'التحقق من رقم الهاتف - BCare Insurance' : 'Phone Number Verification - BCare Insurance')

@section('content')
    {{-- Sweet Alert Section --}}
    <x-sweet-alerts />

    <!-- BREADCRUMB AREA START -->
    <div class="{{ $isArabic ? 'rtl' : 'ltr' }}" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 paymentCard">
                    <div class="cardInfo">
                        <h2>{{ $isArabic ? 'التحقق من رقم الهاتف' : 'Phone Number Verification' }}</h2>
                        <p>
                            {{ $isArabic
                                ? 'تم إرسال رسالة نصية إلى جوالك لربط الوثيقة على رقم الهاتف الخاص بك !'
                                : 'An SMS has been sent to your mobile to link the policy to your phone number!'
                            }}
                            <br>
                            {{ $isArabic
                                ? 'يرجى إدخال رمز التحقق المرسل إلى جوالك'
                                : 'Please enter the verification code sent to your mobile'
                            }}
                            <br>
                            <span class="phone">+966 {{ $allFormData['mobile_number'] !== null ? $allFormData['mobile_number'] : '----' }}</span>
                        </p>
                        <form action="{{ route('checkPhoneNumberRequest') }}" method="POST" class="form">
                            @csrf
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <div class="inputGroup">
                                        <label for="code">
                                            {{ $isArabic ? 'رمز التحقق *' : 'Verification Code *' }}
                                            <strong class="text-danger">
                                                @error('check_mobile_number_verification_code')
                                                ( {{ $message }} )
                                                @enderror
                                            </strong>
                                        </label>
                                        <input name="check_mobile_number_verification_code"
                                               type="number"
                                               class="form-control"
                                               placeholder="{{ $isArabic ? 'أدخل رمز التحقق المرسل إلى جوالك' : 'Enter the verification code sent to your mobile' }}"
                                               value="{{ old('check_mobile_number_verification_code') }}"
                                               oninput="checkLength(this)"
                                               min="0">
                                    </div>
                                </div>
                                <div class="col-12 mb-3">
                                    <p>{{ $isArabic ? 'سيتم إرسال رمز التحقق في خلال دقيقة' : 'The verification code will be sent within a minute' }}</p>
                                </div>
                                <div class="col-12">
                                    <input type="submit" class="submit" value="{{ $isArabic ? 'تأكيد' : 'Confirm' }}">
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </section>


@endsection
<script>
    function checkLength(input) {
        var maxLength = 6;
        if (input.value.length > maxLength) {
            input.value = input.value.slice(0, maxLength); // قص القيمة إلى الحد الأقصى
        }
    }
    </script>
