@php
    $locale = $locale ?? app()->getLocale();
    $isArabic = $locale === 'ar';
@endphp

<footer class="bcare-footer {{ $isArabic ? 'rtl' : 'ltr' }}" dir="{{ $isArabic ? 'rtl' : 'ltr' }}">
    <div class="responsive-container">
        {{-- Payment Methods: طرق الدفع --}}
        <div class="footer-payment-methods">
            <div class="payment-methods-container">
                <img src="{{ asset('style_files/shared/Icons/PaymentMethods1.svg') }}"
                     alt="{{ $isArabic ? 'طرق الدفع: مدى، سداد، Visa، Mastercard، Apple Pay، American Express، تابي' : 'Payment Methods: Mada, Sadad, Visa, Mastercard, Apple Pay, American Express, Tabby' }}"
                     class="payment-methods-icon"
                     width="513"
                     height="40"
                     loading="lazy">
            </div>
        </div>

        <div class="footer-divider"></div>

        <div class="footer-middle">
            <div class="footer-links-grid">
                <div class="footer-links-column">
                    <h4 class="footer-column-title">{{ $isArabic ? 'عن بي كير' : 'About BCare' }}</h4>
                    <ul class="footer-links-list">
                        <li><a href="#" class="footer-link">{{ $isArabic ? 'من نحن' : 'About Us' }}</a></li>
                        <li><a href="#" class="footer-link">{{ $isArabic ? 'رؤيتنا ورسالتنا' : 'Our Vision & Mission' }}</a></li>
                        <li><a href="#" class="footer-link">{{ $isArabic ? 'فريق العمل' : 'Our Team' }}</a></li>
                        <li><a href="#" class="footer-link">{{ $isArabic ? 'التوظيف' : 'Careers' }}</a></li>
                    </ul>
                </div>

                <div class="footer-links-column">
                    <h4 class="footer-column-title">{{ $isArabic ? 'خدماتنا' : 'Our Services' }}</h4>
                    <ul class="footer-links-list">
                        <li><a href="#" class="footer-link">{{ $isArabic ? 'تأمين السيارات' : 'Car Insurance' }}</a></li>
                        <li><a href="#" class="footer-link">{{ $isArabic ? 'التأمين الصحي' : 'Health Insurance' }}</a></li>
                        <li><a href="#" class="footer-link">{{ $isArabic ? 'تأمين السفر' : 'Travel Insurance' }}</a></li>
                        <li><a href="#" class="footer-link">{{ $isArabic ? 'اطبع وثيقتك' : 'Print Your Policy' }}</a></li>
                    </ul>
                </div>

                <div class="footer-links-column">
                    <h4 class="footer-column-title">{{ $isArabic ? 'الدعم والمساعدة' : 'Support & Help' }}</h4>
                    <ul class="footer-links-list">
                        <li><a href="#" class="footer-link">{{ $isArabic ? 'مركز المساعدة' : 'Help Center' }}</a></li>
                        <li><a href="#" class="footer-link">{{ $isArabic ? 'الأسئلة الشائعة' : 'FAQ' }}</a></li>
                        <li><a href="#" class="footer-link">{{ $isArabic ? 'راسلنا' : 'Contact Us' }}</a></li>
                        <li><a href="#" class="footer-link">{{ $isArabic ? 'رفع شكوى' : 'Submit Complaint' }}</a></li>
                    </ul>
                </div>

                <div class="footer-links-column">
                    <h4 class="footer-column-title">{{ $isArabic ? 'الشروط والسياسات' : 'Terms & Policies' }}</h4>
                    <ul class="footer-links-list">
                        <li><a href="#" class="footer-link">{{ $isArabic ? 'الشروط والأحكام' : 'Terms & Conditions' }}</a></li>
                        <li><a href="{{ route('privacy-policy') }}" class="footer-link">{{ $isArabic ? 'سياسة الخصوصية' : 'Privacy Policy' }}</a></li>
                        <li><a href="#" class="footer-link">{{ $isArabic ? 'سياسة الإلغاء' : 'Cancellation Policy' }}</a></li>
                        <li><a href="#" class="footer-link">{{ $isArabic ? 'قواعد هيئة التأمين' : 'Insurance Authority Rules' }}</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="footer-divider"></div>

        <div class="footer-bottom">
            <div class="footer-bottom-content">
                <div class="footer-social">
                    <h5 class="social-title">{{ $isArabic ? 'تابعنا على' : 'Follow Us' }}</h5>
                    <ul class="social-links">
                        <li>
                            <a href="#" target="_blank" class="social-link" aria-label="{{ $isArabic ? 'فيسبوك' : 'Facebook' }}">
                                <i class="fa-brands fa-facebook-f"></i>
                            </a>
                        </li>
                        <li>
                            <a href="#" target="_blank" class="social-link" aria-label="{{ $isArabic ? 'تويتر' : 'Twitter' }}">
                                <i class="fa-brands fa-twitter"></i>
                            </a>
                        </li>
                        <li>
                            <a href="#" target="_blank" class="social-link" aria-label="{{ $isArabic ? 'إنستجرام' : 'Instagram' }}">
                                <i class="fa-brands fa-instagram"></i>
                            </a>
                        </li>
                        <li>
                            <a href="#" target="_blank" class="social-link" aria-label="{{ $isArabic ? 'لينكد إن' : 'LinkedIn' }}">
                                <i class="fa-brands fa-linkedin-in"></i>
                            </a>
                        </li>
                        <li>
                            <a href="#" target="_blank" class="social-link" aria-label="{{ $isArabic ? 'يوتيوب' : 'YouTube' }}">
                                <i class="fa-brands fa-youtube"></i>
                            </a>
                        </li>
                    </ul>
                </div>

                   {{--Eng. B O N 7 1--}}
                <div class="footer-copyright">
                    <p>© {{ date('Y') }} {{ $isArabic ? 'جميع الحقوق محفوظة.' : 'All Rights Reserved.' }}</p>
                </div>

                <div class="footer-complaint">
                    <a href="#" class="complaint-link">
                        <i class="bi bi-exclamation-circle"></i>
                        <span>{{ $isArabic ? 'رفع شكوى لهيئة التأمين' : 'File Complaint to Insurance Authority' }}</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</footer>

