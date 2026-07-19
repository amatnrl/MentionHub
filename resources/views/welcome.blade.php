<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/mentionhub-logo.svg') }}">

    <title>{{ config('app.name', 'MentionHub') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Theme: apply saved/preferred mode before paint to avoid flash -->
    <script>
        (function() {
            var saved = localStorage.getItem('theme');
            var theme = saved || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
            document.documentElement.setAttribute('data-theme', theme);
        })();
    </script>

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased font-sans">
    <div class="glass-progress-bar" aria-hidden="true"></div>

    <div class="glass-shell lg:h-dvh lg:overflow-hidden">
        <div class="glass-container flex flex-col lg:h-full">
            <header class="flex items-center justify-between py-4 shrink-0">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/mentionhub-logo.svg') }}" alt="MentionHub" class="w-10 h-10 rounded-xl">
                    <span class="font-semibold text-lg" style="color: var(--text-primary);">MentionHub</span>
                </div>

                @if (Route::has('login'))
                <livewire:welcome.navigation />
                @endif
            </header>

            <main class="flex-1 min-h-0 lg:flex lg:items-center lg:overflow-y-auto py-4">
                <div class="grid lg:grid-cols-2 gap-6 lg:gap-12 items-center w-full">
                    <div class="order-1 lg:order-2">
                        <div class="hero-3d" aria-hidden="true">
                            <div class="hero-3d__stage">
                                <div class="hero-3d__ring">
                                    <span class="hero-3d__chip" style="--i: 0;">@amatnrl19</span>
                                    <span class="hero-3d__chip" style="--i: 1;">#approv</span>
                                    <span class="hero-3d__chip" style="--i: 2;">@fadel</span>
                                    <span class="hero-3d__chip" style="--i: 3;">#urgent</span>
                                    <span class="hero-3d__chip" style="--i: 4;">@RadityaNarendra</span>
                                    <span class="hero-3d__chip" style="--i: 5;">#moban</span>
                                    <span class="hero-3d__chip" style="--i: 6;">@adnan</span>
                                </div>
                                <div class="hero-3d__card">
                                    <div class="hero-3d__tg-header">
                                        <svg class="hero-3d__tg-back" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" /></svg>
                                        <span class="hero-3d__tg-avatar">🛡️</span>
                                        <div class="hero-3d__tg-title">
                                            <div class="hero-3d__tg-name">KAWAL UNDERSPEC - IXSA</div>
                                            <div class="hero-3d__tg-sub">280 members, 114 online</div>
                                        </div>
                                        <svg class="hero-3d__tg-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7" /><path stroke-linecap="round" d="M21 21l-4.3-4.3" /></svg>
                                        <svg class="hero-3d__tg-icon" fill="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="5" r="1.75" /><circle cx="12" cy="12" r="1.75" /><circle cx="12" cy="19" r="1.75" /></svg>
                                    </div>
                                    <div class="hero-3d__tg-body">
                                        <div class="hero-3d__bubble hero-3d__bubble--in">Bang @amatnrl19, tolong cek ini 👀</div>
                                        <div class="hero-3d__bubble hero-3d__bubble--tag">#amatnrl19 cocok</div>
                                        <div class="hero-3d__bubble hero-3d__bubble--out">Siap, sudah tercatat ✅</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="order-2 lg:order-1">
                        <span class="glass-badge glass-badge--info">Pantau grup Telegram Anda</span>
                        <h1 class="mt-4 font-bold" style="color: var(--text-primary); font-size: clamp(1.75rem, 1.2rem + 2.4vw, 3rem); line-height: 1.15;">
                            Jangan lewatkan pesan penting di grup Telegram Anda.
                        </h1>
                        <p class="mt-4 text-base sm:text-lg" style="color: var(--text-secondary);">
                            MentionHub menangkap pesan berdasarkan kata kunci atau tag username, lalu merangkumnya
                            dalam satu dashboard yang rapi — lengkap dengan balas langsung dan balasan otomatis ke grup.
                        </p>

                        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                            <div class="glass-card glass-card--feature">
                                <div class="w-9 h-9 rounded-lg flex items-center justify-center mb-1" style="background: rgba(56, 189, 248, 0.18); color: var(--accent-primary);">🔎</div>
                                <p class="glass-card__label" style="font-size: 0.875rem; font-weight: 600; color: var(--text-primary);">Kata Kunci &amp; Mention</p>
                                <p class="text-xs mt-1" style="color: var(--text-muted);">Pantau kata bebas atau tag username di seluruh grup Anda.</p>
                            </div>
                            <div class="glass-card glass-card--feature">
                                <div class="w-9 h-9 rounded-lg flex items-center justify-center mb-1" style="background: rgba(167, 139, 250, 0.18); color: var(--accent-secondary);">🗂️</div>
                                <p class="glass-card__label" style="font-size: 0.875rem; font-weight: 600; color: var(--text-primary);">Tangkapan Terpusat</p>
                                <p class="text-xs mt-1" style="color: var(--text-muted);">Semua pesan yang cocok terkumpul dalam satu daftar.</p>
                            </div>
                            <div class="glass-card glass-card--feature">
                                <div class="w-9 h-9 rounded-lg flex items-center justify-center mb-1" style="background: rgba(45, 212, 191, 0.18); color: var(--accent-tertiary);">💬</div>
                                <p class="glass-card__label" style="font-size: 0.875rem; font-weight: 600; color: var(--text-primary);">Balas dari Dashboard</p>
                                <p class="text-xs mt-1" style="color: var(--text-muted);">Balas langsung ke grup Telegram tanpa membuka aplikasinya.</p>
                            </div>
                            <div class="glass-card glass-card--feature">
                                <div class="w-9 h-9 rounded-lg flex items-center justify-center mb-1" style="background: rgba(251, 191, 36, 0.18); color: var(--accent-warning);">🤖</div>
                                <p class="glass-card__label" style="font-size: 0.875rem; font-weight: 600; color: var(--text-primary);">Balasan Otomatis</p>
                                <p class="text-xs mt-1" style="color: var(--text-muted);">Bot otomatis membalas saat kata kunci dan tag tertentu cocok.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </main>

            <footer class="py-3 flex items-center justify-center shrink-0">
                <a
                    href="https://www.instagram.com/amat_nrl/"
                    target="_blank"
                    rel="noopener"
                    class="product-by-badge"
                    aria-label="Product by AmatNrl di Instagram">
                    <span class="product-by-badge__label">Product by</span>
                    <span class="product-by-badge__pill">
                        <img src="{{ asset('images/product-by-avatar.jpeg') }}" alt="AmatNrl" class="product-by-badge__avatar">
                        <span class="product-by-badge__name">AmatNrl</span>
                        <svg class="product-by-badge__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="3" y="3" width="18" height="18" rx="5.5" />
                            <circle cx="12" cy="12" r="4" />
                            <circle cx="17.4" cy="6.6" r="0.6" fill="currentColor" stroke="none" />
                        </svg>
                    </span>
                </a>
            </footer>
        </div>
    </div>
</body>

</html>