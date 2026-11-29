<?php

namespace App\Domains\Motor\Actions;

use App\Core\Support\Enums\QuoteStep;
use App\Domains\Motor\Events\QuoteStepCompleted;
use App\Models\Client;
use App\Models\Notification;

/**
 * Step 6: Save OTP confirmation.
 */
class SubmitStepSix
{
    public function execute(Client $client, array $validated): Client
    {
        $client->end_point     = QuoteStep::OTP_CONFIRMATION->value;
        $client->confirmed_otp = $validated['confirmed_otp'];
        $client->save();

        Notification::add($client);

        event(new QuoteStepCompleted($client, 6, $validated));

        return $client;
    }
}
