@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-semibold text-sm text-espresso-800']) }}>
    {{ $value ?? $slot }}
</label>
