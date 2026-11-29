<?php

namespace App\Core\Support\Enums;

/**
 * Insurance types — replaces legacy define() constants in bootstrap/constants.php.
 *
 * TAMEEB_DD_ELGHER → TPL (Third Party Liability)
 * TAMEEB_SHAMEL    → COMPREHENSIVE
 */
enum InsuranceType: int
{
    case TPL = 1;            // تأمين ضد الغير
    case COMPREHENSIVE = 2;  // تأمين شامل

    /**
     * Arabic label for display.
     */
    public function label(): string
    {
        return match ($this) {
            self::TPL           => 'تأمين ضد الغير',
            self::COMPREHENSIVE => 'تأمين شامل',
        };
    }

    /**
     * Price column name on the services table.
     */
    public function priceColumn(): string
    {
        return match ($this) {
            self::TPL           => 'price_against_other',
            self::COMPREHENSIVE => 'price_general',
        };
    }

    /**
     * Try to resolve from a raw value (supports legacy "50" fallback).
     */
    public static function fromLegacy(int $value): self
    {
        return match ($value) {
            1  => self::TPL,
            2  => self::COMPREHENSIVE,
            50 => self::TPL, // legacy default
            default => self::TPL,
        };
    }
}
