<?php

namespace Tests\Feature\Domains\Motor;

use App\Domains\Motor\Actions\SubmitStepOne;
use App\Domains\Motor\Events\QuoteStepCompleted;
use App\Models\Client;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

/**
 * Submit Step One Action Test
 */
final class SubmitStepOneActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_submits_step_one_successfully(): void
    {
        Event::fake([QuoteStepCompleted::class]);

        $client = Client::factory()->create();
        $action = new SubmitStepOne();

        $data = [
            'first_name' => 'أحمد',
            'serial_number' => '123456',
        ];

        $result = $action->execute($client, $data);

        $this->assertEquals('أحمد', $result->first_name);
        $this->assertEquals('123456', $result->serial_number);
        $this->assertEquals(1, $result->end_point);

        Event::assertDispatched(QuoteStepCompleted::class, function ($event) use ($client) {
            return $event->client->id === $client->id && $event->stepNumber === 1;
        });
    }
}
