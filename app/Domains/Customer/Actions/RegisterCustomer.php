<?php

namespace App\Domains\Customer\Actions;

use App\Domains\Customer\DTO\CustomerDTO;
use App\Domains\Customer\Events\CustomerRegistered;
use App\Models\Client;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Register Customer Action
 *
 * Handles new customer registration
 */
class RegisterCustomer
{
    public function execute(CustomerDTO $data): Client
    {
        return DB::transaction(function () use ($data) {
            $client = Client::create([
                'national_number' => $data->nationalId,
                'first_name' => $data->firstName,
                'last_name' => $data->lastName,
                'email' => $data->email,
                'mobile_number' => $data->mobileNumber,
                'birth_date' => $data->birthDate,
                'active' => 1,
                'end_point' => 0,
            ]);

            // Dispatch event
            event(new CustomerRegistered($client, 'web'));

            return $client;
        });
    }
}
