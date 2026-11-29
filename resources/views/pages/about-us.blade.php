@extends('layouts.app')

@section('title', app()->getLocale() === 'ar' ? 'من نحن - بي كير للتأمين' : 'About Us - BCare Insurance')

@section('content')
@php
    $isArabic = app()->getLocale() === 'ar';
@endphp

<div class="page-container {{ $isArabic ? 'rtl' : 'ltr' }}" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
    {{-- Hero Section --}}
    <section class="page-hero">
        <div class="hero-overlay"></div>
        <div class="container">
            <h1 class="hero-title">{{ $isArabic ? 'من نحن' : 'About Us' }}</h1>
            <p class="hero-subtitle">
                {{ $isArabic ? 'شريكك الموثوق في حماية ما يهمك' : 'Your Trusted Partner in Protecting What Matters' }}
            </p>
        </div>
    </section>

    {{-- Main Content --}}
    <section class="content-section">
        <div class="container">
            <div class="content-grid">
                {{-- Story Section --}}
                <div class="content-card">
                    <div class="card-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        </svg>
                    </div>
                    <h2 class="card-title">{{ $isArabic ? 'قصتنا' : 'Our Story' }}</h2>
                    <p class="card-text">
                        @if($isArabic)
                            تأسست بي كير للتأمين بهدف تقديم حلول تأمينية مبتكرة تلبي احتياجات الأفراد والعائلات في المملكة العربية السعودية. 
                            نؤمن بأن التأمين يجب أن يكون بسيطاً، شفافاً، ومتاحاً للجميع. منذ انطلاقتنا، سعينا لتحويل تجربة التأمين التقليدية إلى تجربة رقمية سلسة تضع العميل في المقام الأول.
                        @else
                            BCare Insurance was founded with the mission to provide innovative insurance solutions that meet the needs of individuals and families in Saudi Arabia. 
                            We believe that insurance should be simple, transparent, and accessible to everyone. Since our inception, we have worked to transform the traditional insurance experience into a seamless digital journey that puts customers first.
                        @endif
                    </p>
                </div>

                {{-- Values Section --}}
                <div class="content-card">
                    <div class="card-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path>
                        </svg>
                    </div>
                    <h2 class="card-title">{{ $isArabic ? 'قيمنا الجوهرية' : 'Our Core Values' }}</h2>
                    <ul class="values-list">
                        <li>
                            <strong>{{ $isArabic ? 'النزاهة:' : 'Integrity:' }}</strong>
                            {{ $isArabic ? 'نلتزم بأعلى معايير الأخلاق والشفافية في جميع تعاملاتنا' : 'We uphold the highest standards of ethics and transparency in all our dealings' }}
                        </li>
                        <li>
                            <strong>{{ $isArabic ? 'الابتكار:' : 'Innovation:' }}</strong>
                            {{ $isArabic ? 'نستخدم أحدث التقنيات لتقديم خدمات تأمينية متطورة ومريحة' : 'We leverage cutting-edge technology to deliver advanced and convenient insurance services' }}
                        </li>
                        <li>
                            <strong>{{ $isArabic ? 'التميز:' : 'Excellence:' }}</strong>
                            {{ $isArabic ? 'نسعى دائماً لتقديم أفضل تجربة للعملاء وتجاوز توقعاتهم' : 'We constantly strive to provide the best customer experience and exceed expectations' }}
                        </li>
                        <li>
                            <strong>{{ $isArabic ? 'المسؤولية:' : 'Responsibility:' }}</strong>
                            {{ $isArabic ? 'نتحمل مسؤوليتنا تجاه عملائنا ومجتمعنا بجدية وإخلاص' : 'We take our responsibility to our customers and community seriously and sincerely' }}
                        </li>
                    </ul>
                </div>

                {{-- Why Choose Us --}}
                <div class="content-card full-width">
                    <h2 class="card-title">{{ $isArabic ? 'لماذا تختار بي كير؟' : 'Why Choose BCare?' }}</h2>
                    <div class="features-grid">
                        <div class="feature-item">
                            <div class="feature-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                                </svg>
                            </div>
                            <h3>{{ $isArabic ? 'حماية شاملة' : 'Comprehensive Protection' }}</h3>
                            <p>{{ $isArabic ? 'نوفر تغطية تأمينية شاملة لحمايتك وحماية عائلتك' : 'We provide comprehensive insurance coverage to protect you and your family' }}</p>
                        </div>

                        <div class="feature-item">
                            <div class="feature-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
                                    <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                                </svg>
                            </div>
                            <h3>{{ $isArabic ? 'منصة رقمية متطورة' : 'Advanced Digital Platform' }}</h3>
                            <p>{{ $isArabic ? 'إصدار وثائق التأمين في دقائق عبر منصتنا الإلكترونية' : 'Issue insurance policies in minutes through our digital platform' }}</p>
                        </div>

                        <div class="feature-item">
                            <div class="feature-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="9" cy="7" r="4"></circle>
                                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                </svg>
                            </div>
                            <h3>{{ $isArabic ? 'دعم على مدار الساعة' : '24/7 Support' }}</h3>
                            <p>{{ $isArabic ? 'فريقنا متاح لمساعدتك في أي وقت' : 'Our team is available to assist you anytime' }}</p>
                        </div>

                        <div class="feature-item">
                            <div class="feature-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                            </div>
                            <h3>{{ $isArabic ? 'أسعار تنافسية' : 'Competitive Prices' }}</h3>
                            <p>{{ $isArabic ? 'نقدم أفضل الأسعار دون التنازل عن الجودة' : 'We offer the best prices without compromising quality' }}</p>
                        </div>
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
        overflow: hidden;
    }

    .hero-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="rgba(255,255,255,0.05)" d="M0,96L48,112C96,128,192,160,288,165.3C384,171,480,149,576,128C672,107,768,85,864,90.7C960,96,1056,128,1152,133.3C1248,139,1344,117,1392,106.7L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') no-repeat bottom;
        background-size: cover;
        opacity: 0.3;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
        position: relative;
        z-index: 1;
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

    .content-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
    }

    .content-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 40px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .content-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
    }

    .content-card.full-width {
        grid-column: 1 / -1;
    }

    .card-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #146394 0%, #0F2040 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
    }

    .card-icon svg {
        width: 30px;
        height: 30px;
        stroke: #ffffff;
    }

    .card-title {
        font-size: 24px;
        font-weight: 700;
        color: #146394;
        margin: 0 0 16px;
    }

    .card-text {
        font-size: 16px;
        line-height: 1.8;
        color: #4B5563;
        margin: 0;
    }

    .values-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .values-list li {
        padding: 16px 0;
        border-bottom: 1px solid #E5E7EB;
        font-size: 15px;
        line-height: 1.7;
        color: #4B5563;
    }

    .values-list li:last-child {
        border-bottom: none;
    }

    .values-list strong {
        color: #146394;
        font-weight: 600;
    }

    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 30px;
        margin-top: 30px;
    }

    .feature-item {
        text-align: center;
        padding: 20px;
    }

    .feature-icon {
        width: 70px;
        height: 70px;
        background: rgba(20, 99, 148, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
    }

    .feature-icon svg {
        width: 35px;
        height: 35px;
        stroke: #146394;
    }

    .feature-item h3 {
        font-size: 18px;
        font-weight: 600;
        color: #146394;
        margin: 0 0 12px;
    }

    .feature-item p {
        font-size: 14px;
        line-height: 1.6;
        color: #6B7280;
        margin: 0;
    }

    @media (max-width: 768px) {
        .hero-title {
            font-size: 32px;
        }

        .hero-subtitle {
            font-size: 16px;
        }

        .content-card {
            padding: 30px 20px;
        }

        .card-title {
            font-size: 20px;
        }
    }
</style>
@endsection
