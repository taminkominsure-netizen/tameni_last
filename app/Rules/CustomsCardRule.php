<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * التحقق من صحة رقم الهيكل VIN (Vehicle Identification Number)
 * 
 * - 17 حرف بالضبط
 * - أحرف A-Z وأرقام 0-9 فقط
 * - لا يحتوي على I, O, Q (حسب معيار VIN الدولي)
 */
class CustomsCardRule implements ValidationRule
{
    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // التحقق من الطول (17 حرف بالضبط)
        if (strlen($value) !== 17) {
            $fail('رقم :attribute يجب أن يكون 17 حرفاً بالضبط.');
            return;
        }

        // التحقق من صيغة VIN (A-HJ-NPR-Z و 0-9 فقط، بدون I,O,Q)
        if (!preg_match('/^[A-HJ-NPR-Z0-9]{17}$/i', $value)) {
            $fail('رقم :attribute غير صحيح. يجب أن يحتوي على أحرف وأرقام فقط (17 خانة).');
            return;
        }
    }
}
