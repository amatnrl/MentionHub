<div>
    <div class="py-12">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <h2 class="text-xl font-semibold" style="color: var(--text-primary);">Pengaturan</h2>

            {{-- Tautkan Akun Telegram --}}
            <div class="glass-panel space-y-3">
                <h3 class="font-semibold flex items-center gap-2" style="color: var(--text-primary);">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" style="color: var(--accent-primary);"><path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" /></svg>
                    Tautkan Akun Telegram
                </h3>
                <p class="text-sm" style="color: var(--text-muted);">
                    Tautkan akun Telegram Anda agar MentionHub dapat mengenali pesan Anda dan (nanti) mengirim notifikasi lewat DM.
                </p>

                @if (auth()->user()->isTelegramLinked())
                    <div class="flex items-center justify-between rounded-md px-4 py-3" style="background: rgba(52, 211, 153, 0.15);">
                        <p class="text-sm" style="color: var(--accent-success);">
                            Terhubung sebagai <span class="font-medium">@{{ auth()->user()->telegram_username ?? auth()->user()->telegram_user_id }}</span>
                        </p>
                        <button
                            type="button"
                            x-on:click="if (await confirmAction('Putuskan tautan akun Telegram?', { title: 'Putuskan Tautan', danger: true, confirmLabel: 'Ya, Putuskan' })) $wire.unlinkTelegram()"
                            class="text-sm hover:underline"
                            style="color: var(--accent-danger);"
                        >
                            Putuskan Tautan
                        </button>
                    </div>
                @else
                    <button wire:click="generateLinkCode" class="glass-btn glass-btn--primary text-sm">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" /></svg>
                        Buat Kode Tautan
                    </button>

                    @if ($linkCode)
                        <div class="rounded-md px-4 py-3 text-sm" style="background: rgba(251, 191, 36, 0.15); color: var(--text-primary);">
                            <p>Kirim pesan berikut ke bot lewat chat pribadi Telegram (bukan di grup):</p>
                            <p class="mt-2 font-mono text-lg font-semibold">/tautkan {{ $linkCode }}</p>
                            <p class="mt-2 text-xs" style="color: var(--text-muted);">Kode berlaku 15 menit.</p>
                        </div>
                    @endif
                @endif
            </div>

            {{-- Notifikasi DM --}}
            <div class="glass-panel space-y-3">
                <h3 class="font-semibold flex items-center gap-2" style="color: var(--text-primary);">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" style="color: var(--accent-tertiary);"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" /></svg>
                    Notifikasi
                </h3>
                <label class="flex items-center gap-3">
                    <input type="checkbox" wire:model.live="notifDm" class="rounded" style="accent-color: var(--accent-warning);">
                    <span class="text-sm" style="color: var(--text-secondary);">Kirim ringkasan tangkapan baru lewat DM Telegram</span>
                </label>
                <p class="text-xs" style="color: var(--text-muted);">Membutuhkan akun Telegram yang sudah ditautkan di atas.</p>
            </div>

            {{-- Token Bot & Status Koneksi --}}
            <div class="glass-panel space-y-4">
                <h3 class="font-semibold flex items-center gap-2" style="color: var(--text-primary);">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" style="color: var(--accent-secondary);"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.169.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0112 15a9.065 9.065 0 00-6.23-.693L5 14.5m14.8.8l1.402 1.402c1.232 1.232.65 3.318-1.067 3.611A48.309 48.309 0 0112 21c-2.773 0-5.491-.235-8.135-.687-1.718-.293-2.3-2.379-1.067-3.61L5 14.5" /></svg>
                    Bot Telegram
                </h3>
                <p class="text-sm" style="color: var(--text-muted);">
                    Bot Telegram Anda sendiri — daftarkan lewat @BotFather, lalu tempel tokennya di sini. Hanya Anda yang bisa memakai bot ini.
                </p>

                <div>
                    <label class="block text-sm font-medium" style="color: var(--text-secondary);">Token Bot</label>
                    <input
                        type="password"
                        wire:model="botTokenInput"
                        placeholder="Tempel token dari @BotFather di sini"
                        class="glass-input mt-1"
                    >
                    @error('botTokenInput') <p class="mt-1 text-xs" style="color: var(--accent-danger);">{{ $message }}</p> @enderror
                    <button wire:click="saveBotToken" class="glass-btn glass-btn--primary text-sm mt-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                        Simpan Token
                    </button>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <button wire:click="testConnection" class="glass-btn text-sm">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M8.288 15.038a5.25 5.25 0 017.424 0M5.106 11.856c3.807-3.808 9.98-3.808 13.788 0M1.924 8.674c5.565-5.565 14.587-5.565 20.152 0M12.53 18.22l-.53.53-.53-.53a.75.75 0 011.06 0z" /></svg>
                        Uji Koneksi
                    </button>
                    <button wire:click="registerWebhook" class="glass-btn text-sm">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" /></svg>
                        Daftarkan Webhook
                    </button>
                </div>

                @if ($checkedConnection)
                    <div class="flex items-center gap-2">
                        @if ($connectionStatus === 'ok')
                            <span class="w-2.5 h-2.5 rounded-full" style="background: var(--accent-success);"></span>
                            <span class="text-sm" style="color: var(--text-secondary);">Terhubung ({{ $connectionMessage }})</span>
                        @else
                            <span class="w-2.5 h-2.5 rounded-full" style="background: var(--accent-danger);"></span>
                            <span class="text-sm" style="color: var(--text-secondary);">Gagal terhubung: {{ $connectionMessage }}</span>
                        @endif
                    </div>

                    @if ($connectionStatus === 'ok' && $webhookLastError)
                        <p class="text-xs" style="color: var(--accent-danger);">Kendala terakhir saat menerima pesan dari Telegram: {{ $webhookLastError }}</p>
                    @endif
                @endif

                @if ($webhookStatus)
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full" style="background: {{ $webhookStatus === 'ok' ? 'var(--accent-success)' : 'var(--accent-danger)' }};"></span>
                        <span class="text-sm" style="color: var(--text-secondary);">{{ $webhookMessage }}</span>
                    </div>
                @endif

                @if ($this->privacyWarning)
                    <div class="rounded-md px-4 py-3 text-sm" style="background: rgba(251, 191, 36, 0.15); color: var(--text-primary);">
                        Salah satu grup aktif belum pernah mengirim pesan biasa ke bot. Pastikan mode privasi bot
                        sudah dimatikan lewat @BotFather (perintah <span class="font-mono">/setprivacy</span> → Disable),
                        lalu keluarkan dan undang ulang bot ke grup tersebut.
                    </div>
                @endif
            </div>

        </div>
    </div>
</div>
