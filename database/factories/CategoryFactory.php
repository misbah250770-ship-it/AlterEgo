<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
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
            'icon' => 'code',
            'color_accent' => '#E10600',
            'sort_order' => 1,
        ];
    }
}
