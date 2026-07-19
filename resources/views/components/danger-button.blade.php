<button {{ $attributes->merge(['type' => 'submit', 'class' => 'glass-btn text-xs uppercase tracking-widest border-transparent']) }} style="background: linear-gradient(135deg, var(--accent-danger), #ef4444); color: #fff;">
    {{ $slot }}
</button>
