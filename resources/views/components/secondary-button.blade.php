<button {{ $attributes->merge(['type' => 'button', 'class' => 'glass-btn text-xs uppercase tracking-widest disabled:opacity-25']) }}>
    {{ $slot }}
</button>
