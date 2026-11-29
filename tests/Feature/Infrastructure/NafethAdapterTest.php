<?php

namespace Tests\Feature\Infrastructure;

use App\Infrastructure\Integrations\Nafeth\NafethAdapter;
use App\Shared\Exceptions\IntegrationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * Tests for the NafethAdapter identity verification service.
 * Uses Http::fake() to mock external API calls.
 */
final class NafethAdapterTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Config::set('services.nafeth.url', 'https://test.nafeth.sa');
        Config::set('services.nafeth.api_key', 'test_api_key');
        Config::set('services.nafeth.timeout', 10);
    }

    public function test_authenticate_returns_transaction_data(): void
    {
        Http::fake([
            'test.nafeth.sa/*' => Http::response([
                'transaction_id' => 'txn_123',
                'status' => 'pending',
                'message' => 'OTP sent',
            ], 200),
        ]);

        $adapter = new NafethAdapter();
        $result = $adapter->authenticate('1234567890', '1990-01-15');

        $this->assertEquals('txn_123', $result['transaction_id']);
        $this->assertEquals('pending', $result['status']);

        Http::assertSent(function ($request) {
            return str_contains($request->url(), 'authenticate')
                && $request->hasHeader('Authorization', 'Bearer test_api_key');
        });
    }

    public function test_authenticate_throws_on_http_error(): void
    {
        Http::fake([
            'test.nafeth.sa/*' => Http::response([], 500),
        ]);

        $this->expectException(IntegrationException::class);

        $adapter = new NafethAdapter();
        $adapter->authenticate('1234567890', '1990-01-15');
    }

    public function test_send_otp_returns_true_on_success(): void
    {
        Http::fake([
            'test.nafeth.sa/*' => Http::response(['sent' => true], 200),
        ]);

        $adapter = new NafethAdapter();
        $result = $adapter->sendOTP('txn_123', '0501234567');

        $this->assertTrue($result);
    }

    public function test_send_otp_returns_false_on_failure(): void
    {
        Http::fake([
            'test.nafeth.sa/*' => Http::response([], 500),
        ]);

        $adapter = new NafethAdapter();
        $result = $adapter->sendOTP('txn_123', '0501234567');

        $this->assertFalse($result);
    }

    public function test_verify_otp_returns_true_when_verified(): void
    {
        Http::fake([
            'test.nafeth.sa/*' => Http::response(['verified' => true], 200),
        ]);

        $adapter = new NafethAdapter();
        $result = $adapter->verifyOTP('txn_123', '1234');

        $this->assertTrue($result);
    }

    public function test_verify_otp_returns_false_when_invalid(): void
    {
        Http::fake([
            'test.nafeth.sa/*' => Http::response(['verified' => false], 200),
        ]);

        $adapter = new NafethAdapter();
        $result = $adapter->verifyOTP('txn_123', '0000');

        $this->assertFalse($result);
    }

    public function test_verify_otp_returns_false_on_error(): void
    {
        Http::fake([
            'test.nafeth.sa/*' => Http::response([], 500),
        ]);

        $adapter = new NafethAdapter();
        $result = $adapter->verifyOTP('txn_123', '1234');

        $this->assertFalse($result);
    }

    public function test_get_user_info_returns_data(): void
    {
        Http::fake([
            'test.nafeth.sa/*' => Http::response([
                'name' => 'أحمد محمد',
                'national_id' => '1234567890',
                'birth_date' => '1990-01-15',
            ], 200),
        ]);

        $adapter = new NafethAdapter();
        $result = $adapter->getUserInfo('txn_123');

        $this->assertEquals('أحمد محمد', $result['name']);
        $this->assertEquals('1234567890', $result['national_id']);
    }

    public function test_get_user_info_returns_empty_array_on_error(): void
    {
        Http::fake([
            'test.nafeth.sa/*' => Http::response([], 500),
        ]);

        $adapter = new NafethAdapter();
        $result = $adapter->getUserInfo('txn_123');

        $this->assertEmpty($result);
    }
}
