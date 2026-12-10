@props(['value' => null, 'for' => null, 'required' => false])

<label @if($for) for="{{ $for }}" @endif {{ $attributes->merge(['class' => 'block text-sm font-semibold text-ink mb-1.5']) }}>
    {{ $value ?? $slot }}@if($required)<span class="text-primary ml-0.5">*</span>@endif
</label>
