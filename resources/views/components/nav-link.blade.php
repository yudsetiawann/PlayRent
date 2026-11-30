@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-3 py-1.5 rounded-xl bg-coral-50 text-coral-600 border border-coral-200 text-sm font-bold leading-5 focus:outline-none transition duration-150 ease-in-out whitespace-nowrap'
            : 'inline-flex items-center px-3 py-1.5 rounded-xl border border-transparent text-sm font-semibold leading-5 text-espresso-700 hover:text-coral-600 hover:bg-[#FFF3E3] focus:outline-none transition duration-150 ease-in-out whitespace-nowrap';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
