<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => 'student',
            'teacher_status' => 'none',
            'xp' => 0,
            'level' => 1,
            'streak' => 0,
            'locale' => 'id',
            'theme' => 'system',
            'remember_token' => Str::random(10),
        ];
    }

    public function admin(): static
    {
        return $this->state(fn () => [
            'role' => 'admin',
            'teacher_status' => 'approved',
        ]);
    }

    public function teacher(bool $approved = true): static
    {
        return $this->state(fn () => [
            'role' => 'teacher',
            'teacher_status' => $approved ? 'approved' : 'pending',
        ]);
    }

    public function unverified(): static
    {
        return $this->state(fn () => [
            'email_verified_at' => null,
        ]);
    }
}
