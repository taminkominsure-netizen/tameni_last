@extends('layouts.app')

@section('title', app()->getLocale() === 'ar' ? 'رؤيتنا ورسالتنا - بي كير للتأمين' : 'Our Vision & Mission - BCare Insurance')

@section('content')
@php
    $isArabic = app()->getLocale() === 'ar';
@endphp

<div class="page-container {{ $isArabic ? 'rtl' : 'ltr' }}" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
    {{-- Hero Section --}}
    <section class="page-hero">
        <div class="container">
            <h1 class="hero-title">{{ $isArabic ? 'رؤيتنا ورسالتنا' : 'Our Vision & Mission' }}</h1>
            <p class="hero-subtitle">
                {{ $isArabic ? 'نحو مستقبل آمن ومزدهر' : 'Towards a Secure and Prosperous Future' }}
            </p>
        </div>
    </section>

    {{-- Vision & Mission Content --}}
    <section class="content-section">
        <div class="container">
            <div class="vm-grid">
                {{-- Vision Card --}}
                <div class="vm-card vision-card">
                    <div class="vm-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                    </div>
                    <h2 class="vm-title">{{ $isArabic ? 'رؤيتنا' : 'Our Vision' }}</h2>
                    <div class="vm-content">
                        <p class="vm-text">
                            @if($isArabic)
                                أن نكون الخيار الأول للتأمين الرقمي في المملكة العربية السعودية، من خلال تقديم حلول مبتكرة وموثوقة 
                                تحمي مستقبل عملائنا وتمنحهم راحة البال. نسعى لأن نكون الشركة الرائدة التي تجمع بين التكنولوجيا المتطورة 
                                والخدمة المتميزة لتحقيق أعلى مستويات رضا العملاء.
                            @else
                                To be the first choice for digital insurance in Saudi Arabia by providing innovative and reliable solutions 
                                that protect our customers' future and give them peace of mind. We aspire to be the leading company that combines 
                                advanced technology with excellent service to achieve the highest levels of customer satisfaction.
                            @endif
                        </p>
                    </div>
                </div>

                {{-- Mission Card --}}
                <div class="vm-card mission-card">
                    <div class="vm-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                        </svg>
                    </div>
                    <h2 class="vm-title">{{ $isArabic ? 'رسالتنا' : 'Our Mission' }}</h2>
                    <div class="vm-content">
                        <p class="vm-text">
                            @if($isArabic)
                                نلتزم بتوفير حماية تأمينية شاملة وعادلة لجميع عملائنا من خلال منصة رقمية سهلة الاستخدام. 
                                نسعى لتبسيط عملية التأمين وجعلها متاحة للجميع، مع الحفاظ على أعلى معايير الجودة والشفافية. 
                                رسالتنا هي بناء علاقات طويلة الأمد مبنية على الثقة والمصداقية مع عملائنا وشركائنا.
                            @else
                                We are committed to providing comprehensive and fair insurance protection to all our customers through an 
                                easy-to-use digital platform. We strive to simplify the insurance process and make it accessible to everyone, 
                                while maintaining the highest standards of quality and transparency. Our mission is to build long-term relationships 
                                based on trust and credibility with our customers and partners.
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            {{-- Strategic Goals --}}
            <div class="goals-section">
                <h2 class="section-title">{{ $isArabic ? 'أهدافنا الاستراتيجية' : 'Our Strategic Goals' }}</h2>
                <div class="goals-grid">
                    <div class="goal-card">
                        <div class="goal-number">01</div>
                        <h3 class="goal-title">{{ $isArabic ? 'التحول الرقمي' : 'Digital Transformation' }}</h3>
                        <p class="goal-text">
                            {{ $isArabic ? 'تطوير منصة رقمية متكاملة تسهل إصدار وإدارة الوثائق التأمينية' : 'Develop an integrated digital platform to facilitate issuance and management of insurance policies' }}
                        </p>
                    </div>

                    <div class="goal-card">
                        <div class="goal-number">02</div>
                        <h3 class="goal-title">{{ $isArabic ? 'رضا العملاء' : 'Customer Satisfaction' }}</h3>
                        <p class="goal-text">
                            {{ $isArabic ? 'تحقيق أعلى مستويات رضا العملاء من خلال خدمة استثنائية ودعم مستمر' : 'Achieve the highest levels of customer satisfaction through exceptional service and continuous support' }}
                        </p>
                    </div>

                    <div class="goal-card">
                        <div class="goal-number">03</div>
                        <h3 class="goal-title">{{ $isArabic ? 'الابتكار المستمر' : 'Continuous Innovation' }}</h3>
                        <p class="goal-text">
                            {{ $isArabic ? 'الاستثمار في البحث والتطوير لتقديم منتجات تأمينية مبتكرة' : 'Invest in research and development to offer innovative insurance products' }}
                        </p>
                    </div>

                    <div class="goal-card">
                        <div class="goal-number">04</div>
                        <h3 class="goal-title">{{ $isArabic ? 'الشراكات الاستراتيجية' : 'Strategic Partnerships' }}</h3>
                        <p class="goal-text">
                            {{ $isArabic ? 'بناء شراكات قوية مع أفضل مزودي الخدمات التأمينية' : 'Build strong partnerships with the best insurance service providers' }}
                        </p>
                    </div>

                    <div class="goal-card">
                        <div class="goal-number">05</div>
                        <h3 class="goal-title">{{ $isArabic ? 'المسؤولية المجتمعية' : 'Social Responsibility' }}</h3>
                        <p class="goal-text">
                            {{ $isArabic ? 'المساهمة في تطوير المجتمع من خلال برامج توعية تأمينية' : 'Contribute to community development through insurance awareness programs' }}
                        </p>
                    </div>

                    <div class="goal-card">
                        <div class="goal-number">06</div>
                        <h3 class="goal-title">{{ $isArabic ? 'التوسع والنمو' : 'Expansion & Growth' }}</h3>
                        <p class="goal-text">
                            {{ $isArabic ? 'التوسع في تقديم خدماتنا لتشمل جميع مناطق المملكة' : 'Expand our services to cover all regions of the Kingdom' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
    .page-container {
        min-height: 100vh;
        background: #f8f9fa;
    }

    .page-hero {
        background: linear-gradient(135deg, #146394 0%, #0F2040 100%);
        padding: 120px 20px 80px;
        position: relative;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .hero-title {
        font-size: 48px;
        font-weight: 700;
        color: #ffffff;
        margin: 0 0 16px;
        text-align: center;
    }

    .hero-subtitle {
        font-size: 20px;
        color: rgba(255, 255, 255, 0.9);
        text-align: center;
        margin: 0;
    }

    .content-section {
        padding: 60px 20px;
    }

    .vm-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
        gap: 40px;
        margin-bottom: 80px;
    }

    .vm-card {
        background: #ffffff;
        border-radius: 20px;
        padding: 50px 40px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        position: relative;
        overflow: hidden;
        transition: transform 0.3s ease;
    }

    .vm-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
    }

    .vm-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(90deg, #146394 0%, #FAA62E 100%);
    }

    .vm-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #146394 0%, #0F2040 100%);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 24px;
    }

    .vm-icon svg {
        width: 40px;
        height: 40px;
        stroke: #ffffff;
    }

    .vm-title {
        font-size: 32px;
        font-weight: 700;
        color: #146394;
        margin: 0 0 20px;
    }

    .vm-text {
        font-size: 17px;
        line-height: 1.9;
        color: #4B5563;
        margin: 0;
    }

    .goals-section {
        margin-top: 60px;
    }

    .section-title {
        font-size: 36px;
        font-weight: 700;
        color: #146394;
        text-align: center;
        margin: 0 0 50px;
    }

    .goals-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 30px;
    }

    .goal-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 35px 30px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }

    .goal-card:hover {
        border-color: #146394;
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(20, 99, 148, 0.15);
    }

    .goal-number {
        font-size: 48px;
        font-weight: 700;
        background: linear-gradient(135deg, #146394 0%, #FAA62E 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 16px;
    }

    .goal-title {
        font-size: 20px;
        font-weight: 600;
        color: #146394;
        margin: 0 0 12px;
    }

    .goal-text {
        font-size: 15px;
        line-height: 1.7;
        color: #6B7280;
        margin: 0;
    }

    @media (max-width: 768px) {
        .hero-title {
            font-size: 32px;
        }

        .vm-grid {
            grid-template-columns: 1fr;
        }

        .vm-card {
            padding: 35px 25px;
        }

        .vm-title {
            font-size: 26px;
        }

        .section-title {
            font-size: 28px;
        }
    }
</style>
@endsection
