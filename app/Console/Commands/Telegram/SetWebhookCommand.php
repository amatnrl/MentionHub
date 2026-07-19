<?php

namespace App\Console\Commands\Telegram;

use App\Models\BotSetting;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Telegram\Bot\Api;
use Telegram\Bot\Exceptions\TelegramSDKException;

#[Signature('telegram:webhook:set {user : ID atau email user pemilik bot} {--remove : Hapus webhook yang sedang aktif}')]
#[Description('Daftarkan (atau hapus) URL webhook bot Telegram milik seorang user ke Telegram Bot API')]
class SetWebhookCommand extends Command
{
    public function handle(): int
    {
        $identifier = $this->argument('user');

        $user = User::query()
            ->where(is_numeric($identifier) ? 'id' : 'email', $identifier)
            ->first();

        if (! $user) {
            $this->components->error("User '{$identifier}' tidak ditemukan.");

            return self::FAILURE;
        }

        $token = BotSetting::activeTokenFor($user);

        if (blank($token)) {
            $this->components->error("Token bot untuk {$user->email} belum diatur. Simpan lewat halaman Pengaturan terlebih dahulu.");

            return self::FAILURE;
        }

        $api = new Api($token);

        try {
            if ($this->option('remove')) {
                $api->deleteWebhook();
                $this->components->info('Webhook berhasil dihapus.');

                return self::SUCCESS;
            }

            $botSetting = BotSetting::forUser($user);

            if (blank($botSetting->webhook_secret)) {
                $botSetting->update(['webhook_secret' => Str::random(40)]);
            }

            $url = rtrim((string) config('app.url'), '/')."/api/telegram/webhook/{$user->id}";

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
