<?php

namespace App\Domains\Pricing\DTO;

use App\Core\Support\ValueObjects\Money;

/**
 * Result of a pricing calculation.
 */
class PricingResultDTO
{
    public function __construct(
        public readonly float $basePremium,
        public readonly float $discountAmount,
        public readonly float $finalPremium,
        public readonly array $installments = [],
        public readonly ?string $discountReason = null,
    ) {}

    /**
     * Create with no discount.
     */
    public static function withoutDiscount(float $basePremium): self
    {
        return new self(
            basePremium: $basePremium,
            discountAmount: 0,
            finalPremium: $basePremium,
        );
    }

    /**
     * Formatted final price.
     */
    public function formattedPrice(): string
    {
        return number_format($this->finalPremium, 2) . ' ريال';
    }

    /**
     * Does this quote support installments?
     */
    public function supportsInstallments(): bool
    {
        return $this->finalPremium >= 1000;
    }

    /**
     * Get available installment options.
     */
    public function getInstallmentOptions(): array
    {
        if ($this->finalPremium >= 3000) {
            return [3, 4, 6, 9];
        } elseif ($this->finalPremium >= 1000) {
            return [3, 4];
        }
        return [];
    }
}
