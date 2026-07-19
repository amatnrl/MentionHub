<?php

namespace App\Livewire;

use App\Models\Capture;
use App\Models\Keyword;
use App\Models\TelegramGroup;
use App\Services\Telegram\GroupReplySender;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Telegram\Bot\Exceptions\TelegramSDKException;

#[Layout('layouts.app')]
class CaptureList extends Component
{
    public string $search = '';

    public ?int $groupId = null;

    public ?string $keywordTerm = null;

    public string $sender = '';

    public ?string $dateFrom = null;

    public ?string $dateTo = null;

    public string $status = 'all';

    public bool $onlyStarred = false;

    public int $perPage = 10;

    /** @var array<int, int> */
    public array $selected = [];

    #[Url(as: 'capture')]
    public ?int $highlightId = null;

    /** @var array<int, string|null> */
    public array $replyErrors = [];

    /** @var array<int, int>|null */
    private ?array $matchedIds = null;

    private bool $matchedIdsResolved = false;

    public function mount(): void
    {
        if ($this->highlightId === null) {
            return;
        }

        $capture = Capture::query()->find($this->highlightId);

        if (! $capture || $capture->user_id !== Auth::id()) {
            $this->highlightId = null;

            return;
        }

        $this->groupId = $capture->telegram_group_id;

        $position = $this->baseQuery()->where('captured_at', '>=', $capture->captured_at)->count();
        $this->perPage = max($this->perPage, $position);
    }

    /**
     * @return array<string, string>
     */
    public function getListeners(): array
    {
        return [
            'echo-private:App.Models.User.'.Auth::id().',.CaptureCreated' => '$refresh',
        ];
    }

    public function updated(string $name): void
    {
        if ($name !== 'perPage' && ! str_starts_with($name, 'selected')) {
            $this->perPage = 10;
        }
    }

    /**
     * @return Collection<int, TelegramGroup>
     */
    public function getGroupOptionsProperty(): Collection
    {
        return TelegramGroup::query()
            ->whereHas('captures', fn (Builder $q) => $q->where('user_id', Auth::id()))
            ->orderBy('title')
            ->get();
    }

    /**
     * Tab grup diurutkan: grup dengan tangkapan belum dibaca terbaru dulu, lalu
     * sisanya dari tangkapan terakhir yang paling baru.
     *
     * @return Collection<int, TelegramGroup>
     */
    public function getGroupTabsProperty(): Collection
    {
        $userId = Auth::id();

        return TelegramGroup::query()
            ->select('telegram_groups.*')
            ->selectSub(
                Capture::query()
                    ->selectRaw('count(*)')
                    ->whereColumn('telegram_group_id', 'telegram_groups.id')
                    ->where('user_id', $userId)
                    ->where('status', Capture::STATUS_UNREAD),
                'unread_count'
            )
            ->selectSub(
                Capture::query()
                    ->selectRaw('max(captured_at)')
                    ->whereColumn('telegram_group_id', 'telegram_groups.id')
                    ->where('user_id', $userId)
                    ->where('status', Capture::STATUS_UNREAD),
                'latest_unread_at'
            )
            ->selectSub(
                Capture::query()
                    ->selectRaw('max(captured_at)')
                    ->whereColumn('telegram_group_id', 'telegram_groups.id')
                    ->where('user_id', $userId),
                'latest_captured_at'
            )
            ->whereHas('captures', fn (Builder $q) => $q->where('user_id', $userId))
            ->orderByRaw('latest_unread_at is null')
            ->orderByDesc('latest_unread_at')
            ->orderByDesc('latest_captured_at')
            ->get();
    }

    /**
     * @return Collection<int, Keyword>
     */
    public function getKeywordOptionsProperty(): Collection
    {
        return Keyword::query()
            ->where('user_id', Auth::id())
            ->orderBy('term')
            ->get();
    }

    /**
     * @return array<int, int>|null
     */
    protected function matchingIds(): ?array
    {
        if ($this->search === '') {
            return null;
        }

        if (! $this->matchedIdsResolved) {
            $this->matchedIds = Capture::search($this->search)
                ->where('user_id', Auth::id())
                ->keys()
                ->all();
            $this->matchedIdsResolved = true;
        }

        return $this->matchedIds;
    }

    /**
     * @return Builder<Capture>
     */
    protected function baseQuery(): Builder
    {
        $matchingIds = $this->matchingIds();

        return Capture::query()
            ->where('user_id', Auth::id())
            ->when($matchingIds !== null, fn (Builder $q) => $q->whereIn('id', $matchingIds))
            ->when($this->groupId, fn (Builder $q) => $q->where('telegram_group_id', $this->groupId))
            ->when($this->keywordTerm, fn (Builder $q) => $q->whereJsonContains('matched_keywords', $this->keywordTerm))
            ->when($this->status !== 'all', fn (Builder $q) => $q->where('status', $this->status))
            ->when($this->onlyStarred, fn (Builder $q) => $q->where('is_starred', true))
            ->when($this->dateFrom, fn (Builder $q) => $q->whereDate('captured_at', '>=', $this->dateFrom))
            ->when($this->dateTo, fn (Builder $q) => $q->whereDate('captured_at', '<=', $this->dateTo))
            ->when($this->sender !== '', fn (Builder $q) => $q->whereHas(
                'messages',
                fn (Builder $m) => $m->where('is_trigger', true)->where('sender_name', 'like', '%'.$this->sender.'%')
            ));
    }

