<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class SaudiNationalId implements ValidationRule
{
    private const ERROR_MSG = 'رقم الهوية غير صحيح. تأكد أنه 10 أرقام ويبدأ بـ 1 أو 2';
    private bool $verifyWithYakeen = false;

    /**
     * Validate a Saudi National ID using Mod-10 checksum.
     *
     * Rules:
     * - Must be exactly 10 digits
     * - Must start with 1 (citizen) or 2 (resident)
     * - Must pass Luhn/Mod-10 checksum (community standard)
     */

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $id = preg_replace('/\D/', '', (string) $value);

        // ──── Layer 1: Length ────
        if (strlen($id) !== 10) {
            $fail(self::ERROR_MSG);
            return;
        }

        // ──── Layer 2: Prefix (1 = citizen, 2 = resident) ────
        $first = $id[0];
        if ($first !== '1' && $first !== '2') {
            $fail(self::ERROR_MSG);
            return;
        }

        // ──── Layer 3: Mod-10 checksum — community standard ────
        // Ref: https://gist.github.com/daif/9e49317878517d16742cecd28f2c31d4
        $sum = 0;
        for ($i = 0; $i < 10; $i++) {
            $d = intval($id[$i]);
            if ($i % 2 === 0) { // 0-based even positions (1st,3rd,5th,7th,9th digit)
                $d *= 2;
                if ($d > 9) {
                    $d -= 9;
                }
            }
            $sum += $d;
        }

        if ($sum % 10 !== 0) {
            $fail(self::ERROR_MSG);
            return;
        }
    }
}
