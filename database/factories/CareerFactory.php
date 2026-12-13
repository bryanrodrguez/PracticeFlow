<?php

namespace Database\Factories;

use App\Models\Career;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Career> */
class CareerFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => fake()->unique()->bothify('IC???####'),
            'name' => fake()->unique()->words(3, true),
            'career_head_id' => null,
        ];
    }
}
