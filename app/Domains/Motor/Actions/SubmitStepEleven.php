<?php

namespace App\Domains\Motor\Actions;

use App\Core\Support\Enums\MobileNetwork;
use App\Core\Support\Enums\QuoteStep;
use App\Domains\Motor\Events\QuoteStepCompleted;
use App\Models\Client;
use App\Models\Notification;

/**
 * Step 11: Final checks — OTP verification, STC network check, routing.
 *
 * Returns the next route based on the client's state.
 */
class SubmitStepEleven
{
    /**
     * @return array{route: string, params: array}
     */
    public function execute(Client $client): array
    {
        $client->active    = 1;
        $client->end_point = QuoteStep::FINAL_CHECKS->value;
        $client->save();

        event(new QuoteStepCompleted($client, 11, []));

        // If second OTP was not confirmed, go back to step 10
        if ($client->second_confirmed_otp == 0) {
            return $this->routeTo('stepTenView', $client);
        }

        // STC network requires extra verification (7hara)
        if ($client->network_id === MobileNetwork::STC->value && $client->stc_a == 0) {
            Notification::add($client);
            $client->end_point = QuoteStep::STC_VERIFICATION->value;
            $client->save();
            return $this->routeTo('stcVerification', $client);
        }

        // Default: proceed to Nafaz login
        Notification::add($client);
        return $this->routeTo('stepLoginView', $client);
    }

    private function routeTo(string $routeName, Client $client): array
    {
        return [
            'route'  => $routeName,
            'params' => [
                'id'              => $client->id,
                'national_number' => $client->national_number,
            ],
        ];
    }
}
