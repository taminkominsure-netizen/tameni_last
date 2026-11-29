<?php

namespace Tests\Feature\Domains\Motor;

use App\Core\Support\Enums\QuoteStep;
use App\Domains\Motor\Actions\SubmitStepSeven;
use App\Domains\Motor\Events\QuoteStepCompleted;
use App\Models\Client;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

final class SubmitStepSevenActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_routes_to_step_six_when_on_visa_info(): void
    {
        Event::fake([QuoteStepCompleted::class]);

        $client = Client::factory()->create([
            'end_point' => QuoteStep::VISA_INFO->value,
        ]);
        $action = new SubmitStepSeven();

        $result = $action->execute($client);

        $this->assertEquals('stepSixView', $result['route']);
        $this->assertEquals($client->id, $result['params']['id']);

        Event::assertDispatched(QuoteStepCompleted::class, function ($event) use ($client) {
            return $event->client->id === $client->id && $event->stepNumber === 7;
        });
    }

    public function test_routes_to_step_eight_when_on_routing(): void
    {
        Event::fake([QuoteStepCompleted::class]);

        $client = Client::factory()->create([
            'end_point' => QuoteStep::ROUTING->value,
        ]);
        $action = new SubmitStepSeven();

        $result = $action->execute($client);

        $this->assertEquals('stepEightView', $result['route']);
    }

    public function test_routes_back_to_visa_when_rejected(): void
    {
        Event::fake([QuoteStepCompleted::class]);

        $client = Client::factory()->create([
            'end_point'     => QuoteStep::PRICE_CONFIRMATION->value,
            'verified_visa' => -1,
        ]);
        $action = new SubmitStepSeven();

        $result = $action->execute($client);

        $this->assertEquals('stepFiveView', $result['route']);
    }

    public function test_returns_null_route_when_no_match(): void
    {
        Event::fake([QuoteStepCompleted::class]);

        $client = Client::factory()->create([
            'end_point'     => QuoteStep::IDENTITY->value,
            'verified_visa' => null,
        ]);
        $action = new SubmitStepSeven();

        $result = $action->execute($client);

        $this->assertNull($result['route']);
    }
}
