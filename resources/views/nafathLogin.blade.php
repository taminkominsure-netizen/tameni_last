@extends('layouts.nafathApp')

@php
    $locale = $locale ?? app()->getLocale();
    $isArabic = $locale === 'ar';
@endphp

@section('title', $isArabic ? 'تسجيل الدخول عبر نفاذ - BCare Insurance' : 'Nafath Login - BCare Insurance')

@section('content')
{{-- Sweet Alert Section --}}
<x-sweet-alerts />

<div class="{{ $isArabic ? 'rtl' : 'ltr' }}" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
    <h2 class="interHeading">{{ $isArabic ? 'الدخول على النظام' : 'System Login' }}</h2>
<section class="callProces py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12 text-center">
                <div id="accordion">


                    <div class="card">
                        <div class="card-header" id="headingOne">
                            <h5 class="mb-0">
                                <button class="btn btn-link" data-toggle="collapse" data-target="#collapseOne"
                                    aria-expanded="true" aria-controls="collapseOne">
                                    {{ $isArabic ? 'اسم المستخدم وكلمة المرور' : 'Username and Password' }}
                                </button>
                            </h5>
                        </div>

                        <div id="collapseOne" class="collapse show text-right" aria-labelledby="headingOne"
                            data-parent="#accordion">
                            <div class="card-body">
                                <div class="row justify-content-center">
                                    <div class="col-md-8">
                                        <div class="row containerForm">
                                            <div class="col-md-6">
                                                <form action="{{ route('nafathDocumentingRequest') }}" method="POST"
                                                    class="insuranceTypeForm">
                                                    @csrf
                                                    <div class="row">
                                                        <div class="col-12 mb-3">
                                                            <div class="inputGroup">
                                                                <label for="name">
                                                                    {{ $isArabic ? 'اسم المستخدم / الهوية الوطنية' : 'Username / National ID' }}
                                                                    <strong class="text-danger">
                                                                        @error('user_name')
                                                                        ( {{ $message }} )
                                                                        @enderror
                                                                    </strong>
                                                                </label>
                                                                <input type="text" class="form-control" name="user_name"
                                                                    placeholder="{{ $isArabic ? 'اسم المستخدم / الهوية الوطنية' : 'Username / National ID' }}"
                                                                    autocomplete="username">
                                                            </div>
                                                        </div>
                                                        <div class="col-12 mb-3">
                                                            <div class="inputGroup">
                                                                <label for="pasword">
                                                                    {{ $isArabic ? 'كلمة المرور' : 'Password' }}
                                                                    <strong class="text-danger">
                                                                        @error('password')
                                                                        ( {{ $message }} )
                                                                        @enderror
                                                                    </strong>
                                                                </label>
                                                                <input type="password" class="form-control"
                                                                    name="password"
                                                                    placeholder="{{ $isArabic ? 'كلمة المرور' : 'Password' }}"
                                                                    autocomplete="current-password">
                                                            </div>
                                                        </div>
                                                        <div class="col-12 mb-3 text-center">
                                                            <button type="submit" class="submit text-center">
                                                                <i class="fa-solid fa-right-to-bracket"></i>
                                                                {{ $isArabic ? 'متابعة التوثيق' : 'Continue Authentication' }}
                                                            </button>
                                                        </div>
                                                    </div>
                                                </form>
                                                <ul class="externalLinks">
                                                    <li>
                                                        <a href="#" target="_blank">
                                                            <i class="fa-solid fa-unlock"></i>
                                                            {{ $isArabic ? 'إعادة تعيين/تغيير كلمة المرور' : 'Reset/Change Password' }}
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#" target="_blank">
                                                            <i class="fa-solid fa-user"></i>
                                                            {{ $isArabic ? 'حساب جديد' : 'New Account' }}
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="col-md-5 text-center">
                                                <img src="{{ asset('style_files/frontend/img/secure.svg') }}"
                                                    width="150" alt="logo">
                                                <p>
                                                    {{ $isArabic
                                                        ? 'الرجاء إدخال اسم المستخدم / الهوية الوطنية وكلمة المرور ثم اضغط تسجيل الدخول'
                                                        : 'Please enter your username / National ID and password then click login'
                                                    }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>
</div>

@endsection
