<?php

namespace Database\Factories;

use App\Models\Inquiry;
use App\Models\Reply;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Reply> */
class ReplyFactory extends Factory
{
    public function definition(): array
    {
        return [
            'inquiry_id' => Inquiry::factory(),
            'description' => fake()->sentence(),
        ];
    }
}
