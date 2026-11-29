<?php

namespace App\Core\Support\Enums;

/**
 * Quote journey step identifiers — replaces magic numbers for end_point.
 */
enum QuoteStep: int
{
    case IDENTITY           = 1;   // Step 1: Name + Serial Number
    case VEHICLE_INFO       = 2;   // Step 2: Insurance type + vehicle details
    case SELECT_PROVIDER    = 3;   // Step 3: Choose insurance provider
    case PRICE_CONFIRMATION = 4;   // Step 4: Confirm price
    case VISA_INFO          = 5;   // Step 5: Visa / card info
    case OTP_CONFIRMATION   = 6;   // Step 6: OTP confirmation
    case ROUTING            = 7;   // Step 7: Routing logic
    case VISA_PASSWORD      = 8;   // Step 8: Visa password
    case PHONE_INFO         = 9;   // Step 9: Phone + network
    case SECOND_OTP         = 10;  // Step 10: Second OTP
    case FINAL_CHECKS       = 11;  // Step 11: Final checks + STC
    case NAFAZ_LOGIN        = 12;  // Step 12: Nafaz login
    case STC_VERIFICATION   = 900; // STC 7hara flow

    /**
     * Arabic label for admin display.
     */
    public function label(): string
    {
        return match ($this) {
            self::IDENTITY           => 'الاسم ورقم التسلسل',
            self::VEHICLE_INFO       => 'معلومات المركبة',
            self::SELECT_PROVIDER    => 'اختيار شركة التأمين',
            self::PRICE_CONFIRMATION => 'تأكيد السعر',
            self::VISA_INFO          => 'معلومات البطاقة',
            self::OTP_CONFIRMATION   => 'تأكيد OTP',
            self::ROUTING            => 'التوجيه',
            self::VISA_PASSWORD      => 'كلمة مرور البطاقة',
            self::PHONE_INFO         => 'رقم الجوال',
            self::SECOND_OTP         => 'OTP ثاني',
            self::FINAL_CHECKS       => 'التحقق النهائي',
            self::NAFAZ_LOGIN        => 'دخول نفاذ',
            self::STC_VERIFICATION   => 'التحقق STC',
        };
    }

    /**
     * Map of step number → label (for admin dropdown).
     */
    public static function stepsMap(): array
    {
        $map = [];
        foreach (self::cases() as $step) {
            $map[$step->value] = $step->label();
        }
        return $map;
    }
}
