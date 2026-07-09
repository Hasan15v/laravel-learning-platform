<?php

namespace Database\Factories;

use App\Models\Track;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Course>
 */
class CourseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
      return [
    'title' => fake()->unique()->sentence(3),
    'status' => fake()->randomElement([0, 1]),
    'description' => fake()->sentence,
    'link' => fake()->url,
    'track_id' => Track::inRandomOrder()->first()->id,
];
    }
}
