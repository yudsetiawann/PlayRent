<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-coral-500 hover:bg-coral-600 active:bg-coral-700 text-white font-bold text-xs uppercase tracking-wider rounded-xl border border-coral-600 border-b-[3px] border-b-coral-700 shadow-warm-sm focus:outline-none focus:ring-2 focus:ring-coral-400 focus:ring-offset-2 active:translate-y-[2px] active:border-b transition duration-150 ease-in-out']) }}>
    {{ $slot }}
</button>
