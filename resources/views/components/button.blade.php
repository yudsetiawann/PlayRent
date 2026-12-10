@props([
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
    'loading' => false,
    'disabled' => false,
    'href' => null,
])

@php
$variants = [
    'primary' => 'bg-primary hover:bg-primary-hover text-primary-contrast border border-transparent shadow-sm',
    'accent' => 'bg-accent hover:bg-accent-hover text-accent-contrast border border-transparent shadow-sm',
    'secondary' => 'bg-surface-2 hover:bg-surface text-ink border border-line',
    'ghost' => 'bg-transparent hover:bg-surface-2 text-ink border border-transparent',
    'danger' => 'bg-red-700 hover:bg-red-800 text-white border border-transparent shadow-sm',
    'success' => 'bg-emerald-700 hover:bg-emerald-800 text-white border border-transparent shadow-sm',
];

$sizes = [
    'sm' => 'px-3 py-1.5 text-xs rounded-sm min-h-[36px]',
    'md' => 'px-4 py-2.5 text-sm rounded-md min-h-[44px]',
    'lg' => 'px-6 py-3 text-base rounded-md min-h-[48px]',
];

$classes = 'inline-flex items-center justify-center gap-2 font-semibold transition-all duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed active:scale-[0.98] '
    . ($variants[$variant] ?? $variants['primary']) . ' '
    . ($sizes[$size] ?? $sizes['md']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" @disabled($disabled || $loading) {{ $attributes->merge(['class' => $classes]) }}>
        @if ($loading)
            <svg class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
            </svg>
        @endif
        {{ $slot }}
    </button>
@endif
