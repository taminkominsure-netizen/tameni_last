<?php

namespace Tests\Feature\Domains\Customer;

use App\Domains\Customer\Actions\RegisterCustomer;
use App\Domains\Customer\DTO\CustomerDTO;
use App\Domains\Customer\Events\CustomerRegistered;
use App\Models\Client;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

/**
 * Feature tests for customer registration action.
 */
final class RegisterCustomerActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_registers_new_customer(): void
    {
        Event::fake([CustomerRegistered::class]);

        $dto = new CustomerDTO(
            nationalId: '1234567890',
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
            'national_number' => '1234567890',
            'first_name' => 'أحمد',
            'last_name' => 'الشمري',
            'active' => 1,
            'end_point' => 0,
        ]);

        Event::assertDispatched(CustomerRegistered::class, function ($event) use ($client) {
            return $event->client->id === $client->id;
        });
    }

    public function test_creates_client_with_minimal_data(): void
    {
        Event::fake([CustomerRegistered::class]);

        $dto = new CustomerDTO(
            nationalId: '9876543210',
            firstName: 'عمر',
        );

        $action = new RegisterCustomer();
        $client = $action->execute($dto);

        $this->assertEquals('9876543210', $client->national_number);
        $this->assertEquals('عمر', $client->first_name);
        $this->assertEquals(1, $client->active);
        $this->assertEquals(0, $client->end_point);
    }

    public function test_dispatches_customer_registered_event(): void
    {
        Event::fake([CustomerRegistered::class]);

        $dto = CustomerDTO::fromArray([
            'national_id' => '1111111111',
            'first_name' => 'خالد',
        ]);

        $action = new RegisterCustomer();
        $action->execute($dto);

        Event::assertDispatched(CustomerRegistered::class, function ($event) {
            return $event->client->national_number === '1111111111'
                && $event->registrationChannel === 'web';
        });
    }
}
