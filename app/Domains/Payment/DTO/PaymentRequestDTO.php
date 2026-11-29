<?php

namespace App\Domains\Payment\DTO;

/**
 * Payment Request DTO
 *
 * Encapsulates payment initiation data
 */
class PaymentRequestDTO
{
    public function __construct(
        public readonly int $clientId,
        public readonly float $amount,
        public readonly string $currency = 'SAR',
        public readonly ?string $paymentMethod = null,
        public readonly ?string $returnUrl = null,
        public readonly ?string $cancelUrl = null,
        public readonly ?array $metadata = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            clientId: $data['client_id'],
            amount: (float) $data['amount'],
            currency: $data['currency'] ?? 'SAR',
            paymentMethod: $data['payment_method'] ?? null,
            returnUrl: $data['return_url'] ?? null,
            cancelUrl: $data['cancel_url'] ?? null,
            metadata: $data['metadata'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'client_id' => $this->clientId,
            'amount' => $this->amount,
            'currency' => $this->currency,
            'payment_method' => $this->paymentMethod,
            'return_url' => $this->returnUrl,
            'cancel_url' => $this->cancelUrl,
            'metadata' => $this->metadata,
        ];
    }
}
