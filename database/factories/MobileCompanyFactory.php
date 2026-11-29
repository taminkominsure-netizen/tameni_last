<?php

namespace Database\Factories;

use App\Models\MobileCompany;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MobileCompany>
 */
class MobileCompanyFactory extends Factory
{
    protected $model = MobileCompany::class;

    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['STC', 'Mobily', 'Zain']),
        ];
    }
}
