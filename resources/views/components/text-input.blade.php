@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'bg-white/5 border-white/5 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm text-white text-sm px-4 py-2.5 placeholder-slate-800 transition-all']) !!}>
