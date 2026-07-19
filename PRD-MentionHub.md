# PRD — MentionHub
## Aplikasi Dashboard Kelola & Dokumentasi Chat Telegram Berbasis Tag Username

**Versi Dokumen:** 1.0
**Tanggal:** 18 Juli 2026
**Status:** Draft untuk Development

---

## 1. Ringkasan Eksekutif

MentionHub adalah aplikasi web yang secara otomatis menangkap (capture) pesan dari grup Telegram yang mengandung kata kunci tertentu — terutama tag/mention username (contoh: `@budi_santoso`) — lalu mendokumentasikannya secara rapi dalam satu dashboard terpusat. Tujuannya agar user tidak perlu scroll ribuan chat grup untuk menemukan pesan yang relevan dengan dirinya.

Fitur pembeda utama: aplikasi juga menangkap **konteks percakapan**, yaitu sejumlah N pesan *sebelum* pesan yang mengandung tag (dapat diatur, misalnya 3 pesan di atas), sehingga user memahami konteks kenapa dirinya di-tag.

Aplikasi harus **sangat mudah digunakan oleh orang awam** (non-teknis), dengan tampilan bersih, bahasa Indonesia, dan alur kerja sederhana.

---

## 2. Latar Belakang & Masalah

| Masalah | Dampak |
|---|---|
| Grup Telegram yang aktif bisa menghasilkan ratusan–ribuan pesan per hari | Pesan penting yang men-tag user tenggelam dan terlewat |
| Notifikasi mention di Telegram mudah hilang setelah dibuka | Tidak ada arsip/dokumentasi permanen |
| Melihat mention saja sering tidak cukup | User tidak paham konteks tanpa membaca pesan-pesan sebelumnya |
| Pencarian bawaan Telegram terbatas | Sulit mencari histori mention berdasarkan tanggal, grup, atau pengirim |

## 3. Tujuan Produk (Goals)

1. Menangkap secara real-time semua pesan grup Telegram yang mengandung kata kunci / tag username yang dipantau.
2. Menyimpan konteks percakapan: N pesan sebelum pesan ber-tag (N dapat dikonfigurasi per kata kunci, default 3).
3. Menyajikan semua hasil tangkapan dalam satu dashboard yang rapi, terstruktur, dan mudah dicari.
4. Bisa digunakan orang awam tanpa pelatihan: onboarding wizard, bahasa Indonesia, tanpa istilah teknis.
5. Dokumentasi rapi: pengelompokan per grup, per kata kunci, per tanggal, status baca, catatan, dan ekspor.

### Non-Goals (Di Luar Cakupan v1)
- Membalas / mengirim pesan ke Telegram dari dashboard.
- Monitoring chat pribadi (private chat) — hanya grup/supergroup.
- Analisis sentimen atau AI summary (kandidat v2).
- Aplikasi mobile native (cukup responsive web).

---

## 4. Target Pengguna & Persona

**Persona 1 — "Pak Andi" (Admin/Koordinator, awam teknologi)**
Koordinator komunitas yang tergabung di 10+ grup. Sering di-tag untuk approval dan pertanyaan. Butuh satu tempat melihat semua mention tanpa buka Telegram satu-satu. Tidak paham istilah teknis.

**Persona 2 — "Rina" (Staff operasional)**
Memantau kata kunci pekerjaan (nama produk, nomor order, nama tim). Butuh pencarian dan ekspor untuk laporan.

**Persona 3 — "Admin Sistem"**
Satu orang yang melakukan setup awal bot dan mengelola user aplikasi.

---

## 5. Fitur & Kebutuhan Fungsional

### F1 — Koneksi ke Telegram (Bot Listener)
- F1.1 Aplikasi terhubung ke Telegram melalui **Bot API** (bot resmi dibuat via @BotFather).
- F1.2 Bot dimasukkan sebagai anggota grup yang ingin dipantau; **Privacy Mode bot harus dinonaktifkan** agar bot dapat membaca semua pesan grup.
- F1.3 Penerimaan pesan menggunakan **Webhook** (bukan long-polling) untuk real-time dan efisiensi server.
- F1.4 Sistem otomatis mendeteksi dan mendaftarkan grup baru ketika bot ditambahkan ke grup.
- F1.5 Halaman "Status Koneksi" menampilkan kondisi bot (online/offline, grup terhubung) dengan indikator hijau/merah yang mudah dipahami.

