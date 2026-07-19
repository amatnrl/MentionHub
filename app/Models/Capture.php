<?php

namespace App\Models;

use Database\Factories\CaptureFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Laravel\Scout\Searchable;

#[Fillable(['user_id', 'telegram_group_id', 'trigger_message_id', 'matched_keywords', 'status', 'is_starred', 'note', 'captured_at'])]
class Capture extends Model
{
    /** @use HasFactory<CaptureFactory> */
    use HasFactory, Searchable;

    public const STATUS_UNREAD = 'unread';

    public const STATUS_READ = 'read';

    public const STATUS_ARCHIVED = 'archived';

    protected function casts(): array
    {
        return [
            'matched_keywords' => 'array',
            'is_starred' => 'boolean',
            'captured_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<TelegramGroup, $this>
     */
    public function telegramGroup(): BelongsTo
    {
        return $this->belongsTo(TelegramGroup::class);
    }

    /**
     * @return HasMany<Message, $this>
     */
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class)->orderBy('sent_at');
    }

    public function triggerMessage(): ?Message
    {
        return $this->messages->firstWhere('is_trigger', true);
    }

    public function contextMessages(): Collection
    {
        return $this->messages->where('is_trigger', false)
            ->whereNull('sent_by_user_id')
            ->where('is_auto_reply', false);
    }

    public function replyMessages(): Collection
    {
        return $this->messages->whereNotNull('sent_by_user_id');
    }

    public function autoReplyMessages(): Collection
    {
        return $this->messages->where('is_auto_reply', true);
    }

    public function searchableAs(): string
    {
        return 'captures';
    }

    /**
     * @return array<string, mixed>
     */
    public function toSearchableArray(): array
    {
        $trigger = $this->triggerMessage();

        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'telegram_group_id' => $this->telegram_group_id,
            'status' => $this->status,
            'is_starred' => $this->is_starred,
            'captured_at' => Carbon::parse($this->captured_at)->timestamp,
            'text' => $trigger?->text,
            'sender_name' => $trigger?->sender_name,
            'sender_username' => $trigger?->sender_username,
            'matched_keywords' => implode(' ', $this->matched_keywords ?? []),
            'group_title' => $this->telegramGroup?->title,
        ];
    }
}
