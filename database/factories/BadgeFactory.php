<?php

namespace Database\Factories;

use App\Models\Badge;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Badge>
 */
class BadgeFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'slug' => Str::slug($name),
            'name_id' => ucfirst($name),
            'name_en' => ucfirst($name),
            'description_id' => fake()->sentence(),
            'description_en' => fake()->sentence(),
            'icon' => 'award',
            'criteria_type' => 'manual',
            'criteria_value' => 1,
            'xp_bonus' => 50,
        ];
    }
}
