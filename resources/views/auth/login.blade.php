<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>تسجيل الدخول — {{ config('app.name') }}</title>
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    @vite(['resources/css/admin.css'])
    <style>
        body {
            background: #f4f6fa;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }
    </style>
</head>

<body>
    <div class="container container-tight py-4" style="max-width: 400px;">
        {{-- Logo --}}
        <div class="text-center mb-4">
            <a href="{{ route('landing') }}">
                <img src="{{ asset('images/logo-big.png') }}" alt="Logo" height="48">
            </a>
        </div>

        <div class="card card-md">
            <div class="card-body">
                <h2 class="card-title text-center mb-4">تسجيل الدخول</h2>

                <form action="{{ route('login') }}" method="POST" autocomplete="on">
                    @csrf

                    {{-- Email --}}
                    <div class="mb-3">
                        <label class="form-label" for="email">البريد الإلكتروني</label>
                        <input id="email" type="email" name="email"
                            class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}"
                            placeholder="email@example.com" autofocus required autocomplete="username">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="mb-3">
                        <label class="form-label" for="password">كلمة المرور</label>
                        <input id="password" type="password" name="password"
                            class="form-control @error('password') is-invalid @enderror" placeholder="كلمة المرور"
                            required autocomplete="current-password">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Remember me --}}
                    <div class="mb-3">
                        <label class="form-check">
                            <input id="remember_me" type="checkbox" name="remember" class="form-check-input">
                            <span class="form-check-label">{{ __('تذكرني') }}</span>
                        </label>
                    </div>

                    <div class="form-footer">
                        <button type="submit" class="btn btn-primary w-100">دخول</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>
