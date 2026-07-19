@php
    $socialProviders = [
        'google' => 'Google',
        'github' => 'GitHub',
        'facebook' => 'Facebook',
    ];
    $availableSocialProviders = collect($socialProviders)->filter(
        fn ($label, $key) => filled(config("services.{$key}.client_id"))
    );
@endphp

@if (session('social-error'))
    <div class="mt-4 text-sm rounded-md px-3 py-2" style="background: color-mix(in srgb, var(--accent-danger) 12%, transparent); color: var(--accent-danger);">
        {{ session('social-error') }}
    </div>
@endif

@if ($availableSocialProviders->isNotEmpty())
    <div class="mt-6">
        <div class="relative">
            <div class="absolute inset-0 flex items-center" aria-hidden="true">
                <div class="w-full border-t" style="border-color: var(--glass-border);"></div>
            </div>
            <div class="relative flex justify-center text-xs">
                <span class="px-2" style="background: var(--glass-bg); color: var(--text-muted);">atau lanjutkan dengan</span>
            </div>
        </div>

        <div class="mt-4 grid grid-cols-1 gap-2">
            @if ($availableSocialProviders->has('google'))
                <a href="{{ route('social.redirect', 'google') }}" class="glass-btn-soft glass-btn-soft--neutral w-full justify-center">
                    <svg viewBox="0 0 24 24"><path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.19-2.27H12v4.51h6.47a5.54 5.54 0 01-2.4 3.63v3h3.88c2.27-2.09 3.54-5.17 3.54-8.87z"/><path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3c-1.08.72-2.45 1.16-4.05 1.16-3.11 0-5.75-2.1-6.69-4.93H1.29v3.09A12 12 0 0012 24z"/><path fill="#FBBC05" d="M5.31 14.32A7.2 7.2 0 014.9 12c0-.8.14-1.58.4-2.32V6.6H1.29A12 12 0 000 12c0 1.94.46 3.77 1.29 5.4z"/><path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.44-3.44C17.95 1.19 15.24 0 12 0A12 12 0 001.29 6.6l4.02 3.08C6.25 6.85 8.89 4.75 12 4.75z"/></svg>
                    Lanjutkan dengan Google
                </a>
            @endif

            @if ($availableSocialProviders->has('github'))
                <a href="{{ route('social.redirect', 'github') }}" class="glass-btn-soft glass-btn-soft--neutral w-full justify-center">
                    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 .5C5.73.5.5 5.73.5 12c0 5.08 3.29 9.39 7.86 10.91.57.11.78-.25.78-.55 0-.27-.01-1.17-.02-2.12-3.2.7-3.88-1.36-3.88-1.36-.52-1.33-1.28-1.68-1.28-1.68-1.04-.71.08-.7.08-.7 1.15.08 1.76 1.18 1.76 1.18 1.03 1.76 2.7 1.25 3.36.96.1-.75.4-1.25.73-1.54-2.55-.29-5.24-1.28-5.24-5.68 0-1.25.45-2.28 1.18-3.08-.12-.29-.51-1.46.11-3.05 0 0 .96-.31 3.15 1.18a10.9 10.9 0 015.73 0c2.19-1.49 3.15-1.18 3.15-1.18.62 1.59.23 2.76.11 3.05.74.8 1.18 1.83 1.18 3.08 0 4.41-2.69 5.38-5.25 5.67.41.36.78 1.07.78 2.16 0 1.56-.01 2.82-.01 3.2 0 .31.2.67.79.55A10.51 10.51 0 0023.5 12C23.5 5.73 18.27.5 12 .5z"/></svg>
                    Lanjutkan dengan GitHub
                </a>
            @endif

            @if ($availableSocialProviders->has('facebook'))
                <a href="{{ route('social.redirect', 'facebook') }}" class="glass-btn-soft glass-btn-soft--neutral w-full justify-center">
                    <svg viewBox="0 0 24 24" fill="#1877F2"><path d="M24 12.07C24 5.66 18.63.5 12 .5S0 5.66 0 12.07c0 5.79 4.39 10.59 10.13 11.43v-8.09H7.08v-3.34h3.05V9.41c0-3.02 1.79-4.69 4.53-4.69 1.31 0 2.68.24 2.68.24v2.96h-1.51c-1.49 0-1.95.93-1.95 1.89v2.26h3.32l-.53 3.34h-2.79v8.09C19.61 22.66 24 17.86 24 12.07z"/></svg>
                    Lanjutkan dengan Facebook
                </a>
            @endif
        </div>
    </div>
@endif
