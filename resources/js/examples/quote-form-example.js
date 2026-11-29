/**
 * مثال على استخدام Cookie Manager في نموذج الاقتباس
 * يمكن إضافة هذا الكود في resources/js/quote-form.js أو في صفحة Blade
 */

import { UserPreferences, QuoteSession } from './cookie-manager';

/**
 * معالج نموذج طلب الاقتباس
 */
export function initializeQuoteForm() {
    const form = document.querySelector('#quote-form');
    if (!form) return;

    console.log('🔧 تهيئة نموذج الاقتباس مع Cookie Manager');

    // حفظ البيانات تلقائياً عند كل تغيير
    form.addEventListener('input', debounce((e) => {
        const formData = new FormData(form);
        const data = Object.fromEntries(formData);
        QuoteSession.saveQuoteData(data);
        console.log('💾 تم حفظ البيانات تلقائياً');
    }, 1000)); // حفظ بعد ثانية من التوقف عن الكتابة

    // استرجاع البيانات المحفوظة عند تحميل الصفحة
    const savedData = QuoteSession.getQuoteData();
    if (savedData && Object.keys(savedData).length > 0) {
        // سؤال المستخدم إذا أراد استرجاع البيانات
        if (window.SWal) {
            window.SWal.fire({
                icon: 'question',
                title: 'استرجاع البيانات؟',
                text: 'لديك بيانات محفوظة من جلسة سابقة. هل تريد استرجاعها؟',
                showCancelButton: true,
                confirmButtonText: 'نعم، استرجع',
                cancelButtonText: 'لا، ابدأ من جديد',
                confirmButtonColor: '#0066cc',
                cancelButtonColor: '#6c757d'
            }).then((result) => {
                if (result.isConfirmed) {
                    restoreFormData(form, savedData);
                } else {
                    QuoteSession.clearQuote();
                }
            });
        } else {
            // إذا لم يكن SweetAlert متاحاً، استرجع البيانات مباشرة
            if (confirm('لديك بيانات محفوظة. هل تريد استرجاعها؟')) {
                restoreFormData(form, savedData);
            } else {
                QuoteSession.clearQuote();
            }
        }
    }

    // حفظ نوع المركبة عند الإرسال
    form.addEventListener('submit', (e) => {
        const formData = new FormData(form);
        const vehicleInfo = {
            type: formData.get('vehicle_type'),
            model: formData.get('vehicle_model'),
            year: formData.get('vehicle_year')
        };
        UserPreferences.saveVehicleInfo(vehicleInfo);
    });
}

/**
 * استرجاع بيانات النموذج المحفوظة
 */
function restoreFormData(form, data) {
    Object.keys(data).forEach(key => {
        const field = form.querySelector(`[name="${key}"]`);
        if (field) {
            if (field.type === 'checkbox') {
                field.checked = data[key] === 'on' || data[key] === true;
            } else if (field.type === 'radio') {
                const radio = form.querySelector(`[name="${key}"][value="${data[key]}"]`);
                if (radio) radio.checked = true;
            } else {
                field.value = data[key];
            }
        }
    });
    console.log('✅ تم استرجاع بيانات النموذج');
}

/**
 * Debounce function - تأخير التنفيذ
 */
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

/**
 * مثال على استخدام Cookie Manager في نموذج متعدد الخطوات
 */
export function initializeMultiStepForm() {
    const steps = document.querySelectorAll('.form-step');
    if (steps.length === 0) return;

    console.log('📋 تهيئة نموذج متعدد الخطوات');

    let currentStep = 0;

    // استرجاع آخر خطوة
    const savedStep = QuoteSession.getQuoteData();
    if (savedStep && savedStep.current_step) {
        currentStep = parseInt(savedStep.current_step);
    }

    // حفظ الخطوة الحالية
    function saveCurrentStep(stepNumber) {
        QuoteSession.saveStep('current_step', stepNumber);
    }

    // إضافة معالجات للأزرار
    document.querySelectorAll('.next-step').forEach(btn => {
        btn.addEventListener('click', () => {
            currentStep++;
            saveCurrentStep(currentStep);
            showStep(currentStep);
        });
    });

    document.querySelectorAll('.prev-step').forEach(btn => {
        btn.addEventListener('click', () => {
            currentStep--;
            saveCurrentStep(currentStep);
            showStep(currentStep);
        });
    });

    function showStep(step) {
        steps.forEach((s, i) => {
            s.style.display = i === step ? 'block' : 'none';
        });
    }

    // عرض الخطوة المحفوظة
    showStep(currentStep);
}

// يمكن استدعاء هذه الدوال في app.js أو في صفحات Blade محددة
