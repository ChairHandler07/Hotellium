<div class="glass rounded-xl p-6 card-glow">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-1">
            <h3 class="text-lg font-semibold text-white">{{ $title }}</h3>
            <p class="text-sm text-slate-400 mt-1">{{ $description }}</p>
        </div>
        <div class="lg:col-span-2">
            {{ $content }}
        </div>
    </div>
</div>
