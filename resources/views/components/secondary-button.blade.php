<button {{ $attributes->merge([
    'type' => 'button',
    'class' => 'inline-flex items-center px-4 py-2 bg-[var(--color-surface)] border border-[var(--color-border)] rounded-md font-semibold text-xs text-[var(--color-charcoal)] uppercase tracking-widest shadow-sm hover:bg-[var(--color-surface-alt)] focus:outline-none focus:ring-2 focus:ring-[var(--color-accent)] focus:ring-offset-2 focus:ring-offset-[var(--color-background)] disabled:opacity-25 transition ease-in-out duration-150'
]) }}>
    {{ $slot }}
</button>