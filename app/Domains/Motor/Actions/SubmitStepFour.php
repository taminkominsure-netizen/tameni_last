<?php

namespace App\Domains\Motor\Actions;

use App\Core\Support\Enums\InsuranceType;
use App\Core\Support\Enums\QuoteStep;
use App\Domains\Motor\Events\QuoteStepCompleted;
use App\Models\Client;

/**
 * Step 4: Confirm price and store total.
 */
class SubmitStepFour
{
    public function execute(Client $client): Client
    {
        $client->end_point = QuoteStep::PRICE_CONFIRMATION->value;
        $client->loadMissing('service');

        $insuranceType = InsuranceType::fromLegacy($client->insurance_type);

        $servicePrice = match ($insuranceType) {
            InsuranceType::TPL           => $client->service->price_against_other,
            InsuranceType::COMPREHENSIVE => $client->service->price_general,
        };

        $client->total_price = $servicePrice;
        $client->save();

        event(new QuoteStepCompleted($client, 4, ['total_price' => $servicePrice]));

        return $client;
    }

    /**
     * Load service details for the step-4 view.
     */
    public function getServiceDetails(Client $client): object
    {
        $insuranceType = InsuranceType::fromLegacy($client->insurance_type);
        $priceColumn = $insuranceType->priceColumn();

        $selectColumns = ['id', "{$priceColumn} as price"];

        // Add name column for TPL type display
        if ($insuranceType === InsuranceType::TPL) {
            $selectColumns[] = 'name';
        }

        return \App\Models\Service::where('id', $client->service_id)
            ->select($selectColumns)
            ->firstOrFail();
    }
}
