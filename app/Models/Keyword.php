<?php

namespace App\Models;

use Database\Factories\KeywordFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

#[Fillable(['user_id', 'term', 'match_type', 'is_mention', 'context_before', 'case_sensitive', 'is_active', 'auto_reply_tag', 'auto_reply_text'])]
class Keyword extends Model
{
    /** @use HasFactory<KeywordFactory> */
    use HasFactory, LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['term', 'match_type', 'is_mention', 'context_before', 'case_sensitive', 'is_active', 'auto_reply_tag', 'auto_reply_text'])
            ->logOnlyDirty()
            ->useLogName('kata_kunci');
    }

    public const MATCH_CONTAINS = 'contains';

    public const MATCH_WORD = 'word';

    public const MATCH_EXACT = 'exact';

    protected function casts(): array
    {
        return [
            'is_mention' => 'boolean',
            'case_sensitive' => 'boolean',
            'is_active' => 'boolean',
            'context_before' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function telegramGroups(): BelongsToMany
    {
        return $this->belongsToMany(TelegramGroup::class, 'keyword_group');
    }

    /**
     * Kosong berarti kata kunci ini berlaku untuk semua grup milik user.
     */
    public function appliesToAllGroups(): bool
    {
        return $this->telegramGroups()->doesntExist();
    }

    public function hasAutoReply(): bool
    {
        return filled($this->auto_reply_text);
    }
}
