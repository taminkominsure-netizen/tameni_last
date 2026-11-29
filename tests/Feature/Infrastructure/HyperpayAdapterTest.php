<?php

namespace Tests\Feature\Infrastructure;

use App\Domains\Payment\DTO\PaymentRequestDTO;
use App\Infrastructure\Integrations\Hyperpay\HyperpayAdapter;
use App\Shared\Exceptions\IntegrationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * Tests for the HyperpayAdapter payment gateway.
 * Uses Http::fake() to mock external API calls.
 */
final class HyperpayAdapterTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Config::set('services.hyperpay.url', 'https://test.hyperpay.com');
        Config::set('services.hyperpay.entity_id', 'test_entity');
        Config::set('services.hyperpay.access_token', 'test_token');
    }

    public function test_initiate_payment_returns_success_response(): void
    {
        Http::fake([
            'https://test.hyperpay.com/*' => Http::response([
                'id' => 'checkout_123',
                'result' => ['code' => '000.200.100', 'description' => 'pending'],
            ], 200),
        ]);

        $adapter = new HyperpayAdapter();
        $request = new PaymentRequestDTO(clientId: 1, amount: 1500.00);

        $response = $adapter->initiate($request);

        $this->assertTrue($response->success);
        $this->assertEquals('checkout_123', $response->transactionId);
        $this->assertEquals('pending', $response->status);
        $this->assertNotNull($response->redirectUrl);

        Http::assertSent(function ($request) {
            return $request->hasHeader('Authorization', 'Bearer test_token')
                && str_contains($request->url(), 'checkouts');
        });
    }

    public function test_initiate_payment_returns_failure_on_error(): void
    {
        Http::fake([
            'https://test.hyperpay.com/*' => Http::response([
                'result' => ['code' => '800.100.100', 'description' => 'Invalid card'],
            ], 200),
        ]);

        $adapter = new HyperpayAdapter();
        $request = new PaymentRequestDTO(clientId: 1, amount: 1500.00);

        $response = $adapter->initiate($request);

        $this->assertFalse($response->success);
        $this->assertEquals('Invalid card', $response->errorMessage);
    }

    public function test_initiate_throws_exception_on_http_error(): void
    {
        Http::fake([
            'https://test.hyperpay.com/*' => Http::response([], 500),
        ]);

        $this->expectException(IntegrationException::class);

        $adapter = new HyperpayAdapter();
        $request = new PaymentRequestDTO(clientId: 1, amount: 1500.00);

        $adapter->initiate($request);
    }

    public function test_verify_payment_returns_success_on_valid_code(): void
    {
        Http::fake([
            'https://test.hyperpay.com/*' => Http::response([
                'id' => 'pay_123',
                'result' => ['code' => '000.000.000', 'description' => 'Transaction succeeded'],
            ], 200),
        ]);

        $adapter = new HyperpayAdapter();
        $response = $adapter->verify('checkout_123');

        $this->assertTrue($response->success);
        $this->assertEquals('completed', $response->status);
    }

    public function test_verify_payment_returns_failure_on_failed_code(): void
    {
        Http::fake([
            'https://test.hyperpay.com/*' => Http::response([
                'id' => 'pay_123',
                'result' => ['code' => '800.100.100', 'description' => 'Payment declined'],
            ], 200),
        ]);

        $adapter = new HyperpayAdapter();
        $response = $adapter->verify('checkout_123');

        $this->assertFalse($response->success);
        $this->assertEquals('Payment declined', $response->errorMessage);
    }

    public function test_refund_returns_success(): void
    {
        Http::fake([
            'https://test.hyperpay.com/*' => Http::response([
                'id' => 'refund_123',
                'result' => ['code' => '000.000.000'],
            ], 200),
        ]);

        $adapter = new HyperpayAdapter();
        $response = $adapter->refund('pay_123', 500.00);

        $this->assertTrue($response->success);
        $this->assertEquals('refunded', $response->status);
    }

    public function test_refund_returns_failure_on_error(): void
    {
        Http::fake([
            'https://test.hyperpay.com/*' => Http::response([], 500),
        ]);

        $adapter = new HyperpayAdapter();
        $response = $adapter->refund('pay_123', 500.00);

        $this->assertFalse($response->success);
    }

    public function test_get_transaction_status(): void
    {
        Http::fake([
            'https://test.hyperpay.com/*' => Http::response([
                'id' => 'pay_123',
                'result' => ['code' => '000.100.110', 'description' => 'pending'],
            ], 200),
        ]);

        $adapter = new HyperpayAdapter();
        $status = $adapter->getTransactionStatus('pay_123');

        $this->assertEquals('completed', $status);
    }
}
