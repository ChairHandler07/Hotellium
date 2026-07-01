<!DOCTYPE html>
<html lang="en">
<head>
    @include('home.css')
</head>
<body class="font-sans antialiased bg-navy-900">
@include('home.header')

<section class="pt-24 pb-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-8">
            <div class="glass rounded-2xl overflow-hidden card-glow">
                @if($room->image)
                    <img src="/room/{{ $room->image }}" alt="{{ $room->room_title }}" class="w-full h-[400px] object-cover">
                @else
                    <div class="w-full h-[400px] bg-gradient-to-br from-amber-400/10 to-amber-600/10 flex items-center justify-center">
                        <svg class="w-24 h-24 text-amber-400/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                @endif
            </div>

            <div class="space-y-5">
                <div>
                    <span class="text-xs px-3 py-1.5 rounded-full bg-amber-400/10 text-amber-400 border border-amber-400/20">{{ $room->room_type }}</span>
                    <h1 class="text-3xl font-bold text-white mt-3">{{ $room->room_title }}</h1>
                </div>

                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-2 text-slate-400 text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        Up to {{ $room->max_guests }} guests
                    </div>
                    @if($room->wifi == 'yes')
                    <div class="flex items-center gap-2 text-emerald-400 text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.858 15.355-5.858 21.213 0"/></svg>
                        Free WiFi
                    </div>
                    @endif
                    @if($room->phone)
                    <div class="flex items-center gap-2 text-slate-400 text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        {{ $room->phone }}
                    </div>
                    @endif
                </div>

                <div>
                    <span class="text-4xl font-bold text-amber-400">₱{{ number_format($room->price) }}</span>
                    <span class="text-slate-500">/ night</span>
                </div>

                <p class="text-slate-400 leading-relaxed">{{ $room->description }}</p>

                @auth
                <div class="glass rounded-xl p-6 card-glow">
                    <h3 class="text-lg font-semibold text-white mb-4">Book This Room</h3>
                    <form action="{{ route('bookings.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="hidden" name="room_id" value="{{ $room->id }}">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-1.5">Check-in</label>
                                <input type="date" name="check_in" class="form-glass" min="{{ date('Y-m-d') }}" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-1.5">Check-out</label>
                                <input type="date" name="check_out" class="form-glass" min="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Guests</label>
                            <select name="guests" class="form-glass" required>
                                @for($i = 1; $i <= $room->max_guests; $i++)
                                    <option value="{{ $i }}">{{ $i }} Guest{{ $i > 1 ? 's' : '' }}</option>
                                @endfor
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-1.5">Special Requests</label>
                            <textarea name="special_requests" rows="2" class="form-glass" placeholder="Any special requests?"></textarea>
                        </div>
                        <button type="submit" class="btn-gold w-full py-3 rounded-xl font-semibold">Book Now - Pay at Hotel</button>
                    </form>
                </div>
                @else
                <a href="{{ route('login') }}" class="btn-gold w-full py-3 rounded-xl font-semibold text-center block">Login to Book This Room</a>
                @endauth
            </div>
        </div>
    </div>
</section>

@include('home.footer')
</body>
</html>
