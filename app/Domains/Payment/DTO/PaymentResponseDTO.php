<?php

namespace App\Domains\Payment\DTO;

/**
 * Payment Response DTO
 *
 * Encapsulates payment gateway response data
 */
class PaymentResponseDTO
{
    public function __construct(
        public readonly bool $success,
        public readonly ?string $transactionId = null,
        public readonly ?string $referenceId = null,
        public readonly ?string $status = null,
        public readonly ?string $redirectUrl = null,
        public readonly ?string $errorMessage = null,
        public readonly ?array $rawResponse = null,
    ) {}

    public static function success(
        string $transactionId,
        string $referenceId,
        string $status,
        ?string $redirectUrl = null,
        ?array $rawResponse = null
    ): self {
        return new self(
            success: true,
            transactionId: $transactionId,
            referenceId: $referenceId,
            status: $status,
            redirectUrl: $redirectUrl,
            rawResponse: $rawResponse,
        );
    }

    public static function failure(string $errorMessage, ?array $rawResponse = null): self
    {
        return new self(
            success: false,
            errorMessage: $errorMessage,
            rawResponse: $rawResponse,
        );
    }

    public function toArray(): array
    {
        return [
            'success' => $this->success,
            'transaction_id' => $this->transactionId,
            'reference_id' => $this->referenceId,
            'status' => $this->status,
            'redirect_url' => $this->redirectUrl,
            'error_message' => $this->errorMessage,
            'raw_response' => $this->rawResponse,
        ];
    }
}
