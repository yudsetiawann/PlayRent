@props(['variant' => 'light'])

@if($variant === 'dusk')
    {{-- Cozy Dusk Arcade World Backdrop (Welcome & Auth) --}}
    <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none select-none" aria-hidden="true">
        {{-- Warm Sunset-to-Twilight Sky --}}
        <div class="absolute inset-0 bg-gradient-to-b from-[#1E141B] via-[#3A2128] to-[#C85A3F]"></div>

        {{-- Warm Radial Glow Behind Horizon --}}
        <div class="absolute bottom-24 left-1/2 -translate-x-1/2 w-[900px] h-[420px] rounded-full bg-[#FF9E64]/25 blur-3xl"></div>

        {{-- Twinkling Stars --}}
        <svg class="absolute inset-x-0 top-0 w-full h-72 opacity-80" viewBox="0 0 1200 300" preserveAspectRatio="xMidYMin slice" fill="none">
            <circle cx="110" cy="52" r="2" fill="#FFE8CC" class="animate-twinkle" />
            <circle cx="265" cy="95" r="1.5" fill="#FFD3B6" class="animate-twinkle" style="animation-delay: 0.9s" />
            <circle cx="430" cy="40" r="2.2" fill="#FFF3E0" class="animate-twinkle" style="animation-delay: 1.7s" />
            <circle cx="680" cy="68" r="1.6" fill="#FFE0B5" class="animate-twinkle" style="animation-delay: 0.4s" />
            <circle cx="890" cy="44" r="2.4" fill="#FFF8EE" class="animate-twinkle" style="animation-delay: 2.1s" />
            <circle cx="1075" cy="88" r="1.8" fill="#FFD3B6" class="animate-twinkle" style="animation-delay: 1.2s" />
            {{-- Subtle 4-point sparkle --}}
            <path d="M960 112L962 118L968 120L962 122L960 128L958 122L952 120L958 118Z" fill="#FFE8CC" class="animate-twinkle" style="animation-delay: 1.5s"/>
            <path d="M185 130L186.5 134.5L191 136L186.5 137.5L185 142L183.5 137.5L179 136L183.5 134.5Z" fill="#FFE8CC" class="animate-twinkle" style="animation-delay: 2.6s"/>
        </svg>

        {{-- Setting Sun Disc --}}
        <div class="absolute bottom-36 right-[14%] w-36 h-36 sm:w-48 sm:h-48 rounded-full bg-gradient-to-b from-[#FFD285] via-[#FF8C5A] to-[#E85D3F] opacity-90 shadow-[0_0_80px_rgba(255,140,90,0.45)]"></div>

        {{-- Drifting Warm Clouds --}}
        <svg class="absolute top-16 left-[-5%] w-[110%] h-40 animate-cloud-slow opacity-25" viewBox="0 0 1440 180" fill="none" preserveAspectRatio="none">
            <path d="M140 95c0-18 15-32 34-32 4 0 8 .7 12 2 7-15 22-25 40-25 24 0 43 18 44 41 14 2 25 14 25 28 0 15-13 28-29 28H165c-14 0-25-11-25-24 0-7 3-13 8-18z" fill="#FFDCC4"/>
            <path d="M960 72c0-15 13-27 29-27 4 0 7 .6 11 1.7 6-13 20-22 36-22 21 0 38 15 39 35 12 2 22 12 22 24 0 13-11 24-25 24h-87c-12 0-25-10-25-21 0-6 3-11 7-14.7z" fill="#FFC8A8"/>
        </svg>

        {{-- Layered Parallax Hills & Cozy Arcade Town Silhouette --}}
        <svg class="absolute bottom-0 inset-x-0 w-full h-[230px] sm:h-[280px]" viewBox="0 0 1440 320" preserveAspectRatio="none" fill="none">
            {{-- Far Ridge --}}
            <path d="M0 190 Q240 120 480 175 T980 155 T1440 185 L1440 320 L0 320 Z" fill="#5A2B30" opacity="0.72"/>
            {{-- Mid Ridge --}}
            <path d="M0 225 Q310 175 640 218 T1220 195 L1440 215 L1440 320 L0 320 Z" fill="#3B1E25" opacity="0.9"/>
            {{-- Foreground Arcade Rooftops & Trees Silhouette --}}
            <path d="M0 265 L70 265 L70 238 L120 238 L120 260 L195 260 L195 224 L250 224 L250 265 L370 265 Q430 245 500 265 L780 265 L780 232 L835 232 L835 255 L895 255 L895 215 L948 215 L948 265 L1120 265 Q1210 240 1300 265 L1440 265 L1440 320 L0 320 Z" fill="#1D1217"/>
            {{-- Warm Lit Arcade Windows --}}
            <rect x="85" y="248" width="8" height="8" rx="1.5" fill="#FFB36B" opacity="0.85"/>
            <rect x="98" y="248" width="8" height="8" rx="1.5" fill="#FFB36B" opacity="0.55"/>
            <rect x="208" y="236" width="10" height="10" rx="2" fill="#FFD285" opacity="0.85"/>
            <rect x="225" y="236" width="10" height="10" rx="2" fill="#E85D3F" opacity="0.75"/>
            <rect x="908" y="227" width="10" height="10" rx="2" fill="#FFD285" opacity="0.9"/>
            <rect x="924" y="227" width="10" height="10" rx="2" fill="#FFD285" opacity="0.6"/>
            <rect x="794" y="242" width="8" height="8" rx="1.5" fill="#FF9E64" opacity="0.8"/>
        </svg>
    </div>
