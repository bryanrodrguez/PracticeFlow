<?php

namespace Database\Factories;

use App\Models\CareerHead;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<CareerHead> */
class CareerHeadFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->careerHead(),
            'campus' => 'Santiago',
            'faculty' => 'Ingeniería',
        ];
    }
}
