<?php

namespace Tests\Feature\Domains\Motor;

use App\Core\Support\Enums\QuoteStep;
use App\Domains\Motor\Actions\SubmitStepTwo;
use App\Domains\Motor\Events\QuoteStepCompleted;
use App\Models\Client;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

final class SubmitStepTwoActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_saves_vehicle_info_and_dispatches_event(): void
    {
        Event::fake([QuoteStepCompleted::class]);

        $client = Client::factory()->create();
        $action = new SubmitStepTwo();

        $data = [
            'insurance_type'      => 1,
            'contract_started_at' => '2026-03-01',
            'use_car_for'         => 'personal',
            'repair_in'           => 'agency',
            'car_made_at'         => 2023,
            'estimated_car_value' => 80000,
            'car_type'            => 'sedan',
        ];

        $result = $action->execute($client, $data);

        $this->assertEquals(QuoteStep::VEHICLE_INFO->value, $result->end_point);
        $this->assertEquals(1, $result->insurance_type);
        $this->assertEquals('2026-03-01', $result->contract_started_at);
        $this->assertEquals('personal', $result->use_car_for);
        $this->assertEquals(2023, $result->car_made_at);

        Event::assertDispatched(QuoteStepCompleted::class, function ($event) use ($client) {
            return $event->client->id === $client->id && $event->stepNumber === 2;
        });
    }
}
