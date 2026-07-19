<?php

namespace App\Livewire;

use App\Models\Keyword;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class OnboardingWizard extends Component
{
    public int $step = 1;

    public string $term = '';

    public bool $isMention = true;

    public function nextStep(): void
    {
        $this->step = min(3, $this->step + 1);
    }

    public function addFirstKeyword(): void
    {
        $this->validate([
            'term' => ['required', 'string', 'max:255'],
        ]);

        Keyword::create([
            'user_id' => Auth::id(),
            'term' => $this->term,
            'match_type' => Keyword::MATCH_CONTAINS,
            'is_mention' => $this->isMention,
            'context_before' => 3,
            'case_sensitive' => false,
            'is_active' => true,
        ]);

        $this->step = 3;
    }

    public function finish(): void
    {
        Auth::user()->update(['onboarding_completed_at' => now()]);

        $this->redirect(route('dashboard'), navigate: true);
    }

    public function render(): View
    {
        return view('livewire.onboarding-wizard');
    }
}
