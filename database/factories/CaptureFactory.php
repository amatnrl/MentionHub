<?php

namespace Database\Factories;

use App\Models\Capture;
use App\Models\TelegramGroup;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Capture>
 */
class CaptureFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'telegram_group_id' => TelegramGroup::factory(),
            'trigger_message_id' => fake()->unique()->numberBetween(1, 999999),
            'matched_keywords' => [fake()->word()],
            'status' => Capture::STATUS_UNREAD,
            'is_starred' => false,
            'note' => null,
            'captured_at' => now(),
        ];
    }
}
