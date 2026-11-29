<?php

namespace App\Domains\Pricing\DTO;

/**
 * Input data for the pricing engine.
 */
class PricingInputDTO
{
    public function __construct(
        public readonly int $insuranceType,
        public readonly int $serviceId,
        public readonly ?int $vehicleYear = null,
        public readonly ?float $estimatedValue = null,
        public readonly ?int $driverAge = null,
        public readonly ?int $violationCount = 0,
        public readonly ?string $region = null,
    ) {}

    public static function fromClient(\App\Models\Client $client): self
    {
        return new self(
            insuranceType: $client->insurance_type,
            serviceId: $client->service_id,
            vehicleYear: $client->car_made_at,
            estimatedValue: $client->estimated_car_value,
            driverAge: null,
            violationCount: 0,
            region: null,
        );
    }
}
