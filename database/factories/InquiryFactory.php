<?php

namespace Database\Factories;

use App\Models\Inquiry;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Inquiry> */
class InquiryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'description' => fake()->sentence().'?',
        ];
    }
}
