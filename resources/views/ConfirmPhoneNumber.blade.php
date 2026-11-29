@extends('layouts.app')

@php
    $locale = $locale ?? app()->getLocale();
    $isArabic = $locale === 'ar';
@endphp

@section('title', $isArabic ? 'تأكيد رقم الهاتف - BCare Insurance' : 'Confirm Phone Number - BCare Insurance')

@section('content')
    {{-- Sweet Alert Section --}}
    <x-sweet-alerts />

    <!-- BREADCRUMB AREA START -->
    <div class="{{ $isArabic ? 'rtl' : 'ltr' }}" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 paymentCard">
                    <div class="cardInfo" >
                        <h2>{{ $isArabic ? 'تأكيد رقم هاتف مقدم الطلب' : 'Confirm Applicant Phone Number' }}</h2>
                        <p>
                            {{ $isArabic ? 'تم تسجيل بيانات الوثيقة بنجاح !' : 'Policy data has been registered successfully!' }}
                            <br>
                            {{ $isArabic ? 'لمتابعة الطلب يرجى إدخال رقم مقدم الطلب بشكل صحيح' : 'To continue the request, please enter the applicant\'s number correctly' }}
                        </p>
                        <form action="{{ route('confirmPhoneNumberRequest') }}" method="POST" class="form">
                            @csrf
                            <div class="row">
                                <div class="col-12 mb-3">
                                    {{-- mobile_number --}}
                                    <div class="inputGroup">
                                        <label for="phone">{{ $isArabic ? 'رقم الجوال' : 'Mobile Number' }} *
                                            <strong class="text-danger">
                                                @error('mobile_number')
                                                ( {{ $message }} )
                                                @enderror
                                            </strong>
                                        </label>
                                        <input type="tel" name="mobile_number" class="form-control text-right" required placeholder="05********" maxlength="10" value="{{ old('mobile_number') }}" autocomplete="tel">
                                    </div>

                                    {{-- mobile_network_operator --}}
                                    <div class="inputGroup">
                                        <label for="phone">{{ $isArabic ? 'مشغل شبكة الجوال' : 'Mobile Network Operator' }} *
                                            <strong class="text-danger">
                                                @error('mobile_network_operator')
                                                ( {{ $message }} )
                                                @enderror
                                            </strong>
                                        </label>
                                        <select name="mobile_network_operator" id="carPurpose" required class="form-select" autocomplete="off">
                                            <option selected="">{{ $isArabic ? '- اختر مشغل شبكة الجوال -' : '- Select Mobile Network Operator -' }}</option>
                                            <option value="1" @if (old('mobile_network_operator')==1) selected @endif @if(old('mobile_network_operator')==null) selected @endif>Zain</option>
                                            <option value="2" @if (old('mobile_network_operator')==2) selected @endif>Mobily</option>
                                            <option value="3" @if (old('mobile_network_operator')==3) selected @endif>Stc</option>
                                            <option value="4" @if (old('mobile_network_operator')==4) selected @endif>Salam</option>
                                            <option value="5" @if (old('mobile_network_operator')==5) selected @endif>Virgin</option>
                                        </select>
                                    </div>
                                </div>

                                {{-- Button --}}
                                <div class="col-12">
                                    <input type="submit" class="submit" value="{{ $isArabic ? 'تسجيل' : 'Register' }}">
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
