<div>
    <div class="py-12">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Tab grup --}}
            <div class="glass-tab-scroll">
                <button
                    type="button"
                    wire:click="$set('groupId', null)"
                    class="glass-tab {{ $this->groupId === null ? 'glass-tab--active' : '' }}"
                >
                    Semua
                </button>
                @foreach ($this->groupTabs as $group)
                    <button
                        type="button"
                        wire:click="$set('groupId', {{ $group->id }})"
                        class="glass-tab {{ (int) $this->groupId === $group->id ? 'glass-tab--active' : '' }}"
                    >
                        {{ $group->title }}
                        @if ((int) $group->unread_count > 0)
                            <span class="glass-tab__count">{{ $group->unread_count }}</span>
                        @endif
                    </button>
                @endforeach
            </div>

            {{-- Filter --}}
            <div class="glass-panel space-y-4">
                <input
                    type="text"
                    wire:model.live.debounce.400ms="search"
                    placeholder="Cari isi pesan..."
                    class="glass-input"
                >

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <select wire:model.live="keywordTerm" class="glass-input text-sm">
                        <option value="">Semua Kata Kunci</option>
                        @foreach ($this->keywordOptions as $keyword)
                            <option value="{{ $keyword->term }}">{{ $keyword->term }}</option>
                        @endforeach
                    </select>

                    <input
                        type="text"
                        wire:model.live.debounce.400ms="sender"
                        placeholder="Nama pengirim..."
                        class="glass-input text-sm"
                    >

                    <select wire:model.live="status" class="glass-input text-sm">
                        <option value="all">Semua Status</option>
                        <option value="unread">Belum Dibaca</option>
                        <option value="read">Sudah Dibaca</option>
                        <option value="archived">Diarsipkan</option>
                    </select>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <div class="glass-date-range">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" /></svg>
                        <input type="date" wire:model.live="dateFrom" aria-label="Dari tanggal">
                        <span class="glass-date-range__sep">&ndash;</span>
                        <input type="date" wire:model.live="dateTo" aria-label="Sampai tanggal">
                    </div>

                    <label class="inline-flex items-center gap-2 text-sm ms-auto" style="color: var(--text-secondary);">
                        <input type="checkbox" wire:model.live="onlyStarred" class="rounded" style="accent-color: var(--accent-warning);">
                        Hanya berbintang
                    </label>
                </div>
            </div>

            {{-- Aksi massal --}}
            <div class="flex items-center gap-3">
                <button
                    type="button"
                    x-on:click="if (await confirmAction('Tandai semua tangkapan yang cocok filter ini sebagai sudah dibaca?', { title: 'Tandai Semua Dibaca' })) $wire.markAllAsRead()"
                    class="glass-btn-soft glass-btn-soft--success"
                >
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                    Tandai Semua Dibaca
                </button>

                @if (count($selected) > 0)
                    <button
                        type="button"
                        x-on:click="if (await confirmAction('Arsipkan {{ count($selected) }} tangkapan terpilih?', { title: 'Arsipkan Terpilih' })) $wire.archiveSelected()"
                        class="glass-btn-soft glass-btn-soft--neutral"
                    >
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" /></svg>
                        Arsipkan {{ count($selected) }} Terpilih
                    </button>
                @endif
            </div>

            {{-- Daftar tangkapan --}}
            @if ($this->captures->isEmpty())
                <div class="glass-panel p-10 text-center">
                    <p style="color: var(--text-secondary);">Belum ada tangkapan yang cocok.</p>
                    <p class="mt-1 text-sm" style="color: var(--text-muted);">Coba ubah filter, atau tunggu pesan baru masuk dari grup Anda.</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach ($this->captures as $capture)
                        @php
                            $trigger = $capture->triggerMessage();
                            $contextMessages = $capture->contextMessages();
                            $autoReplyMessages = $capture->autoReplyMessages();
                            $replyMessages = $capture->replyMessages();
                            $telegramUrl = $trigger?->telegramUrl($capture->telegramGroup);
                            $isHighlighted = $this->highlightId === $capture->id;
                        @endphp
                        <div
                            id="capture-{{ $capture->id }}"
                            wire:key="capture-{{ $capture->id }}"
                            x-data="{ showContext: false }"
                            @if ($isHighlighted)
                                x-init="$el.scrollIntoView({ behavior: 'smooth', block: 'center' }); $el.classList.add('glass-highlight')"
                            @endif
                            class="glass-panel !p-0 overflow-hidden"
                        >
                            <div class="px-5 py-3 border-b flex items-center justify-between gap-3" style="border-color: var(--glass-border);">
                                <div class="flex items-center gap-3">
                                    <input
                                        type="checkbox"
                                        wire:model.live="selected"
                                        value="{{ $capture->id }}"
                                        class="rounded"
                                        style="accent-color: var(--accent-warning);"
                                    >
                                    <span class="text-sm font-medium" style="color: var(--text-primary);">{{ $capture->telegramGroup->title }}</span>
                                    @foreach ($capture->matched_keywords as $term)
                                        <span class="glass-badge glass-badge--warning">{{ $term }}</span>
                                    @endforeach
                                </div>
                                <span class="text-xs whitespace-nowrap" style="color: var(--text-muted);">{{ $capture->captured_at->diffForHumans() }}</span>
                            </div>

                            <div class="px-5 py-4 flex flex-col gap-2">
                                {{-- Pesan sebelumnya (konteks) - disembunyikan sampai diminta --}}
                                @if ($contextMessages->isNotEmpty())
                                    <button
                                        type="button"
                                        class="tg-context-toggle"
                                        x-on:click="showContext = !showContext"
                                        x-bind:aria-expanded="showContext"
                                    >
                                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" /></svg>
                                        <span x-text="showContext ? 'Sembunyikan pesan sebelumnya' : 'Lihat {{ $contextMessages->count() }} pesan sebelumnya'"></span>
                                    </button>

                                    <div class="tg-context-list" x-show="showContext" x-collapse.duration.150ms x-cloak>
                                        @foreach ($contextMessages as $context)
                                            <div class="tg-bubble">
                                                <div class="tg-bubble__sender">{{ $context->sender_name ?? 'Tanpa nama' }}</div>
                                                <div class="tg-message">{{ $context->text ? trim($context->text) : '(media tanpa teks)' }}</div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif

                                {{-- Pesan utama (pemicu tangkapan) --}}
                                @if ($trigger)
                                    <div class="tg-bubble tg-bubble--main">
                                        <div class="tg-bubble__sender">{{ $trigger->sender_name ?? 'Tanpa nama' }}</div>
                                        <div class="tg-message">{!! $this->highlightTerms($trigger->text ? trim($trigger->text) : '(media tanpa teks)', $capture->matched_keywords) !!}</div>
                                    </div>
                                @endif

                                {{-- Balasan otomatis dari kata kunci --}}
                                @foreach ($autoReplyMessages as $autoReply)
                                    <div class="tg-bubble tg-bubble--reply">
                                        <div class="tg-bubble__sender">Bot (otomatis)</div>
                                        <div class="tg-message">{{ trim($autoReply->text) }}</div>
                                    </div>
                                @endforeach

                                {{-- Balasan yang sudah dikirim dari dashboard --}}
                                @foreach ($replyMessages as $reply)
                                    <div class="tg-bubble tg-bubble--reply">
                                        <div class="tg-bubble__sender">Anda</div>
                                        <div class="tg-message">{{ trim($reply->text) }}</div>
                                    </div>
                                @endforeach
                            </div>

                            <div
                                x-data="{ replyValue: '' }"
                                class="px-5 py-3 border-t space-y-2"
                                style="border-color: var(--glass-border);"
                            >
                                <textarea
                                    x-model="replyValue"
                                    rows="2"
                                    placeholder="Tulis balasan untuk dikirim ke grup Telegram..."
                                    class="glass-input text-sm"
                                ></textarea>
                                <div class="flex items-center justify-between gap-3">
                                    <span class="text-xs" style="color: var(--accent-danger);">{{ $this->replyErrors[$capture->id] ?? '' }}</span>
                                    <button
                                        type="button"
                                        x-on:click="$wire.sendReply({{ $capture->id }}, replyValue).then((ok) => { if (ok) replyValue = '' })"
                                        class="glass-btn-soft glass-btn-soft--primary shrink-0"
                                    >
                                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.769 59.769 0 0121.485 12 59.768 59.768 0 013.27 20.876L5.999 12zm0 0h7.5" /></svg>
                                        Kirim ke Grup
                                    </button>
                                </div>
                            </div>

                            <div class="px-5 py-3 border-t" style="border-color: var(--glass-border);">
                                <textarea
                                    wire:key="note-{{ $capture->id }}"
                                    x-data="{ value: @js($capture->note ?? '') }"
                                    x-model="value"
                                    x-on:blur="$wire.saveNote({{ $capture->id }}, value)"
                                    rows="1"
                                    placeholder="Tambah catatan pribadi..."
                                    class="glass-input text-sm"
                                ></textarea>
                            </div>

                            <div class="px-5 py-3 border-t flex flex-wrap items-center gap-2" style="border-color: var(--glass-border);">
                                @if ($capture->status !== \App\Models\Capture::STATUS_READ)
                                    <button wire:click="markRead({{ $capture->id }})" class="glass-btn-soft glass-btn-soft--success">
                                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                                        Tandai Dibaca
                                    </button>
                                @endif

                                <button wire:click="toggleStar({{ $capture->id }})" class="glass-btn-soft glass-btn-soft--warning">
                                    <svg fill="{{ $capture->is_starred ? 'currentColor' : 'none' }}" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.562.562 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z" /></svg>
                                    {{ $capture->is_starred ? 'Berbintang' : 'Beri Bintang' }}
                                </button>

                                @if ($capture->status !== \App\Models\Capture::STATUS_ARCHIVED)
                                    <button
                                        type="button"
                                        x-on:click="if (await confirmAction('Arsipkan tangkapan ini?', { title: 'Arsipkan Tangkapan' })) $wire.archive({{ $capture->id }})"
                                        class="glass-btn-soft glass-btn-soft--neutral"
                                    >
                                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" /></svg>
                                        Arsipkan
                                    </button>
                                @endif

                                <button
                                    type="button"
                                    x-on:click="navigator.clipboard.writeText(@js($trigger?->text ?? ''))"
                                    class="glass-btn-soft glass-btn-soft--primary"
                                >
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.666 3.888A2.25 2.25 0 0013.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 01-.75.75H9a.75.75 0 01-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 011.927-.184" /></svg>
                                    Salin Teks
                                </button>

                                @if ($telegramUrl)
                                    <a href="{{ $telegramUrl }}" target="_blank" class="glass-btn-soft glass-btn-soft--secondary">
                                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" /></svg>
                                        Buka di Grup
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                @if ($this->hasMore)
                    <div x-intersect="$wire.loadMore()" class="p-4 text-center text-sm" style="color: var(--text-muted);">
                        Memuat lebih banyak...
                    </div>
                @endif
            @endif

        </div>
    </div>
</div>
