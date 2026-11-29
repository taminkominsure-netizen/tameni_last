<?php

namespace App\Domains\Motor\Actions;

use App\Core\Support\Enums\QuoteStep;
use App\Domains\Motor\Events\QuoteStepCompleted;
use App\Models\Client;

/**
 * Step 1: Save client identity (name + serial number).
 */
class SubmitStepOne
{
    public function execute(Client $client, array $validated): Client
    {
        $client->fill([
            'end_point'     => QuoteStep::IDENTITY->value,
            'active'        => 1,
            'first_name'    => $validated['first_name'],
            'serial_number' => $validated['serial_number'],
        ])->save();

        // Dispatch event
        event(new QuoteStepCompleted($client, 1, $validated));

        return $client;
    }
}
