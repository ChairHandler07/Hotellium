<div class="flex items-center justify-between mb-4">
    <div>
        <h3 class="text-lg font-semibold text-white">{{ $title }}</h3>
        <p class="text-sm text-slate-400 mt-1">{{ $description }}</p>
    </div>
    @if (isset($aside))
        <div>{{ $aside }}</div>
    @endif
</div>
