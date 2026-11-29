@extends('layouts.app')

@section('title', app()->getLocale() === 'ar' ? 'فريق العمل - بي كير للتأمين' : 'Our Team - BCare Insurance')

@section('content')
@php
    $isArabic = app()->getLocale() === 'ar';
@endphp

<div class="page-container {{ $isArabic ? 'rtl' : 'ltr' }}" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
    {{-- Hero Section --}}
    <section class="page-hero">
        <div class="container">
            <h1 class="hero-title">{{ $isArabic ? 'فريق العمل' : 'Our Team' }}</h1>
            <p class="hero-subtitle">
                {{ $isArabic ? 'مجموعة من الخبراء الملتزمين بخدمتك' : 'A Group of Experts Committed to Serving You' }}
            </p>
        </div>
    </section>

    {{-- Team Content --}}
    <section class="content-section">
        <div class="container">
            {{-- Intro Text --}}
            <div class="intro-text">
                <p>
                    @if($isArabic)
                        يتكون فريقنا من مجموعة متنوعة من المحترفين ذوي الخبرة في مجالات التأمين، التكنولوجيا، وخدمة العملاء. 
                        نحن نؤمن بأن نجاحنا يعتمد على التزام فريقنا بتقديم أفضل خدمة ممكنة لعملائنا.
                    @else
                        Our team consists of a diverse group of professionals experienced in insurance, technology, and customer service. 
                        We believe that our success depends on our team's commitment to providing the best possible service to our customers.
                    @endif
                </p>
            </div>

            {{-- Departments --}}
            <div class="departments-grid">
                <div class="department-card">
                    <div class="dept-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </div>
                    <h3 class="dept-title">{{ $isArabic ? 'قسم خدمة العملاء' : 'Customer Service Department' }}</h3>
                    <p class="dept-text">
                        {{ $isArabic ? 'فريقنا المتخصص متاح على مدار الساعة للإجابة على استفساراتك ومساعدتك في جميع احتياجاتك التأمينية.' : 'Our specialized team is available 24/7 to answer your questions and assist you with all your insurance needs.' }}
                    </p>
                </div>

                <div class="department-card">
                    <div class="dept-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
                            <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                        </svg>
                    </div>
                    <h3 class="dept-title">{{ $isArabic ? 'قسم التكنولوجيا والابتكار' : 'Technology & Innovation Department' }}</h3>
                    <p class="dept-text">
                        {{ $isArabic ? 'مهندسونا ومطورونا يعملون باستمرار على تحسين منصتنا الرقمية وتقديم حلول تقنية مبتكرة.' : 'Our engineers and developers constantly work on improving our digital platform and providing innovative technical solutions.' }}
                    </p>
                </div>

                <div class="department-card">
                    <div class="dept-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                        </svg>
                    </div>
                    <h3 class="dept-title">{{ $isArabic ? 'قسم الاكتتاب والمطالبات' : 'Underwriting & Claims Department' }}</h3>
                    <p class="dept-text">
                        {{ $isArabic ? 'خبراء متخصصون في تقييم المخاطر ومعالجة المطالبات بكفاءة وسرعة لضمان راحتك.' : 'Specialized experts in risk assessment and processing claims efficiently and quickly to ensure your peace of mind.' }}
                    </p>
                </div>

                <div class="department-card">
                    <div class="dept-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="12" y1="1" x2="12" y2="23"></line>
                            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                        </svg>
                    </div>
                    <h3 class="dept-title">{{ $isArabic ? 'القسم المالي' : 'Finance Department' }}</h3>
                    <p class="dept-text">
                        {{ $isArabic ? 'فريق محترف يدير العمليات المالية بشفافية كاملة ويضمن أفضل الأسعار لعملائنا.' : 'A professional team managing financial operations with complete transparency and ensuring the best prices for our customers.' }}
                    </p>
                </div>

                <div class="department-card">
                    <div class="dept-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                        </svg>
                    </div>
                    <h3 class="dept-title">{{ $isArabic ? 'قسم التسويق والاتصالات' : 'Marketing & Communications Department' }}</h3>
                    <p class="dept-text">
                        {{ $isArabic ? 'فريق إبداعي يعمل على توصيل رسالتنا وقيمنا إلى جمهورنا بطرق مبتكرة وجذابة.' : 'A creative team working to communicate our message and values to our audience in innovative and engaging ways.' }}
                    </p>
                </div>

                <div class="department-card">
                    <div class="dept-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                            <line x1="16" y1="13" x2="8" y2="13"></line>
                            <line x1="16" y1="17" x2="8" y2="17"></line>
                            <polyline points="10 9 9 9 8 9"></polyline>
                        </svg>
                    </div>
                    <h3 class="dept-title">{{ $isArabic ? 'القسم القانوني والامتثال' : 'Legal & Compliance Department' }}</h3>
                    <p class="dept-text">
                        {{ $isArabic ? 'خبراء قانونيون يضمنون التزامنا الكامل بجميع الأنظمة واللوائح المحلية والدولية.' : 'Legal experts ensuring our full compliance with all local and international regulations and laws.' }}
                    </p>
                </div>
            </div>

            {{-- Values Section --}}
            <div class="values-section">
                <h2 class="section-title">{{ $isArabic ? 'قيم فريقنا' : 'Our Team Values' }}</h2>
                <div class="values-grid">
                    <div class="value-item">
                        <div class="value-icon">✓</div>
                        <h4>{{ $isArabic ? 'الاحترافية' : 'Professionalism' }}</h4>
                    </div>
                    <div class="value-item">
                        <div class="value-icon">✓</div>
                        <h4>{{ $isArabic ? 'التعاون' : 'Collaboration' }}</h4>
                    </div>
                    <div class="value-item">
                        <div class="value-icon">✓</div>
                        <h4>{{ $isArabic ? 'الابتكار' : 'Innovation' }}</h4>
                    </div>
                    <div class="value-item">
                        <div class="value-icon">✓</div>
                        <h4>{{ $isArabic ? 'التطوير المستمر' : 'Continuous Development' }}</h4>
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

    .intro-text {
        max-width: 800px;
        margin: 0 auto 60px;
        text-align: center;
    }

    .intro-text p {
        font-size: 18px;
        line-height: 1.8;
        color: #4B5563;
    }

    .departments-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 30px;
        margin-bottom: 80px;
    }

    .department-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 40px 30px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        text-align: center;
        transition: all 0.3s ease;
    }

    .department-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
    }

    .dept-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, #146394 0%, #0F2040 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 24px;
    }

    .dept-icon svg {
        width: 35px;
        height: 35px;
        stroke: #ffffff;
    }

    .dept-title {
        font-size: 20px;
        font-weight: 600;
        color: #146394;
        margin: 0 0 16px;
    }

    .dept-text {
        font-size: 15px;
        line-height: 1.7;
        color: #6B7280;
        margin: 0;
    }

    .values-section {
        background: #ffffff;
        border-radius: 20px;
        padding: 50px 40px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    .section-title {
        font-size: 32px;
        font-weight: 700;
        color: #146394;
        text-align: center;
        margin: 0 0 40px;
    }

    .values-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 30px;
    }

    .value-item {
        text-align: center;
    }

    .value-icon {
        width: 50px;
        height: 50px;
        background: #FAA62E;
        color: #ffffff;
        font-size: 24px;
        font-weight: 700;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
    }

    .value-item h4 {
        font-size: 18px;
        font-weight: 600;
        color: #146394;
        margin: 0;
    }

    @media (max-width: 768px) {
        .hero-title {
            font-size: 32px;
        }

        .departments-grid {
            grid-template-columns: 1fr;
        }

        .values-section {
            padding: 35px 25px;
        }
    }
</style>
@endsection
