<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-[#FFF6EA] hover:bg-[#F7E8D4] border border-[#DFC9AE] border-b-[3px] border-b-[#CBB090] rounded-xl font-bold text-xs text-espresso-800 uppercase tracking-wider shadow-warm-sm focus:outline-none focus:ring-2 focus:ring-coral-400 focus:ring-offset-2 disabled:opacity-30 active:translate-y-[2px] active:border-b transition duration-150 ease-in-out']) }}>
    {{ $slot }}
</button>
