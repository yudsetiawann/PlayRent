@props(['active' => false, 'title' => '', 'width' => 'w-48'])

@php
$triggerClasses = ($active ?? false)
    ? 'inline-flex items-center px-3 py-1.5 rounded-xl bg-coral-50 text-coral-600 border border-coral-200 text-sm font-bold leading-5 focus:outline-none transition duration-150 ease-in-out whitespace-nowrap'
    : 'inline-flex items-center px-3 py-1.5 rounded-xl border border-transparent text-sm font-semibold leading-5 text-espresso-700 hover:text-coral-600 hover:bg-[#FFF3E3] focus:outline-none transition duration-150 ease-in-out whitespace-nowrap';
@endphp

<div class="relative" 
     x-data="{ open: false }" 
     @click.outside="open = false" 
     @keydown.escape.window="open = false">
    <button @click="open = !open" 
            type="button" 
            class="{{ $triggerClasses }}"
            :aria-expanded="open">
        <span>{{ $title }}</span>
        <svg class="ms-1.5 h-3.5 w-3.5 text-espresso-500 transition-transform duration-200" 
             :class="{ 'rotate-180': open }" 
             fill="none" 
             stroke="currentColor" 
             viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
    </button>

    <div x-show="open"
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
         x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
         class="absolute left-0 z-50 mt-2 {{ $width }} rounded-2xl bg-[#FFFDF9] border border-[#E8D9C5] p-1.5 shadow-warm-lg focus:outline-none"
         style="display: none;"
         @click="open = false">
        {{ $slot }}
    </div>
</div>
