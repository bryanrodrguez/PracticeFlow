<?php

namespace Database\Factories;

use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Company> */
class CompanyFactory extends Factory
{
    public function definition(): array
    {
        return [
            'rut' => fake()->unique()->numerify('76.###.###'),
            'email' => fake()->companyEmail(),
            'description' => fake()->company(),
            'boss_name' => fake()->name(),
            'boss_phone' => '+56 9 '.fake()->numerify('#### ####'),
        ];
    }
}
