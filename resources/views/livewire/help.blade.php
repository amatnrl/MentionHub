<div>
    <div class="py-12">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <div>
                <h2 class="text-xl font-semibold" style="color: var(--text-primary);">Bantuan</h2>
                <p class="mt-1 text-sm" style="color: var(--text-muted);">
                    Panduan menghubungkan bot Telegram, mengatur kata kunci penangkap pesan, dan
                    mengaktifkan balasan otomatis — langkah demi langkah.
                </p>
            </div>

            {{-- Langkah 1 --}}
            <div class="glass-panel">
                <div class="flex items-start gap-4">
                    <div class="shrink-0 w-10 h-10 rounded-full flex items-center justify-center font-semibold" style="background: rgba(251, 191, 36, 0.2); color: var(--accent-warning);">1</div>
                    <div class="min-w-0">
                        <h3 class="font-semibold" style="color: var(--text-primary);">Membuat Bot di BotFather</h3>
                        <ol class="mt-3 space-y-2 text-sm list-decimal list-inside" style="color: var(--text-secondary);">
                            <li>Buka aplikasi Telegram, cari akun bernama <span class="font-mono">@BotFather</span> (akun resmi Telegram, bertanda centang biru).</li>
                            <li>Kirim perintah <span class="font-mono">/newbot</span>, lalu ikuti instruksinya: beri nama bot Anda, lalu beri username yang diakhiri kata "bot" (contoh: <span class="font-mono">teletag_saya_bot</span>).</li>
                            <li>BotFather akan memberikan sebuah <strong>token</strong> — deretan huruf dan angka panjang. Salin token ini.</li>
                            <li>Buka halaman <a href="{{ route('settings') }}" wire:navigate class="underline" style="color: var(--accent-secondary);">Pengaturan</a>, tempel token tersebut di kolom "Token Bot", lalu klik Simpan.</li>
                            <li>Klik tombol <strong>Daftarkan Webhook</strong> di halaman yang sama, supaya bot Anda bisa mulai menerima pesan.</li>
                        </ol>
                    </div>
                </div>
            </div>

            {{-- Langkah 2 --}}
            <div class="glass-panel">
                <div class="flex items-start gap-4">
                    <div class="shrink-0 w-10 h-10 rounded-full flex items-center justify-center font-semibold" style="background: rgba(251, 191, 36, 0.2); color: var(--accent-warning);">2</div>
                    <div class="min-w-0">
                        <h3 class="font-semibold" style="color: var(--text-primary);">Mematikan Mode Privasi Bot</h3>
                        <p class="mt-2 text-sm" style="color: var(--text-muted);">
                            Langkah ini <strong>wajib</strong> — tanpa ini, bot hanya bisa membaca pesan yang secara
                            langsung ditujukan padanya, bukan seluruh percakapan grup.
                        </p>
                        <ol class="mt-3 space-y-2 text-sm list-decimal list-inside" style="color: var(--text-secondary);">
                            <li>Kembali ke chat dengan <span class="font-mono">@BotFather</span>.</li>
                            <li>Kirim perintah <span class="font-mono">/setprivacy</span>.</li>
                            <li>Pilih bot Anda dari daftar.</li>
                            <li>Pilih <strong>Disable</strong> (bukan Enable).</li>
                        </ol>
                    </div>
                </div>
            </div>

            {{-- Langkah 3 --}}
            <div class="glass-panel">
                <div class="flex items-start gap-4">
                    <div class="shrink-0 w-10 h-10 rounded-full flex items-center justify-center font-semibold" style="background: rgba(251, 191, 36, 0.2); color: var(--accent-warning);">3</div>
                    <div class="min-w-0">
                        <h3 class="font-semibold" style="color: var(--text-primary);">Mengundang Bot ke Grup</h3>
                        <ol class="mt-3 space-y-2 text-sm list-decimal list-inside" style="color: var(--text-secondary);">
                            <li>Buka grup Telegram yang ingin Anda pantau.</li>
                            <li>Buka pengaturan grup → <strong>Tambah Anggota</strong> (Add Members).</li>
                            <li>Cari username bot Anda, lalu tambahkan seperti anggota biasa.</li>
                            <li>Selesai! Grup akan otomatis muncul di MentionHub begitu ada pesan pertama yang masuk setelah bot bergabung.</li>
                        </ol>
                    </div>
                </div>
            </div>

            {{-- Langkah 4 --}}
            <div class="glass-panel">
                <div class="flex items-start gap-4">
                    <div class="shrink-0 w-10 h-10 rounded-full flex items-center justify-center font-semibold" style="background: rgba(251, 191, 36, 0.2); color: var(--accent-warning);">4</div>
                    <div class="min-w-0 space-y-3">
                        <div>
                            <h3 class="font-semibold" style="color: var(--text-primary);">Mengatur Kata Kunci — Pesan Apa Saja yang Ditangkap</h3>
                            <p class="mt-2 text-sm" style="color: var(--text-muted);">
                                Buka halaman <a href="{{ route('keywords.index') }}" wire:navigate class="underline" style="color: var(--accent-secondary);">Kata Kunci</a> →
                                <strong>Tambah Kata Kunci</strong>. Ada dua cara pemakaian kolom "Kata Kunci / Username",
                                tergantung apa yang ingin Anda tangkap:
                            </p>
                        </div>

                        <div class="rounded-lg p-4" style="background: color-mix(in srgb, var(--accent-secondary) 6%, transparent); border: 1px solid var(--glass-border);">
                            <p class="text-sm font-medium" style="color: var(--text-secondary);">A. Menangkap kata atau kalimat bebas</p>
                            <p class="mt-1 text-xs" style="color: var(--text-muted);">
                                Contoh: mau menangkap setiap pesan yang mengandung kata <span class="font-mono">urgent</span> atau <span class="font-mono">moban</span>.
                            </p>
                            <ul class="mt-2 space-y-1 text-xs list-disc list-inside" style="color: var(--text-muted);">
                                <li>Isi kolom Kata Kunci dengan kata tersebut, misalnya <span class="font-mono">moban</span>.</li>
                                <li><strong>Jangan</strong> centang "Ini adalah tag username".</li>
                                <li>Pilih Tipe Pencocokan: <strong>Mengandung</strong> (muncul di mana saja dalam pesan), <strong>Kata Utuh</strong> (harus jadi kata sendiri, bukan potongan kata lain), atau <strong>Persis Sama</strong> (seluruh isi pesan harus sama persis).</li>
                            </ul>
                        </div>

                        <div class="rounded-lg p-4" style="background: color-mix(in srgb, var(--accent-primary) 6%, transparent); border: 1px solid var(--glass-border);">
                            <p class="text-sm font-medium" style="color: var(--text-secondary);">B. Menangkap saat Anda di-tag (mention)</p>
                            <p class="mt-1 text-xs" style="color: var(--text-muted);">
                                Contoh: mau menangkap setiap kali seseorang men-tag Anda, misalnya <span class="font-mono">@amatnrl19</span>.
                            </p>
                            <ul class="mt-2 space-y-1 text-xs list-disc list-inside" style="color: var(--text-muted);">
                                <li>Isi kolom Kata Kunci dengan username tersebut (boleh pakai <span class="font-mono">@</span> atau tidak, sama saja), misalnya <span class="font-mono">amatnrl19</span>.</li>
                                <li><strong>Centang</strong> "Ini adalah tag username".</li>
                                <li>Ini mendeteksi tag Telegram asli (yang berubah warna biru saat diketik di Telegram), jadi lebih akurat daripada sekadar mencari teks <span class="font-mono">@amatnrl19</span> — tidak akan salah tangkap ke <span class="font-mono">@amatnrl1999</span> milik orang lain, misalnya.</li>
                            </ul>
                        </div>

                        <p class="text-xs" style="color: var(--text-muted);">
                            Kolom "Ambil berapa pesan sebelumnya" mengatur berapa pesan sebelum pesan yang cocok ikut
                            disimpan sebagai konteks, dan "Berlaku untuk Grup" membatasi kata kunci ini hanya aktif di
                            grup tertentu (kosongkan untuk berlaku di semua grup yang dipantau).
                        </p>
                    </div>
                </div>
            </div>

            {{-- Langkah 5 --}}
            <div class="glass-panel">
                <div class="flex items-start gap-4">
                    <div class="shrink-0 w-10 h-10 rounded-full flex items-center justify-center font-semibold" style="background: rgba(251, 191, 36, 0.2); color: var(--accent-warning);">5</div>
                    <div class="min-w-0 space-y-3">
                        <div>
                            <h3 class="font-semibold" style="color: var(--text-primary);">Balasan Otomatis — Bot Membalas Sendiri ke Grup</h3>
                            <p class="mt-2 text-sm" style="color: var(--text-muted);">
                                Selain menangkap pesan, kata kunci yang sama juga bisa membuat bot otomatis membalas
                                ke grup. Bagian ini ada di form Kata Kunci yang sama (Tambah/Ubah), pada bagian
                                <strong>"Balasan Otomatis (opsional)"</strong> di bawahnya.
                            </p>
                        </div>

                        <ul class="space-y-2 text-sm list-disc list-inside" style="color: var(--text-secondary);">
                            <li><strong>Teks balasan otomatis</strong> — isi ini kalau ingin bot otomatis membalas setiap kali Kata Kunci utama (kolom di Langkah 4) cocok. Kosongkan kalau kata kunci ini cuma untuk menangkap, tanpa perlu dibalas.</li>
                            <li><strong>Tag wajib (opsional)</strong> — syarat tambahan berupa <em>tag Telegram</em> yang harus ikut muncul di pesan yang sama supaya balasan terkirim. Kosongkan kalau balasan cukup dipicu oleh Kata Kunci utama saja, tanpa syarat tag.</li>
                        </ul>

                        <div class="rounded-lg p-4" style="background: color-mix(in srgb, var(--accent-warning) 10%, transparent); border: 1px solid var(--glass-border);">
                            <p class="text-sm font-medium" style="color: var(--text-secondary);">⚠️ Yang paling sering tertukar</p>
                            <p class="mt-1 text-xs" style="color: var(--text-muted);">
                                Kolom <strong>Kata Kunci</strong> (Langkah 4) diisi kata biasanya, dan kolom
                                <strong>Tag wajib</strong> diisi tag/username-nya — bukan sebaliknya. "Tag wajib"
                                cuma mendeteksi tag Telegram asli, jadi kalau isinya kata biasa (bukan tag), syaratnya
                                tidak akan pernah terpenuhi dan balasan tidak akan pernah terkirim.
                            </p>
                        </div>

                        <div class="rounded-lg p-4" style="background: color-mix(in srgb, var(--accent-primary) 6%, transparent); border: 1px solid var(--glass-border);">
                            <p class="text-sm font-medium" style="color: var(--text-secondary);">Contoh yang benar</p>
                            <p class="mt-1 text-xs" style="color: var(--text-muted);">
                                Mau setiap ada yang menulis kata <span class="font-mono">moban</span> sambil men-tag
                                <span class="font-mono">@amatnrl19</span>, bot otomatis balas "Siap, wait om":
                            </p>
                            <ul class="mt-2 space-y-1 text-xs list-disc list-inside" style="color: var(--text-muted);">
                                <li>Kata Kunci: <span class="font-mono">moban</span> (tidak dicentang tag username)</li>
                                <li>Tag wajib: <span class="font-mono">amatnrl19</span></li>
                                <li>Teks balasan otomatis: <span class="font-mono">Siap, wait om</span></li>
                            </ul>
                        </div>

                        <p class="text-xs" style="color: var(--text-muted);">
                            Balasan dikirim lewat bot sebagai reply ke pesan yang memicunya, dan riwayatnya ikut
                            tersimpan di thread tangkapan pada halaman
                            <a href="{{ route('captures.index') }}" wire:navigate class="underline" style="color: var(--accent-secondary);">Daftar Tangkapan</a>.
                            Kalau beberapa kata kunci kebetulan cocok bersamaan, bot hanya mengirim satu balasan
                            supaya grup tidak dibanjiri pesan berulang.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Troubleshooting --}}
            <div class="glass-panel">
                <h3 class="font-semibold" style="color: var(--text-primary);">Tangkapan Tidak Muncul? Coba Ini</h3>
                <ul class="mt-3 space-y-2 text-sm list-disc list-inside" style="color: var(--text-secondary);">
                    <li>Pastikan mode privasi bot sudah dimatikan (Langkah 2 di atas). Halaman <a href="{{ route('settings') }}" wire:navigate class="underline" style="color: var(--accent-secondary);">Pengaturan</a> akan memberi peringatan bila ini masih menyala.</li>
                    <li>Pastikan Anda sudah menambahkan <a href="{{ route('keywords.index') }}" wire:navigate class="underline" style="color: var(--accent-secondary);">Kata Kunci</a> dan statusnya Aktif.</li>
                    <li>Pastikan bot benar-benar sudah menjadi anggota grup, bukan hanya diundang lalu ditolak.</li>
                    <li>Coba kirim satu pesan biasa (bukan perintah) di grup untuk memicu MentionHub mendaftarkan grup tersebut.</li>
                </ul>
            </div>

            {{-- Troubleshooting balasan otomatis --}}
            <div class="glass-panel">
                <h3 class="font-semibold" style="color: var(--text-primary);">Balasan Otomatis Tidak Terkirim? Coba Ini</h3>
                <ul class="mt-3 space-y-2 text-sm list-disc list-inside" style="color: var(--text-secondary);">
                    <li>Cek lagi kolom "Kata Kunci" dan "Tag wajib" tidak tertukar (lihat kotak peringatan di Langkah 5) — penyebab paling umum.</li>
                    <li>Kalau pakai "Tag wajib", pastikan tag itu benar-benar diketik sebagai mention Telegram (berubah warna biru saat mengetik di Telegram), bukan cuma teks yang kebetulan mengandung <span class="font-mono">@</span>.</li>
                    <li>Pastikan pesan pemicunya sendiri berhasil tertangkap dulu (muncul di Daftar Tangkapan) — kalau kata kuncinya saja belum cocok, balasan otomatis juga tidak akan terkirim.</li>
                    <li>Kalau kata kunci sudah benar dan tangkapan tetap muncul tapi balasannya tidak ada, kemungkinan bot gagal mengirim ke grup (misalnya bot sudah dikeluarkan dari grup) — coba kirim pesan manual dari halaman Daftar Tangkapan untuk memastikan bot masih bisa membalas ke grup tersebut.</li>
                </ul>
            </div>

        </div>
    </div>
</div>
