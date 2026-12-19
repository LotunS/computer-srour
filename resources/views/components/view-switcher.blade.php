@props([
    'href',
    'label',
])

<div
    x-data="{ expanded: false }"
    @mouseenter="expanded = true"
    @mouseleave="expanded = false"
    @click.outside="expanded = false"
    class="fixed top-0 inset-x-0 z-[100]"
>
    <a
        href="{{ $href }}"
        @click="if (window.matchMedia('(hover: none)').matches && !expanded) { $event.preventDefault(); expanded = true; }"
        class="flex items-center justify-center
            bg-[var(--color-accent)] text-[var(--color-charcoal)]
            border-b border-black/20
            shadow-lg overflow-hidden
            transition-all duration-300 ease-in-out"
        :class="expanded
            ? 'w-full h-8 bg-[var(--color-accent-hover)]'
            : 'w-full h-2'"
        
    >
        <span
            x-show="expanded"
            x-transition.opacity.duration.200ms
            class="text-sm font-semibold whitespace-nowrap"
        >
            {{ $label }}
        </span>
    </a>
</div>