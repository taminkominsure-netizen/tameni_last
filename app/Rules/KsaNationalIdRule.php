<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * التحقق من صحة رقم الهوية/الإقامة السعودي
 * 
 * - يجب أن يكون 10 أرقام
 * - يبدأ بـ 1 (مواطن سعودي) أو 2 (مقيم)
 */
class KsaNationalIdRule implements ValidationRule
{
    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // تحقق من أن القيمة 10 أرقام
        if (!preg_match('/^\d{10}$/', $value)) {
            $fail('رقم :attribute يجب أن يكون 10 أرقام.');
            return;
        }

        // تحقق من أن الرقم يبدأ بـ 1 أو 2
        $firstDigit = (int) $value[0];
        if (!in_array($firstDigit, [1, 2])) {
            $fail('رقم :attribute يجب أن يبدأ بـ 1 (مواطن) أو 2 (مقيم).');
            return;
        }
    }
}
