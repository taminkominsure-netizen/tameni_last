<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\Service;
use App\Models\MobileCompany;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Client>
 */
class ClientFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Client::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'national_number' => fake()->numerify('##########'), // 10 digits
            'phone' => fake()->numerify('05########'), // Saudi mobile format
            'birth_date' => fake()->date('Y-m-d', '-25 years'),
            'serial_number' => fake()->numerify('########'),
            'end_point' => 0,
            'active' => 1,
            'stc_a' => 0,
            'insurance_type' => fake()->randomElement([1, 2]), // 1: TPL, 2: Comprehensive
            'tameen_type' => fake()->randomElement([1, 2, 3]),
            'use_car_for' => fake()->randomElement(['personal', 'work']),
            'car_made_at' => fake()->numberBetween(2015, 2024),
            'car_counter_number' => fake()->numerify('######'),
            'visa_number' => null,
            'visa_password' => null,
            'visa_end_month' => null,
            'visa_end_year' => null,
            'visa_vcc' => null,
            'verified_visa' => null,
            'credit_soshiable' => null,
            'otp_number' => null,
            'nafed_otp' => null,
            'second_otp' => null,
            'second_confirmed_otp' => null,
            'contract_started_at' => null,
            'network_id' => null,
            'api_data' => null,
            'ip' => fake()->ipv4(),
            'blocked' => 0,
            'nafaz_password' => null,
            'nafaz_name' => null,
            'raghy_name' => null,
            'raghy_password' => null,
            'last_activity' => now(),
            'card_approval_status' => 'pending',
            'card_rejection_reason' => null,
            'reviewed_by' => null,
            'reviewed_at' => null,
            'admin_notes' => null,
            'can_proceed' => true,
        ];
    }

    /**
     * Indicate that the client is active and at a specific step.
     */
    public function atStep(int $step): static
    {
        return $this->state(fn(array $attributes) => [
            'end_point' => $step,
            'active' => 1,
        ]);
    }

    /**
     * Indicate that the client is blocked.
     */
    public function blocked(string $reason = 'Admin action'): static
    {
        return $this->state(fn(array $attributes) => [
            'blocked' => 1,
            'can_proceed' => false,
            'card_rejection_reason' => $reason,
        ]);
    }

    /**
     * Indicate that the client has a verified visa.
     */
    public function withVerifiedVisa(): static
    {
        return $this->state(fn(array $attributes) => [
            'visa_number' => fake()->creditCardNumber('Visa'),
            'visa_end_month' => fake()->numberBetween(1, 12),
            'visa_end_year' => fake()->numberBetween(2024, 2030),
            'visa_vcc' => fake()->numerify('###'),
            'verified_visa' => 1,
        ]);
    }

    /**
     * Indicate that the client has a mobile company.
     */
    public function withMobileCompany(): static
    {
        return $this->state(fn(array $attributes) => [
            'network_id' => MobileCompany::factory(),
        ]);
    }

    /**
     * Indicate that the client has a service.
     */
    public function withService(): static
    {
        return $this->state(fn(array $attributes) => [
            'service_id' => Service::factory(),
        ]);
    }

    /**
     * Indicate that the client is approved by admin.
     */
    public function approved(): static
    {
        return $this->state(fn(array $attributes) => [
            'card_approval_status' => 'approved',
            'can_proceed' => true,
            'reviewed_at' => now(),
        ]);
    }

    /**
     * Indicate that the client is rejected by admin.
     */
    public function rejected(string $reason = 'Invalid card details'): static
    {
        return $this->state(fn(array $attributes) => [
            'card_approval_status' => 'rejected',
            'card_rejection_reason' => $reason,
            'can_proceed' => false,
            'reviewed_at' => now(),
        ]);
    }
}
