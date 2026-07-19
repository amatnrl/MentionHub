<nav class="flex items-center gap-2">
    <button type="button" class="theme-toggle" aria-label="Ganti mode gelap/terang">
        <svg class="icon-sun w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1.5m0 15V21m8.25-9H21M3 12h1.5m12.02-6.02 1.06-1.06M6.42 17.58l-1.06 1.06m0-13.28 1.06 1.06M17.58 17.58l1.06 1.06M16.5 12a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0Z" />
        </svg>
        <svg class="icon-moon w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
        </svg>
    </button>

    @auth
        <a href="{{ url('/dashboard') }}" wire:navigate class="glass-btn glass-btn--primary text-sm">
            Dashboard
        </a>
    @else
        <a href="{{ route('login') }}" wire:navigate class="glass-navlink text-sm px-3 py-2">
            Masuk
        </a>

        @if (Route::has('register'))
            <a href="{{ route('register') }}" wire:navigate class="glass-btn glass-btn--primary text-sm">
                Daftar
            </a>
        @endif
    @endauth
</nav>
