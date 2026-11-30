@props(['active' => false])

@php
$classes = ($active ?? false)
    ? 'flex items-center px-3 py-2 rounded-xl text-sm font-bold bg-coral-50 text-coral-700 transition duration-150 whitespace-nowrap'
    : 'flex items-center px-3 py-2 rounded-xl text-sm font-semibold text-espresso-700 hover:bg-[#FFF3E3] hover:text-coral-600 transition duration-150 whitespace-nowrap';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
