<button {{ $attributes->merge([
    'type' => 'submit',
    'class' => 'inline-flex items-center px-4 py-2 bg-[var(--color-accent)] border border-transparent rounded-md font-semibold text-xs text-[var(--color-charcoal)] uppercase tracking-widest hover:bg-[var(--color-accent-hover)] hover:text-white focus:bg-[var(--color-accent-hover)] active:bg-[var(--color-accent)] focus:outline-none focus:ring-2 focus:ring-[var(--color-accent)] focus:ring-offset-2 focus:ring-offset-[var(--color-background)] transition ease-in-out duration-150'
]) }}>
    {{ $slot }}
</button>