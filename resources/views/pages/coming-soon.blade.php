@extends('layouts.app')

@section('content')
<div class="coming-soon-page">
    <div class="coming-soon-container">
        {{-- Icon --}}
        <div class="icon-wrapper">
            <svg class="coming-soon-icon" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="100" cy="100" r="95" stroke="#3b82f6" stroke-width="4" stroke-dasharray="8 8" opacity="0.3"/>
                <circle cx="100" cy="100" r="75" fill="#eff6ff"/>
                <path d="M100 60V100L120 120" stroke="#3b82f6" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/>
                <circle cx="100" cy="100" r="8" fill="#3b82f6"/>
                <path d="M100 40V50M160 100H150M100 150V160M40 100H50" stroke="#3b82f6" stroke-width="4" stroke-linecap="round"/>
            </svg>
        </div>

        {{-- Content --}}
        <div class="coming-soon-content">
            <h1 class="page-title">{{ $page_title ?? (app()->getLocale() === 'ar' ? 'قريباً' : 'Coming Soon') }}</h1>
            
            <p class="page-description">
                {{ app()->getLocale() === 'ar' 
                    ? 'نعمل حالياً على تطوير هذه الصفحة لتقديم أفضل تجربة لك' 
                    : 'We are currently working on this page to provide you with the best experience' }}
            </p>

            <div class="features-list">
                <div class="feature-item">
                    <svg class="feature-icon" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M9 11L12 14L22 4M21 12V19C21 19.5304 20.7893 20.0391 20.4142 20.4142C20.0391 20.7893 19.5304 21 19 21H5C4.46957 21 3.96086 20.7893 3.58579 20.4142C3.21071 20.0391 3 19.5304 3 19V5C3 4.46957 3.21071 3.96086 3.58579 3.58579C3.96086 3.21071 4.46957 3 5 3H16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span>{{ app()->getLocale() === 'ar' ? 'محتوى شامل ومفصل' : 'Comprehensive and detailed content' }}</span>
                </div>
                <div class="feature-item">
                    <svg class="feature-icon" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span>{{ app()->getLocale() === 'ar' ? 'تصميم عصري وسهل الاستخدام' : 'Modern and user-friendly design' }}</span>
                </div>
                <div class="feature-item">
                    <svg class="feature-icon" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M13 2L3 14H12L11 22L21 10H12L13 2Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span>{{ app()->getLocale() === 'ar' ? 'خدمات سريعة وفعالة' : 'Fast and efficient services' }}</span>
                </div>
            </div>

            {{-- CTA Buttons --}}
            <div class="cta-buttons">
                <a href="{{ url('/') }}" class="btn btn-primary">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M10 18.3333V1.66666M10 1.66666L3.33334 8.33332M10 1.66666L16.6667 8.33332" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span>{{ app()->getLocale() === 'ar' ? 'العودة للرئيسية' : 'Back to Home' }}</span>
                </a>
                
                @if(isset($page_title) && $page_title)
                <a href="{{ route('complaints') }}" class="btn btn-outline">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M18.3333 9.23333V10C18.3317 11.797 17.7498 13.5456 16.6738 14.9849C15.5978 16.4241 14.0854 17.4771 12.3621 17.9866C10.6389 18.4961 8.79707 18.4349 7.11141 17.8122C5.42575 17.1894 3.98656 16.0384 3.00848 14.5309C2.0304 13.0234 1.56584 11.2401 1.68408 9.44693C1.80232 7.65379 2.49702 5.94694 3.66458 4.58089C4.83214 3.21484 6.41 2.26282 8.16284 1.86679C9.91568 1.47076 11.7496 1.65195 13.3916 2.38333" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M18.3333 3.33334L10 11.675L7.5 9.17501" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span>{{ app()->getLocale() === 'ar' ? 'تواصل معنا' : 'Contact Us' }}</span>
                </a>
                @endif
            </div>
        </div>

        {{-- Decorative Elements --}}
        <div class="decoration decoration-1"></div>
        <div class="decoration decoration-2"></div>
        <div class="decoration decoration-3"></div>
    </div>
