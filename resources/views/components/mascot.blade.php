@props(['mood' => 'happy', 'size' => 'md'])

@php
    $sizeClasses = match($size) {
        'sm' => 'w-12 h-12',
        'lg' => 'w-28 h-28',
        'xl' => 'w-36 h-36',
        default => 'w-20 h-20',
    };
@endphp

<svg {{ $attributes->merge(['class' => $sizeClasses . ' select-none']) }} viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    {{-- Soft Warm Shadow --}}
    <ellipse cx="60" cy="106" rx="34" ry="7" fill="#382A30" fill-opacity="0.12"/>

    {{-- Controller Body --}}
    <path d="M26 52C26 39.8497 35.8497 30 48 30H72C84.1503 30 94 39.8497 94 52L99 78C101 87.5 92.5 95 83.5 91.5L74 87.5C70.5 86 66.5 85 62.5 85H57.5C53.5 85 49.5 86 46 87.5L36.5 91.5C27.5 95 19 87.5 21 78L26 52Z" fill="#FFF8EE" stroke="#23191E" stroke-width="3.5" stroke-linejoin="round"/>

    {{-- Coral Accent Trim --}}
    <path d="M40 34H80" stroke="#E85D3F" stroke-width="4" stroke-linecap="round"/>

    {{-- D-Pad (Left) --}}
    <rect x="34" y="52" width="12" height="4.5" rx="2" fill="#382A30"/>
    <rect x="37.75" y="48.25" width="4.5" height="12" rx="2" fill="#382A30"/>

    {{-- Action Buttons (Right) --}}
    <circle cx="80" cy="49" r="2.8" fill="#238360"/>
    <circle cx="85.5" cy="54.5" r="2.8" fill="#E85D3F"/>
    <circle cx="80" cy="60" r="2.8" fill="#C97B12"/>
    <circle cx="74.5" cy="54.5" r="2.8" fill="#8E3563"/>

    {{-- Cute Face in Center --}}
    @if($mood === 'chill')
        {{-- Relaxed Eyes --}}
        <path d="M51 56C52.5 54 54.5 54 56 56" stroke="#23191E" stroke-width="2.5" stroke-linecap="round"/>
        <path d="M64 56C65.5 54 67.5 54 69 56" stroke="#23191E" stroke-width="2.5" stroke-linecap="round"/>
        <path d="M57 62C58.5 64 61.5 64 63 62" stroke="#23191E" stroke-width="2.3" stroke-linecap="round"/>
    @elseif($mood === 'search')
        {{-- Curious Eyes --}}
        <circle cx="53.5" cy="55" r="2.5" fill="#23191E"/>
        <circle cx="66.5" cy="54" r="3" fill="#23191E"/>
        <circle cx="67.3" cy="53" r="1" fill="#FFFDF9"/>
        <ellipse cx="60" cy="62.5" rx="2.5" ry="1.8" fill="#E85D3F"/>
    @elseif($mood === 'trophy')
        {{-- Sparkle Eyes --}}
        <path d="M51 55L53.5 52.5L56 55L53.5 57.5Z" fill="#E85D3F"/>
        <path d="M64 55L66.5 52.5L69 55L66.5 57.5Z" fill="#E85D3F"/>
        <path d="M55 61C57 65 63 65 65 61" stroke="#23191E" stroke-width="2.5" stroke-linecap="round"/>
    @else
        {{-- Happy Default --}}
        <circle cx="53.5" cy="55.5" r="2.6" fill="#23191E"/>
        <circle cx="66.5" cy="55.5" r="2.6" fill="#23191E"/>
        <circle cx="54.3" cy="54.5" r="0.9" fill="#FFFDF9"/>
        <circle cx="67.3" cy="54.5" r="0.9" fill="#FFFDF9"/>
        <path d="M56 61.5C58 64.5 62 64.5 64 61.5" stroke="#23191E" stroke-width="2.4" stroke-linecap="round"/>
    @endif

    {{-- Rosy Cheeks --}}
    <ellipse cx="48.5" cy="60.5" rx="3" ry="1.8" fill="#FFB3A1" opacity="0.8"/>
    <ellipse cx="71.5" cy="60.5" rx="3" ry="1.8" fill="#FFB3A1" opacity="0.8"/>

    {{-- Little Antenna / Crown Spark --}}
    <circle cx="60" cy="21" r="3.5" fill="#E85D3F" class="animate-twinkle"/>
    <path d="M60 25V30" stroke="#23191E" stroke-width="2.5" stroke-linecap="round"/>
</svg>