<link rel="stylesheet" href="{{ asset('css/noto-sans-arabic.css') }}">

<style>
@import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&family=GE+Dinar+One:wght@300;400;500;700&display=swap');

.bcare-footer {
    background: linear-gradient(135deg, #1a4060 0%, #275C86 100%);
    color: #ffffff;
    padding: 3rem 0 1.5rem;
    margin-top: 4rem;
    /* 🎨 Official BCare Typography - Noto Sans Arabic */
    font-family: 'Noto Sans Arabic', 'Cairo', 'GE Dinar One', sans-serif;
}

.responsive-container {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 1.5rem;
}

/* تم حذف Trust Bar و trust-logos-container */

/* License Logo - أبعاد ثابتة */
.footer-license-logo {
    height: 40px;
    width: auto;
    max-width: 180px;
    object-fit: contain;
    object-position: center;
    border-radius: 4px;
    background: rgba(255, 255, 255, 0.95);
    padding: 4px 8px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

/* Trust Badge Label */
.trust-badge-label {
    font-size: 0.8rem;
    color: rgba(255, 255, 255, 0.75);
    font-weight: 500;
    white-space: nowrap;
}

/* ===== Payment Methods: طرق الدفع ===== */
.footer-payment-methods {
    padding: 1.5rem 0;
    margin-bottom: 1.5rem;
}

.payment-methods-container {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 1rem;
    flex-wrap: wrap;
    padding: 1rem 1.5rem;
    background: rgba(255, 255, 255, 0.05);
    border-radius: 12px;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.payment-label {
    font-size: 0.9rem;
    color: rgba(255, 255, 255, 0.85);
    font-weight: 500;
    white-space: nowrap;
}

.payment-methods-icon {
    height: 40px;
    width: auto;
    max-width: 100%;
    object-fit: contain;
    object-position: center;
    filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.1));
    transition: transform 0.3s ease;
}

.payment-methods-icon:hover {
    transform: scale(1.02);
}

/* ===== الخط الفاصل ===== */
.footer-divider {
    height: 1px;
    background: linear-gradient(
        90deg,
        transparent 0%,
        rgba(255, 255, 255, 0.3) 50%,
        transparent 100%
    );
    margin: 2rem 0;
}

/* ===== القسم الأوسط: الروابط ===== */
.footer-middle {
    margin-bottom: 2rem;
}

.footer-links-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 2rem;
}

.footer-links-column {
    text-align: center;    /* تغيير من right إلى center */
}

.footer-column-title {
    color: #ffffff;
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 1rem;
    position: relative;
    padding-bottom: 0.5rem;
}

.footer-column-title::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;                  /* توسيط الخط الأزرق */
    transform: translateX(-50%);
    width: 40px;
    height: 2px;
    background: #00d4ff;
}

.footer-links-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.footer-links-list li {
    margin-bottom: 0.75rem;
}

.footer-link {
    color: rgba(255, 255, 255, 0.8);
    text-decoration: none;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    display: inline-block;
    position: relative;
}

.footer-link::before {
    content: '';
    position: absolute;
    bottom: -2px;
    right: 0;
    width: 0;
    height: 2px;
    background: #00d4ff;
    transition: width 0.3s ease;
}

.footer-link:hover {
    color: #00d4ff;
    transform: translateX(-5px);
}

.footer-link:hover::before {
    width: 100%;
}

.footer-bottom {
    padding-top: 1.5rem;
}

