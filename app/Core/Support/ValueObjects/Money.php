<?php

namespace App\Core\Support\ValueObjects;

/**
 * Monetary value in SAR. Avoids float precision issues.
 */
class Money
{
    /** Amount stored in halalas (integer cents). */
    public int $halalas;

    private function __construct(int $halalas)
    {
        $this->halalas = $halalas;
    }

    /**
     * Create from riyals (float/string).
     */
    public static function fromRiyals(float|string $amount): self
    {
        return new self((int) round((float) $amount * 100));
    }

    /**
     * Create from halalas (integer).
     */
    public static function fromHalalas(int $amount): self
    {
        return new self($amount);
    }

    /**
     * Zero value.
     */
    public static function zero(): self
    {
        return new self(0);
    }

    /**
     * Return value in riyals.
     */
    public function toRiyals(): float
    {
        return $this->halalas / 100;
    }

    /**
     * Formatted display with currency symbol.
     */
    public function formatted(): string
    {
        return number_format($this->toRiyals(), 2) . ' ريال';
    }

    /**
     * Math helpers.
     */
    public function add(Money $other): self
    {
        return new self($this->halalas + $other->halalas);
    }

    public function subtract(Money $other): self
    {
        return new self($this->halalas - $other->halalas);
    }

    public function multiplyBy(float $factor): self
    {
        return new self((int) round($this->halalas * $factor));
    }

    public function isZero(): bool
    {
        return $this->halalas === 0;
    }

    public function isGreaterThan(Money $other): bool
    {
        return $this->halalas > $other->halalas;
    }

    public function __toString(): string
    {
        return $this->formatted();
    }
}
