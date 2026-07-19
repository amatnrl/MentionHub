# MentionHub

Dashboard untuk menangkap dan mendokumentasikan pesan grup Telegram yang
mengandung kata kunci atau tag username tertentu, lengkap dengan konteks
percakapan di sekitarnya.

Bayangkan tim Anda ada di puluhan grup Telegram, dan setiap kali seseorang
menyebut nama Anda, kata kunci proyek, atau nama produk, pesan itu gampang
tenggelam di antara ratusan chat lain. MentionHub menjalankan bot Telegram di
latar belakang yang memantau grup-grup tersebut, mencocokkan setiap pesan
terhadap daftar kata kunci milik Anda, lalu menyimpannya sebagai satu
"tangkapan" (capture) — lengkap dengan beberapa pesan sebelumnya sebagai
konteks — supaya Anda tidak perlu scroll manual mencari pesan yang relevan.
Semua tangkapan itu bisa Anda telusuri, filter, arsipkan, beri catatan, tandai
sebagai favorit, direkap mingguan/bulanan, atau langsung dibalas dari
dashboard tanpa membuka Telegram sama sekali.

Spesifikasi produk lengkap ada di [PRD-MentionHub.md](PRD-MentionHub.md).

![Tampilan beranda MentionHub](docs/screenshot-homepage.png)

## Daftar Isi

