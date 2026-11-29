<?php

namespace Tests\Feature\Domains\Motor;

use App\Core\Support\Enums\QuoteStep;
use App\Domains\Motor\Actions\SubmitStepThree;
use App\Domains\Motor\Events\QuoteStepCompleted;
use App\Models\Client;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

final class SubmitStepThreeActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_updates_existing_client_service(): void
    {
        Event::fake([QuoteStepCompleted::class]);

        $service = Service::factory()->create();
        $client = Client::factory()->create([
            'national_number' => '1234567890',
        ]);
        $action = new SubmitStepThree();

        $data = [
            'client_id'       => $client->id,
            'national_number' => '1234567890',
            'service_id'      => $service->id,
        ];

        $result = $action->execute($data, '127.0.0.1');

        $this->assertEquals(QuoteStep::SELECT_PROVIDER->value, $result->end_point);
        $this->assertEquals($service->id, $result->service_id);

        Event::assertDispatched(QuoteStepCompleted::class, function ($event) use ($client) {
            return $event->client->id === $client->id && $event->stepNumber === 3;
        });
    }

    public function test_creates_new_client_for_external_flow(): void
    {
        Event::fake([QuoteStepCompleted::class]);

        // Create service with id=16 (default external service)
        Service::factory()->create(['id' => 16]);

        $action = new SubmitStepThree();

        $data = [
            'client_id'       => 999999,
            'national_number' => '9876543210',
            'serial_number'   => '12345678',
            'mobile_number'   => '0512345678',
            'year'            => 2023,
        ];

        $result = $action->execute($data, '192.168.1.1');

        $this->assertEquals('9876543210', $result->national_number);
        $this->assertEquals('12345678', $result->serial_number);
        $this->assertEquals(50, $result->insurance_type);
        $this->assertEquals('192.168.1.1', $result->ip);

        Event::assertDispatched(QuoteStepCompleted::class);
    }
}
