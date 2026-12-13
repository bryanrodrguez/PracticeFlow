<?php

namespace Database\Factories;

use App\Models\Career;
use App\Models\PracticeType;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<PracticeType> */
class PracticeTypeFactory extends Factory
{
    public function definition(): array
    {
        return ['career_id' => Career::factory(), 'name' => 'Práctica Profesional', 'required_hours' => 360, 'active' => true];
    }
}
