<button {{ $attributes->merge(['class' => 'px-4 py-2.5 rounded-xl text-sm font-semibold inline-flex items-center justify-center bg-red-500/10 text-red-400 hover:bg-red-500/20 border border-red-500/20 transition-all']) }}>
    {{ $slot }}
</button>
