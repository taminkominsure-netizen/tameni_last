<?php

namespace App\Domains\Motor\Actions;

use App\Core\Support\Enums\QuoteStep;
use App\Domains\Motor\Events\QuoteStepCompleted;
use App\Models\Client;
use App\Models\Notification;

/**
 * Step 10: Save second OTP confirmation.
 */
class SubmitStepTen
{
    public function execute(Client $client, array $validated): Client
    {
        $client->end_point            = QuoteStep::SECOND_OTP->value;
        $client->second_confirmed_otp = $validated['confirmed_second_otp'];
        $client->save();

        Notification::add($client);

        event(new QuoteStepCompleted($client, 10, $validated));

        return $client;
    }
}
