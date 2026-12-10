@props([
    'steps' => [],
    'current' => 1,
])

<ol {{ $attributes->merge(['class' => 'flex flex-wrap items-center gap-2 sm:gap-3']) }}>
    @foreach ($steps as $index => $label)
        @php
            $stepNum = $index + 1;
            $isDone = $stepNum < $current;
            $isActive = $stepNum === $current;
        @endphp
        <li class="flex items-center gap-2">
            <span class="w-7 h-7 rounded-full text-xs font-bold flex items-center justify-center border
                {{ $isActive ? 'bg-primary text-primary-contrast border-primary' : ($isDone ? 'bg-accent text-accent-contrast border-accent' : 'bg-surface-2 text-muted border-line') }}">
                @if ($isDone)
                    <x-icon name="check" class="w-3.5 h-3.5" />
                @else
                    {{ $stepNum }}
                @endif
            </span>
            <span class="text-xs sm:text-sm font-semibold {{ $isActive ? 'text-ink' : 'text-muted' }}">{{ $label }}</span>
            @if (!$loop->last)
                <span class="hidden sm:inline-block w-6 h-px bg-line mx-1"></span>
            @endif
        </li>
    @endforeach
</ol>
