@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'w-full bg-surface-2 border border-line text-ink placeholder-muted/70 rounded-md px-3.5 py-2.5 text-sm focus:border-accent focus:ring-2 focus:ring-accent/25 transition duration-150 disabled:opacity-60']) }}>
