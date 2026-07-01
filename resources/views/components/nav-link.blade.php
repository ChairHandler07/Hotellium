@props(['active'])

@php
$classes = ($active ?? false)
            ? 'px-3 py-2 rounded-lg text-sm font-medium text-amber-400 bg-amber-400/10 border border-amber-400/20 transition-all'
            : 'px-3 py-2 rounded-lg text-sm font-medium text-slate-300 hover:text-white hover:bg-white/5 transition-all';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
