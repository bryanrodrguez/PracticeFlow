<?php

namespace Database\Factories;

use App\Enums\PracticeStatus;
use App\Models\Company;
use App\Models\Practice;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Practice> */
class PracticeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'company_id' => Company::factory(),
            'status' => PracticeStatus::Approved,
            'start_date' => today()->subMonths(2),
            'end_date' => today(),
            'required_hours' => 360,
            'supervisor_name' => fake()->name(),
            'supervisor_email' => fake()->safeEmail(),
            'functions' => fake()->sentence(),
            'evaluation_token' => Str::random(48),
        ];
    }

    public function status(PracticeStatus $status): static
    {
        return $this->state(fn () => ['status' => $status]);
    }
}
