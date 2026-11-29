@extends('layouts.app')

@section('content')
<div class="complaints-page">
    {{-- Hero Section --}}
    <section class="page-hero">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">{{ app()->getLocale() === 'ar' ? 'رفع شكوى' : 'Submit Complaint' }}</h1>
                <p class="hero-subtitle">
                    {{ app()->getLocale() === 'ar' 
                        ? 'نحن نهتم برأيك وملاحظاتك، قم بتقديم شكواك وسنتواصل معك في أقرب وقت ممكن' 
                        : 'We value your feedback, submit your complaint and we will contact you as soon as possible' }}
                </p>
            </div>
        </div>
    </section>

    {{-- Complaint Form Section --}}
    <section class="complaint-form-section">
        <div class="container">
            {{-- Success Message --}}
            @if(session('success'))
            <div class="alert alert-success">
                <svg class="alert-icon" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M22 11.08V12C21.9988 14.1564 21.3005 16.2547 20.0093 17.9818C18.7182 19.7088 16.9033 20.9725 14.8354 21.5839C12.7674 22.1953 10.5573 22.1219 8.53447 21.3746C6.51168 20.6273 4.78465 19.2461 3.61096 17.4371C2.43727 15.628 1.87979 13.4881 2.02168 11.3363C2.16356 9.18455 2.99721 7.13631 4.39828 5.49706C5.79935 3.85781 7.69279 2.71537 9.79619 2.24013C11.8996 1.76489 14.1003 1.98232 16.07 2.86" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M22 4L12 14.01L9 11.01" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
            @endif

            <div class="form-wrapper">
                <div class="form-header">
                    <h2 class="form-title">{{ app()->getLocale() === 'ar' ? 'نموذج الشكوى' : 'Complaint Form' }}</h2>
                    <p class="form-description">
                        {{ app()->getLocale() === 'ar' 
                            ? 'يرجى ملء النموذج أدناه بالتفاصيل الكاملة وسنتواصل معك في أقرب وقت ممكن' 
                            : 'Please fill out the form below with complete details and we will get back to you soon' }}
                    </p>
                </div>

                <form id="complaintForm" class="complaint-form" method="POST" action="{{ route('complaints.submit') }}">
                    @csrf

                    <div class="form-grid">
                        {{-- Full Name --}}
                        <div class="form-group">
                            <label for="full_name" class="form-label required">
                                {{ app()->getLocale() === 'ar' ? 'الاسم الكامل' : 'Full Name' }}
                            </label>
                            <input 
                                type="text" 
                                id="full_name" 
                                name="full_name" 
                                class="form-control" 
                                placeholder="{{ app()->getLocale() === 'ar' ? 'أدخل اسمك الكامل' : 'Enter your full name' }}"
                                required
                                value="{{ old('full_name') }}"
                            >
                            @error('full_name')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Mobile Number --}}
                        <div class="form-group">
                            <label for="mobile" class="form-label required">
                                {{ app()->getLocale() === 'ar' ? 'رقم الجوال' : 'Mobile Number' }}
                            </label>
                            <input 
                                type="tel" 
                                id="mobile" 
                                name="mobile" 
                                class="form-control" 
                                placeholder="{{ app()->getLocale() === 'ar' ? '05xxxxxxxx' : '05xxxxxxxx' }}"
                                pattern="[0-9]{10}"
                                required
                                value="{{ old('mobile') }}"
                            >
                            @error('mobile')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div class="form-group">
                            <label for="email" class="form-label required">
                                {{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني' : 'Email Address' }}
                            </label>
                            <input 
                                type="email" 
                                id="email" 
                                name="email" 
                                class="form-control" 
                                placeholder="{{ app()->getLocale() === 'ar' ? 'example@email.com' : 'example@email.com' }}"
                                required
                                value="{{ old('email') }}"
                            >
                            @error('email')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Policy Number (Optional) --}}
                        <div class="form-group">
                            <label for="policy_number" class="form-label">
                                {{ app()->getLocale() === 'ar' ? 'رقم الوثيقة (اختياري)' : 'Policy Number (Optional)' }}
                            </label>
                            <input 
                                type="text" 
                                id="policy_number" 
                                name="policy_number" 
                                class="form-control" 
                                placeholder="{{ app()->getLocale() === 'ar' ? 'أدخل رقم الوثيقة إن وجد' : 'Enter policy number if available' }}"
                                value="{{ old('policy_number') }}"
                            >
                            @error('policy_number')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    {{-- Complaint Type --}}
                    <div class="form-group full-width">
                        <label for="complaint_type" class="form-label required">
                            {{ app()->getLocale() === 'ar' ? 'نوع الشكوى' : 'Complaint Type' }}
                        </label>
                        <select id="complaint_type" name="complaint_type" class="form-control" required>
                            <option value="">{{ app()->getLocale() === 'ar' ? 'اختر نوع الشكوى' : 'Select complaint type' }}</option>
                            <option value="service_quality" {{ old('complaint_type') == 'service_quality' ? 'selected' : '' }}>
                                {{ app()->getLocale() === 'ar' ? 'جودة الخدمة' : 'Service Quality' }}
                            </option>
                            <option value="claim_processing" {{ old('complaint_type') == 'claim_processing' ? 'selected' : '' }}>
                                {{ app()->getLocale() === 'ar' ? 'معالجة المطالبات' : 'Claim Processing' }}
                            </option>
                            <option value="pricing" {{ old('complaint_type') == 'pricing' ? 'selected' : '' }}>
                                {{ app()->getLocale() === 'ar' ? 'الأسعار والرسوم' : 'Pricing & Fees' }}
                            </option>
                            <option value="customer_support" {{ old('complaint_type') == 'customer_support' ? 'selected' : '' }}>
                                {{ app()->getLocale() === 'ar' ? 'خدمة العملاء' : 'Customer Support' }}
                            </option>
                            <option value="policy_terms" {{ old('complaint_type') == 'policy_terms' ? 'selected' : '' }}>
                                {{ app()->getLocale() === 'ar' ? 'شروط الوثيقة' : 'Policy Terms' }}
                            </option>
                            <option value="website_technical" {{ old('complaint_type') == 'website_technical' ? 'selected' : '' }}>
                                {{ app()->getLocale() === 'ar' ? 'مشاكل تقنية بالموقع' : 'Website Technical Issues' }}
                            </option>
                            <option value="other" {{ old('complaint_type') == 'other' ? 'selected' : '' }}>
                                {{ app()->getLocale() === 'ar' ? 'أخرى' : 'Other' }}
                            </option>
                        </select>
                        @error('complaint_type')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Complaint Subject --}}
                    <div class="form-group full-width">
                        <label for="subject" class="form-label required">
                            {{ app()->getLocale() === 'ar' ? 'موضوع الشكوى' : 'Complaint Subject' }}
                        </label>
                        <input 
                            type="text" 
                            id="subject" 
                            name="subject" 
                            class="form-control" 
                            placeholder="{{ app()->getLocale() === 'ar' ? 'أدخل موضوع الشكوى بشكل مختصر' : 'Enter complaint subject briefly' }}"
                            required
                            value="{{ old('subject') }}"
                        >
                        @error('subject')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Complaint Details --}}
                    <div class="form-group full-width">
                        <label for="details" class="form-label required">
                            {{ app()->getLocale() === 'ar' ? 'تفاصيل الشكوى' : 'Complaint Details' }}
                        </label>
                        <textarea 
                            id="details" 
                            name="details" 
                            class="form-control" 
                            rows="6"
                            placeholder="{{ app()->getLocale() === 'ar' ? 'يرجى كتابة تفاصيل الشكوى بشكل واضح ومفصل...' : 'Please write complaint details clearly and in detail...' }}"
                            required
                        >{{ old('details') }}</textarea>
                        @error('details')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Preferred Contact Method --}}
                    <div class="form-group full-width">
                        <label class="form-label required">
                            {{ app()->getLocale() === 'ar' ? 'طريقة التواصل المفضلة' : 'Preferred Contact Method' }}
                        </label>
                        <div class="radio-group">
                            <label class="radio-label">
                                <input type="radio" name="contact_method" value="phone" {{ old('contact_method', 'phone') == 'phone' ? 'checked' : '' }}>
                                <span>{{ app()->getLocale() === 'ar' ? 'هاتف' : 'Phone' }}</span>
                            </label>
                            <label class="radio-label">
                                <input type="radio" name="contact_method" value="email" {{ old('contact_method') == 'email' ? 'checked' : '' }}>
                                <span>{{ app()->getLocale() === 'ar' ? 'بريد إلكتروني' : 'Email' }}</span>
                            </label>
                            <label class="radio-label">
                                <input type="radio" name="contact_method" value="whatsapp" {{ old('contact_method') == 'whatsapp' ? 'checked' : '' }}>
                                <span>{{ app()->getLocale() === 'ar' ? 'واتساب' : 'WhatsApp' }}</span>
                            </label>
                        </div>
                        @error('contact_method')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Submit Button --}}
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <span class="btn-text">{{ app()->getLocale() === 'ar' ? 'إرسال الشكوى' : 'Submit Complaint' }}</span>
                            <svg class="btn-icon" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M3.33334 10H16.6667M16.6667 10L11.6667 5M16.6667 10L11.6667 15" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>

            {{-- Contact Information --}}
            <div class="contact-info-box">
                <div class="info-header">
                    <svg class="info-icon" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M12 16V12M12 8H12.01" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <h3>{{ app()->getLocale() === 'ar' ? 'معلومات مهمة' : 'Important Information' }}</h3>
                </div>
                <ul class="info-list">
                    <li>{{ app()->getLocale() === 'ar' ? '✓ سنقوم بالرد على شكواك خلال 24-48 ساعة عمل' : '✓ We will respond to your complaint within 24-48 business hours' }}</li>
                    <li>{{ app()->getLocale() === 'ar' ? '✓ تأكد من إدخال معلومات الاتصال الصحيحة' : '✓ Make sure to enter correct contact information' }}</li>
                    <li>{{ app()->getLocale() === 'ar' ? '✓ ستتلقى رسالة تأكيد على بريدك الإلكتروني' : '✓ You will receive a confirmation email' }}</li>
                    <li>{{ app()->getLocale() === 'ar' ? '✓ يمكنك متابعة شكواك من خلال رقم المرجع المرسل لك' : '✓ You can track your complaint using the reference number sent to you' }}</li>
                </ul>
            </div>
        </div>
    </section>