### F2 — Manajemen Kata Kunci & Tag Username
- F2.1 User dapat menambah kata kunci pantauan: `@username`, nama panggilan, atau kata bebas (mis. "urgent", "invoice").
- F2.2 Tipe pencocokan per kata kunci: **mengandung** (default), **kata utuh**, **persis sama**; opsi *case-insensitive* (default aktif).
- F2.3 Deteksi mention native Telegram melalui `entities` (`mention` dan `text_mention`) — bukan hanya pencocokan teks — agar tag `@username` terdeteksi akurat.
- F2.4 Setiap kata kunci dapat diaktifkan untuk semua grup atau grup tertentu saja.
- F2.5 **Pengaturan konteks per kata kunci:** jumlah pesan sebelum pesan ber-tag yang ikut disimpan (0–10, default 3). Opsional v1.1: jumlah pesan sesudah.
- F2.6 Setiap user aplikasi punya daftar kata kunci sendiri (multi-user, data terisolasi).

### F3 — Mesin Penangkap & Buffer Konteks (Inti Sistem)
- F3.1 Setiap pesan masuk dari grup terpantau disimpan sementara dalam **rolling buffer** per grup (Redis, menyimpan minimal 10 pesan terakhir per grup).
- F3.2 Saat pesan cocok dengan kata kunci: sistem membuat record "Tangkapan" (Capture) berisi pesan utama + N pesan konteks dari buffer sesuai setting kata kunci.
- F3.3 Data yang disimpan per pesan: teks, pengirim (nama, username, id), nama grup, waktu kirim, jenis media (foto/dokumen/stiker — disimpan sebagai penanda + caption), link `t.me` ke pesan asli (untuk grup publik / supergroup).
- F3.4 Satu pesan yang cocok dengan beberapa kata kunci milik user yang sama hanya menghasilkan satu tangkapan (dedup), dengan label semua kata kunci yang cocok.
- F3.5 Pemrosesan asinkron via **queue** agar webhook merespons < 1 detik.
- F3.6 Notifikasi real-time ke dashboard saat ada tangkapan baru (WebSocket) + badge jumlah belum dibaca.
- F3.7 Opsional: bot mengirim DM ringkasan ke user Telegram ketika ada tangkapan baru (dapat diaktifkan/nonaktifkan).

### F4 — Dashboard Utama
- F4.1 **Beranda:** kartu ringkasan (tangkapan hari ini, belum dibaca, grup aktif, kata kunci aktif) + daftar tangkapan terbaru.
- F4.2 **Daftar Tangkapan:** tampilan kartu percakapan; pesan konteks tampil redup di atas, pesan ber-tag disorot (highlight kuning pada kata kunci).
- F4.3 Filter: grup, kata kunci, pengirim, rentang tanggal, status (belum dibaca / dibaca / diarsip / berbintang).
- F4.4 Pencarian full-text di seluruh isi tangkapan.
- F4.5 Aksi per tangkapan: tandai dibaca, beri bintang, arsipkan, tambah catatan pribadi, salin teks, buka di Telegram.
- F4.6 Aksi massal: tandai semua dibaca, arsipkan terpilih.
- F4.7 Tampilan responsif (nyaman di HP).

### F5 — Dokumentasi & Ekspor
- F5.1 Pengelompokan otomatis: per hari, per grup, per kata kunci (tab/segmen).
- F5.2 Ekspor terfilter ke **PDF** (rapi, siap cetak) dan **Excel/CSV**.
- F5.3 Halaman "Rekap Mingguan/Bulanan" — ringkasan jumlah tangkapan per grup & kata kunci.
- F5.4 Retensi data dapat diatur (default simpan selamanya; opsi auto-arsip > X hari).

### F6 — Manajemen User & Keamanan
- F6.1 Login email + password; verifikasi email; opsi 2FA.
- F6.2 Peran: **Admin** (kelola bot, grup, semua user) dan **User** (kelola kata kunci & tangkapan sendiri).
- F6.3 Tautan akun Telegram user (via kode verifikasi yang dikirim ke bot) agar fitur DM notifikasi berfungsi.
- F6.4 Audit log aktivitas penting (login, ubah kata kunci, hapus data).

### F7 — Kemudahan untuk Orang Awam (UX Requirement)
- F7.1 **Wizard onboarding 3 langkah** saat pertama login: (1) hubungkan bot ke grup — dengan panduan bergambar, (2) tambah kata kunci pertama, (3) selesai & lihat dashboard.
- F7.2 Seluruh UI berbahasa Indonesia, tanpa jargon ("Tangkapan" bukan "Capture record", "Kata Kunci" bukan "Keyword rule").
- F7.3 Empty-state yang membimbing ("Belum ada tangkapan. Pastikan bot sudah ada di grup Anda → lihat panduan").
- F7.4 Tooltip / bantuan kontekstual di setiap form.
- F7.5 Halaman Bantuan berisi panduan bergambar: cara buat bot, cara matikan privacy mode, cara masukkan bot ke grup.

