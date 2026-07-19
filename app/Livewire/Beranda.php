<?php

namespace App\Livewire;

use App\Models\Capture;
use App\Models\Keyword;
use App\Models\TelegramGroup;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Beranda extends Component
{
    /**
     * @return array<string, string>
     */
    public function getListeners(): array
    {
        return [
            'echo-private:App.Models.User.'.Auth::id().',.CaptureCreated' => '$refresh',
        ];
    }

    /**
     * @return array<string, int>
     */
    public function getStatsProperty(): array
    {
        $userId = Auth::id();

        return [
            'hari_ini' => Capture::query()->where('user_id', $userId)->whereDate('captured_at', today())->count(),
            'belum_dibaca' => Capture::query()->where('user_id', $userId)->where('status', Capture::STATUS_UNREAD)->count(),
            'grup_aktif' => TelegramGroup::query()->where('owner_user_id', $userId)->where('is_active', true)->count(),
            'kata_kunci_aktif' => Keyword::query()->where('user_id', $userId)->where('is_active', true)->count(),
        ];
    }

    /**
     * @return Collection<int, Capture>
     */
    public function getTangkapanTerbaruProperty(): Collection
    {
        return Capture::query()
            ->where('user_id', Auth::id())
            ->with(['telegramGroup', 'messages'])
            ->latest('captured_at')
            ->limit(8)
            ->get();
    }

    public function render(): View
    {
        return view('livewire.beranda');
    }
}
