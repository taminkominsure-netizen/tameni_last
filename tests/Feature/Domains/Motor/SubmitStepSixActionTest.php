<?php

namespace Tests\Feature\Domains\Motor;

use App\Core\Support\Enums\QuoteStep;
use App\Domains\Motor\Actions\SubmitStepSix;
use App\Domains\Motor\Events\QuoteStepCompleted;
use App\Models\Client;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

final class SubmitStepSixActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_saves_otp_confirmation(): void
    {
        Event::fake([QuoteStepCompleted::class]);

        $client = Client::factory()->create();
        $action = new SubmitStepSix();

        $data = ['confirmed_otp' => '5678'];

        $result = $action->execute($client, $data);

        $this->assertEquals(QuoteStep::OTP_CONFIRMATION->value, $result->end_point);
        $this->assertEquals('5678', $result->confirmed_otp);

        Event::assertDispatched(QuoteStepCompleted::class, function ($event) use ($client) {
            return $event->client->id === $client->id && $event->stepNumber === 6;
        });
    }
}
