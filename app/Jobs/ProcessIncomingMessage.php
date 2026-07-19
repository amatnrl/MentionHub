<?php

namespace App\Jobs;

use App\Events\CaptureCreated;
use App\Models\Capture;
use App\Models\Keyword;
use App\Models\Message;
use App\Models\TelegramGroup;
use App\Models\User;
use App\Services\Telegram\GroupReplySender;
use App\Services\Telegram\IncomingMessage;
use App\Services\Telegram\KeywordMatcher;
use App\Services\Telegram\MessageBuffer;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Telegram\Bot\Exceptions\TelegramSDKException;

class ProcessIncomingMessage implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * @param  array<string, mixed>  $update
     */
    public function __construct(public int $botOwnerUserId, public array $update) {}

    public function handle(MessageBuffer $buffer, KeywordMatcher $matcher, GroupReplySender $replySender): void
    {
        $incoming = IncomingMessage::fromTelegramUpdate($this->update);

        if (! $incoming) {
            return;
        }

        $botOwner = User::find($this->botOwnerUserId);

        if (! $botOwner) {
            return;
        }

        // Mencegah bot memproses ulang pesannya sendiri (mis. balasan otomatis) —
        // penting sekarang bot bisa mengirim pesan ke grup, bukan cuma menerima.
        if ($incoming->senderIsBot) {
            return;
        }

        if ($incoming->chatType === 'private') {
            $this->handlePrivateMessage($incoming);

            return;
        }

        $group = $this->resolveGroup($incoming, $botOwner);

        if (! $group->is_active) {
            return;
        }

        $buffer->push($group->chat_id, $incoming->toMessageAttributes());

        if (blank($incoming->text)) {
            return;
        }

        $keywords = $this->activeKeywordsForGroup($group, $botOwner);
        $matched = $matcher->match($incoming, $keywords);

        /** @var array<int, Capture> $captures */
        $captures = [];

        foreach ($matched->groupBy('user_id') as $userId => $userKeywords) {
            $captures[$userId] = $this->createCapture($group, $incoming, $buffer, $userKeywords);
        }

        $autoReplyKeyword = $this->findAutoReplyKeyword($incoming, $matcher, $matched);

        if ($autoReplyKeyword) {
            $this->sendAutoReply($botOwner, $group, $incoming, $autoReplyKeyword, $captures[$autoReplyKeyword->user_id] ?? null, $replySender);
        }
    }

    /**
     * Cari kata kunci pertama (paling lama dibuat) yang cocok dan punya balasan
     * otomatis aktif, dengan syarat tag-nya (kalau ada) juga terpenuhi di pesan
     * ini. Hanya satu balasan yang dikirim per pesan meski beberapa kata kunci
     * milik user berbeda sama-sama cocok, supaya bot tidak membalas berkali-kali.
     *
     * @param  Collection<int, Keyword>  $matched
     */
    private function findAutoReplyKeyword(IncomingMessage $incoming, KeywordMatcher $matcher, Collection $matched): ?Keyword
    {
        return $matched->sortBy('id')->first(function (Keyword $keyword) use ($incoming, $matcher) {
            if (! $keyword->hasAutoReply()) {
                return false;
            }

            if ($keyword->auto_reply_tag && ! $matcher->messageMentions($incoming, $keyword->auto_reply_tag)) {
                return false;
            }

            return true;
        });
    }

    private function sendAutoReply(
        User $botOwner,
        TelegramGroup $group,
        IncomingMessage $incoming,
        Keyword $keyword,
        ?Capture $capture,
        GroupReplySender $replySender,
    ): void {
        try {
            $tgMessageId = $replySender->send($botOwner, $group, $incoming->messageId, (string) $keyword->auto_reply_text);
        } catch (TelegramSDKException $exception) {
            Log::warning('Gagal mengirim balasan otomatis Telegram', [
                'keyword_id' => $keyword->id,
                'telegram_group_id' => $group->id,
                'error' => $exception->getMessage(),
            ]);

            return;
        }

        $capture?->messages()->create([
            'is_auto_reply' => true,
            'tg_message_id' => $tgMessageId,
            'sender_name' => 'Bot',
            'text' => $keyword->auto_reply_text,
            'is_trigger' => false,
            'sent_at' => now(),
        ]);
    }

    private function handlePrivateMessage(IncomingMessage $incoming): void
    {
        $text = trim($incoming->text ?? '');

        if (! str_starts_with($text, '/tautkan') || ! $incoming->senderTgId) {
            return;
        }

        $code = trim(Str::after($text, '/tautkan'));

        if ($code === '') {
            return;
        }

        $user = User::query()
            ->where('telegram_link_code', $code)
            ->where('telegram_link_code_expires_at', '>', now())
            ->first();

        if (! $user) {
            return;
        }

        $user->forceFill([
            'telegram_user_id' => $incoming->senderTgId,
            'telegram_username' => $incoming->senderUsername,
            'telegram_link_code' => null,
            'telegram_link_code_expires_at' => null,
        ])->save();
    }

    private function resolveGroup(IncomingMessage $incoming, User $botOwner): TelegramGroup
    {
        $group = TelegramGroup::query()->firstWhere('chat_id', $incoming->chatId);

        if (! $group) {
            return TelegramGroup::create([
                'owner_user_id' => $botOwner->id,
                'chat_id' => $incoming->chatId,
                'title' => $incoming->chatTitle,
                'username' => $incoming->chatUsername,
                'type' => $incoming->chatType,
                'is_active' => true,
                'added_at' => now(),
            ]);
        }

        $group->fill([
            'title' => $incoming->chatTitle,
            'username' => $incoming->chatUsername,
            'type' => $incoming->chatType,
        ])->save();

        return $group;
    }

    /**
     * @return Collection<int, Keyword>
     */
    private function activeKeywordsForGroup(TelegramGroup $group, User $botOwner): Collection
    {
        return Keyword::query()
            ->where('user_id', $botOwner->id)
            ->where('is_active', true)
            ->where(function ($query) use ($group) {
                $query->whereDoesntHave('telegramGroups')
                    ->orWhereHas('telegramGroups', fn ($q) => $q->whereKey($group->id));
            })
            ->get();
    }

    /**
     * @param  Collection<int, Keyword>  $keywords
     */
    private function createCapture(TelegramGroup $group, IncomingMessage $incoming, MessageBuffer $buffer, Collection $keywords): Capture
    {
        $contextCount = (int) $keywords->max('context_before');

        $capture = Capture::create([
            'user_id' => $keywords->first()->user_id,
            'telegram_group_id' => $group->id,
            'trigger_message_id' => $incoming->messageId,
            'matched_keywords' => $keywords->pluck('term')->values()->all(),
            'status' => Capture::STATUS_UNREAD,
            'captured_at' => $incoming->sentAt,
        ]);

        foreach ($buffer->contextBefore($group->chat_id, $contextCount) as $contextMessage) {
            Message::create([...$contextMessage, 'capture_id' => $capture->id, 'is_trigger' => false]);
        }

        Message::create([...$incoming->toMessageAttributes(), 'capture_id' => $capture->id, 'is_trigger' => true]);

        CaptureCreated::dispatch($capture);

        return $capture;
    }
}