</div>

<style>
/* Page Styles */
.complaints-page {
    background: #f8f9fa;
    min-height: 100vh;
}

/* Alert Messages */
.alert {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 16px 24px;
    border-radius: 12px;
    margin-bottom: 32px;
    font-size: 15px;
    font-weight: 500;
    animation: slideDown 0.3s ease-out;
}

.alert-success {
    background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
    border: 2px solid #6ee7b7;
    color: #065f46;
}

.alert-icon {
    flex-shrink: 0;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Hero Section */
.page-hero {
    background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
    padding: 80px 0 60px;
    color: white;
    text-align: center;
}

.hero-title {
    font-size: 42px;
    font-weight: 700;
    margin-bottom: 16px;
}

.hero-subtitle {
    font-size: 18px;
    opacity: 0.9;
    max-width: 600px;
    margin: 0 auto;
}

/* Form Section */
.complaint-form-section {
    padding: 60px 0;
}

.form-wrapper {
    background: white;
    border-radius: 16px;
    padding: 48px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
    margin-bottom: 32px;
}

.form-header {
    text-align: center;
    margin-bottom: 40px;
}

.form-title {
    font-size: 32px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 12px;
}

.form-description {
    font-size: 16px;
    color: #64748b;
}

/* Form Grid */
.form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 24px;
    margin-bottom: 24px;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.form-group.full-width {
    grid-column: 1 / -1;
}

.form-label {
    font-size: 14px;
    font-weight: 600;
    color: #334155;
    margin-bottom: 8px;
}

.form-label.required::after {
    content: ' *';
    color: #ef4444;
}

.form-control {
    padding: 12px 16px;
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    font-size: 15px;
    transition: all 0.2s;
    font-family: inherit;
}

.form-control:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.form-control::placeholder {
    color: #94a3b8;
}

textarea.form-control {
    resize: vertical;
    min-height: 120px;
}

.error-message {
    color: #ef4444;
    font-size: 13px;
    margin-top: 6px;
}

/* Radio Group */
.radio-group {
    display: flex;
    gap: 24px;
    flex-wrap: wrap;
}

.radio-label {
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    font-size: 15px;
    color: #475569;
}

.radio-label input[type="radio"] {
    width: 18px;
    height: 18px;
    cursor: pointer;
}

/* Form Actions */
.form-actions {
    margin-top: 32px;
    text-align: center;
}

.btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 16px 48px;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-primary {
    background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
    color: white;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 16px rgba(59, 130, 246, 0.3);
}

.btn-lg {
    padding: 16px 56px;
    font-size: 17px;
}

.btn-icon {
    transition: transform 0.3s;
}

.btn:hover .btn-icon {
    transform: translateX(4px);
}

/* Contact Info Box */
.contact-info-box {
    background: linear-gradient(135deg, #ecfeff 0%, #e0f2fe 100%);
    border-radius: 12px;
    padding: 32px;
    border: 2px solid #bae6fd;
}

.info-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
}

.info-icon {
    color: #0ea5e9;
    flex-shrink: 0;
}

.info-header h3 {
    font-size: 20px;
    font-weight: 700;
    color: #0c4a6e;
    margin: 0;
}

.info-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.info-list li {
    padding: 10px 0;
    color: #0e7490;
    font-size: 15px;
    line-height: 1.6;
}

/* RTL Support */
html[lang="ar"] .form-grid {
    direction: rtl;
}

html[lang="ar"] .radio-group {
    direction: rtl;
}

html[lang="ar"] .btn:hover .btn-icon {
    transform: translateX(-4px) scaleX(-1);
}

html[lang="ar"] .btn-icon {
    transform: scaleX(-1);
}

/* Responsive Design */
@media (max-width: 768px) {
    .page-hero {
        padding: 60px 0 40px;
    }

    .hero-title {
        font-size: 32px;
    }

    .hero-subtitle {
        font-size: 16px;
    }

    .form-wrapper {
        padding: 32px 24px;
    }

    .form-title {
        font-size: 26px;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }

    .radio-group {
        flex-direction: column;
        gap: 12px;
    }

    .btn-lg {
        width: 100%;
        justify-content: center;
    }

    .contact-info-box {
        padding: 24px;
    }
}

@media (max-width: 480px) {
    .hero-title {
        font-size: 28px;
    }

    .form-wrapper {
        padding: 24px 16px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('complaintForm');
    
    if (form) {
        form.addEventListener('submit', function(e) {
            // Add loading state to button
            const submitBtn = form.querySelector('button[type="submit"]');
            const btnText = submitBtn.querySelector('.btn-text');
            const originalText = btnText.textContent;
            
            btnText.textContent = '{{ app()->getLocale() === "ar" ? "جاري الإرسال..." : "Sending..." }}';
            submitBtn.disabled = true;
            
            // If validation fails, restore button
            setTimeout(() => {
                if (!form.checkValidity()) {
                    btnText.textContent = originalText;
                    submitBtn.disabled = false;
                }
            }, 100);
        });

        // Mobile number validation
        const mobileInput = document.getElementById('mobile');
        if (mobileInput) {
            mobileInput.addEventListener('input', function(e) {
                this.value = this.value.replace(/[^0-9]/g, '').substring(0, 10);
            });
        }
    }
});
</script>
@endsection