---

## 6. Kebutuhan Non-Fungsional

| Aspek | Target |
|---|---|
| Performa webhook | Respons < 1 detik (proses berat di queue) |
| Latensi tangkapan | Pesan tampil di dashboard < 5 detik setelah dikirim di grup |
| Skala | Sanggup 50 grup aktif, ±100 ribu pesan/hari |
| Ketersediaan | 99% uptime; queue retry otomatis saat gagal |
| Keamanan | HTTPS wajib, secret token webhook Telegram divalidasi, rate limiting, enkripsi token bot di database |
| Privasi | Data tangkapan terisolasi per user; hanya menyimpan pesan yang relevan + buffer sementara (buffer Redis kedaluwarsa otomatis) |
| Browser | Chrome, Firefox, Safari, Edge versi terbaru; mobile responsive |

---

## 7. Arsitektur & Stack Teknologi (Terbaru per Juli 2026)

### Backend
- **Laravel 13** (rilis Maret 2026, PHP minimum 8.3) — framework utama
- **PHP 8.4** — versi runtime yang disarankan
- **PostgreSQL 17** (atau MySQL 8.4 LTS) — database utama
- **Redis 7** — rolling buffer konteks, cache, queue backend
- **Laravel Horizon** — manajemen & monitoring queue Redis
- **Laravel Reverb** — WebSocket server first-party untuk notifikasi real-time
- **Laravel Sanctum** — autentikasi sesi/SPA
- **Laravel Scout + Meilisearch** — pencarian full-text yang cepat dan typo-tolerant
- **Laravel Pennant** — feature flags (mis. fitur DM notifikasi)
- **Laravel Telescope** (lokal) + **Laravel Pulse** (produksi) — observability
- **irazasyed/telegram-bot-sdk** (atau **nutgram/nutgram**) — SDK Telegram Bot API untuk PHP/Laravel
- **spatie/laravel-permission** — role & permission
- **spatie/laravel-activitylog** — audit log
- **spatie/laravel-backup** — backup otomatis database
- **maatwebsite/excel** — ekspor Excel/CSV
- **spatie/laravel-pdf** (berbasis Browsershot) — ekspor PDF rapi

### Frontend
- **Livewire 4 + Alpine.js** (full-stack, minim JavaScript) — direkomendasikan agar sederhana; alternatif: Inertia.js 2 + Vue 3
- **Tailwind CSS 4** — styling
- **Filament 4** — panel admin (manajemen user, grup, monitoring bot) — mempercepat development drastis
- **Laravel Echo** — client WebSocket (pasangan Reverb)
- **Vite 7** — build tool

### Infrastruktur & DevOps
- **Laravel Sail / Docker Compose** — lingkungan development
- **Laravel Forge / VPS + Nginx** — deployment produksi
- **Laravel Octane (FrankenPHP)** — opsional, performa tinggi
- **Pest 4** — testing framework
- **Laravel Pint + Larastan (PHPStan)** — code style & static analysis
- **GitHub Actions** — CI/CD

### Diagram Alur Data

```
Grup Telegram
   │  (pesan baru)
   ▼
Telegram Bot API ──webhook (HTTPS + secret token)──► Laravel 13
   │                                                    │
   │                                    1. Validasi & respon cepat (<1s)
   │                                    2. Dispatch job ke Queue (Redis)
   │                                                    ▼
   │                                         Job: ProcessIncomingMessage
   │                                    3. Simpan ke rolling buffer Redis
   │                                       (LPUSH + LTRIM per grup, max 10)
   │                                    4. Cek kecocokan kata kunci / entities
   │                                                    │ cocok?
   │                                                    ▼
   │                                         Buat record Capture + N konteks
   │                                    5. Index ke Meilisearch
   │                                    6. Broadcast via Reverb ──► Dashboard user
   │                                    7. (Opsional) DM notifikasi via bot
```

---

## 8. Model Data (Ringkas)

