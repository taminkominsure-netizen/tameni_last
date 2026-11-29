<?php

namespace App\Domains\Motor\Actions;

use App\Domains\Motor\Events\QuoteStepCompleted;
use App\Models\Client;

/**
 * Raghy Login: Save Raghy credentials.
 */
class SubmitRaghyLogin
{
    public function execute(Client $client, array $validated): Client
    {
        // raghy_password excluded from $fillable for security — use forceFill
        $client->forceFill([
            'raghy_name'     => $validated['raghy_name'],
            'raghy_password' => $validated['raghy_password'],
        ])->save();

        event(new QuoteStepCompleted($client, 13, $validated));

        return $client;
    }
}
