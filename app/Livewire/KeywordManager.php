<?php

namespace App\Livewire;

use App\Models\Keyword;
use App\Models\TelegramGroup;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class KeywordManager extends Component
{
    public bool $showForm = false;

    public ?int $editingId = null;

    public string $term = '';

    public string $matchType = Keyword::MATCH_CONTAINS;

    public bool $isMention = false;

    public int $contextBefore = 3;

    public bool $caseSensitive = false;

    public bool $isActive = true;

    public string $autoReplyTag = '';

    public string $autoReplyText = '';

    /** @var array<int, int> */
    public array $selectedGroupIds = [];

    /**
     * @return Collection<int, Keyword>
     */
    public function getKeywordsProperty(): Collection
    {
        return Keyword::query()
            ->where('user_id', Auth::id())
            ->with('telegramGroups')
            ->latest()
            ->get();
    }

    /**
     * @return Collection<int, TelegramGroup>
     */
    public function getGroupOptionsProperty(): Collection
    {
        return TelegramGroup::query()
            ->where('owner_user_id', Auth::id())
            ->orderBy('title')
            ->get();
    }

    public function openCreateForm(): void
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function openEditForm(int $keywordId): void
    {
        $keyword = Keyword::query()->with('telegramGroups')->findOrFail($keywordId);
        Gate::authorize('update', $keyword);

        $this->editingId = $keyword->id;
        $this->term = $keyword->term;
        $this->matchType = $keyword->match_type;
        $this->isMention = $keyword->is_mention;
        $this->contextBefore = $keyword->context_before;
        $this->caseSensitive = $keyword->case_sensitive;
        $this->isActive = $keyword->is_active;
        $this->autoReplyTag = (string) $keyword->auto_reply_tag;
        $this->autoReplyText = (string) $keyword->auto_reply_text;
        $this->selectedGroupIds = $keyword->telegramGroups->pluck('id')->all();
        $this->showForm = true;
    }

    public function save(): void
    {
        $validated = $this->validate([
            'term' => ['required', 'string', 'max:255'],
            'matchType' => ['required', 'in:'.implode(',', [Keyword::MATCH_CONTAINS, Keyword::MATCH_WORD, Keyword::MATCH_EXACT])],
            'contextBefore' => ['required', 'integer', 'between:0,10'],
            'autoReplyTag' => ['nullable', 'string', 'max:255'],
            'autoReplyText' => ['nullable', 'string', 'max:4096', 'required_with:autoReplyTag'],
            'selectedGroupIds' => ['array'],
            'selectedGroupIds.*' => ['integer', 'exists:telegram_groups,id'],
        ]);

        $attributes = [
            'user_id' => Auth::id(),
            'term' => $validated['term'],
            'match_type' => $validated['matchType'],
            'is_mention' => $this->isMention,
            'context_before' => $validated['contextBefore'],
            'case_sensitive' => $this->caseSensitive,
            'is_active' => $this->isActive,
            'auto_reply_tag' => filled($validated['autoReplyTag'] ?? null) ? trim($validated['autoReplyTag']) : null,
            'auto_reply_text' => filled($validated['autoReplyText'] ?? null) ? trim($validated['autoReplyText']) : null,
        ];

        if ($this->editingId) {
            $keyword = Keyword::query()->findOrFail($this->editingId);
            Gate::authorize('update', $keyword);
            $keyword->update($attributes);
        } else {
            $keyword = Keyword::create($attributes);
        }

        $keyword->telegramGroups()->sync($this->selectedGroupIds);

        $this->resetForm();
        $this->showForm = false;
    }

    public function delete(int $keywordId): void
    {
        $keyword = Keyword::query()->findOrFail($keywordId);
        Gate::authorize('delete', $keyword);

        $keyword->delete();
    }

    public function toggleActive(int $keywordId): void
    {
        $keyword = Keyword::query()->findOrFail($keywordId);
        Gate::authorize('update', $keyword);

        $keyword->update(['is_active' => ! $keyword->is_active]);
    }

    public function cancel(): void
    {
        $this->resetForm();
        $this->showForm = false;
    }

    private function resetForm(): void
    {
        $this->reset(['editingId', 'term', 'matchType', 'isMention', 'contextBefore', 'caseSensitive', 'isActive', 'autoReplyTag', 'autoReplyText', 'selectedGroupIds']);
        $this->matchType = Keyword::MATCH_CONTAINS;
        $this->contextBefore = 3;
        $this->isActive = true;
        $this->resetValidation();
    }

    public function render(): View
    {
        return view('livewire.keyword-manager');
    }
}
