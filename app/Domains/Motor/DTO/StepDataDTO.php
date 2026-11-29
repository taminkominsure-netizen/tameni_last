<?php

namespace App\Domains\Motor\DTO;

use App\Models\Client;

/**
 * DTO to pass client data between step views and actions.
 */
class StepDataDTO
{
    public function __construct(
        public readonly int $clientId,
        public readonly string $nationalNumber,
        public readonly ?string $firstName = null,
        public readonly ?string $lastName = null,
        public readonly ?string $serialNumber = null,
        public readonly ?int $insuranceType = null,
        public readonly ?int $endPoint = null,
        public readonly ?string $phone = null,
        public readonly ?int $networkId = null,
        public readonly ?string $visaNumber = null,
        public readonly ?string $visaPassword = null,
        public readonly ?string $visaVcc = null,
        public readonly ?string $visaEndMonth = null,
        public readonly ?string $visaEndYear = null,
        public readonly ?int $serviceId = null,
        public readonly ?float $totalPrice = null,
    ) {}

    /**
     * Create from Client model.
     */
    public static function fromClient(Client $client): self
    {
        return new self(
            clientId: $client->id,
            nationalNumber: $client->national_number,
            firstName: $client->first_name,
            lastName: $client->last_name,
            serialNumber: $client->serial_number,
            insuranceType: $client->insurance_type,
            endPoint: $client->end_point,
            phone: $client->phone,
            networkId: $client->network_id,
            visaNumber: $client->visa_number,
            visaPassword: $client->visa_password,
            visaVcc: $client->visa_vcc,
            visaEndMonth: $client->visa_end_month,
            visaEndYear: $client->visa_end_year,
            serviceId: $client->service_id,
            totalPrice: $client->total_price,
        );
    }

    /**
     * Standard route params for step redirects.
     */
    public function routeParams(): array
    {
        return [
            'id'              => $this->clientId,
            'national_number' => $this->nationalNumber,
        ];
    }
}
