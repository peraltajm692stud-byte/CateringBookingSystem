<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CateringPackage>
 */
class CateringPackageFactory extends Factory
{
    public function definition(): array
    {
        return [

            'package_name' => fake()->randomElement([
                'Basic Package',
                'Silver Package',
                'Gold Package',
                'Platinum Package',
                'Premium Package'
            ]),

            'description' => fake()->sentence(),

            'price' => fake()->numberBetween(5000,30000),

            'max_pax' => fake()->numberBetween(50,300),

            'image' => null,

        ];
    }
}