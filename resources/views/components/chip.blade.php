@props([
    'active' => false,
    'href' => null,
    'type' => 'button',
])

@php
$classes = 'inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full text-xs font-semibold border transition-all duration-150 min-h-[36px] '
    . ($active
        ? 'bg-primary text-primary-contrast border-primary shadow-sm'
        : 'bg-surface-2 text-ink border-line hover:border-accent/60 hover:bg-surface');
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
