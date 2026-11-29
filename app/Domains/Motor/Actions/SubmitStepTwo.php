<?php

namespace App\Domains\Motor\Actions;

use App\Core\Support\Enums\QuoteStep;
use App\Domains\Motor\Events\QuoteStepCompleted;
use App\Models\Client;

/**
 * Step 2: Save insurance type + vehicle details.
 */
class SubmitStepTwo
{
    public function execute(Client $client, array $validated): Client
    {
        $client->fill([
            'end_point'          => QuoteStep::VEHICLE_INFO->value,
            'insurance_type'     => $validated['insurance_type'],
            'contract_started_at' => $validated['contract_started_at'],
            'use_car_for'        => $validated['use_car_for'],
            'repair_in'          => $validated['repair_in'],
            'car_made_at'        => $validated['car_made_at'],
            'estimated_car_value' => $validated['estimated_car_value'],
            'car_type'           => $validated['car_type'],
            'phone'              => $validated['phone'] ?? $client->phone,
        ])->save();

        event(new QuoteStepCompleted($client, 2, $validated));

        return $client;
    }
}
