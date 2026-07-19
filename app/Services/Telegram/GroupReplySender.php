<?php

namespace App\Services\Telegram;

use App\Models\BotSetting;
use App\Models\TelegramGroup;
use Telegram\Bot\Api;
use Telegram\Bot\Exceptions\TelegramSDKException;

class GroupReplySender
{
    /**
     * Kirim balasan ke grup Telegram sebagai reply ke pesan tertentu.
     *
     * @return int tg_message_id dari pesan balasan yang berhasil terkirim
     *
     * @throws TelegramSDKException
     */
    public function send(TelegramGroup $group, int $replyToMessageId, string $text): int
    {
        $token = BotSetting::activeToken();

        if (blank($token)) {
            throw new TelegramSDKException('Token bot belum diatur. Hubungi admin untuk mengatur token di halaman Pengaturan.');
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