```
users            : id, name, email, password, telegram_user_id, telegram_username, role
telegram_groups  : id, chat_id, title, username, type, is_active, added_at
keywords         : id, user_id, term, match_type(contains|word|exact),
                   is_mention(bool), context_before(int, default 3),
                   is_active, case_sensitive(bool default false)
keyword_group    : keyword_id, telegram_group_id        (pivot; kosong = semua grup)
captures         : id, user_id, telegram_group_id, trigger_message_id,
                   matched_keywords(json), status(unread|read|archived),
                   is_starred, note, captured_at
messages         : id, capture_id, tg_message_id, sender_name, sender_username,
                   sender_tg_id, text, media_type, media_caption,
                   is_trigger(bool), sent_at, deep_link
activity_logs    : (via spatie/laravel-activitylog)
```

**Rolling buffer (Redis):** key `buffer:group:{chat_id}` → list JSON pesan, `LTRIM 0..9`, TTL 24 jam.

---

## 9. User Flow Kunci

**Flow A — Setup awal (Admin, sekali saja)**
1. Buat bot di @BotFather → dapat token.
2. Matikan privacy mode bot (`/setprivacy` → Disable) — dipandu gambar di halaman Bantuan.
3. Tempel token di halaman Pengaturan → aplikasi otomatis set webhook.
4. Undang bot ke grup → grup muncul otomatis di daftar grup.

**Flow B — User memantau tag namanya**
1. Login → wizard onboarding.
2. Tambah kata kunci `@rina_ops`, tipe "mengandung", konteks 3 pesan, semua grup.
3. Saat ada anggota grup menulis "...tolong dicek ya @rina_ops", dashboard Rina menampilkan kartu berisi 3 pesan sebelumnya + pesan ber-tag (disorot) dalam < 5 detik.
4. Rina membaca, memberi catatan "sudah ditindaklanjuti", lalu arsip.

**Flow C — Rekap bulanan**
1. Buka menu Rekap → pilih bulan → lihat ringkasan.
2. Klik "Ekspor PDF" → dokumen rapi siap dikirim ke atasan.

---

## 10. Batasan & Risiko Teknis

| Risiko | Mitigasi |
|---|---|
| Bot API tidak bisa membaca pesan *sebelum* bot bergabung / saat bot offline | Buffer hanya berisi pesan sejak bot aktif; webhook Telegram menyimpan update hingga 24 jam saat server down |
| Privacy mode lupa dimatikan → bot hanya terima command | Halaman Status Koneksi mendeteksi & menampilkan peringatan + panduan perbaikan |
| Grup privat tidak punya deep link pesan | Tampilkan pesan tanpa tombol "Buka di Telegram" |
| Rate limit Telegram API | Antrian DM notifikasi dengan throttle; webhook tidak terkena limit signifikan |
| Media besar (foto/video) | v1 hanya simpan penanda jenis media + caption, bukan file-nya |

---

## 11. Metrik Keberhasilan

- Waktu dari pesan dikirim → tampil di dashboard: **< 5 detik (p95)**
- Onboarding user baru sampai kata kunci pertama aktif: **< 5 menit tanpa bantuan**
- Zero mention terlewat pada uji 1.000 pesan simulasi (akurasi tangkapan ≥ 99,9%)
- Skor kemudahan (SUS test dengan 5 user awam): **≥ 80**

---

## 12. Rencana Rilis

| Fase | Cakupan | Estimasi |
|---|---|---|
| **MVP (v1.0)** | F1–F4 inti: bot webhook, kata kunci + konteks N pesan, dashboard, filter, real-time | 4–6 minggu |
| **v1.1** | F5 (ekspor PDF/Excel, rekap), F3.7 (DM notifikasi), konteks "sesudah" | +2 minggu |
| **v1.2** | 2FA, multi-bahasa, auto-arsip, backup otomatis | +2 minggu |
| **v2 (ide)** | AI summary tangkapan, analitik tren, integrasi WhatsApp | — |

---

## 13. Lampiran — Keputusan Teknis Penting

1. **Bot API vs Userbot (MTProto/Madeline­Proto):** dipilih **Bot API** karena resmi, aman, bebas risiko banned akun pribadi, dan cukup untuk grup di mana bot bisa diundang. Konsekuensi: bot harus jadi anggota grup & privacy mode off.
2. **Webhook vs Polling:** webhook untuk real-time & hemat resource; wajib HTTPS + `secret_token`.
3. **Buffer konteks di Redis, bukan menyimpan semua pesan di DB:** menjaga privasi (hanya pesan relevan yang permanen) dan menekan ukuran database.
4. **Livewire + Filament dibanding SPA terpisah:** satu codebase, development lebih cepat, cukup untuk kebutuhan dashboard, dan lebih mudah dirawat.
