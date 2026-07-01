@props(['id' => null, 'maxWidth' => null])

<x-modal :id="$id" :maxWidth="$maxWidth" {{ $attributes }}>
    <div class="p-6">
        <h3 class="text-lg font-semibold text-white mb-4">{{ $title }}</h3>
        <div class="text-sm text-slate-400">
            {{ $content }}
        </div>
    </div>
    <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-white/5">
        {{ $footer }}
    </div>
</x-modal>
