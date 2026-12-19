@php
    $classes = 'block w-full px-4 py-2 text-start text-sm leading-5 text-[var(--color-light-text)] hover:bg-[var(--color-card-hover)] hover:text-white focus:outline-none focus:bg-[var(--color-card-hover)] transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>