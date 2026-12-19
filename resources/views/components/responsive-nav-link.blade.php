@props(['active' => false])

@php
    $classes = $active
        ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-[var(--color-accent)] text-start text-base font-semibold text-white bg-[var(--color-card)] transition duration-150 ease-in-out'
        : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-[var(--color-light-text)] hover:text-white hover:bg-[var(--color-card-hover)] transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>