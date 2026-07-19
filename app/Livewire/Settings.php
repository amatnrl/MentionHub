<?php

namespace App\Livewire;

use App\Models\BotSetting;
use App\Models\TelegramGroup;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redis;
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
        $this->authorizeAdmin();

        $this->validate(['botTokenInput' => ['required', 'string']]);

        BotSetting::current()->update(['bot_token' => $this->botTokenInput]);

        $this->botTokenInput = '';
        $this->checkedConnection = false;
        $this->connectionStatus = null;
    }

    public function testConnection(): void
    {
        $this->authorizeAdmin();

        $this->checkedConnection = true;

        $token = BotSetting::activeToken();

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

            BotSetting::current()->update([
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

    public function getPrivacyWarningProperty(): bool
    {
        $this->authorizeAdmin();

        return TelegramGroup::query()
            ->where('is_active', true)
            ->get()
            ->contains(fn (TelegramGroup $group) => ! Redis::exists('buffer:group:'.$group->chat_id));
    }

    private function authorizeAdmin(): void
    {
        abort_unless(Auth::user()?->hasRole('admin'), 403);
    }

    public function render(): View
    {
        return view('livewire.settings');
    }
}
