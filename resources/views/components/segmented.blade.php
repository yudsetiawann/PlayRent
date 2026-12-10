@props([
    'options' => [],
    'selected' => null,
    'name' => null,
])

<div {{ $attributes->merge(['class' => 'inline-flex p-1 rounded-md bg-surface-2 border border-line gap-1']) }} role="group">
    @foreach ($options as $val => $label)
        @php $isActive = (string) $selected === (string) $val; @endphp
        @if ($name)
            <label class="cursor-pointer">
                <input type="radio" name="{{ $name }}" value="{{ $val }}" @checked($isActive) class="sr-only peer">
                <span class="inline-flex items-center justify-center px-3 py-1.5 rounded-sm text-xs font-semibold transition-all
                             peer-checked:bg-surface peer-checked:text-ink peer-checked:shadow-card
                             text-muted hover:text-ink">
                    {{ $label }}
                </span>
            </label>
        @else
            <span class="inline-flex items-center justify-center px-3 py-1.5 rounded-sm text-xs font-semibold {{ $isActive ? 'bg-surface text-ink shadow-card' : 'text-muted' }}">
                {{ $label }}
            </span>
        @endif
    @endforeach
    {{ $slot }}
</div>
