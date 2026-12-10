@props([
    'name',
    'id' => null,
    'value' => '',
    'min' => null,
    'label' => null,
    'required' => false,
])

@php $fieldId = $id ?? $name; @endphp

<div>
    @if ($label)
        <x-label :for="$fieldId" :value="$label" :required="$required" />
    @endif

    @if (isset($presets))
        <div class="flex flex-wrap gap-2 mb-2.5">
            {{ $presets }}
        </div>
    @endif

    <input
        type="datetime-local"
        name="{{ $name }}"
        id="{{ $fieldId }}"
        value="{{ $value }}"
        @if($min) min="{{ $min }}" @endif
        @required($required)
        {{ $attributes->merge(['class' => 'w-full bg-surface-2 border border-line text-ink rounded-md px-3.5 py-2.5 text-sm focus:border-accent focus:ring-2 focus:ring-accent/25 transition duration-150']) }}
    >
</div>
