@extends('frontend.layout.master')

@section('style')
    <style>
        .error-banner {
            position: relative;
            padding: 60px 0 80px;
            min-height: 60vh;
            display: flex;
            align-items: center;
        }

        .error-banner .banner_bg {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, #f0f4ff 0%, #e8eeff 100%);
            z-index: -1;
        }

        .error-icon {
            width: 120px;
            height: 120px;
            margin: 0 auto 24px;
        }

        .error-code {
            font-size: 100px;
            font-weight: 800;
            color: #149ade;
            line-height: 1;
            margin-bottom: 16px;
        }

        .error-title {
            font-size: 22px;
            font-weight: 600;
            color: #333;
            margin-bottom: 12px;
        }

        .error-message {
            font-size: 16px;
            color: #666;
            margin-bottom: 8px;
            line-height: 1.7;
        }

        .error-url {
            background: #f5f7fa;
            padding: 10px 18px;
            border-radius: 8px;
            font-family: monospace;
            color: #e74c3c;
            word-break: break-all;
            font-size: 13px;
            direction: ltr;
            text-align: left;
            display: inline-block;
            max-width: 100%;
            margin: 16px 0 24px;
        }

        .error-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 36px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.25s;
            border: none;
            cursor: pointer;
        }

        .error-btn-primary {
            background: #149ade;
            color: #fff;
            box-shadow: 0 4px 14px rgba(20, 154, 222, 0.3);
        }

        .error-btn-primary:hover {
            background: #1184c0;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(20, 154, 222, 0.4);
            color: #fff;
            text-decoration: none;
        }

        .error-btn-outline {
            background: transparent;
            color: #149ade;
            border: 2px solid #149ade;
        }

        .error-btn-outline:hover {
            background: #149ade;
            color: #fff;
            transform: translateY(-2px);
            text-decoration: none;
        }

        .error-links {
            margin-top: 32px;
            padding-top: 24px;
            border-top: 1px solid #e0e5ee;
        }

        .error-links h3 {
            font-size: 16px;
            color: #444;
            margin-bottom: 12px;
        }

        .error-links ul {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            gap: 24px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .error-links a {
            color: #149ade;
            text-decoration: none;
            font-size: 15px;
            transition: color 0.2s;
        }

        .error-links a:hover {
            color: #0d6eae;
            text-decoration: underline;
        }

        @media (max-width: 575.98px) {
            .error-code {
                font-size: 72px;
            }

            .error-title {
                font-size: 18px;
            }

            .error-icon {
                width: 90px;
                height: 90px;
            }

            .error-btn {
                width: 100%;
                justify-content: center;
                padding: 12px 20px;
            }
        }
    </style>
@endsection

@section('content')
    <section class="error-banner">
        <div class="banner_bg"></div>
        <div class="container text-center">
            {{-- 404 illustration --}}
            <div class="error-icon">
                <svg viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="60" cy="60" r="56" fill="#e8f4fd" stroke="#149ade" stroke-width="2" />
                    <path d="M44 72c0-8.837 7.163-16 16-16s16 7.163 16 16" stroke="#149ade" stroke-width="3"
                        stroke-linecap="round" fill="none" />
                    <circle cx="45" cy="50" r="4" fill="#149ade" />
                    <circle cx="75" cy="50" r="4" fill="#149ade" />
                    <path d="M30 85 Q60 95 90 85" stroke="#149ade" stroke-width="1.5" stroke-linecap="round" fill="none"
                        opacity="0.3" />
                </svg>
            </div>

            <div class="error-code">404</div>
            <h1 class="error-title">لم يتم العثور على الصفحة التي تبحث عنها</h1>
            <p class="error-message">الصفحة غير موجودة أو تم نقلها إلى موقع آخر</p>

            @if (request()->url())
                <div class="error-url">{{ request()->url() }}</div>
            @endif

            <div class="d-flex gap-3 justify-content-center flex-wrap">
                <a href="{{ url('/') }}" class="error-btn error-btn-primary">العودة إلى الرئيسية</a>
                <button onclick="window.history.back()" class="error-btn error-btn-outline">الرجوع للخلف</button>
            </div>

            <div class="error-links">
                <h3>روابط مفيدة</h3>
                <ul>
                    <li><a href="{{ url('/') }}">الصفحة الرئيسية</a></li>
                </ul>
            </div>
        </div>
    </section>
@endsection
