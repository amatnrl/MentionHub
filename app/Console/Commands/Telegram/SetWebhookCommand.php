<?php

namespace App\Console\Commands\Telegram;

use App\Models\BotSetting;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Telegram\Bot\Api;
use Telegram\Bot\Exceptions\TelegramSDKException;

#[Signature('telegram:webhook:set {--remove : Hapus webhook yang sedang aktif}')]
#[Description('Daftarkan (atau hapus) URL webhook bot Telegram ke Telegram Bot API')]
class SetWebhookCommand extends Command
{
    public function handle(): int
    {
        $token = BotSetting::activeToken();

        if (blank($token)) {
            $this->components->error('Token bot belum diatur. Isi TELEGRAM_BOT_TOKEN di .env atau simpan lewat halaman Pengaturan.');

            return self::FAILURE;
        }

        $api = new Api($token);

        try {
            if ($this->option('remove')) {
                $api->deleteWebhook();
                $this->components->info('Webhook berhasil dihapus.');

                return self::SUCCESS;
            }

            $botSetting = BotSetting::current();

            if (blank($botSetting->webhook_secret)) {
                $botSetting->update(['webhook_secret' => Str::random(40)]);
            }

            $url = rtrim((string) config('app.url'), '/').'/api/telegram/webhook';

            $api->setWebhook([
                'url' => $url,
                'secret_token' => $botSetting->webhook_secret,
            ]);

            $this->components->info("Webhook berhasil didaftarkan ke: {$url}");

            return self::SUCCESS;
        } catch (TelegramSDKException $exception) {
            $this->components->error('Gagal mendaftarkan webhook: '.$exception->getMessage());

            return self::FAILURE;
        }
    }
}
