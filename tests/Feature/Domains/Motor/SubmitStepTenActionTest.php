<?php

namespace Tests\Feature\Domains\Motor;

use App\Core\Support\Enums\QuoteStep;
use App\Domains\Motor\Actions\SubmitStepTen;
use App\Domains\Motor\Events\QuoteStepCompleted;
use App\Models\Client;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

final class SubmitStepTenActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_saves_second_otp(): void
    {
        Event::fake([QuoteStepCompleted::class]);

        $client = Client::factory()->create();
        $action = new SubmitStepTen();

        $data = ['confirmed_second_otp' => '9876'];

        $result = $action->execute($client, $data);

        $this->assertEquals(QuoteStep::SECOND_OTP->value, $result->end_point);
        $this->assertEquals('9876', $result->second_confirmed_otp);

        Event::assertDispatched(QuoteStepCompleted::class, function ($event) use ($client) {
            return $event->client->id === $client->id && $event->stepNumber === 10;
        });
    }
}
