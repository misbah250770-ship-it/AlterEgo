<?php

namespace Database\Factories;

use App\Models\Thread;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Thread>
 */
class ThreadFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'course_id' => null,
            'title' => fake()->sentence(),
            'body' => fake()->paragraph(),
            'is_pinned' => false,
            'is_locked' => false,
            'views_count' => 0,
        ];
    }
}
