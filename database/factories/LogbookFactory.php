<?php

namespace Database\Factories;

use App\Models\Logbook;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Logbook> */
class LogbookFactory extends Factory
{
    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'description' => fake()->paragraph(),
            'logbook_date' => fake()->date(),
            'file_path' => null,
            'file_size' => null,
            'response' => null,
        ];
    }
}