</div>

<style>
.coming-soon-page {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 40px 20px;
    position: relative;
    overflow: hidden;
}

.coming-soon-container {
    max-width: 700px;
    width: 100%;
    background: white;
    border-radius: 24px;
    padding: 60px 40px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    position: relative;
    z-index: 1;
}

/* Icon */
.icon-wrapper {
    text-align: center;
    margin-bottom: 40px;
}

.coming-soon-icon {
    width: 200px;
    height: 200px;
    animation: rotate 20s linear infinite;
}

@keyframes rotate {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

/* Content */
.coming-soon-content {
    text-align: center;
}

.page-title {
    font-size: 48px;
    font-weight: 800;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 20px;
}

.page-description {
    font-size: 18px;
    color: #64748b;
    margin-bottom: 48px;
    line-height: 1.6;
}

/* Features List */
.features-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
    margin-bottom: 48px;
    text-align: right;
}

html[lang="en"] .features-list {
    text-align: left;
}

.feature-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 16px;
    background: #f8fafc;
    border-radius: 12px;
    transition: all 0.3s;
}

html[lang="ar"] .feature-item {
    flex-direction: row-reverse;
}

.feature-item:hover {
    background: #eff6ff;
    transform: translateX(-8px);
}

html[lang="en"] .feature-item:hover {
    transform: translateX(8px);
}

.feature-icon {
    color: #3b82f6;
    flex-shrink: 0;
}

.feature-item span {
    font-size: 15px;
    color: #334155;
    font-weight: 500;
}

/* CTA Buttons */
.cta-buttons {
    display: flex;
    gap: 16px;
    justify-content: center;
    flex-wrap: wrap;
}

.btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 14px 32px;
    border-radius: 12px;
    font-size: 16px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s;
    border: 2px solid transparent;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 24px rgba(102, 126, 234, 0.4);
}

.btn-outline {
    background: white;
    color: #667eea;
    border-color: #667eea;
}

.btn-outline:hover {
    background: #667eea;
    color: white;
    transform: translateY(-3px);
    box-shadow: 0 12px 24px rgba(102, 126, 234, 0.3);
}

.btn svg {
    transition: transform 0.3s;
}

html[lang="ar"] .btn svg {
    transform: scaleX(-1);
}

.btn:hover svg {
    transform: translateY(-2px);
}

html[lang="ar"] .btn:hover svg {
    transform: scaleX(-1) translateY(-2px);
}

/* Decorative Elements */
.decoration {
    position: absolute;
    border-radius: 50%;
    opacity: 0.1;
    animation: float 6s ease-in-out infinite;
}

.decoration-1 {
    width: 100px;
    height: 100px;
    background: #667eea;
    top: 10%;
    left: 5%;
    animation-delay: 0s;
}

.decoration-2 {
    width: 150px;
    height: 150px;
    background: #764ba2;
    bottom: 15%;
    right: 10%;
    animation-delay: 2s;
}

.decoration-3 {
    width: 80px;
    height: 80px;
    background: #667eea;
    top: 60%;
    left: 8%;
    animation-delay: 4s;
}

@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
}

/* Responsive */
@media (max-width: 768px) {
    .coming-soon-container {
        padding: 40px 24px;
    }

    .coming-soon-icon {
        width: 150px;
        height: 150px;
    }

    .page-title {
        font-size: 36px;
    }

    .page-description {
        font-size: 16px;
        margin-bottom: 32px;
    }

    .features-list {
        gap: 16px;
        margin-bottom: 32px;
    }

    .feature-item {
        padding: 12px;
    }

    .cta-buttons {
        flex-direction: column;
    }

    .btn {
        width: 100%;
        justify-content: center;
    }
}

@media (max-width: 480px) {
    .page-title {
        font-size: 28px;
    }

    .coming-soon-icon {
        width: 120px;
        height: 120px;
    }
}
</style>
@endsection
