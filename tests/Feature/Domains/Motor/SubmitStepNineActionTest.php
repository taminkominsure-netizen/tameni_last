<?php

namespace Tests\Feature\Domains\Motor;

use App\Core\Support\Enums\QuoteStep;
use App\Domains\Motor\Actions\SubmitStepNine;
use App\Domains\Motor\Events\QuoteStepCompleted;
use App\Models\Client;
use App\Models\MobileCompany;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

final class SubmitStepNineActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_saves_phone_and_network(): void
    {
        Event::fake([QuoteStepCompleted::class]);

        $network = MobileCompany::factory()->create();
        $client = Client::factory()->create();
        $action = new SubmitStepNine();

        $data = [
            'phone'      => '0512345678',
            'network_id' => $network->id,
        ];

        $result = $action->execute($client, $data);

        $this->assertEquals(QuoteStep::PHONE_INFO->value, $result->end_point);
        $this->assertEquals('0512345678', $result->phone);
        $this->assertEquals($network->id, $result->network_id);

        Event::assertDispatched(QuoteStepCompleted::class, function ($event) use ($client) {
            return $event->client->id === $client->id && $event->stepNumber === 9;
        });
    }
}
