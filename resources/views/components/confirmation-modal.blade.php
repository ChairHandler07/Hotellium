@props(['id' => null, 'maxWidth' => null])

<x-modal :id="$id" :maxWidth="$maxWidth" {{ $attributes }}>
    <div class="p-6">
        <div class="flex items-center gap-4 mb-4">
            <div class="w-10 h-10 rounded-lg bg-red-500/10 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
            </div>
            <h3 class="text-lg font-semibold text-white">{{ $title }}</h3>
        </div>
        <div class="text-sm text-slate-400">
            {{ $content }}
        </div>
    </div>
    <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-white/5">
        {{ $footer }}
    </div>
</x-modal>
