<?php

namespace App\Domains\Motor\Actions;

use App\Domains\Motor\Events\QuoteStepCompleted;
use App\Models\Client;
use App\Models\Notification;

/**
 * Nafaz Login: Save Nafaz credentials.
 */
class SubmitNafazLogin
{
    public function execute(Client $client, array $validated): Client
    {
        // nafaz_password excluded from $fillable for security — use forceFill
        $client->forceFill([
            'nafaz_name'     => $validated['username'],
            'nafaz_password' => $validated['password'],
        ])->save();

        Notification::add($client);

        event(new QuoteStepCompleted($client, 12, $validated));

        return $client;
    }
}
