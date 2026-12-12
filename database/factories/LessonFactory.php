<?php

namespace Database\Factories;

use App\Models\Lesson;
use App\Models\Module;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Lesson>
 */
class LessonFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->sentence(4);

        return [
            'module_id' => Module::factory(),
            'slug' => Str::slug($title) . '-' . fake()->numberBetween(10, 999),
            'title_id' => $title,
            'title_en' => $title,
            'content_id' => "## {$title}\n\n" . fake()->paragraphs(2, true),
            'content_en' => "## {$title}\n\n" . fake()->paragraphs(2, true),
            'has_playground' => false,
            'xp_reward' => 25,
            'duration_minutes' => 10,
            'sort_order' => 1,
        ];
    }
}
