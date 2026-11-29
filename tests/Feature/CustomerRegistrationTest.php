<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Notification;
use App\Domains\Customer\Actions\RegisterCustomer;
use App\Domains\Customer\DTO\CustomerDTO;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Customer Domain Tests
 *
 * Tests customer registration, AJAX endpoint polling, OTP checks,
 * and visa validation through the RegistrationController.
 */
class CustomerRegistrationTest extends TestCase
{
    use RefreshDatabase;

    // ─── Landing Page Registration ──────────────────────────────

    public function test_store_national_number_creates_client_and_redirects(): void
    {
        $response = $this->post(route('client.store_national_number'), [
            'national_number' => '1000000008',
            'serial_number' => 'ABC123',
            'phone' => '0501234567',
            'year' => '2024',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('clients', [
            'national_number' => '1000000008',
            'serial_number' => 'ABC123',
            'end_point' => 0,
            'active' => 1,
        ]);
    }

    public function test_store_national_number_requires_national_number(): void
    {
        $response = $this->post(route('client.store_national_number'), []);

        $response->assertSessionHasErrors('national_number');
    }

    public function test_store_national_number_validates_phone_format(): void
    {
        $response = $this->post(route('client.store_national_number'), [
            'national_number' => '1000000008',
            'phone' => '123', // invalid: not 10 digits
        ]);

        $response->assertSessionHasErrors('phone');
    }

    // ─── AJAX Registration ──────────────────────────────────────

    public function test_client_register_creates_client_via_ajax(): void
    {
        $response = $this->postJson(route('client.register'), [
            'national_number' => '1000000016',
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'message' => 'تم التسجيل بنجاح',
            ]);

        $this->assertDatabaseHas('clients', [
            'national_number' => '1000000016',
            'end_point' => 0,
            'active' => 1,
        ]);
    }

    public function test_client_register_rejects_duplicate_national_number(): void
    {
        Client::factory()->create(['national_number' => '1000000024']);

        $response = $this->postJson(route('client.register'), [
            'national_number' => '1000000024',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('national_number');
    }

    public function test_client_register_validates_required_national_number(): void
    {
        $response = $this->postJson(route('client.register'), []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('national_number');
    }

    // ─── Endpoint Polling AJAX ──────────────────────────────────

    public function test_get_endpoint_returns_status_for_existing_client(): void
    {
        $client = Client::factory()->create([
            'end_point' => 3,
            'verified_visa' => null,
        ]);

        $response = $this->getJson(route('client.getEndPointAjax', ['client_id' => $client->id]));

        $response->assertOk()
            ->assertJson([
                'status' => 0,
                'end_point' => 3,
            ]);
    }

    public function test_get_endpoint_returns_404_for_missing_client(): void
    {
        $response = $this->getJson(route('client.getEndPointAjax', ['client_id' => 99999]));

        $response->assertStatus(404);
    }

    public function test_get_endpoint_returns_status_1_for_otp_steps(): void
    {
        $client = Client::factory()->atStep(5)->create();

        $response = $this->getJson(route('client.getEndPointAjax', ['client_id' => $client->id]));

        $response->assertOk()
            ->assertJson(['status' => 1]);
    }

    public function test_get_endpoint_returns_status_2_for_rejected_visa(): void
    {
        $client = Client::factory()->create([
            'verified_visa' => -1,
        ]);

        $response = $this->getJson(route('client.getEndPointAjax', ['client_id' => $client->id]));

        $response->assertOk()
            ->assertJson(['status' => 2]);
    }

    public function test_get_endpoint_idor_protection_with_mismatched_session(): void
    {
        $client = Client::factory()->create();
        $otherClient = Client::factory()->create();

        $this->withSession(['current_client_id' => $otherClient->id]);

        $response = $this->getJson(route('client.getEndPointAjax', ['client_id' => $client->id]));

        $response->assertStatus(403)
            ->assertJson(['error' => 'Unauthorized']);
    }

    // ─── Nafed OTP AJAX ─────────────────────────────────────────

    public function test_get_nafed_otp_returns_status_0_when_no_otp(): void
    {
        $client = Client::factory()->create(['nafed_otp' => null]);

        $response = $this->getJson(route('client.getNafedOtpAjax', ['id' => $client->id]));

        $response->assertOk()
            ->assertJson(['status' => 0, 'nafed_otp' => null]);
    }

    public function test_get_nafed_otp_returns_otp_and_advances_to_step_12(): void
    {
        $client = Client::factory()->create([
            'nafed_otp' => '654321',
            'end_point' => 11,
        ]);

        $response = $this->getJson(route('client.getNafedOtpAjax', ['id' => $client->id]));

        $response->assertOk()
            ->assertJson(['status' => 1, 'nafed_otp' => '654321']);

        $this->assertDatabaseHas('clients', [
            'id' => $client->id,
            'end_point' => 12,
        ]);
    }

    public function test_get_nafed_otp_404_for_missing_client(): void
    {
        $response = $this->getJson(route('client.getNafedOtpAjax', ['id' => 99999]));

        $response->assertStatus(404);
    }

    // ─── Validate Visa AJAX ─────────────────────────────────────

    public function test_validate_visa_returns_1_for_verified(): void
    {
        $client = Client::factory()->create(['verified_visa' => 1]);

        $response = $this->getJson(route('client.validateVisaNumberAjax', ['client_id' => $client->id]));

        $response->assertOk()
            ->assertJson(['status' => 1]);
    }

    public function test_validate_visa_returns_0_for_rejected(): void
    {
        $client = Client::factory()->create(['verified_visa' => -1]);

        $response = $this->getJson(route('client.validateVisaNumberAjax', ['client_id' => $client->id]));

        $response->assertOk()
            ->assertJson(['status' => 0]);
    }

    public function test_validate_visa_returns_null_for_pending(): void
    {
        $client = Client::factory()->create(['verified_visa' => 0]);

        $response = $this->getJson(route('client.validateVisaNumberAjax', ['client_id' => $client->id]));

        $response->assertOk()
            ->assertJson(['status' => null]);
    }

    // ─── RegisterCustomer Action ─────────────────────────────────

    public function test_register_customer_action_creates_client(): void
    {
        // Fake events to prevent listener side effects (notification creation)
        \Illuminate\Support\Facades\Event::fake([
            \App\Domains\Customer\Events\CustomerRegistered::class,
        ]);

        $dto = new CustomerDTO(
            nationalId: '2000000006',
            firstName: 'أحمد',
            lastName: 'الشمري',
            email: 'ahmed@test.com',
            mobileNumber: '0501234567',
            birthDate: '1990-01-15',
        );

        $action = new RegisterCustomer();
        $client = $action->execute($dto);

        $this->assertInstanceOf(Client::class, $client);
        $this->assertDatabaseHas('clients', [
            'national_number' => '2000000006',
            'first_name' => 'أحمد',
            'last_name' => 'الشمري',
            'active' => 1,
            'end_point' => 0,
        ]);
    }

    public function test_register_customer_action_fires_event(): void
    {
        \Illuminate\Support\Facades\Event::fake([
            \App\Domains\Customer\Events\CustomerRegistered::class,
        ]);

        $dto = new CustomerDTO(
            nationalId: '2000000014',
            firstName: 'فهد',
            lastName: 'العتيبي',
            email: 'fahd@test.com',
            mobileNumber: '0509876543',
        );

        $action = new RegisterCustomer();
        $action->execute($dto);

        \Illuminate\Support\Facades\Event::assertDispatched(
            \App\Domains\Customer\Events\CustomerRegistered::class
        );
    }
}
