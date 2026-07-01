<section id="gallery" class="py-24 relative">
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <span class="text-amber-400 text-sm font-semibold tracking-wider uppercase">Gallery</span>
            <h2 class="text-3xl sm:text-4xl font-bold text-white mt-3 mb-4">A Glimpse of Paradise</h2>
            <p class="text-slate-400 max-w-2xl mx-auto">Explore our stunning properties and the breathtaking destinations that await you.</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @for($i = 1; $i <= 8; $i++)
            <div class="glass rounded-xl overflow-hidden room-card group {{ $i <= 2 ? 'md:col-span-1' : '' }}">
                <div class="aspect-square bg-gradient-to-br from-amber-400/5 to-amber-600/5 flex items-center justify-center group-hover:scale-105 transition-transform duration-500">
                    <svg class="w-16 h-16 text-amber-400/20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
            </div>
            @endfor
        </div>
    </div>
</section>
