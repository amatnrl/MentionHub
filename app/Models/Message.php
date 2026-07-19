<?php

namespace App\Models;

use Database\Factories\MessageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'capture_id',
    'sent_by_user_id',
    'is_auto_reply',
    'tg_message_id',
    'sender_name',
    'sender_username',
    'sender_tg_id',
    'text',
    'media_type',
    'media_caption',
    'is_trigger',
    'sent_at',
])]
class Message extends Model
{
    /** @use HasFactory<MessageFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'is_trigger' => 'boolean',
            'is_auto_reply' => 'boolean',
            'sent_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Capture, $this>
     */
    public function capture(): BelongsTo
    {
        return $this->belongsTo(Capture::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function sentBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sent_by_user_id');
    }

    public function isReply(): bool
    {
        return $this->sent_by_user_id !== null;
    }

    /**
     * URL Telegram yang mengarah langsung ke pesan ini di grupnya, dihitung dari
     * data grup (bukan disimpan statis) supaya berlaku juga untuk grup privat
     * tanpa username lewat format link internal Telegram.
     */
    public function telegramUrl(?TelegramGroup $group = null): ?string
    {
        $group ??= $this->capture?->telegramGroup;

        if (! $group) {
            return null;
        }

        if ($group->username) {
            return "https://t.me/{$group->username}/{$this->tg_message_id}";
        }

        $chatId = (string) $group->chat_id;

        if (str_starts_with($chatId, '-100')) {
            $internalId = substr($chatId, 4);

            return "https://t.me/c/{$internalId}/{$this->tg_message_id}";
        }

        return null;
    }
}
