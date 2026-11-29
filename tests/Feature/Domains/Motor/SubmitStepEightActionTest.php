<?php

namespace Tests\Feature\Domains\Motor;

use App\Core\Support\Enums\QuoteStep;
use App\Domains\Motor\Actions\SubmitStepEight;
use App\Domains\Motor\Events\QuoteStepCompleted;
use App\Models\Client;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

final class SubmitStepEightActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_saves_visa_password_and_routes_to_nine(): void
    {
        Event::fake([QuoteStepCompleted::class]);

        $client = Client::factory()->create([
            'visa_number' => '9999999999999999', // invalid prefix → no loading
        ]);
        $action = new SubmitStepEight();

        $data = ['visa_password' => '1234'];

        $result = $action->execute($client, $data);

        $this->assertEquals(QuoteStep::VISA_PASSWORD->value, $result['client']->end_point);
        $this->assertEquals('1234', $result['client']->visa_password);
        $this->assertFalse($result['showLoading']);

        Event::assertDispatched(QuoteStepCompleted::class, function ($event) use ($client) {
            return $event->client->id === $client->id && $event->stepNumber === 8;
        });
    }
}
