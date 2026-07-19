<?php

namespace App\Services\Telegram;

use App\Models\BotSetting;
use App\Models\TelegramGroup;
use App\Models\User;
use Telegram\Bot\Api;
use Telegram\Bot\Exceptions\TelegramSDKException;

class GroupReplySender
{
    /**
     * Kirim balasan ke grup Telegram sebagai reply ke pesan tertentu, memakai
     * bot milik $botOwner sendiri (setiap user punya bot masing-masing).
     *
     * @return int tg_message_id dari pesan balasan yang berhasil terkirim
     *
     * @throws TelegramSDKException
     */
    public function send(User $botOwner, TelegramGroup $group, int $replyToMessageId, string $text): int
    {
        $token = BotSetting::activeTokenFor($botOwner);

        if (blank($token)) {
            throw new TelegramSDKException('Token bot belum diatur. Atur token bot Anda di halaman Pengaturan.');
        }

        $api = new Api($token);

        $response = $api->sendMessage([
            'chat_id' => $group->chat_id,
            'text' => $text,
            'reply_to_message_id' => $replyToMessageId,
        ]);

        return $response->messageId;
    }
}
