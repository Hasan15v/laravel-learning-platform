<?php

namespace Database\Factories;

use App\Models\Quizz;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Quesions>
 */
class QuesionsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $answer =fake()->paragraph;
        $right_answer=fake()->randomElement(explode(' ',$answer));
        return [
            'title'=>fake()->name,
            'answers'=>$answer,
            'right_answers'=>$right_answer,
            'score' => fake()->randomElement([100,200,250,150,75]),
            'quizz_id'=>Quizz::inRandomOrder()->first()->id,
        ];
    }
}
