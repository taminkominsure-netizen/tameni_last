<?php

namespace Tests\Unit\Domains\Payment;

use App\Domains\Payment\DTO\PaymentRequestDTO;
use PHPUnit\Framework\TestCase;

/**
 * Payment Request DTO Test
 */
final class PaymentRequestDTOTest extends TestCase
{
    public function test_creates_from_array(): void
    {
        $data = [
            'client_id' => 1,
            'amount' => 1500.00,
            'currency' => 'SAR',
            'payment_method' => 'mada',
        ];

        $dto = PaymentRequestDTO::fromArray($data);

        $this->assertEquals(1, $dto->clientId);
        $this->assertEquals(1500.00, $dto->amount);
        $this->assertEquals('SAR', $dto->currency);
        $this->assertEquals('mada', $dto->paymentMethod);
    }

    public function test_converts_to_array(): void
    {
        $dto = new PaymentRequestDTO(
            clientId: 1,
            amount: 1500.00,
            currency: 'SAR',
            paymentMethod: 'mada'
        );

        $array = $dto->toArray();

        $this->assertArrayHasKey('client_id', $array);
        $this->assertArrayHasKey('amount', $array);
        $this->assertArrayHasKey('currency', $array);
        $this->assertEquals(1500.00, $array['amount']);
    }

    public function test_has_default_currency(): void
    {
        $dto = new PaymentRequestDTO(
            clientId: 1,
            amount: 1000.00
        );

        $this->assertEquals('SAR', $dto->currency);
    }
}
