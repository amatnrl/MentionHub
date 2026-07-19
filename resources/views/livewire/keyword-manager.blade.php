<div>
    <div class="py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold" style="color: var(--text-primary);">Kata Kunci</h2>
                @unless ($showForm)
                    <button wire:click="openCreateForm" class="glass-btn glass-btn--primary text-sm">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                        Tambah Kata Kunci
                    </button>
                @endunless
            </div>

            @if ($showForm)
                <div class="glass-panel space-y-4">
                    <h3 class="font-semibold" style="color: var(--text-primary);">{{ $editingId ? 'Ubah Kata Kunci' : 'Tambah Kata Kunci Baru' }}</h3>

                    <div>
                        <label class="block text-sm font-medium" style="color: var(--text-secondary);">Kata Kunci / Username</label>
                        <input
                            type="text"
                            wire:model="term"
                            placeholder="Contoh: @budi_santoso atau urgent"
                            class="glass-input mt-1"
                        >
                        <p class="mt-1 text-xs" style="color: var(--text-muted);">Bisa berupa tag username (diawali @) atau kata bebas.</p>
                        @error('term') <p class="mt-1 text-xs" style="color: var(--accent-danger);">{{ $message }}</p> @enderror
                    </div>

                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" wire:model="isMention" class="rounded" style="accent-color: var(--accent-warning);">
                        <span class="text-sm" style="color: var(--text-secondary);">Ini adalah tag username (deteksi lewat mention Telegram, bukan sekadar teks)</span>
                    </label>

                    <div>
                        <label class="block text-sm font-medium" style="color: var(--text-secondary);">Tipe Pencocokan</label>
                        <select wire:model="matchType" class="glass-input mt-1 text-sm">
                            <option value="{{ \App\Models\Keyword::MATCH_CONTAINS }}">Mengandung — kata muncul di mana saja dalam pesan</option>
                            <option value="{{ \App\Models\Keyword::MATCH_WORD }}">Kata Utuh — harus berdiri sendiri, bukan bagian dari kata lain</option>
                            <option value="{{ \App\Models\Keyword::MATCH_EXACT }}">Persis Sama — seluruh isi pesan harus sama persis</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium" style="color: var(--text-secondary);">
                            Ambil berapa pesan sebelum pesan yang mengandung kata ini?
                        </label>
                        <div class="mt-1 flex items-center gap-3">
                            <input type="range" min="0" max="10" step="1" wire:model.live="contextBefore" class="w-full" style="accent-color: var(--accent-primary);">
                            <span class="text-sm font-medium w-6 text-center" style="color: var(--text-secondary);">{{ $contextBefore }}</span>
                        </div>
                        <p class="mt-1 text-xs" style="color: var(--text-muted);">Pesan-pesan sebelumnya ini akan ikut disimpan sebagai konteks percakapan.</p>
                        @error('contextBefore') <p class="mt-1 text-xs" style="color: var(--accent-danger);">{{ $message }}</p> @enderror
                    </div>

                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" wire:model="caseSensitive" class="rounded" style="accent-color: var(--accent-warning);">
                        <span class="text-sm" style="color: var(--text-secondary);">Peka huruf besar/kecil (biasanya tidak perlu diaktifkan)</span>
                    </label>

                    <div class="rounded-lg p-4 space-y-3" style="background: color-mix(in srgb, var(--accent-primary) 6%, transparent); border: 1px solid var(--glass-border);">
                        <div>
                            <p class="text-sm font-medium" style="color: var(--text-secondary);">Balasan Otomatis (opsional)</p>
                            <p class="mt-1 text-xs" style="color: var(--text-muted);">
                                Kalau diisi, bot akan otomatis membalas ke grup setiap kali kata kunci ini cocok.
                                Isi juga "Tag wajib" kalau balasan hanya boleh terkirim ketika kata kunci ini
                                muncul bersamaan dengan tag tertentu, misalnya kata "moban" + tag "@amatnrl".
                            </p>
                        </div>

                        <div>
                            <label class="block text-xs font-medium" style="color: var(--text-secondary);">Tag wajib (opsional)</label>
                            <input
                                type="text"
                                wire:model="autoReplyTag"
                                placeholder="Contoh: amatnrl"
                                class="glass-input mt-1 text-sm"
                            >
                            @error('autoReplyTag') <p class="mt-1 text-xs" style="color: var(--accent-danger);">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-medium" style="color: var(--text-secondary);">Teks balasan otomatis</label>
                            <textarea
                                wire:model="autoReplyText"
                                rows="2"
                                placeholder="Contoh: siap wait om"
                                class="glass-input mt-1 text-sm"
                            ></textarea>
                            @error('autoReplyText') <p class="mt-1 text-xs" style="color: var(--accent-danger);">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium" style="color: var(--text-secondary);">Berlaku untuk Grup</label>
                        <p class="mt-1 text-xs" style="color: var(--text-muted);">Kosongkan semua untuk berlaku di semua grup yang dipantau.</p>
                        <div class="mt-2 space-y-1 max-h-40 overflow-y-auto">
                            @foreach ($this->groupOptions as $group)
                                <label class="flex items-center gap-2">
                                    <input type="checkbox" wire:model="selectedGroupIds" value="{{ $group->id }}" class="rounded" style="accent-color: var(--accent-warning);">
                                    <span class="text-sm" style="color: var(--text-secondary);">{{ $group->title }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" wire:model="isActive" class="rounded" style="accent-color: var(--accent-warning);">
                        <span class="text-sm" style="color: var(--text-secondary);">Aktif</span>
                    </label>

                    <div class="flex items-center gap-3 pt-2">
                        <button wire:click="save" class="glass-btn glass-btn--primary text-sm">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                            Simpan
                        </button>
                        <button wire:click="cancel" class="glass-btn text-sm">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                            Batal
                        </button>
                    </div>
                </div>
            @endif

            @if ($this->keywords->isEmpty())
                <div class="glass-panel p-10 text-center">
                    <p style="color: var(--text-secondary);">Belum ada kata kunci.</p>
                    <p class="mt-1 text-sm" style="color: var(--text-muted);">Tambahkan kata kunci pertama Anda, misalnya tag username Anda sendiri, agar MentionHub mulai memantau grup.</p>
                </div>
            @else
                <div class="glass-panel !p-0 overflow-hidden divide-y" style="border-color: var(--glass-border);">
                    @foreach ($this->keywords as $keyword)
                        <div wire:key="keyword-{{ $keyword->id }}" class="px-6 py-4 flex items-center justify-between gap-4" style="border-color: var(--glass-border);">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="font-medium" style="color: var(--text-primary);">{{ $keyword->term }}</span>
                                    <span class="glass-badge">
                                        {{ match ($keyword->match_type) {
                                            \App\Models\Keyword::MATCH_WORD => 'Kata Utuh',
                                            \App\Models\Keyword::MATCH_EXACT => 'Persis Sama',
                                            default => 'Mengandung',
                                        } }}
                                    </span>
                                    @if (! $keyword->is_active)
                                        <span class="glass-badge" style="opacity: 0.6;">Nonaktif</span>
                                    @endif
                                    @if ($keyword->hasAutoReply())
                                        <span class="glass-badge glass-badge--info">
                                            Balas otomatis{{ $keyword->auto_reply_tag ? ' + tag @'.$keyword->auto_reply_tag : '' }}
                                        </span>
                                    @endif
                                </div>
                                <p class="mt-1 text-xs" style="color: var(--text-muted);">
                                    Konteks {{ $keyword->context_before }} pesan &middot;
                                    {{ $keyword->telegramGroups->isEmpty() ? 'Semua grup' : $keyword->telegramGroups->pluck('title')->implode(', ') }}
                                </p>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <button wire:click="toggleActive({{ $keyword->id }})" class="glass-btn text-xs px-2.5 py-1">
                                    {{ $keyword->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                                <button wire:click="openEditForm({{ $keyword->id }})" class="glass-btn text-xs px-2.5 py-1">
                                    Ubah
                                </button>
                                <button
                                    type="button"
                                    x-on:click="if (await confirmAction('Hapus kata kunci &quot;{{ $keyword->term }}&quot;?', { title: 'Hapus Kata Kunci', danger: true, confirmLabel: 'Ya, Hapus' })) $wire.delete({{ $keyword->id }})"
                                    class="glass-btn text-xs px-2.5 py-1"
                                    style="color: var(--accent-danger);"
                                >
                                    Hapus
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </div>
</div>
