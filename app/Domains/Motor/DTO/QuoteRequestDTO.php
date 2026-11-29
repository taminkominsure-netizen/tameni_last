<?php

namespace App\Domains\Motor\DTO;

use App\Models\Client;
use Illuminate\Http\Request;

class QuoteRequestDTO
{
    public function __construct(
        public readonly int $clientId,
        public readonly int $insuranceType,
        public readonly ?int $vehicleYear = null,
        public readonly ?string $vehicleMake = null,
        public readonly ?string $vehicleModel = null,
        public readonly ?float $vehicleValue = null,
        public readonly ?int $repairMethod = 1,
        public readonly ?float $deductible = null,
        public readonly ?int $driverAge = null,
        public readonly ?int $violationCount = 0,
    ) {}

    /**
     * Create from HTTP request.
     */
    public static function fromRequest(Request $request): self
    {
        return new self(
            clientId: $request->input('client_id'),
            insuranceType: $request->input('insurance_type'),
            vehicleYear: $request->input('vehicle_year'),
            vehicleMake: $request->input('vehicle_make'),
            vehicleModel: $request->input('vehicle_model'),
            vehicleValue: $request->input('vehicle_value'),
            repairMethod: $request->input('repair_method', 1),
            deductible: $request->input('deductible'),
            driverAge: $request->input('driver_age'),
            violationCount: $request->input('violation_count', 0),
        );
    }

    /**
     * Create from Client model.
     */
    public static function fromClient(Client $client): self
    {
        return new self(
            clientId: $client->id,
            insuranceType: $client->insurance_type,
            vehicleYear: $client->car_made_at,
            vehicleMake: $client->car_type,
            vehicleModel: $client->car_model,
            vehicleValue: $client->car_value,
            repairMethod: 1, // Default to authorized workshops
            deductible: null,
            driverAge: $client->age,
            violationCount: 0,
        );
    }

    /**
     * Convert to array for API requests.
     */
    public function toArray(): array
    {
        return [
            'client_id' => $this->clientId,
            'insurance_type' => $this->insuranceType,
            'vehicle_year' => $this->vehicleYear,
            'vehicle_make' => $this->vehicleMake,
            'vehicle_model' => $this->vehicleModel,
            'vehicle_value' => $this->vehicleValue,
            'repair_method' => $this->repairMethod,
            'deductible' => $this->deductible,
            'driver_age' => $this->driverAge,
            'violation_count' => $this->violationCount,
        ];
    }
}
