@props([
    'label',
    'value',
    'hint' => null,
    'icon' => 'chart',
    'tone' => 'neutral',
])

@php
$tones = [
    'neutral' => 'bg-surface-2 text-ink border-line',
    'primary' => 'bg-primary/15 text-primary border-primary/30',
    'accent' => 'bg-accent/15 text-accent border-accent/30',
    'success' => 'bg-status-available-bg text-status-available-fg border-status-available-border',
    'warning' => 'bg-status-in-use-bg text-status-in-use-fg border-status-in-use-border',
    'danger' => 'bg-status-maintenance-bg text-status-maintenance-fg border-status-maintenance-border',
];
@endphp

<div {{ $attributes->merge(['class' => 'bg-surface border border-line rounded-lg p-5 shadow-card flex items-start justify-between gap-4']) }}>
    <div class="min-w-0">
        <p class="text-xs font-semibold uppercase tracking-wider text-muted">{{ $label }}</p>
        <p class="mt-2 font-display text-xl sm:text-2xl font-bold text-ink leading-tight">{{ $value }}</p>
        @if ($hint)
            <p class="mt-1 text-xs text-muted">{{ $hint }}</p>
        @endif
    </div>
    <div class="w-11 h-11 rounded-md border flex items-center justify-center shrink-0 {{ $tones[$tone] ?? $tones['neutral'] }}">
        <x-icon :name="$icon" class="w-5 h-5" />
    </div>
</div>
