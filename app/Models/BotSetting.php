<?php

namespace App\Models;

use Database\Factories\BotSettingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'bot_token', 'bot_username', 'webhook_secret', 'privacy_mode_disabled', 'last_checked_at'])]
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

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Setiap user punya bot Telegram sendiri — didaftarkan dan dipakai sendiri,
     * terpisah dari user lain.
     */
    public static function forUser(User $user): self
    {
        return static::query()->firstOrCreate(['user_id' => $user->id]);
    }

    public static function activeTokenFor(User $user): ?string
    {
        return static::forUser($user)->bot_token;
    }

    public static function activeWebhookSecretFor(User $user): ?string
    {
        return static::forUser($user)->webhook_secret;
    }
}
