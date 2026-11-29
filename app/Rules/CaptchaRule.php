<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * التحقق من صحة رمز Captcha
 * 
 * - التحقق يتم بالكامل في الـ Frontend (JavaScript)
 * - هذا الـ Rule يتحقق فقط من وجود القيمة (not empty)
 * - الـ Frontend يتحقق من صحة الرمز قبل الإرسال
 */
class CaptchaRule implements ValidationRule
{
    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // التحقق من وجود القيمة فقط
        // الفحص الفعلي يتم في JavaScript قبل إرسال النموذج
        if (empty($value)) {
            $fail('رمز التحقق مطلوب.');
            return;
        }

        // ملاحظة: يمكن إضافة تحقق إضافي هنا إذا تم تخزين الـ Captcha في Session
        // حالياً، الاعتماد على JavaScript validation
    }
}
