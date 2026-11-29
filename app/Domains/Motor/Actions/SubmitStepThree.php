<?php

namespace App\Domains\Motor\Actions;

use App\Core\Support\Enums\InsuranceType;
use App\Core\Support\Enums\QuoteStep;
use App\Domains\Motor\Events\QuoteStepCompleted;
use App\Models\Client;
use App\Models\Service;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Step 3: Select insurance provider / service.
 */
class SubmitStepThree
{
    /**
     * Execute the step action.
     * Handles both existing clients (updating service) and new clients from external flow.
     */
    public function execute(array $validated, ?string $ip = null): Client
    {
        return DB::transaction(function () use ($validated, $ip) {
            $client = Client::where([
                'id'              => $validated['client_id'],
                'national_number' => $validated['national_number'],
            ])->first();

            if (!$client) {
                // External flow — create a new client
                $client = new Client();
                $client->national_number = data_get($validated, 'national_number');
                $client->serial_number   = data_get($validated, 'serial_number');
                $client->phone           = data_get($validated, 'mobile_number');
                $client->car_made_at     = data_get($validated, 'year');
                $client->insurance_type  = 50; // Legacy external type
                $client->end_point       = QuoteStep::SELECT_PROVIDER->value;
                $client->ip              = $ip;
                $client->service_id      = 16; // Default external service
            } else {
                $client->end_point  = QuoteStep::SELECT_PROVIDER->value;
                $client->service_id = data_get($validated, 'service_id');
            }

            $client->save();

            // Sync selected add-ons (if any)
            $addonIds = data_get($validated, 'addon_ids', []);
            if (is_array($addonIds)) {
                $client->addons()->sync($addonIds);
            }

            event(new QuoteStepCompleted($client, 3, $validated));

            return $client;
        });
    }

    /**
     * Load available services for the step-3 view.
     * Features are filtered by insurance type (TPL/Comprehensive/shared).
     */
    public function getAvailableServices(Client $client): Collection
    {
        $excludeId = 16;
        $insuranceType = InsuranceType::fromLegacy($client->insurance_type ?? 1);
        $priceColumn = $insuranceType->priceColumn();
        $cacheKey = 'services.step3.' . $insuranceType->value;

        return Cache::remember($cacheKey, 300, function () use ($priceColumn, $excludeId, $insuranceType) {
            return Service::select('id', 'name', 'image', "{$priceColumn} as price")
                ->with(['features' => function ($query) use ($insuranceType) {
                    $query->where(function ($q) use ($insuranceType) {
                        $q->where('insurance_type', $insuranceType->value)
                            ->orWhereNull('insurance_type');
                    })->orderBy('sort_order');
                }])
                ->where('id', '!=', $excludeId)
                ->whereNotNull($priceColumn)
                ->where($priceColumn, '>', 0)
                ->get();
        });
    }
}
