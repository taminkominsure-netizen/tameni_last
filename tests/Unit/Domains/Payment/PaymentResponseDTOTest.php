<?php

namespace Tests\Unit\Domains\Payment;

use App\Domains\Payment\DTO\PaymentResponseDTO;
use PHPUnit\Framework\TestCase;

/**
 * Payment Response DTO Test
 */
final class PaymentResponseDTOTest extends TestCase
{
    public function test_creates_success_response(): void
    {
        $response = PaymentResponseDTO::success(
            transactionId: 'TXN-123',
            referenceId: 'REF-456',
            status: 'completed',
            redirectUrl: 'https://example.com/payment'
        );

        $this->assertTrue($response->success);
        $this->assertEquals('TXN-123', $response->transactionId);
        $this->assertEquals('completed', $response->status);
        $this->assertNull($response->errorMessage);
    }

    public function test_creates_failure_response(): void
    {
        $response = PaymentResponseDTO::failure('Payment declined');

        $this->assertFalse($response->success);
        $this->assertEquals('Payment declined', $response->errorMessage);
        $this->assertNull($response->transactionId);
    }

    public function test_converts_to_array(): void
    {
        $response = PaymentResponseDTO::success(
            transactionId: 'TXN-123',
            referenceId: 'REF-456',
            status: 'completed'
        );

        $array = $response->toArray();

        $this->assertIsArray($array);
        $this->assertTrue($array['success']);
        $this->assertEquals('TXN-123', $array['transaction_id']);
    }
}
