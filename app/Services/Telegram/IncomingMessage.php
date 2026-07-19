<?php

namespace App\Services\Telegram;

use Illuminate\Support\Carbon;

final readonly class IncomingMessage
{
    private const MEDIA_TYPES = ['photo', 'video', 'document', 'sticker', 'voice', 'audio', 'animation', 'video_note'];

    public function __construct(
        public int $chatId,
        public string $chatTitle,
        public ?string $chatUsername,
        public string $chatType,
        public int $messageId,
        public ?string $senderName,
        public ?string $senderUsername,
        public ?int $senderTgId,
        public bool $senderIsBot,
        public ?string $text,
        public array $entities,
        public ?string $mediaType,
        public ?string $mediaCaption,
        public Carbon $sentAt,
    ) {}

    public static function fromTelegramUpdate(array $update): ?self
    {
        $message = $update['message'] ?? $update['edited_message'] ?? null;

        if (! $message || ! isset($message['chat'])) {
            return null;
        }

        $chat = $message['chat'];
        $from = $message['from'] ?? [];

        [$mediaType, $mediaCaption] = self::extractMedia($message);

        $senderName = trim(($from['first_name'] ?? '').' '.($from['last_name'] ?? ''));

        return new self(
            chatId: (int) $chat['id'],
            chatTitle: $chat['title'] ?? $chat['username'] ?? 'Tanpa Nama',
            chatUsername: $chat['username'] ?? null,
            chatType: $chat['type'] ?? 'group',
            messageId: (int) $message['message_id'],
            senderName: $senderName !== '' ? $senderName : null,
            senderUsername: $from['username'] ?? null,
            senderTgId: isset($from['id']) ? (int) $from['id'] : null,
            senderIsBot: (bool) ($from['is_bot'] ?? false),
            text: $message['text'] ?? $message['caption'] ?? null,
            entities: $message['entities'] ?? $message['caption_entities'] ?? [],
            mediaType: $mediaType,
            mediaCaption: $mediaCaption,
            sentAt: isset($message['date']) ? Carbon::createFromTimestamp($message['date']) : Carbon::now(),
        );
    }

    /**
     * @return array{0: ?string, 1: ?string}
     */
    private static function extractMedia(array $message): array
    {
        foreach (self::MEDIA_TYPES as $type) {
            if (isset($message[$type])) {
                return [$type, $message['caption'] ?? null];
            }
        }

        return [null, null];
    }

    /**
     * @return array<string, mixed>
     */
    public function toMessageAttributes(): array
    {
        return [
            'tg_message_id' => $this->messageId,
            'sender_name' => $this->senderName,
            'sender_username' => $this->senderUsername,
            'sender_tg_id' => $this->senderTgId,
            'text' => $this->text,
            'media_type' => $this->mediaType,
            'media_caption' => $this->mediaCaption,
            'is_trigger' => false,
            'sent_at' => $this->sentAt->toIso8601String(),
        ];
    }
}
