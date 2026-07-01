<section id="rooms" class="py-24 relative">
    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-amber-500/[0.02] to-transparent"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <span class="text-amber-400 text-sm font-semibold tracking-wider uppercase">Our Rooms</span>
            <h2 class="text-3xl sm:text-4xl font-bold text-white mt-3 mb-4">Luxurious Accommodations</h2>
            <p class="text-slate-400 max-w-2xl mx-auto">Choose from our carefully curated selection of premium rooms across the Philippines' most beautiful destinations.</p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($rooms as $room)
            <div class="room-card glass card-glow group">
                <div class="aspect-[4/3] overflow-hidden">
                    @if($room->image)
                        <img src="/room/{{ $room->image }}" alt="{{ $room->room_title }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-amber-400/5 to-amber-600/5 flex items-center justify-center">
                            <svg class="w-16 h-16 text-amber-400/20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                    @endif
                </div>
                <div class="p-5">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs px-2.5 py-1 rounded-full bg-amber-400/10 text-amber-400 border border-amber-400/20">{{ $room->room_type }}</span>
                        <span class="text-xs text-slate-400">{{ $room->max_guests }} Guest{{ $room->max_guests > 1 ? 's' : '' }}</span>
                    </div>
                    <h3 class="text-lg font-bold text-white mb-1 group-hover:text-amber-400 transition-colors">{{ $room->room_title }}</h3>
                    <p class="text-sm text-slate-400 line-clamp-2 mb-4">{{ $room->description }}</p>
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-2xl font-bold text-amber-400">₱{{ number_format($room->price) }}</span>
                            <span class="text-xs text-slate-500">/night</span>
                        </div>
                        <a href="{{ route('bookings.create', $room) }}" class="btn-gold px-4 py-2 rounded-lg text-sm">Book Now</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
