@props(['disabled' => false])

<div
    x-data="{ show: false }"
    x-init="$el.closest('form')?.addEventListener('submit', () => { show = false })"
    class="relative"
>
    <input
        @disabled($disabled)
        :type="show ? 'text' : 'password'"
        type="password"
        {{ $attributes->merge(['class' => 'w-full bg-surface-2 border border-line text-ink placeholder-muted/70 rounded-md pl-3.5 pr-12 py-2.5 text-sm focus:border-accent focus:ring-2 focus:ring-accent/25 transition duration-150 disabled:opacity-60']) }}
    >

    <button
        type="button"
        @click="show = !show"
        aria-label="Tampilkan password"
        :aria-label="show ? 'Sembunyikan password' : 'Tampilkan password'"
        :aria-pressed="show.toString()"
        class="absolute inset-y-0 right-0 flex items-center justify-center min-w-[44px] min-h-[44px] px-3 text-muted hover:text-ink focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent rounded-r-md transition-colors"
    >
        <!-- Eye (Show) -->
        <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
            <circle cx="12" cy="12" r="3" />
        </svg>

        <!-- Eye-off (Hide) -->
        <svg x-show="show" style="display: none;" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24" />
            <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68" />
            <path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61" />
            <line x1="2" y1="2" x2="22" y2="22" />
        </svg>
    </button>
</div>
