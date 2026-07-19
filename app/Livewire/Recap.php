<?php

namespace App\Livewire;

use App\Support\RecapCalculator;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Recap extends Component
{
    public string $periodType = 'week';

    public string $anchorDate = '';

    public function mount(): void
    {
        $this->anchorDate = now()->toDateString();
    }

    public function usePeriodType(string $type): void
    {
        $this->periodType = $type === 'month' ? 'month' : 'week';
    }

    public function previousPeriod(): void
    {
        $this->anchorDate = $this->periodType === 'month'
            ? Carbon::parse($this->anchorDate)->subMonthNoOverflow()->toDateString()
            : Carbon::parse($this->anchorDate)->subWeek()->toDateString();
    }

    public function nextPeriod(): void
    {
        $this->anchorDate = $this->periodType === 'month'
            ? Carbon::parse($this->anchorDate)->addMonthNoOverflow()->toDateString()
            : Carbon::parse($this->anchorDate)->addWeek()->toDateString();
    }

    public function getPeriodLabelProperty(): string
    {
        return RecapCalculator::periodLabel($this->periodType, $this->anchorDate);
    }

    /**
     * @return array{start: Carbon, end: Carbon, total: int, per_group: Collection<array-key, int<0, max>>, per_keyword: Collection<array-key, int>}
     */
    public function getSummaryProperty(): array
    {
        return RecapCalculator::summarize(Auth::id(), $this->periodType, $this->anchorDate);
    }

    public function render(): View
    {
        return view('livewire.recap');
    }
}
