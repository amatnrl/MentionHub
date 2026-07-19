<div>
    <div class="py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <div class="flex items-center justify-between flex-wrap gap-3">
                <h2 class="text-xl font-semibold" style="color: var(--text-primary);">Rekap</h2>

                <div class="flex items-center gap-2">
                    <a
                        href="{{ route('recap.export-pdf', ['periodType' => $periodType, 'anchorDate' => $anchorDate]) }}"
                        target="_blank"
                        class="glass-btn text-sm py-1.5"
                    >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
                        Ekspor PDF
                    </a>
                    <a
                        href="{{ route('recap.export-excel', ['periodType' => $periodType, 'anchorDate' => $anchorDate]) }}"
                        class="glass-btn text-sm py-1.5"
                    >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
                        Ekspor Excel
                    </a>
                </div>
            </div>

            <div class="glass-panel flex items-center justify-between flex-wrap gap-3">
                <div class="inline-flex rounded-md overflow-hidden" style="border: 1px solid var(--glass-border);">
                    <button
                        wire:click="usePeriodType('week')"
                        class="px-3 py-1.5 text-sm transition"
                        style="{{ $periodType === 'week' ? 'background: linear-gradient(135deg, var(--accent-primary), var(--accent-secondary)); color:#fff;' : 'color: var(--text-secondary);' }}"
                    >
                        Mingguan
                    </button>
                    <button
                        wire:click="usePeriodType('month')"
                        class="px-3 py-1.5 text-sm transition"
                        style="{{ $periodType === 'month' ? 'background: linear-gradient(135deg, var(--accent-primary), var(--accent-secondary)); color:#fff;' : 'color: var(--text-secondary);' }}"
                    >
                        Bulanan
                    </button>
                </div>

                <div class="flex items-center gap-3">
                    <button wire:click="previousPeriod" class="glass-btn px-2 py-1">&larr;</button>
                    <span class="text-sm font-medium" style="color: var(--text-secondary);">{{ $this->periodLabel }}</span>
                    <button wire:click="nextPeriod" class="glass-btn px-2 py-1">&rarr;</button>
                </div>
            </div>

            <div class="glass-card">
                <div class="glass-icon-chip" style="background: rgba(56, 189, 248, 0.18); color: var(--accent-primary);">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" /></svg>
                </div>
                <p class="glass-card__label mt-2">Total Tangkapan</p>
                <p class="glass-card__value">{{ $this->summary['total'] }}</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="glass-panel !p-0 overflow-hidden">
                    <div class="px-6 py-4 border-b" style="border-color: var(--glass-border);">
                        <h3 class="font-semibold" style="color: var(--text-primary);">Per Grup</h3>
                    </div>
                    @if ($this->summary['per_group']->isEmpty())
                        <p class="px-6 py-4 text-sm" style="color: var(--text-muted);">Belum ada data pada periode ini.</p>
                    @else
                        <ul class="divide-y" style="border-color: var(--glass-border);">
                            @foreach ($this->summary['per_group'] as $group => $count)
                                <li class="px-6 py-3 flex items-center justify-between text-sm">
                                    <span style="color: var(--text-secondary);">{{ $group }}</span>
                                    <span class="font-medium" style="color: var(--text-primary);">{{ $count }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <div class="glass-panel !p-0 overflow-hidden">
                    <div class="px-6 py-4 border-b" style="border-color: var(--glass-border);">
                        <h3 class="font-semibold" style="color: var(--text-primary);">Per Kata Kunci</h3>
                    </div>
                    @if ($this->summary['per_keyword']->isEmpty())
                        <p class="px-6 py-4 text-sm" style="color: var(--text-muted);">Belum ada data pada periode ini.</p>
                    @else
                        <ul class="divide-y" style="border-color: var(--glass-border);">
                            @foreach ($this->summary['per_keyword'] as $term => $count)
                                <li class="px-6 py-3 flex items-center justify-between text-sm">
                                    <span style="color: var(--text-secondary);">{{ $term }}</span>
                                    <span class="font-medium" style="color: var(--text-primary);">{{ $count }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>