    /**
     * @return Collection<int, Capture>
     */
    public function getCapturesProperty(): Collection
    {
        return $this->baseQuery()
            ->with(['telegramGroup', 'messages'])
            ->latest('captured_at')
            ->limit($this->perPage)
            ->get();
    }

    public function getHasMoreProperty(): bool
    {
        return $this->baseQuery()->count() > $this->perPage;
    }

    public function loadMore(): void
    {
        $this->perPage += 10;
    }

    public function markRead(int $captureId): void
    {
        $capture = Capture::query()->findOrFail($captureId);
        Gate::authorize('update', $capture);

        $capture->update(['status' => Capture::STATUS_READ]);
    }

    public function toggleStar(int $captureId): void
    {
        $capture = Capture::query()->findOrFail($captureId);
        Gate::authorize('update', $capture);

        $capture->update(['is_starred' => ! $capture->is_starred]);
    }

    public function archive(int $captureId): void
    {
        $capture = Capture::query()->findOrFail($captureId);
        Gate::authorize('update', $capture);

        $capture->update(['status' => Capture::STATUS_ARCHIVED]);
    }

    public function saveNote(int $captureId, ?string $note): void
    {
        $capture = Capture::query()->findOrFail($captureId);
        Gate::authorize('update', $capture);

        $capture->update(['note' => blank($note) ? null : $note]);
    }

    public function sendReply(int $captureId, string $text): bool
    {
        $capture = Capture::query()->with(['telegramGroup', 'messages'])->findOrFail($captureId);
        Gate::authorize('update', $capture);

        $this->replyErrors[$captureId] = null;

        $text = trim($text);

        if ($text === '') {
            $this->replyErrors[$captureId] = 'Tulis balasan terlebih dahulu.';

            return false;
        }

        if (mb_strlen($text) > 4096) {
            $this->replyErrors[$captureId] = 'Balasan maksimal 4096 karakter.';

            return false;
        }

        if (! $capture->telegramGroup->is_active) {
            $this->replyErrors[$captureId] = 'Grup ini sudah dinonaktifkan, balasan tidak bisa dikirim.';

            return false;
        }

        $trigger = $capture->triggerMessage();

        if (! $trigger) {
            $this->replyErrors[$captureId] = 'Pesan pemicu tidak ditemukan.';

            return false;
        }

        $rateLimitKey = 'capture-reply:'.Auth::id();

        if (RateLimiter::tooManyAttempts($rateLimitKey, 20)) {
            $this->replyErrors[$captureId] = 'Terlalu banyak balasan dikirim, coba lagi sebentar lagi.';

            return false;
        }

        RateLimiter::hit($rateLimitKey, 60);

        $user = Auth::user();

        try {
            $tgMessageId = app(GroupReplySender::class)->send(
                $user,
                $capture->telegramGroup,
                $trigger->tg_message_id,
                $text
            );
        } catch (TelegramSDKException $exception) {
            $this->replyErrors[$captureId] = 'Gagal mengirim balasan: '.$exception->getMessage();

            return false;
        }

        $capture->messages()->create([
            'sent_by_user_id' => $user->id,
            'tg_message_id' => $tgMessageId,
            'sender_name' => $user->name,
            'text' => $text,
            'is_trigger' => false,
            'sent_at' => now(),
        ]);

        return true;
    }

    public function markAllAsRead(): void
    {
        $this->baseQuery()->where('status', Capture::STATUS_UNREAD)->update(['status' => Capture::STATUS_READ]);
    }

    public function archiveSelected(): void
    {
        Capture::query()
            ->where('user_id', Auth::id())
            ->whereIn('id', $this->selected)
            ->update(['status' => Capture::STATUS_ARCHIVED]);

        $this->selected = [];
    }

    /**
     * @param  array<int, string>  $terms
     */
    public function highlightTerms(string $text, array $terms): string
    {
        $needles = array_filter(array_map(fn ($t) => preg_quote(ltrim((string) $t, '@'), '/'), $terms));

        if ($needles === []) {
            return e($text);
        }

        $pattern = '/(@?(?:'.implode('|', $needles).'))/iu';
        $parts = preg_split($pattern, $text, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [$text];

        return collect($parts)
            ->map(fn ($part, $i) => $i % 2 === 1
                ? '<mark>'.e($part).'</mark>'
                : e($part))
            ->implode('');
    }

    public function render(): View
    {
        return view('livewire.capture-list');
    }
}
