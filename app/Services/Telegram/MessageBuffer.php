<?php

namespace App\Services\Telegram;

use Illuminate\Support\Facades\Redis;

class MessageBuffer
{
    private const MAX_MESSAGES = 10;

    private const TTL_SECONDS = 86400;

    public function push(int $chatId, array $message): void
    {
        $key = $this->key($chatId);

        Redis::lpush($key, json_encode($message));
        Redis::ltrim($key, 0, self::MAX_MESSAGES - 1);
        Redis::expire($key, self::TTL_SECONDS);
    }

    /**
     * Ambil N pesan sebelum pesan yang baru saja di-push (index 0), diurutkan dari yang terlama.
     *
     * @return array<int, array<string, mixed>>
     */
    public function contextBefore(int $chatId, int $count): array
    {
        if ($count <= 0) {
            return [];
        }

        $items = Redis::lrange($this->key($chatId), 1, $count);

        $decoded = array_map(fn (string $item) => json_decode($item, true), $items);

        return array_reverse($decoded);
    }

    private function key(int $chatId): string
    {
        return "buffer:group:{$chatId}";
    }
}
