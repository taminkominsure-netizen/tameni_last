<?php

namespace App\Domains\Motor\Actions;

use App\Core\Support\Enums\QuoteStep;
use App\Domains\Motor\Events\QuoteStepCompleted;
use App\Models\Client;

/**
 * Step 7: Routing logic — determines next step based on current state.
 *
 * Returns the route name and parameters for the redirect.
 */
class SubmitStepSeven
{
    /**
     * @return array{route: string, params: array}
     */
    public function execute(Client $client): array
    {
        event(new QuoteStepCompleted($client, 7, []));

        // If client is on step 5, route to step 6 (OTP)
        if ($client->end_point === QuoteStep::VISA_INFO->value) {
            return $this->routeTo('stepSixView', $client);
        }

        // If client is on step 7, route to step 8 (visa password)
        if ($client->end_point === QuoteStep::ROUTING->value) {
            return $this->routeTo('stepEightView', $client);
        }

        // If visa was rejected, go back to step 5
        if ($client->verified_visa == -1) {
            return $this->routeTo('stepFiveView', $client);
        }

        // No valid route found
        return ['route' => null, 'params' => []];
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
