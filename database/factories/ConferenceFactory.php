<?php

namespace Database\Factories;

use App\Models\Conference;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Conference> */
class ConferenceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'speakers' => fake()->name(),
            'date' => now()->addWeek()->toDateString(),
            'time' => '10:00',
            'address' => fake()->streetAddress(),
        ];
    }
}
