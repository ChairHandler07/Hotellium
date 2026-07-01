<section class="relative min-h-screen hero-bg flex items-center">
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-gradient-to-br from-navy-900 via-navy-800 to-indigo-900"></div>
        <div class="absolute inset-0 hero-overlay"></div>
        <div class="absolute top-20 left-10 w-72 h-72 bg-amber-500/5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 right-10 w-96 h-96 bg-amber-500/5 rounded-full blur-3xl"></div>
        <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=\"60\" height=\"60\" viewBox=\"0 0 60 60\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"none\" fill-rule=\"evenodd\"%3E%3Cg fill=\"%23ffffff\" fill-opacity=\"0.02\"%3E%3Cpath d=\"M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-32">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div class="animate-slide-up">
                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-amber-400/10 border border-amber-400/20 text-amber-400 text-sm font-medium mb-6">
                    <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                    Premium Hotel Experience
                </span>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-white leading-tight mb-6">
                    Experience 
                    <span class="gradient-text">Luxury</span>
                    <br>Across the Philippines
                </h1>
                <p class="text-lg text-slate-400 mb-8 max-w-lg leading-relaxed">
                    Discover world-class accommodations from Tagaytay to Palawan. 
                    Book your perfect stay at the most beautiful destinations in the Philippines.
                </p>
                <div class="flex items-center gap-4">
                    <a href="#rooms" class="btn-gold px-8 py-3.5 rounded-xl text-base font-semibold inline-flex items-center gap-2">
                        Browse Rooms
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                    <a href="#about" class="btn-ghost-gold px-8 py-3.5 rounded-xl text-base font-semibold">Learn More</a>
                </div>
                <div class="flex items-center gap-8 mt-10">
                    <div>
                        <p class="text-2xl font-bold text-white">10+</p>
                        <p class="text-xs text-slate-500">Premium Rooms</p>
                    </div>
                    <div class="w-px h-10 bg-white/10"></div>
                    <div>
                        <p class="text-2xl font-bold text-white">50+</p>
                        <p class="text-xs text-slate-500">Happy Guests</p>
                    </div>
                    <div class="w-px h-10 bg-white/10"></div>
                    <div>
                        <p class="text-2xl font-bold text-white">7</p>
                        <p class="text-xs text-slate-500">Locations</p>
                    </div>
                </div>
            </div>

            <div class="hidden lg:block animate-fade-in">
                <div class="glass rounded-2xl p-6 card-glow relative">
                    <div class="absolute -top-3 -right-3 w-20 h-20 bg-amber-400/10 rounded-full blur-xl"></div>
                    <h3 class="text-xl font-bold text-white mb-5">Book Your Stay</h3>
                    <form action="{{ route('bookings.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Room</label>
                            <select name="room_id" class="form-glass" required>
                                <option value="">Select a room</option>
                                @foreach($rooms as $room)
                                    <option value="{{ $room->id }}">{{ $room->room_title }} - ₱{{ number_format($room->price) }}/night</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Check-in</label>
                            <input type="date" name="check_in" class="form-glass" min="{{ date('Y-m-d') }}" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Check-out</label>
                            <input type="date" name="check_out" class="form-glass" min="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Guests</label>
                            <select name="guests" class="form-glass" required>
                                @for($i = 1; $i <= 4; $i++)
                                    <option value="{{ $i }}">{{ $i }} Guest{{ $i > 1 ? 's' : '' }}</option>
                                @endfor
                            </select>
                        </div>
                        @auth
                            <button type="submit" class="btn-gold w-full py-3 rounded-xl font-semibold">Book Now</button>
                        @else
                            <a href="{{ route('login') }}" class="btn-gold w-full py-3 rounded-xl font-semibold text-center block">Login to Book</a>
                        @endauth
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
