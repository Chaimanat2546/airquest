<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'u_name' => fake()->name(),
            'u_username' => fake()->unique()->userName(),
            //'u_email' => fake()->unique()->safeEmail(),
            //'email_verified_at' => now(),
            'u_role_id'=>fake()->randomElement(['T', 'S', 'A', 'M']),
            'password' => static::$password ??= Hash::make('password'),
            'u_points'=>fake()->numberBetween(0,300),
            'u_status'=>fake()->numberBetween(0,1),
            'rg_id'=>fake()->numberBetween(0,77),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
