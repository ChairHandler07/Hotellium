<!DOCTYPE html>
<html lang="en">
<head>
    @include('home.css')
</head>
<body class="font-sans antialiased bg-navy-900">
@include('home.header')

<section class="pt-28 pb-16">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="glass border border-emerald-500/30 text-emerald-400 px-5 py-3 rounded-xl flex items-center gap-3 mb-6">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ session('success') }}
            </div>
        @endif

        <div class="glass rounded-2xl p-8 card-glow text-center">
            <div class="w-16 h-16 mx-auto rounded-full bg-emerald-400/10 flex items-center justify-center mb-4">
                <svg class="w-8 h-8 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
            <h1 class="text-2xl font-bold text-white mb-2">Booking Confirmed!</h1>
            <p class="text-slate-400 mb-6">Your booking reference number</p>
            <div class="text-3xl font-mono font-bold text-amber-400 mb-8">{{ $booking->booking_ref }}</div>

            <div class="glass rounded-xl p-6 mb-6 text-left">
                <h3 class="text-lg font-semibold text-white mb-4">Booking Details</h3>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-slate-400">Room</span>
                        <span class="text-white font-medium">{{ $booking->room->room_title }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Check-in</span>
                        <span class="text-white">{{ \Carbon\Carbon::parse($booking->check_in)->format('M d, Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Check-out</span>
                        <span class="text-white">{{ \Carbon\Carbon::parse($booking->check_out)->format('M d, Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Guests</span>
                        <span class="text-white">{{ $booking->guests }}</span>
                    </div>
                    <div class="gradient-divider"></div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Total</span>
                        <span class="text-2xl font-bold text-amber-400">₱{{ number_format($booking->total_price) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Payment</span>
                        <span class="text-amber-400 font-medium">Pay at Hotel</span>
                    </div>
                </div>
            </div>

            <p class="text-sm text-slate-500 mb-6">A confirmation email has been sent to your registered email address. Please present your booking reference upon check-in.</p>

            <div class="flex items-center justify-center gap-4">
                <a href="{{ route('dashboard') }}" class="btn-gold px-6 py-3 rounded-xl font-semibold">View My Bookings</a>
                <a href="{{ url('/') }}" class="btn-ghost-gold px-6 py-3 rounded-xl font-semibold">Back to Home</a>
            </div>
        </div>
    </div>
</section>

@include('home.footer')
</body>
</html>
