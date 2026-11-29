<?php

namespace Database\Factories;

use App\Models\Setting;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Setting> */
class SettingFactory extends Factory
{
    protected $model = Setting::class;

    public function definition(): array
    {
        return [
            'website_name' => fake()->company(),
            'description' => fake()->sentence(),
            'footer_desc' => fake()->sentence(),
            'seo_title' => fake()->words(3, true),
            'seo_desc' => fake()->sentence(),
            'logo' => 'settings/default.png',
        ];
    }
}
