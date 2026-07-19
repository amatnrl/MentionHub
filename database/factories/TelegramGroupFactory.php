<?php

namespace Database\Factories;

use App\Models\TelegramGroup;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TelegramGroup>
 */
class TelegramGroupFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'chat_id' => fake()->unique()->numberBetween(-999999999999, -1000000000),
            'title' => fake()->company().' Group',
            'username' => fake()->boolean(50) ? fake()->unique()->userName() : null,
            'type' => fake()->randomElement(['group', 'supergroup']),
            'is_active' => true,
            'added_at' => now(),
        ];
    }
}