@else
    {{-- Warm Daylight / Golden Hour Game World Backdrop (App Interior) --}}
    <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none select-none" aria-hidden="true">
        {{-- Soft Warm Cream-to-Apricot Sky --}}
        <div class="absolute inset-0 bg-gradient-to-b from-[#FFF9F0] via-[#FFF2E0] to-[#FBE3C8]"></div>

        {{-- Subtle Warm Sun Halo Top-Right --}}
        <div class="absolute -top-24 -right-24 w-[460px] h-[460px] rounded-full bg-[#FFD7AD]/45 blur-3xl"></div>
        <div class="absolute top-1/3 -left-24 w-[380px] h-[380px] rounded-full bg-[#FDE2D2]/50 blur-3xl"></div>

        {{-- Soft Drifting Clouds --}}
        <svg class="absolute top-14 left-0 w-full h-36 animate-cloud-alt opacity-70" viewBox="0 0 1440 160" fill="none" preserveAspectRatio="none">
            <path d="M180 86c0-14 12-25 27-25 3 0 6 .5 9 1.5 6-12 18-20 33-20 19 0 35 14 36 33 11 2 20 11 20 22 0 12-10 22-23 22H200c-11 0-20-9-20-19 0-5 2-10 6-14.5z" fill="#FFFFFF"/>
            <path d="M1060 66c0-13 11-23 25-23 3 0 6 .5 9 1.4 5-11 17-18 30-18 18 0 32 13 33 30 10 2 18 10 18 20 0 11-9 20-21 20h-76c-10 0-18-8-18-17 0-5 2-9 5-13.4z" fill="#FFFFFF"/>
        </svg>

        {{-- Distant Layered Hills at Bottom --}}
        <svg class="absolute bottom-0 inset-x-0 w-full h-48 sm:h-64 opacity-70" viewBox="0 0 1440 240" preserveAspectRatio="none" fill="none">
            <path d="M0 155 Q260 95 540 145 T1080 120 T1440 150 L1440 240 L0 240 Z" fill="#F4D3B2"/>
            <path d="M0 185 Q340 138 700 182 T1320 160 L1440 175 L1440 240 L0 240 Z" fill="#ECC098"/>
            <path d="M0 212 Q420 185 840 210 T1440 198 L1440 240 L0 240 Z" fill="#E3AD80" opacity="0.65"/>
        </svg>

        {{-- Readability Scrim so tables & text always pop cleanly --}}
        <div class="absolute inset-0 bg-[#FFFBF5]/60"></div>
    </div>
@endif
