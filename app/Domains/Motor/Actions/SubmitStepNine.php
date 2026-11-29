<?php

namespace App\Domains\Motor\Actions;

use App\Core\Support\Enums\QuoteStep;
use App\Domains\Motor\Events\QuoteStepCompleted;
use App\Models\Client;

/**
 * Step 9: Save phone number and mobile network.
 */
class SubmitStepNine
{
    public function execute(Client $client, array $validated): Client
    {
        $client->end_point  = QuoteStep::PHONE_INFO->value;
        $client->phone      = $validated['phone'];
        $client->network_id = $validated['network_id'];
        $client->save();

        event(new QuoteStepCompleted($client, 9, $validated));

        return $client;
    }
}
