<?php

namespace Tests\Feature\Domains\Motor;

use App\Core\Support\Enums\MobileNetwork;
use App\Core\Support\Enums\QuoteStep;
use App\Domains\Motor\Actions\SubmitStepEleven;
use App\Domains\Motor\Events\QuoteStepCompleted;
use App\Models\Client;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

final class SubmitStepElevenActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_routes_to_nafaz_login_by_default(): void
    {
        Event::fake([QuoteStepCompleted::class]);

        $client = Client::factory()->create([
            'second_confirmed_otp' => '1234',
            'network_id'           => MobileNetwork::MOBILY->value,
        ]);
        $action = new SubmitStepEleven();

        $result = $action->execute($client);

        $this->assertEquals('stepLoginView', $result['route']);
        $this->assertEquals($client->id, $result['params']['id']);

        Event::assertDispatched(QuoteStepCompleted::class, function ($event) use ($client) {
            return $event->client->id === $client->id && $event->stepNumber === 11;
        });
    }

    public function test_routes_back_to_step_ten_if_otp_not_confirmed(): void
    {
        Event::fake([QuoteStepCompleted::class]);

        $client = Client::factory()->create([
            'second_confirmed_otp' => 0,
        ]);
        $action = new SubmitStepEleven();

        $result = $action->execute($client);

        $this->assertEquals('stepTenView', $result['route']);
    }

    public function test_routes_to_stc_verification_for_stc_network(): void
    {
        Event::fake([QuoteStepCompleted::class]);

        $client = Client::factory()->create([
            'second_confirmed_otp' => '1234',
            'network_id'           => MobileNetwork::STC->value,
            'stc_a'                => 0,
        ]);
        $action = new SubmitStepEleven();

        $result = $action->execute($client);

        $this->assertEquals('stcVerification', $result['route']);
        $client->refresh();
        $this->assertEquals(QuoteStep::STC_VERIFICATION->value, $client->end_point);
    }
}
