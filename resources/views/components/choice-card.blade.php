@props([
    'type' => 'radio',
    'name',
    'value' => '',
    'id' => null,
    'checked' => false,
    'disabled' => false,
])

@php
$inputId = $id ?? ($name . '_' . preg_replace('/[^a-zA-Z0-9_-]/', '_', (string) $value));
@endphp

<label for="{{ $inputId }}" {{ $attributes->merge(['class' => 'group relative block cursor-pointer select-none']) }}>
    <input
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $inputId }}"
        value="{{ $value }}"
        @checked($checked)
        @disabled($disabled)
        class="peer sr-only"
        {{ $attributes->except('class') }}
    >
    <div class="h-full rounded-md border border-line bg-surface-2 p-4 transition-all duration-150
                hover:border-accent/60
                peer-focus-visible:ring-2 peer-focus-visible:ring-accent peer-focus-visible:ring-offset-2
                peer-checked:border-primary peer-checked:bg-primary/10 peer-checked:ring-1 peer-checked:ring-primary
                peer-disabled:opacity-50 peer-disabled:cursor-not-allowed">
        <div class="flex items-start justify-between gap-3">
            <div class="min-w-0 flex-1">
                {{ $slot }}
            </div>
            <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full border border-line bg-surface text-transparent transition-colors
                         group-has-[input:checked]:border-primary group-has-[input:checked]:bg-primary group-has-[input:checked]:text-primary-contrast">
                <x-icon name="check" class="w-3 h-3" />
            </span>
        </div>
    </div>
</label>