- [Fitur Utama](#fitur-utama)
- [Teknologi yang Digunakan](#teknologi-yang-digunakan)
- [Struktur Proyek](#struktur-proyek)
- [Cara Kerja Singkat](#cara-kerja-singkat)
- [Prasyarat](#prasyarat)
- [Instalasi & Setup](#instalasi--setup)
- [Menjalankan Aplikasi](#menjalankan-aplikasi)
- [Akun Demo](#akun-demo)
- [Setup Bot Telegram](#setup-bot-telegram)
- [Setup Login Sosial (opsional)](#setup-login-sosial-opsional)
- [Setup Pengiriman Email (opsional)](#setup-pengiriman-email-opsional)
- [Menjalankan Test](#menjalankan-test)
- [Keamanan](#keamanan)

## Fitur Utama

- **Autentikasi** — login/registrasi dengan email & password, atau lewat
  Google, GitHub, maupun Facebook (opsional, lihat [Setup Login
  Sosial](#setup-login-sosial-opsional)).
- **Wizard onboarding** 3 langkah untuk menghubungkan bot dan membuat kata
  kunci pertama.
- **Beranda** — kartu statistik (tangkapan hari ini, belum dibaca, grup
  aktif, kata kunci aktif) dan daftar tangkapan terbaru yang diperbarui
  real-time lewat WebSocket (Laravel Reverb) begitu ada tangkapan baru.
- **Daftar Tangkapan** — tab per grup (grup dengan pesan belum dibaca
  terbaru tampil paling kiri, lengkap dengan badge jumlah belum dibaca),
  pencarian isi pesan full-text, filter (kata kunci, pengirim, tanggal,
  status, berbintang), dan aksi per tangkapan:
  - tandai dibaca / arsipkan / beri bintang / tulis catatan pribadi
  - **balas langsung ke grup Telegram dari dashboard** — balasan terkirim
    sebagai reply ke pesan pemicu lewat bot, dan riwayatnya tersimpan di
    thread tangkapan
  - **buka pesan terkait langsung di Telegram** (mendukung grup publik
    maupun privat)
- **Kata Kunci** — CRUD kata kunci/tag username dengan tipe pencocokan
  (`contains`/`word`/`exact`/mention), jumlah pesan konteks yang diambil,
  peka huruf besar-kecil, dan cakupan ke grup tertentu.
- **Balasan Otomatis** — tiap kata kunci bisa diberi teks balasan otomatis,
  opsional dengan syarat tambahan berupa tag/mention tertentu yang harus
  ikut muncul di pesan yang sama. Begitu cocok, bot langsung membalas ke
  grup tanpa campur tangan manual, dan balasannya tercatat di thread
  tangkapan.
- **Rekap** — ringkasan mingguan/bulanan per grup dan per kata kunci, bisa
  diekspor ke PDF maupun Excel.
- **Pengaturan** — tautkan akun Telegram pribadi, atur notifikasi DM, dan
  (khusus admin) kelola token bot beserta uji koneksinya.
- **Panel admin** (Filament) untuk mengelola user, grup, dan kata kunci
  lintas akun.
- **Halaman Bantuan** — panduan pakai dalam bahasa awam, tanpa istilah
  teknis.

## Teknologi yang Digunakan

| Kategori | Teknologi |
|---|---|
| Backend | Laravel 13 (PHP 8.4) |
| Database | MySQL 8.4 |
| Cache / queue / buffer pesan | Redis 7 |
| Frontend | Livewire 4 + Volt, Alpine.js, Tailwind CSS 4, Vite |
| Realtime | Laravel Reverb (WebSocket) + Laravel Echo |
| Pencarian | Laravel Scout + Meilisearch |
| Panel admin | Filament 4 |
| Queue worker / monitoring | Laravel Horizon, Laravel Pulse |
| Integrasi Telegram | irazasyed/telegram-bot-sdk |
| Login sosial | Laravel Socialite (Google, GitHub, Facebook) |
| Otorisasi & audit | spatie/laravel-permission, spatie/laravel-activitylog |
| Ekspor laporan | maatwebsite/excel, spatie/laravel-pdf (Browsershot) |
| Testing & kualitas kode | Pest 4, Laravel Pint, Larastan (PHPStan) |

## Struktur Proyek

Struktur mengikuti konvensi standar Laravel. Berikut bagian yang paling
relevan untuk memahami cara kerja aplikasi:

```
app/
├── Console/Commands/Telegram/   # perintah artisan: telegram:webhook:set
├── Events/                      # CaptureCreated (broadcast realtime)
├── Exports/                     # sheet Excel untuk halaman Rekap
├── Filament/Resources/          # resource panel admin (/admin)
├── Http/
│   ├── Controllers/             # webhook Telegram, ekspor Rekap, OAuth
│   ├── Middleware/              # verifikasi secret token webhook, dll
│   └── Requests/                # Form Request untuk validasi terpusat
├── Jobs/
│   └── ProcessIncomingMessage.php  # orkestrator utama: buffer → cocokkan → simpan
├── Livewire/                    # satu class per halaman (Beranda, CaptureList, dst.)
├── Models/                      # User, TelegramGroup, Keyword, Capture, Message, dll.
├── Policies/                    # isolasi data per user (CapturePolicy, KeywordPolicy)
├── Services/Telegram/           # MessageBuffer (Redis), KeywordMatcher, GroupReplySender
└── Support/                     # RecapCalculator (dipakai bareng oleh halaman & ekspor)

database/
├── factories/                   # factory untuk seluruh model, dipakai test & seeder
├── migrations/
└── seeders/                     # data demo: admin, user contoh, grup, kata kunci

resources/
├── css/                         # frosted-glass.css (design system UI)
└── views/
    ├── livewire/                # blade tiap halaman Livewire
    ├── pdf/                     # template PDF rekap
    └── layouts/

routes/
├── web.php      # halaman aplikasi (perlu login)
├── auth.php     # login, register, reset password, OAuth
├── api.php      # webhook Telegram
└── channels.php # channel privat broadcasting

tests/Feature/   # test Pest, mengikuti struktur folder app/
```

## Cara Kerja Singkat

1. Telegram mengirim setiap pesan grup ke `POST /api/telegram/webhook`,
   divalidasi lewat header `X-Telegram-Bot-Api-Secret-Token`. Endpoint
   langsung merespons dan melempar job `ProcessIncomingMessage` ke queue
   Redis agar tetap cepat.
2. Job tersebut menyimpan pesan ke *rolling buffer* Redis per grup (10 pesan
   terakhir, TTL 24 jam), lalu mencocokkannya terhadap kata kunci aktif
   (`KeywordMatcher` — mendukung pencocokan teks maupun `@mention` lewat
   entity Telegram, bukan sekadar substring).
3. Kalau cocok, dibuat satu `Capture` per user berisi pesan-pesan konteks
   dari buffer plus pesan pemicu.
4. Tangkapan baru langsung tersiar ke dashboard user yang bersangkutan lewat
   channel privat Reverb (`App.Models.User.{id}`, event `CaptureCreated`).
5. Dari dashboard, user bisa membalas tangkapan — balasan dikirim lewat bot
   ke grup asal sebagai reply ke pesan pemicu (`GroupReplySender`).

## Prasyarat

- PHP 8.4 beserta ekstensi standar Laravel
- Composer
- Node.js 20+ & npm
- MySQL 8.4 (atau versi 8.x lain)
- Redis 7
- Meilisearch (untuk fitur pencarian)
- Bot Telegram dari [@BotFather](https://t.me/BotFather) — lihat [Setup Bot
  Telegram](#setup-bot-telegram)
- Google Chrome/Chromium terpasang (untuk ekspor PDF lewat Browsershot)

## Instalasi & Setup

```bash
git clone <url-repo-anda> mentionhub
cd mentionhub

composer install
npm install

cp .env.example .env
php artisan key:generate
```

Buat database MySQL kosong, lalu isi kredensialnya di `.env`
(`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`). Pastikan juga Redis dan
Meilisearch sudah berjalan dan kredensialnya (`REDIS_*`, `MEILISEARCH_*`)
sudah sesuai di `.env`.

```bash
php artisan migrate --seed

# Daftarkan pengaturan index lalu impor data awal ke Meilisearch
php artisan scout:sync-index-settings
php artisan scout:import "App\Models\Capture"

# Build aset frontend
npm run build

# Ekspor PDF (Browsershot) butuh paket Node berikut:
npm install --save-dev puppeteer
```

> Kalau Browsershot tidak otomatis menemukan Node/Chrome saat ekspor PDF,
> isi `BROWSERSHOT_NODE_BINARY` dan `BROWSERSHOT_CHROME_PATH` di `.env`
> (lihat komentar contohnya di `.env.example`).

Isi juga `TELEGRAM_BOT_TOKEN` di `.env` — lihat [Setup Bot
Telegram](#setup-bot-telegram) untuk cara mendapatkannya.

## Menjalankan Aplikasi

Butuh 4 proses berjalan bersamaan, masing-masing di terminal terpisah:

```bash
php artisan serve
php artisan reverb:start      # notifikasi realtime
php artisan queue:work redis  # atau `php artisan horizon`
npm run dev                   # Vite HMR (development) — pakai `npm run build` untuk production
```

| Halaman | URL |
|---|---|
| Beranda | `/dashboard` |
| Daftar Tangkapan | `/tangkapan` |
| Kata Kunci | `/kata-kunci` |
| Pengaturan | `/pengaturan` |
| Rekap | `/rekap` |
| Bantuan | `/bantuan` |
| Panel admin | `/admin` |
| Horizon (khusus admin) | `/horizon` |
| Pulse (khusus admin) | `/pulse` |

> **Catatan port Reverb**: `REVERB_PORT` (dipakai browser) dan
> `REVERB_SERVER_PORT` (dipakai proses `reverb:start`) harus bernilai sama.
> Kalau port default (8080) bentrok dengan proses lain di mesin Anda, ganti
> keduanya ke port bebas lalu jalankan `npm run build` ulang agar bundel
> frontend memuat port yang benar.

## Akun Demo

Seeder (`php artisan migrate --seed`) membuat data berikut untuk keperluan
coba-coba:

- **Admin** — `admin@teletag.test` / `password` (role `admin`, akses `/admin`
  dan pengaturan token bot)
- **User biasa** — `rina@teletag.test` / `password`
- 2 grup Telegram contoh, 2 kata kunci contoh, dan 1 tangkapan contoh
  lengkap dengan pesan konteks.

## Setup Bot Telegram

1. Chat [@BotFather](https://t.me/BotFather) di Telegram, buat bot baru
   (`/newbot`), salin token yang diberikan ke `TELEGRAM_BOT_TOKEN` di
   `.env`.
2. **Matikan privacy mode** bot lewat `/setprivacy` → pilih bot Anda →
   `Disable`. Tanpa ini, bot tidak bisa membaca pesan grup yang bukan
   ditujukan langsung ke bot.
3. Tambahkan bot ke grup Telegram yang ingin dipantau.
4. Daftarkan webhook ke Telegram lewat perintah artisan:

   ```bash
   php artisan telegram:webhook:set
   ```

   Perintah ini butuh `APP_URL` bertipe HTTPS (Telegram menolak URL HTTP).
   Untuk pengembangan lokal, gunakan tunnel seperti [ngrok](https://ngrok.com)
   (`ngrok http <port-aplikasi-anda>`), lalu set `APP_URL` sementara ke URL
   HTTPS dari ngrok sebelum menjalankan perintah di atas. Tambahkan
   `--remove` untuk menghapus webhook yang aktif.

## Setup Login Sosial (opsional)

Tombol "Lanjutkan dengan Google/GitHub/Facebook" di halaman login &
registrasi otomatis muncul begitu kredensial provider terkait diisi, dan
otomatis tersembunyi kalau kosong — jadi provider mana pun boleh dilewati.

Untuk tiap provider yang ingin diaktifkan, buat OAuth App lalu isi
Client ID/Secret-nya di `.env`. Redirect URI yang perlu didaftarkan ke
provider: `<APP_URL>/auth/<provider>/callback`.

| Provider | Tempat membuat OAuth App | Variabel `.env` |
|---|---|---|
| Google | [Google Cloud Console](https://console.cloud.google.com/apis/credentials) → Create Credentials → OAuth client ID | `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` |
| GitHub | [GitHub Developer Settings](https://github.com/settings/developers) → New OAuth App | `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET` |
| Facebook | [Meta for Developers](https://developers.facebook.com/apps) → Create App → Facebook Login | `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET` |

Kalau email dari provider sudah cocok dengan akun yang terdaftar lewat
email/password, akun tersebut otomatis tertaut (bukan membuat akun
duplikat) — email dari ketiga provider ini sudah pasti terverifikasi oleh
mereka sendiri.

## Setup Pengiriman Email (opsional)

Email transaksional (reset password, verifikasi akun, dll.) perlu ini agar
sungguhan terkirim ke inbox, bukan sekadar dibuat di server. Bawaan
`.env.example` memakai `MAIL_MAILER=log` — email hanya ditulis ke
`storage/logs/laravel.log`, tidak benar-benar terkirim. Cocok untuk
development cepat tanpa setup apa pun, tapi tidak untuk mencoba alur reset
password sungguhan.

### Opsi A — Gmail SMTP (paling gampang untuk development/personal)

1. Aktifkan **2-Step Verification** di akun Google Anda:
   [myaccount.google.com/security](https://myaccount.google.com/security)
2. Buat App Password khusus di
   [myaccount.google.com/apppasswords](https://myaccount.google.com/apppasswords)
   (nama bebas, misalnya "MentionHub"). Kode 16 karakter yang muncul hanya
   ditampilkan sekali — salin sebelum menutup halaman.
3. Isi di `.env`:

   ```env
   MAIL_MAILER=smtp
   MAIL_HOST=smtp.gmail.com
   MAIL_PORT=587
   MAIL_USERNAME=akun-anda@gmail.com
   MAIL_PASSWORD="16karakterapppassword"
   MAIL_EHLO_DOMAIN=gmail.com
   MAIL_FROM_ADDRESS=akun-anda@gmail.com
   MAIL_FROM_NAME="${APP_NAME}"
   ```

   `MAIL_FROM_ADDRESS` sebaiknya sama dengan `MAIL_USERNAME` — Gmail
   menandai mencurigakan (dan lebih mudah masuk spam) kalau alamat pengirim
   berbeda dari akun yang login.

> **Soal email masuk folder spam**: akun Gmail personal yang baru dipakai
> untuk mengirim email otomatis (belum punya riwayat/reputasi pengiriman)
> memang cenderung ditandai sebagai spam oleh Gmail di beberapa email
> pertama — ini bukan sesuatu yang bisa dihilangkan total lewat konfigurasi
> `.env`. Tandai email pertama sebagai **"Bukan spam"** di inbox penerima
> untuk melatih filter Gmail. Untuk pengiriman produksi yang andal, pakai
> Opsi B di bawah.

### Opsi B — Provider transaksional (Resend/SendGrid/Mailgun/Postmark, untuk produksi)

Provider khusus transactional email jauh lebih andal soal deliverability
karena mendukung domain terverifikasi dengan SPF/DKIM/DMARC sendiri, alih-alih
memakai akun Gmail pribadi. Daftar di provider pilihan, verifikasi domain
Anda sesuai instruksi mereka, lalu isi kredensial SMTP/API key yang mereka
berikan ke `.env` (`MAIL_MAILER`, `MAIL_HOST`, dst., atau gunakan driver
native seperti `resend`/`ses`/`postmark` yang sudah didukung
`config/mail.php`).

### Opsi C — Mailpit (lihat email tanpa akun SMTP sungguhan, untuk development)

Kalau cuma ingin melihat isi email yang terkirim saat development tanpa
mengirim ke inbox asli:

```bash
brew install mailpit
brew services start mailpit
```

Isi di `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=127.0.0.1
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
```

Semua email yang terkirim aplikasi bisa dilihat di
[http://127.0.0.1:8025](http://127.0.0.1:8025).

### Logo di email

Header email (reset password, dll.) menampilkan logo dari
`public/images/mentionhub-logo-email.png`, ditempel langsung ke email
sebagai lampiran inline (CID) lewat
`resources/views/vendor/mail/html/header.blade.php` — jadi tetap tampil
walau `APP_URL` belum bisa diakses publik. Ganti file PNG tersebut untuk
memakai logo lain (disarankan PNG/JPG, bukan SVG — dukungan SVG di klien
email seperti Outlook tidak konsisten).

## Menjalankan Test

```bash
php artisan test
```

Test memakai SQLite in-memory (lihat `phpunit.xml`) sehingga tidak
menyentuh database MySQL development, dan memakai driver Scout `collection`
serta `Pdf::fake()`/`Excel::fake()`/`Socialite::fake()` agar tidak
bergantung pada Meilisearch, Chrome, maupun provider OAuth sungguhan saat
CI.

Cek gaya kode dan analisis statis:

```bash
vendor/bin/pint --test
vendor/bin/phpstan analyse
```

## Keamanan

- Semua data (tangkapan, kata kunci, grup) diisolasi per user lewat
  Laravel Policy (`CapturePolicy`, `KeywordPolicy`) — satu user tidak bisa
  membaca atau mengubah data user lain.
- Token bot dan webhook secret disimpan terenkripsi di database (cast
  `encrypted` pada `BotSetting`).
- Header `X-Telegram-Bot-Api-Secret-Token` pada webhook diverifikasi dengan
  `hash_equals` (bukan `===`) untuk menghindari timing attack, dan endpoint
  webhook dibatasi laju permintaannya (120/menit per IP).
- Aksi khusus admin (menyimpan token bot, uji koneksi) diverifikasi di
  server (`abort_unless(...->hasRole('admin'))`), bukan cuma disembunyikan
  di tampilan — method Livewire tetap bisa dipanggil langsung oleh client
  kalau tidak dijaga di server.
- Password akun yang dibuat lewat login sosial diisi hash acak yang tidak
  bisa dipakai untuk login manual; email dari provider dianggap sudah
  terverifikasi sehingga tidak perlu verifikasi ulang lewat email.
- Proteksi mass assignment lewat atribut `#[Fillable]` eksplisit di setiap
  model, serta proteksi CSRF bawaan Laravel di semua rute web.
