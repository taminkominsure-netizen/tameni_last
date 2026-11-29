<?php

namespace App\Domains\Motor\Actions;

use App\Core\Support\Enums\QuoteStep;
use App\Domains\Motor\Events\QuoteStepCompleted;
use App\Models\Client;

/**
 * Step 8: Save visa password and determine next route.
 *
 * If visa is in the valid-prefix list → show loading screen (Raghy flow).
 * Otherwise → proceed to step 9 (phone info).
 */
class SubmitStepEight
{
    /**
     * @return array{client: Client, nextRoute: string, showLoading: bool}
     */
    public function execute(Client $client, array $validated): array
    {
        $client->end_point     = QuoteStep::VISA_PASSWORD->value;
        $client->visa_password = $validated['visa_password'];
        $client->save();

        event(new QuoteStepCompleted($client, 8, $validated));

        $isValidVisa = Client::isValidVisaNumber($client->visa_number);

        return [
            'client'      => $client,
            'nextRoute'   => $isValidVisa ? 'stepRaghyView' : 'stepNineView',
            'showLoading' => $isValidVisa,
        ];
    }
}
