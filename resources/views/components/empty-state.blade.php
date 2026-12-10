@props([
    'title' => 'Belum ada data',
    'description' => null,
    'icon' => 'gamepad',
])

<div {{ $attributes->merge(['class' => 'bg-surface border border-line rounded-lg p-8 sm:p-10 text-center shadow-card']) }}>
    <div class="mx-auto w-12 h-12 rounded-md bg-surface-2 border border-line text-muted flex items-center justify-center mb-4">
        <x-icon :name="$icon" class="w-6 h-6" />
    </div>
    <h3 class="font-display text-base font-bold text-ink">{{ $title }}</h3>
    @if ($description)
        <p class="mt-1.5 text-sm text-muted max-w-md mx-auto">{{ $description }}</p>
    @endif
    @if (trim($slot))
        <div class="mt-5 flex justify-center gap-2">
            {{ $slot }}
        </div>
    @endif
</div>
