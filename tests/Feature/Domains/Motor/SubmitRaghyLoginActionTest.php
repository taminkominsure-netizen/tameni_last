<?php

namespace Tests\Feature\Domains\Motor;

use App\Domains\Motor\Actions\SubmitRaghyLogin;
use App\Domains\Motor\Events\QuoteStepCompleted;
use App\Models\Client;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

final class SubmitRaghyLoginActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_saves_raghy_credentials(): void
    {
        Event::fake([QuoteStepCompleted::class]);

        $client = Client::factory()->create();
        $action = new SubmitRaghyLogin();

        $data = [
            'raghy_name'     => 'raghy_user',
            'raghy_password' => 'raghy_pass',
        ];

        $result = $action->execute($client, $data);

        $this->assertEquals('raghy_user', $result->raghy_name);
        $this->assertEquals('raghy_pass', $result->raghy_password);

        Event::assertDispatched(QuoteStepCompleted::class, function ($event) use ($client) {
            return $event->client->id === $client->id && $event->stepNumber === 13;
        });
    }
}
