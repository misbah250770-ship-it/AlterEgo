<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->sentence(3);

        return [
            'category_id' => Category::factory(),
            'teacher_id' => User::factory()->teacher(),
            'slug' => Str::slug($title) . '-' . fake()->numberBetween(10, 999),
            'title_id' => $title,
            'title_en' => $title,
            'subtitle_id' => fake()->sentence(6),
            'subtitle_en' => fake()->sentence(6),
            'description_id' => fake()->paragraph(),
            'description_en' => fake()->paragraph(),
            'level' => 'beginner',
            'language' => 'bilingual',
            'status' => 'published',
            'is_featured' => false,
            'estimated_hours' => 6,
            'rating_avg' => 4.85,
            'students_count' => 12,
        ];
    }
}
