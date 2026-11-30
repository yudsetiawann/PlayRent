<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-[#C9362B] hover:bg-[#B02A20] active:bg-[#942018] border border-[#9E241B] border-b-[3px] border-b-[#781811] rounded-xl font-bold text-xs text-white uppercase tracking-wider shadow-warm-sm focus:outline-none focus:ring-2 focus:ring-coral-500 focus:ring-offset-2 active:translate-y-[2px] active:border-b transition duration-150 ease-in-out']) }}>
    {{ $slot }}
</button>
