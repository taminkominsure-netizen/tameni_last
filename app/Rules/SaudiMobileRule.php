<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * التحقق من صحة رقم الجوال السعودي
 * 
 * - يبدأ بـ 5
 * - بعده 8 أرقام (إجمالي 9 أرقام)
 * - صيغة: 5XXXXXXXX
 */
class SaudiMobileRule implements ValidationRule
{
    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // التحقق من الصيغة: 5 ثم 8 أرقام
        if (!preg_match('/^5\d{8}$/', $value)) {
            $fail('رقم :attribute يجب أن يكون رقم جوال سعودي صحيح (يبدأ بـ 5 ثم 8 أرقام).');
            return;
        }
    }
}
