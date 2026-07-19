<div
    x-data
    x-show="$store.confirm.open"
    x-cloak
    class="fixed inset-0 z-[100] flex items-center justify-center px-4"
    style="display: none;"
    x-on:keydown.escape.window="$store.confirm.open && $store.confirm.cancel()"
>
    <div
        x-show="$store.confirm.open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="absolute inset-0"
        style="background: rgba(15, 23, 42, 0.55); backdrop-filter: blur(4px);"
        x-on:click="$store.confirm.cancel()"
    ></div>

    <div
        x-show="$store.confirm.open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-4 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 scale-95"
        class="glass-panel--strong relative w-full max-w-sm !p-0 overflow-hidden"
        style="border-radius: 1.75rem;"
    >
        <div class="p-5 flex items-start gap-3">
            <div
                class="glass-icon-chip shrink-0"
                x-bind:style="$store.confirm.danger
                    ? 'background: rgba(248, 113, 113, 0.18); color: var(--accent-danger);'
                    : 'background: rgba(56, 189, 248, 0.18); color: var(--accent-primary);'"
            >
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                </svg>
            </div>
            <div class="min-w-0">
                <h3 class="font-semibold text-sm" style="color: var(--text-primary);" x-text="$store.confirm.title"></h3>
                <p class="mt-1 text-sm" style="color: var(--text-secondary);" x-text="$store.confirm.message"></p>
            </div>
        </div>

        <div class="px-5 pb-5 flex items-center justify-end gap-2">
            <button type="button" class="glass-btn text-sm" x-on:click="$store.confirm.cancel()" x-text="$store.confirm.cancelLabel"></button>
            <button
                type="button"
                class="glass-btn text-sm"
                x-bind:style="$store.confirm.danger
                    ? 'background: linear-gradient(135deg, var(--accent-danger), #ef4444); border-color: transparent; color: #fff;'
                    : 'background: linear-gradient(135deg, var(--accent-primary), var(--accent-secondary)); border-color: transparent; color: #fff;'"
                x-on:click="$store.confirm.confirm()"
                x-text="$store.confirm.confirmLabel"
            ></button>
        </div>
    </div>
</div>
