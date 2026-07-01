@props(['submit'])

<div class="glass rounded-xl p-6 card-glow">
    <form wire:submit="{{ $submit }}">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-1">
                <h3 class="text-lg font-semibold text-white">{{ $title }}</h3>
                <p class="text-sm text-slate-400 mt-1">{{ $description }}</p>
            </div>
            <div class="lg:col-span-2 space-y-4">
                {{ $form }}
            </div>
        </div>
        @if (isset($actions))
            <div class="flex items-center justify-end gap-3 mt-6 pt-4 border-t border-white/5">
                {{ $actions }}
            </div>
        @endif
    </form>
</div>
