<?php

namespace App\Livewire;

use App\Models\BotSetting;
use App\Models\TelegramGroup;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Telegram\Bot\Api;
use Telegram\Bot\Exceptions\TelegramSDKException;

#[Layout('layouts.app')]
class Settings extends Component
{
    public bool $notifDm = false;

    public ?string $linkCode = null;

    public string $botTokenInput = '';

    public ?string $connectionStatus = null;

    public ?string $connectionMessage = null;

    public ?int $webhookPendingCount = null;

    public ?string $webhookLastError = null;

    public bool $checkedConnection = false;

    public ?string $webhookStatus = null;

    public ?string $webhookMessage = null;

    public function mount(): void
    {
        $this->notifDm = (bool) Auth::user()->telegram_dm_notifications_enabled;
    }

    public function updatedNotifDm(bool $value): void
    {
        Auth::user()->update(['telegram_dm_notifications_enabled' => $value]);
    }

    public function generateLinkCode(): void
    {
        $this->linkCode = Auth::user()->generateTelegramLinkCode();
    }

    public function unlinkTelegram(): void
    {
        Auth::user()->forceFill([
            'telegram_user_id' => null,
            'telegram_username' => null,
            'telegram_link_code' => null,
            'telegram_link_code_expires_at' => null,
        ])->save();

        $this->linkCode = null;
    }

    public function saveBotToken(): void
    {
        $this->validate(['botTokenInput' => ['required', 'string']]);

        BotSetting::forUser(Auth::user())->update(['bot_token' => $this->botTokenInput]);

        $this->botTokenInput = '';
        $this->checkedConnection = false;
        $this->connectionStatus = null;
        $this->webhookStatus = null;
    }

    public function testConnection(): void
    {
        $this->checkedConnection = true;

        $token = BotSetting::activeTokenFor(Auth::user());

        if (blank($token)) {
            $this->connectionStatus = 'error';
            $this->connectionMessage = 'Token bot belum diatur.';

            return;
        }

        try {
            $api = new Api($token);
            $me = $api->getMe();

            $this->connectionStatus = 'ok';
            $this->connectionMessage = '@'.$me->username;

            BotSetting::forUser(Auth::user())->update([
                'bot_username' => $me->username,
                'last_checked_at' => now(),
            ]);

            $webhookInfo = $api->getWebhookInfo();
            $this->webhookPendingCount = $webhookInfo->pendingUpdateCount;
            $this->webhookLastError = $webhookInfo->lastErrorMessage;
        } catch (TelegramSDKException $exception) {
            $this->connectionStatus = 'error';
            $this->connectionMessage = $exception->getMessage();
        }
    }

    public function registerWebhook(): void
    {
        $user = Auth::user();
        $token = BotSetting::activeTokenFor($user);

        if (blank($token)) {
            $this->webhookStatus = 'error';
            $this->webhookMessage = 'Simpan token bot terlebih dahulu.';

            return;
        }

        $botSetting = BotSetting::forUser($user);

        if (blank($botSetting->webhook_secret)) {
            $botSetting->update(['webhook_secret' => Str::random(40)]);
            $botSetting->refresh();
        }

        $url = rtrim((string) config('app.url'), '/')."/api/telegram/webhook/{$user->id}";

        try {
            $api = new Api($token);
            $api->setWebhook([
                'url' => $url,
                'secret_token' => $botSetting->webhook_secret,
            ]);

            $this->webhookStatus = 'ok';
            $this->webhookMessage = 'Webhook berhasil didaftarkan.';
        } catch (TelegramSDKException $exception) {
            $this->webhookStatus = 'error';
            $this->webhookMessage = $exception->getMessage();
        }
    }

    public function getPrivacyWarningProperty(): bool
    {
        return TelegramGroup::query()
            ->where('owner_user_id', Auth::id())
            ->where('is_active', true)
            ->get()
            ->contains(fn (TelegramGroup $group) => ! Redis::exists('buffer:group:'.$group->chat_id));
    }

    public function render(): View
    {
        return view('livewire.settings');
    }
}
