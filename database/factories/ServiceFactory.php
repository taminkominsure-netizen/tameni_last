<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Service>
 */
class ServiceFactory extends Factory
{
    protected $model = Service::class;

    public function definition(): array
    {
        return [
            'name'                => fake()->company(),
            'price_general'       => fake()->numberBetween(1500, 5000),
            'price_against_other' => fake()->numberBetween(500, 2000),
            'image'               => 'services/default.png',
        ];
    }
}
