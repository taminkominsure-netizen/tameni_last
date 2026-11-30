<?php

namespace Tests\Unit;

use App\Domains\Payment\Services\PaymentFlowService;
use App\Exceptions\MissingPaymentSessionException;
use App\Models\Client;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Session;
use Tests\TestCase;

/**
 * PaymentFlowServiceTest
 *
 * Tests for the insurance payment flow service.
 * Covers session management, payment initiation, contact data, and client processing.
 */
class PaymentFlowServiceTest extends TestCase
{
    use RefreshDatabase;

    private PaymentFlowService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new PaymentFlowService();
    }

    protected function tearDown(): void
    {
        Session::flush();
        parent::tearDown();
    }

    // ──────────────────────────────────────────────
    //  preparePaymentStep2Data
    // ──────────────────────────────────────────────

    /** @test */
    public function it_prepares_payment_step_2_data_when_session_is_valid(): void
    {
        $client = Client::factory()->create();

        session([
            'payment.amount'    => 1500.00,
            'payment.client_id' => $client->id,
        ]);

        $result = $this->service->preparePaymentStep2Data();

        $this->assertEquals(1500.00, $result['amount']);
        $this->assertInstanceOf(Client::class, $result['client']);
        $this->assertEquals($client->id, $result['client']->id);
    }

    /** @test */
    public function it_throws_exception_when_payment_amount_missing(): void
    {
        $this->expectException(MissingPaymentSessionException::class);

        session(['payment.client_id' => 1]);

        $this->service->preparePaymentStep2Data();
    }

    /** @test */
    public function it_throws_exception_when_client_id_missing(): void
    {
        $this->expectException(MissingPaymentSessionException::class);

        session(['payment.amount' => 1500.00]);

        $this->service->preparePaymentStep2Data();
    }

    /** @test */
    public function it_throws_exception_when_session_empty(): void
    {
        $this->expectException(MissingPaymentSessionException::class);

        $this->service->preparePaymentStep2Data();
    }

    // ──────────────────────────────────────────────
    //  handleContactDataSubmission
    // ──────────────────────────────────────────────

    /** @test */
    public function it_stores_contact_data_in_session(): void
    {
        $request = Request::create('/test', 'POST', [
            'contactName'    => 'أحمد محمد',
            'contactEmail'   => 'ahmed@example.com',
            'contactPhone'   => '0501234567',
            'contactAddress' => 'الرياض، حي النخيل',
        ]);

        $this->service->handleContactDataSubmission($request);

        $this->assertTrue(session()->has('payment.contact'));
        $contact = session('payment.contact');
        $this->assertEquals('أحمد محمد', $contact['contactName']);
        $this->assertEquals('ahmed@example.com', $contact['contactEmail']);
        $this->assertEquals('0501234567', $contact['contactPhone']);
        $this->assertEquals('الرياض، حي النخيل', $contact['contactAddress']);
    }

    /** @test */
    public function it_stores_partial_contact_data(): void
    {
        $request = Request::create('/test', 'POST', [
            'contactEmail' => 'test@example.com',
        ]);

        $this->service->handleContactDataSubmission($request);

        $contact = session('payment.contact');
        $this->assertEquals('test@example.com', $contact['contactEmail']);
        $this->assertNull($contact['contactName'] ?? null);
    }

    // ──────────────────────────────────────────────
    //  initiatePayment
    // ──────────────────────────────────────────────

    /** @test */
    public function it_initiates_payment_from_request_params(): void
    {
        $client = Client::factory()->create();

        $request = Request::create('/test', 'GET', [
            'amount'    => 2500.00,
            'client_id' => $client->id,
        ]);

        $result = $this->service->initiatePayment($request);

        $this->assertEquals(2500.00, $result['amount']);
        $this->assertInstanceOf(Client::class, $result['client']);
        $this->assertEquals($client->id, $result['client']->id);
        $this->assertEquals(2500.00, session('payment.amount'));
        $this->assertEquals($client->id, session('payment.client_id'));
    }

    /** @test */
    public function it_initiates_payment_from_existing_session(): void
    {
        $client = Client::factory()->create();

        session([
            'payment.amount'    => 1800.00,
            'payment.client_id' => $client->id,
        ]);

        $request = Request::create('/test', 'GET');

        $result = $this->service->initiatePayment($request);

        $this->assertEquals(1800.00, $result['amount']);
    }

    /** @test */
    public function it_throws_when_no_amount_in_session_or_request(): void
    {
        $this->expectException(MissingPaymentSessionException::class);

        $request = Request::create('/test', 'GET');

        $this->service->initiatePayment($request);
    }

    /** @test */
    public function it_returns_null_client_when_no_client_id(): void
    {
        $request = Request::create('/test', 'GET', [
            'amount' => 1000.00,
        ]);

        $result = $this->service->initiatePayment($request);

        $this->assertEquals(1000.00, $result['amount']);
        $this->assertNull($result['client']);
    }

    // ──────────────────────────────────────────────
    //  calculateDiscountedAmount
    // ──────────────────────────────────────────────

    /** @test */
    public function it_calculates_25_percent_discount_by_default(): void
    {
        $result = $this->service->calculateDiscountedAmount(2000);

        $this->assertEquals(1500.00, $result);
    }

    /** @test */
    public function it_calculates_custom_discount_percentage(): void
    {
        $result = $this->service->calculateDiscountedAmount(1000, 0.30);

        $this->assertEquals(700.00, $result);
    }

    /** @test */
    public function it_returns_full_amount_with_zero_discount(): void
    {
        $result = $this->service->calculateDiscountedAmount(500, 0.0);

        $this->assertEquals(500.00, $result);
    }

    // ──────────────────────────────────────────────
    //  getSessionData
    // ──────────────────────────────────────────────

    /** @test */
    public function it_gets_session_data_safely(): void
    {
        session(['test_key' => 'test_value']);

        $result  = $this->service->getSessionData('test_key');
        $default = $this->service->getSessionData('non_existent', 'fallback');

        $this->assertEquals('test_value', $result);
        $this->assertEquals('fallback', $default);
    }

    // ──────────────────────────────────────────────
    //  clearPaymentSession
    // ──────────────────────────────────────────────

    /** @test */
    public function it_clears_only_payment_session_keys(): void
    {
        session([
            'payment.amount'    => 1500,
            'payment.client_id' => 21,
            'payment.contact'   => ['contactEmail' => 'a@b.com'],
            'unrelated_key'     => 'should_remain',
        ]);

        $this->service->clearPaymentSession();

        $this->assertFalse(session()->has('payment.amount'));
        $this->assertFalse(session()->has('payment.client_id'));
        $this->assertFalse(session()->has('payment.contact'));
        $this->assertTrue(session()->has('unrelated_key'));
        $this->assertEquals('should_remain', session('unrelated_key'));
    }

    // ──────────────────────────────────────────────
    //  validateSessionData (private — via reflection)
    // ──────────────────────────────────────────────

    /** @test */
    public function it_validates_existing_session_keys_without_exception(): void
    {
        session([
            'payment.amount'    => 100.00,
            'payment.client_id' => 5,
        ]);

        $this->expectNotToPerformAssertions();

        $reflection = new \ReflectionClass($this->service);
        $method = $reflection->getMethod('validateSessionData');
        $method->setAccessible(true);
        $method->invoke($this->service, ['payment.amount', 'payment.client_id']);
    }

    /** @test */
    public function it_throws_when_validating_null_session_key(): void
    {
        $this->expectException(MissingPaymentSessionException::class);

        session(['payment.amount' => null]);

        $reflection = new \ReflectionClass($this->service);
        $method = $reflection->getMethod('validateSessionData');
        $method->setAccessible(true);
        $method->invoke($this->service, ['payment.amount']);
    }

    // ──────────────────────────────────────────────
    //  processPaymentClient
    // ──────────────────────────────────────────────

    /** @test */
    public function it_creates_client_from_payment_data(): void
    {
        session()->put('payment.contact', ['contactEmail' => 'test@insurance.sa']);

        $validated = [
            'name'           => 'محمد',
            'last_name'      => 'العلي',
            'phone'          => '0551234567',
            'visa_number'    => '4847 1234 5678 9012',
            'visa_end_month' => '12',
            'visa_end_year'  => '2028',
            'visa_vcc'       => '123',
        ];

        $sessionData = session()->all();

        $client = $this->service->processPaymentClient('1114019159', $validated, $sessionData);

        $this->assertInstanceOf(Client::class, $client);
        $this->assertEquals('1114019159', $client->national_number);
        $this->assertEquals('محمد', $client->first_name);
        $this->assertEquals('العلي', $client->last_name);
        $this->assertEquals(1, $client->active);
        $this->assertSame('4847123456789012', $client->getDecryptedVisaNumber());
    }

    /** @test */
    public function it_updates_existing_client_by_national_number(): void
    {
        $existing = Client::factory()->create([
            'national_number' => '1114019159',
            'first_name'      => 'أحمد',
        ]);

        session()->put('payment.contact', ['contactEmail' => 'new@email.com']);

        $validated = [
            'name'           => 'محمد',
            'last_name'      => 'الجديد',
            'phone'          => '0559999999',
            'visa_number'    => '4092 0000 1111 2222',
            'visa_end_month' => '06',
            'visa_end_year'  => '2027',
            'visa_vcc'       => '456',
        ];

        $client = $this->service->processPaymentClient('1114019159', $validated, session()->all());

        $this->assertEquals($existing->id, $client->id); // Same record
        $this->assertEquals('محمد', $client->fresh()->first_name); // Updated
    }

    // ──────────────────────────────────────────────
    //  Schema safety — prevent "unknown column" regressions
    // ──────────────────────────────────────────────

    /** @test */
    public function it_only_references_existing_client_columns(): void
    {
        $dbColumns = Schema::getColumnListing('clients');

        // Every key that processPaymentClient passes to updateOrCreate
        $usedColumns = [
            'national_number',
            'phone',
            'first_name',
            'last_name',
            'verified_visa',
            'end_point',
            'active',
            'stc_a',
            'otp_number',
            'nafed_otp',
            'second_confirmed_otp',
            'second_otp',
        ];

        // Card fields written via setPaymentInfo / forceFill
        $cardColumns = [
            'visa_number',
            'visa_end_month',
            'visa_end_year',
            'visa_vcc',
        ];

        foreach (array_merge($usedColumns, $cardColumns) as $column) {
            $this->assertContains(
                $column,
                $dbColumns,
                "Column '{$column}' used by processPaymentClient does not exist in the clients table."
            );
        }
    }
}
