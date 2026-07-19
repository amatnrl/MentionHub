<?php

namespace App\Models;

use Database\Factories\BotSettingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['bot_token', 'bot_username', 'webhook_secret', 'privacy_mode_disabled', 'last_checked_at'])]
#[Hidden(['bot_token', 'webhook_secret'])]
class BotSetting extends Model
{
    /** @use HasFactory<BotSettingFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'bot_token' => 'encrypted',
            'webhook_secret' => 'encrypted',
            'privacy_mode_disabled' => 'boolean',
            'last_checked_at' => 'datetime',
        ];
    }

    public static function current(): self
    {
        return static::query()->firstOrCreate([]);
    }

    public static function activeToken(): ?string
    {
        return static::current()->bot_token ?? config('telegram.bots.mybot.token');
    }

    public static function activeWebhookSecret(): ?string
    {
        return static::current()->webhook_secret ?? config('services.telegram.webhook_secret');
    }
}
