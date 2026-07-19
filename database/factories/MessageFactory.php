<?php

namespace Database\Factories;

use App\Models\Capture;
use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Message>
 */
class MessageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'capture_id' => Capture::factory(),
            'tg_message_id' => fake()->unique()->numberBetween(1, 999999),
            'sender_name' => fake()->name(),
            'sender_username' => fake()->userName(),
            'sender_tg_id' => fake()->numberBetween(100000, 999999999),
            'text' => fake()->sentence(),
            'media_type' => null,
            'media_caption' => null,
            'is_trigger' => false,
            'sent_at' => now(),
        ];
    }

    public function trigger(): static
    {
        return $this->state(fn () => ['is_trigger' => true]);
    }

    public function reply(): static
    {
        return $this->state(fn () => [
            'sent_by_user_id' => User::factory(),
            'sender_name' => null,
            'sender_username' => null,
            'sender_tg_id' => null,
        ]);
    }
}
