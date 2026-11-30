@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-[#FFFDF9] border-[#DFC9AE] text-espresso-900 placeholder-espresso-500/60 focus:border-coral-500 focus:ring-coral-500 rounded-xl shadow-sm transition duration-150']) }}>
