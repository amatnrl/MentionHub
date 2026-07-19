<button {{ $attributes->merge(['type' => 'submit', 'class' => 'glass-btn glass-btn--primary text-sm font-semibold px-5 disabled:opacity-40']) }}>
    {{ $slot }}
</button>
