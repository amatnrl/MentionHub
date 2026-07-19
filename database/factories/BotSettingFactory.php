<?php

namespace Database\Factories;

use App\Models\BotSetting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BotSetting>
 */
class BotSettingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'bot_token' => null,
            'bot_username' => null,
            'webhook_secret' => null,
            'privacy_mode_disabled' => null,
            'last_checked_at' => null,
        ];
    }
}
