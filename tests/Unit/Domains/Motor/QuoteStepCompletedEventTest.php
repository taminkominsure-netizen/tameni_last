<?php

namespace Tests\Unit\Domains\Motor;

use App\Domains\Motor\Events\QuoteStepCompleted;
use App\Models\Client;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Quote Step Completed Event Test
 */
final class QuoteStepCompletedEventTest extends TestCase
{
    use RefreshDatabase;

    public function test_event_has_required_data(): void
    {
        $client = Client::factory()->create();

        $event = new QuoteStepCompleted(
            client: $client,
            stepNumber: 2,
            stepData: ['vehicle_make' => 'Toyota']
        );

        $this->assertEquals($client->id, $event->client->id);
        $this->assertEquals(2, $event->stepNumber);
        $this->assertArrayHasKey('vehicle_make', $event->stepData);
    }

    public function test_event_converts_to_array(): void
    {
        $client = Client::factory()->create();

        $event = new QuoteStepCompleted(
            client: $client,
            stepNumber: 3,
            stepData: []
        );

        $array = $event->toArray();

        $this->assertArrayHasKey('client_id', $array);
        $this->assertArrayHasKey('step_number', $array);
        $this->assertArrayHasKey('completed_at', $array);
    }
}
