@props([
    'items' => [],
])

<ol {{ $attributes->merge(['class' => 'relative border-l border-line ml-2.5 space-y-5']) }}>
    @forelse ($items as $item)
        <li class="pl-5 relative">
            <span class="absolute -left-[7px] top-1.5 w-3.5 h-3.5 rounded-full border-2 border-surface bg-accent"></span>
            <div class="flex flex-wrap items-center justify-between gap-2">
                <p class="text-sm font-semibold text-ink">{{ $item['title'] ?? '-' }}</p>
                @if (!empty($item['time']))
                    <span class="text-xs text-muted">{{ $item['time'] }}</span>
                @endif
            </div>
            @if (!empty($item['meta']))
                <p class="mt-0.5 text-xs text-muted">{{ $item['meta'] }}</p>
            @endif
            @if (!empty($item['note']))
                <p class="mt-1 text-xs text-ink/90 bg-surface-2 border border-line rounded-sm px-2.5 py-1.5">{{ $item['note'] }}</p>
            @endif
        </li>
    @empty
        {{ $slot }}
    @endforelse
</ol>