.footer-bottom-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1.5rem;
}

.footer-social {
    text-align: right;
}

.social-title {
    font-size: 0.9rem;
    color: rgba(255, 255, 255, 0.8);
    margin-bottom: 0.75rem;
    font-weight: 500;
}

.social-links {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    gap: 0.75rem;
}

.social-link {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    color: #ffffff;
    text-decoration: none;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
}

.social-link:hover {
    background: #00d4ff;
    color: #1a4060;
    transform: translateY(-3px) scale(1.1);
    box-shadow: 0 5px 15px rgba(0, 212, 255, 0.4);
}

.footer-copyright {
    text-align: center;
    flex: 1;
}

.footer-copyright p {
    color: rgba(255, 255, 255, 0.7);
    font-size: 0.9rem;
    margin: 0;
}

.footer-complaint {
    text-align: left;
}

.complaint-link {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    color: rgba(255, 255, 255, 0.9);
    text-decoration: none;
    font-size: 0.9rem;
    padding: 0.6rem 1.2rem;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 8px;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
}

.complaint-link:hover {
    background: rgba(255, 255, 255, 0.2);
    color: #00d4ff;
    transform: translateY(-2px);
}

.complaint-link i {
    font-size: 1.1rem;
}


@media (max-width: 768px) {
    .bcare-footer {
        padding: 2.5rem 0 1.5rem;
        margin-top: 3rem;
    }

    /* Trust Bar - تم الحذف */

    .footer-license-logo {
        height: 26px;
        max-width: 120px;
    }

    .trust-badge-label {
        font-size: 0.75rem;
    }

    /* Payment Methods - Tablet */
    .footer-payment-methods {
        padding: 1.25rem 0;
    }

    .payment-methods-container {
        gap: 0.875rem;
        padding: 0.875rem 1.25rem;
        flex-direction: column;
    }

    .payment-label {
        font-size: 0.85rem;
    }

    .payment-methods-icon {
        height: 32px;
        max-width: 90%;
    }

    .footer-column-title::after {
        right: 50%;
        transform: translateX(50%);
    }

    .footer-links-column {
        text-align: center;
    }

    .footer-links-grid {
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 1.5rem;
    }

    .footer-bottom-content {
        flex-direction: column;
        text-align: center;
    }

    .footer-social,
    .footer-complaint {
        text-align: center;
    }

    .social-links {
        justify-content: center;
    }
}

/* Tablet to Mobile (481px - 768px) - تحسين التدرج */
@media (max-width: 768px) and (min-width: 481px) {
    .footer-license-logo {
        height: 30px;
        max-width: 135px;
    }
}

/*--Eng. B O N 7 1--*/
@media (max-width: 480px) {
    .bcare-footer {
        padding: 2rem 0 1rem;
        margin-top: 2rem;
    }

    .responsive-container {
        padding: 0 1rem;
    }

    /* Trust Bar - تم الحذف */

    .footer-license-logo {
        height: 26px;
        max-width: 120px;
    }

    /* Payment Methods - Mobile */
    .footer-payment-methods {
        padding: 1rem 0;
    }

    .payment-methods-container {
        gap: 0.75rem;
        padding: 1rem;
        flex-direction: column;
    }

    .payment-label {
        font-size: 0.8rem;
    }

    .payment-methods-icon {
        height: 28px;
        max-width: 100%;
    }
}

/* Extra Small Mobile (380px and below) */
@media (max-width: 380px) {
    /* Trust Bar - تم الحذف */

    .footer-license-logo {
        height: 22px;
        max-width: 100px;
        padding: 3px 6px;
    }

    .trust-badge-label {
        font-size: 0.65rem;
    }

    /* Payment Methods - Extra Small */
    .payment-methods-container {
        padding: 0.875rem;
        gap: 0.625rem;
    }

    .payment-label {
        font-size: 0.75rem;
    }

    .payment-methods-icon {
        height: 24px;
    }

    .license-badge {
        padding: 0.75rem 1rem;
        gap: 0.75rem;
        flex-direction: column;
    }

    .license-logo {
        height: 35px;
    }

    .footer-links-grid {
        grid-template-columns: 1fr;
        gap: 1.5rem;
    }
    
    .footer-links-column {
        text-align: center;    /* التأكد من المحاذاة المركزية */
    }

    .footer-column-title {
        font-size: 1rem;
    }
    
    .footer-column-title::after {
        right: auto;           /* إلغاء المحاذاة لليمين */
        left: 50%;             /* توسيط الخط */
        transform: translateX(-50%);
    }

    .footer-link {
        font-size: 0.9rem;
    }

    .social-link {
        width: 36px;
        height: 36px;
    }

    .complaint-link {
        font-size: 0.85rem;
        padding: 0.5rem 1rem;
    }
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.bcare-footer {
    animation: fadeInUp 0.8s ease;
}
</style>
