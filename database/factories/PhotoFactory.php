<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Photo>
 */
class PhotoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $morphable = fake()->randomElement([
    ['id' => User::all()->random()->id, 'type' => 'App\Models\User'],
    ['id' => Course::all()->random()->id, 'type' => 'App\Models\Course'],
             ]);

      return [
    'filename' => fake()->randomElement(['1.jpg', '2.png', '3.jpg', '10.png']),
    'photoable_id' => $morphable['id'],
    'photoable_type' => $morphable['type'],
];
    }
}
