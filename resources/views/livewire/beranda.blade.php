<div>
    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <div class="glass-grid">
                <div class="glass-card glass-card--stat">
                    <div class="glass-icon-chip" style="background: rgba(56, 189, 248, 0.18); color: var(--accent-primary);">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8.25V18a2.25 2.25 0 002.25 2.25h13.5A2.25 2.25 0 0021 18V8.25m-18 0V6a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 6v2.25m-18 0h18M9.75 12h4.5" /></svg>
                    </div>
                    <p class="glass-card__label">Tangkapan Hari Ini</p>
                    <p class="glass-card__value">{{ $this->stats['hari_ini'] }}</p>
                </div>
                <div class="glass-card glass-card--stat">
                    <div class="glass-icon-chip" style="background: rgba(251, 191, 36, 0.18); color: var(--accent-warning);">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" /></svg>
                    </div>
                    <p class="glass-card__label">Belum Dibaca</p>
                    <p class="glass-card__value" style="color: var(--accent-warning);">{{ $this->stats['belum_dibaca'] }}</p>
                </div>
                <div class="glass-card glass-card--stat">
                    <div class="glass-icon-chip" style="background: rgba(167, 139, 250, 0.18); color: var(--accent-secondary);">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" /></svg>
                    </div>
                    <p class="glass-card__label">Grup Aktif</p>
                    <p class="glass-card__value">{{ $this->stats['grup_aktif'] }}</p>
                </div>
                <div class="glass-card glass-card--stat">
                    <div class="glass-icon-chip" style="background: rgba(45, 212, 191, 0.18); color: var(--accent-tertiary);">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.169.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" /><path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z" /></svg>
                    </div>
                    <p class="glass-card__label">Kata Kunci Aktif</p>
                    <p class="glass-card__value">{{ $this->stats['kata_kunci_aktif'] }}</p>
                </div>
            </div>

            <div class="glass-panel !p-0 overflow-hidden">
                <div class="px-5 py-3.5 border-b flex items-center justify-between gap-2" style="border-color: var(--glass-border);">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" style="color: var(--accent-primary);"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM3.75 12h.007v.008H3.75V12zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm-.375 5.25h.007v.008H3.75v-.008zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" /></svg>
                        <h3 class="font-semibold text-sm" style="color: var(--text-primary);">Tangkapan Terbaru</h3>
                        @if (!$this->tangkapanTerbaru->isEmpty())
                            <span class="glass-badge glass-badge--xs">{{ $this->tangkapanTerbaru->count() }}</span>
                        @endif
                    </div>
                    <a href="{{ route('captures.index') }}" wire:navigate class="text-xs font-medium inline-flex items-center gap-1 shrink-0" style="color: var(--accent-primary);">
                        Lihat semua
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25 21 12m0 0-3.75 3.75M21 12H3" /></svg>
                    </a>
                </div>

                @if ($this->tangkapanTerbaru->isEmpty())
                    <div class="p-10 text-center">
                        <p style="color: var(--text-secondary);">Belum ada tangkapan.</p>
                        <p class="mt-1 text-sm" style="color: var(--text-muted);">
                            Pastikan bot sudah ada di grup Anda dan kata kunci sudah aktif.
                            Lihat <a href="{{ route('help') }}" wire:navigate class="underline" style="color: var(--accent-secondary);">halaman Bantuan</a> untuk panduan.
                        </p>
                    </div>
                @else
                    <ul class="divide-y" style="border-color: var(--glass-border);">
                        @foreach ($this->tangkapanTerbaru as $capture)
                            @php
                                $trigger = $capture->triggerMessage();
                                $isUnread = $capture->status === \App\Models\Capture::STATUS_UNREAD;
                                $initial = strtoupper(substr($capture->telegramGroup->title, 0, 1));
                                $visibleTerms = array_slice($capture->matched_keywords, 0, 2);
                                $extraTerms = count($capture->matched_keywords) - count($visibleTerms);
                                $telegramUrl = $trigger?->telegramUrl($capture->telegramGroup);
                            @endphp
                            <li class="glass-feed-item {{ $isUnread ? 'glass-feed-item--unread' : '' }}">
                                <div class="glass-feed-avatar">{{ $initial }}</div>
                                <div class="glass-feed-body">
                                    <div class="glass-feed-top">
                                        <span class="glass-feed-title">{{ $capture->telegramGroup->title }}</span>
                                        <span class="glass-feed-time">{{ $capture->captured_at->diffForHumans() }}</span>
                                    </div>
                                    @if ($isUnread)
                                        <span class="glass-feed-unread-badge">Belum dibaca</span>
                                    @endif
                                    <p class="glass-feed-message">{{ $trigger?->text ?? '(media tanpa teks)' }}</p>
                                    <div class="glass-feed-tags">
                                        @foreach ($visibleTerms as $term)
                                            <span class="glass-badge glass-badge--warning glass-badge--xs">{{ $term }}</span>
                                        @endforeach
                                        @if ($extraTerms > 0)
                                            <span class="glass-badge glass-badge--xs">+{{ $extraTerms }}</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="glass-feed-actions">
                                    @if ($telegramUrl)
                                        <a href="{{ $telegramUrl }}" target="_blank" class="glass-feed-action glass-feed-action--primary" title="Buka pesan ini di Telegram" aria-label="Buka pesan ini di Telegram">
                                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" /></svg>
                                            <span>Buka di Telegram</span>
                                        </a>
                                    @endif
                                    <a href="{{ route('captures.index', ['capture' => $capture->id]) }}" wire:navigate class="glass-feed-action glass-feed-action--neutral" title="Lihat detail tangkapan ini" aria-label="Lihat detail tangkapan ini">
                                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM3.75 12h.007v.008H3.75V12zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm-.375 5.25h.007v.008H3.75v-.008zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" /></svg>
                                        <span>Lihat di Tangkapan</span>
                                    </a>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

        </div>
    </div>
</div>
