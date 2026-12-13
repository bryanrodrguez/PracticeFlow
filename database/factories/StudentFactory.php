<?php

namespace Database\Factories;

use App\Models\Career;
use App\Models\Company;
use App\Models\Practice;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Student> */
class StudentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->student(),
            'career_id' => Career::factory(),
            'supervisor_id' => null,
            'company_id' => Company::factory(),
        ];
    }

    public function inPractice(): static
    {
        return $this->has(Practice::factory()->state(fn (array $attributes, Student $student) => ['company_id' => $student->company_id]), 'practices');
    }
}
