<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * التحقق من صحة رقم VIN (الرقم التسلسلي للمركبة)
 * 
 * - لا يحتوي على الحروف I, O, Q (معيار عالمي لتجنب التشابه)
 * - يتبع صيغة [A-HJ-NPR-Z0-9]
 */
class VinNumberRule implements ValidationRule
{
    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // التحقق من أن القيمة تحتوي على أحرف وأرقام فقط (بدون I, O, Q)
        if (!preg_match('/^[A-HJ-NPR-Z0-9]{5,17}$/i', $value)) {
            $fail('رقم :attribute يجب أن يكون من 5 إلى 17 حرفاً/رقماً (بدون I, O, Q).');
            return;
        }

        // التحقق الإضافي: يجب أن يحتوي على رقم واحد على الأقل
        if (!preg_match('/\d/', $value)) {
            $fail('رقم :attribute يجب أن يحتوي على رقم واحد على الأقل.');
            return;
        }

        // ملاحظة: التحقق الكامل من VIN يتطلب خوارزمية معقدة (checksum)
        // هنا نكتفي بالتحقق من الصيغة الأساسية
    }
}
