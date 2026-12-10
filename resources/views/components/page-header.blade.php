@props([
    'title',
    'description' => null,
    'eyebrow' => null,
])

<div {{ $attributes->merge(['class' => 'flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6']) }}>
    <div class="min-w-0">
        @if ($eyebrow)
            <p class="text-xs font-bold uppercase tracking-wider text-primary mb-1">{{ $eyebrow }}</p>
        @endif
        <h1 class="type-h1 text-ink">{{ $title }}</h1>
        @if ($description)
            <p class="mt-1 text-sm text-muted">{{ $description }}</p>
        @endif
    </div>
    @if (isset($actions))
        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            {{ $actions }}
        </div>
    @elseif (trim($slot))
        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            {{ $slot }}
        </div>
    @endif
</div>
