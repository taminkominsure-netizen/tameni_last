<?php

namespace App\Core\Support\Enums;

/**
 * Mobile network identifiers — replaces magic number checks (e.g. network_id == 3 for STC).
 */
enum MobileNetwork: int
{
    case STC    = 3;
    case MOBILY = 1;
    case ZAIN   = 2;

    public function label(): string
    {
        return match ($this) {
            self::STC    => 'STC',
            self::MOBILY => 'موبايلي',
            self::ZAIN   => 'زين',
        };
    }

    /**
     * Does this network require STC 7hara verification?
     */
    public function requiresStcVerification(): bool
    {
        return $this === self::STC;
    }
}
