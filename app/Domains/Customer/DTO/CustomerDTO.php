<?php

namespace App\Domains\Customer\DTO;

/**
 * Customer DTO
 *
 * Encapsulates customer data transfer
 */
class CustomerDTO
{
    public function __construct(
        public readonly string $nationalId,
        public readonly string $firstName,
        public readonly ?string $lastName = null,
        public readonly ?string $email = null,
        public readonly ?string $mobileNumber = null,
        public readonly ?string $birthDate = null,
        public readonly ?int $id = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            nationalId: $data['national_id'] ?? $data['national_number'],
            firstName: $data['first_name'],
            lastName: $data['last_name'] ?? null,
            email: $data['email'] ?? null,
            mobileNumber: $data['mobile_number'] ?? null,
            birthDate: $data['birth_date'] ?? null,
            id: $data['id'] ?? null,
        );
    }

    public static function fromModel($client): self
    {
        return new self(
            nationalId: $client->national_number,
            firstName: $client->first_name,
            lastName: $client->last_name,
            email: $client->email,
            mobileNumber: $client->mobile_number,
            birthDate: $client->birth_date,
            id: $client->id,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'id' => $this->id,
            'national_number' => $this->nationalId,
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
            'email' => $this->email,
            'mobile_number' => $this->mobileNumber,
            'birth_date' => $this->birthDate,
        ], fn($value) => !is_null($value));
    }
}
