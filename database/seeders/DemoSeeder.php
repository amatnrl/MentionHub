<?php

namespace Database\Seeders;

use App\Models\Capture;
use App\Models\Keyword;
use App\Models\Message;
use App\Models\TelegramGroup;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rina = User::factory()->create([
            'name' => 'Rina',
            'email' => 'rina@teletag.test',
            'telegram_username' => 'rina_ops',
            'onboarding_completed_at' => now(),
        ]);
        $rina->assignRole('user');

        $groupKerja = TelegramGroup::factory()->create([
            'chat_id' => -1001111111111,
            'title' => 'Tim Operasional',
            'username' => 'tim_operasional',
            'type' => 'supergroup',
        ]);

        $groupUmum = TelegramGroup::factory()->create([
            'chat_id' => -1002222222222,
            'title' => 'Diskusi Umum',
            'username' => null,
            'type' => 'group',
        ]);

        $keywordMention = Keyword::factory()->mention()->create([
            'user_id' => $rina->id,
            'term' => '@rina_ops',
            'context_before' => 3,
        ]);

        $keywordUrgent = Keyword::factory()->freeText()->create([
            'user_id' => $rina->id,
            'term' => 'urgent',
            'context_before' => 2,
        ]);

        $keywordMention->telegramGroups()->sync([]);
        $keywordUrgent->telegramGroups()->sync([$groupKerja->id]);

        $capturedAt = now()->subMinutes(15);

        $capture = Capture::factory()->create([
            'user_id' => $rina->id,
            'telegram_group_id' => $groupKerja->id,
            'trigger_message_id' => 5041,
            'matched_keywords' => [$keywordMention->term],
            'status' => Capture::STATUS_UNREAD,
            'captured_at' => $capturedAt,
        ]);

        // Dua pesan pertama adalah konteks; pesan ketiga adalah pemicu (mengandung @rina_ops).
        $messages = [
            ['sender_name' => 'Budi', 'sender_username' => 'budi_s', 'text' => 'Laporan mingguan sudah masuk semua kah?'],
            ['sender_name' => 'Sari', 'sender_username' => 'sari_w', 'text' => 'Punya tim A sudah, tim B masih menunggu.'],
            ['sender_name' => 'Budi', 'sender_username' => 'budi_s', 'text' => 'Oke, tolong dicek ya @rina_ops sebelum sore ini.'],
        ];

        foreach ($messages as $index => $data) {
            Message::factory()->create([
                'capture_id' => $capture->id,
                'tg_message_id' => 5038 + $index,
                'sender_name' => $data['sender_name'],
                'sender_username' => $data['sender_username'],
                'text' => $data['text'],
                'is_trigger' => $index === 2,
                'sent_at' => $capturedAt->copy()->subMinutes(3 - $index),
                'deep_link' => 'https://t.me/tim_operasional/'.(5038 + $index),
            ]);
        }
    }
}
