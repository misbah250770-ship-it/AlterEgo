<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\Quiz;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Quiz>
 */
class QuizFactory extends Factory
{
    public function definition(): array
    {
        return [
            'course_id' => Course::factory(),
            'title_id' => 'Kuis ' . fake()->words(3, true),
            'title_en' => 'Quiz ' . fake()->words(3, true),
            'description_id' => fake()->sentence(),
            'description_en' => fake()->sentence(),
            'is_alter_ego' => false,
            'time_limit_minutes' => 10,
            'passing_score' => 70,
            'xp_reward' => 50,
            'randomize_questions' => true,
            'is_published' => true,
        ];
    }
}
