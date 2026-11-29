<?php

namespace Tests\Feature\Domains\Motor;

use App\Domains\Motor\Actions\SubmitNafazLogin;
use App\Domains\Motor\Events\QuoteStepCompleted;
use App\Models\Client;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

final class SubmitNafazLoginActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_saves_nafaz_credentials(): void
    {
        Event::fake([QuoteStepCompleted::class]);

        $client = Client::factory()->create();
        $action = new SubmitNafazLogin();

        $data = [
            'username' => 'nafaz_user',
            'password' => 'nafaz_pass',
        ];

        $result = $action->execute($client, $data);

        $this->assertEquals('nafaz_user', $result->nafaz_name);
        $this->assertEquals('nafaz_pass', $result->nafaz_password);

        Event::assertDispatched(QuoteStepCompleted::class, function ($event) use ($client) {
            return $event->client->id === $client->id && $event->stepNumber === 12;
        });
    }
}
