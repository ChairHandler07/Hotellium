@props(['style' => session('flash.bannerStyle', 'success'), 'message' => session('flash.banner')])

<div x-data="{{ json_encode(['show' => true, 'style' => $style, 'message' => $message]) }}"
     x-init="
         @if (session()->has('flash.banner'))
             show = true
         @endif
     "
     x-show="show && message"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="transform -translate-y-2 opacity-0"
     x-transition:enter-end="transform translate-y-0 opacity-100"
     x-transition:leave="transition ease-in duration-300"
     x-transition:leave-start="transform translate-y-0 opacity-100"
     x-transition:leave-end="transform -translate-y-2 opacity-0"
     class="text-sm"
     style="display: none;">
    <div class="px-4 py-2" :class="{ 'bg-emerald-500/20 text-emerald-400 border-b border-emerald-500/30': style === 'success', 'bg-red-500/20 text-red-400 border-b border-red-500/30': style === 'danger', 'bg-amber-500/20 text-amber-400 border-b border-amber-500/30': style === 'warning' }">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <div class="flex items-center gap-2">
                <svg x-show="style === 'success'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4"/></svg>
                <svg x-show="style === 'danger'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01"/></svg>
                <svg x-show="style === 'warning'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01"/></svg>
                <span x-text="message"></span>
            </div>
            <button @click="show = false" class="opacity-60 hover:opacity-100">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </div>
</div>
