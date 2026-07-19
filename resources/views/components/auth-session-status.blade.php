@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'font-medium text-sm']) }} style="color: var(--accent-success);">
        {{ $status }}
    </div>
@endif
