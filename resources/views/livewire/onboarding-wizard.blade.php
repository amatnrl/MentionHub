<div>
    <div class="py-12">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <div class="flex items-center justify-center gap-2">
                @foreach ([1, 2, 3] as $i)
                    <span class="w-8 h-1.5 rounded-full" style="background: {{ $step >= $i ? 'linear-gradient(135deg, var(--accent-primary), var(--accent-secondary))' : 'var(--glass-border)' }};"></span>
                @endforeach
            </div>

            <div class="glass-panel--strong p-8" style="border-radius: 1.75rem;">

                @if ($step === 1)
                    <h2 class="text-xl font-semibold" style="color: var(--text-primary);">Langkah 1: Hubungkan Bot ke Grup Anda</h2>
                    <ol class="mt-4 space-y-3 text-sm list-decimal list-inside" style="color: var(--text-secondary);">
                        <li>Buka Telegram, cari <span class="font-mono">@BotFather</span>, lalu buat bot baru dengan perintah <span class="font-mono">/newbot</span> (lewati jika sudah punya bot).</li>
                        <li>Kirim <span class="font-mono">/setprivacy</span> ke @BotFather, pilih bot Anda, lalu pilih <span class="font-medium">Disable</span> agar bot bisa membaca semua pesan grup.</li>
                        <li>Buka halaman <a href="{{ route('settings') }}" wire:navigate class="underline" style="color: var(--accent-secondary);">Pengaturan</a>, tempel token dari BotFather di kolom "Token Bot", klik Simpan, lalu klik <strong>Daftarkan Webhook</strong>. Bot ini hanya milik Anda sendiri.</li>
                        <li>Buka grup Telegram yang ingin dipantau → Tambah Anggota → masukkan username bot Anda.</li>
                        <li>Selesai! Grup akan otomatis muncul di MentionHub begitu ada pesan pertama masuk.</li>
                    </ol>
                    <p class="mt-3 text-sm">
                        <a href="{{ route('help') }}" wire:navigate class="underline" style="color: var(--accent-secondary);">Lihat panduan lengkap dengan penjelasan lebih rinci</a>
                    </p>

                    <div class="mt-6 flex items-center justify-between">
                        <button wire:click="finish" class="text-sm hover:underline" style="color: var(--text-muted);">Lewati wizard</button>
                        <button wire:click="nextStep" class="glass-btn glass-btn--primary text-sm">
                            Lanjut
                        </button>
                    </div>
                @elseif ($step === 2)
                    <h2 class="text-xl font-semibold" style="color: var(--text-primary);">Langkah 2: Tambah Kata Kunci Pertama</h2>
                    <p class="mt-2 text-sm" style="color: var(--text-muted);">
                        Kata kunci adalah kata atau tag username yang ingin Anda pantau. Contoh: username Telegram Anda sendiri.
                    </p>

                    <div class="mt-4">
                        <label class="block text-sm font-medium" style="color: var(--text-secondary);">Kata Kunci / Username</label>
                        <input
                            type="text"
                            wire:model="term"
                            placeholder="Contoh: @nama_anda"
                            class="glass-input mt-1"
                        >
                        @error('term') <p class="mt-1 text-xs" style="color: var(--accent-danger);">{{ $message }}</p> @enderror
                    </div>

                    <label class="mt-3 inline-flex items-center gap-2">
                        <input type="checkbox" wire:model="isMention" class="rounded" style="accent-color: var(--accent-warning);">
                        <span class="text-sm" style="color: var(--text-secondary);">Ini adalah tag username</span>
                    </label>

                    <div class="mt-6 flex items-center justify-between">
                        <button wire:click="finish" class="text-sm hover:underline" style="color: var(--text-muted);">Lewati wizard</button>
                        <button wire:click="addFirstKeyword" class="glass-btn glass-btn--primary text-sm">
                            Tambah & Lanjutkan
                        </button>
                    </div>
                @else
                    <h2 class="text-xl font-semibold" style="color: var(--text-primary);">Selesai!</h2>
                    <p class="mt-2 text-sm" style="color: var(--text-muted);">
                        MentionHub sudah siap memantau grup Anda. Tangkapan baru akan muncul otomatis di Beranda.
                    </p>

                    <div class="mt-6">
                        <button wire:click="finish" class="glass-btn glass-btn--primary text-sm">
                            Lihat Beranda
                        </button>
                    </div>
                @endif

            </div>
        </div>
    </div>
</div>
