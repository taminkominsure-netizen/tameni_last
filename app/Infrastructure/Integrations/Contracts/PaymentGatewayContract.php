<?php

namespace App\Infrastructure\Integrations\Contracts;

use App\Domains\Payment\DTO\PaymentRequestDTO;
use App\Domains\Payment\DTO\PaymentResponseDTO;

/**
 * Payment Gateway Contract
 *
 * Interface for all payment gateway implementations.
 * Allows easy swapping between providers (Hyperpay, Tabby, etc.)
 */
interface PaymentGatewayContract
{
    /**
     * Initiate a new payment
     */
    public function initiate(PaymentRequestDTO $request): PaymentResponseDTO;

    /**
     * Verify payment status
     */
    public function verify(string $transactionId): PaymentResponseDTO;

    /**
     * Process refund
     */
    public function refund(string $transactionId, float $amount): PaymentResponseDTO;

    /**
     * Get transaction status
     */
    public function getTransactionStatus(string $transactionId): string;
}
