@props(['active'])

@php
$classes = ($active ?? false)
            ? 'glass-navlink-mobile glass-navlink-mobile--active block w-full ps-3 pe-4 py-2 border-l-4 text-start text-base font-medium transition duration-150 ease-in-out'
            : 'glass-navlink-mobile block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
