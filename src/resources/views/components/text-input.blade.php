@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-white/5 border border-white/10 text-white placeholder-gray-500 rounded-xl focus:outline-none focus:border-accent/50 focus:ring-1 focus:ring-accent/30 shadow-sm transition-all']) }}>