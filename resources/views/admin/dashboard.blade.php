@extends('admin.index')
@section('title', 'Dashboard')

@section('body')
<div class="space-y-6 animate-fade-in">
    @if(session('success'))
        <div class="glass border border-emerald-500/30 text-emerald-400 px-5 py-3 rounded-xl flex items-center gap-3">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        <div class="stat-card glass card-glow">
            <div class="flex items-center justify-between mb-3">
                <p class="text-slate-400 text-sm font-medium">Total Rooms</p>
                <div class="w-10 h-10 rounded-lg bg-amber-400/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
            </div>
            <p class="text-3xl font-bold text-white">{{ $stats['total_rooms'] }}</p>
            <div class="mt-2 flex items-center gap-2">
                <span class="text-xs text-slate-500">Available rooms</span>
            </div>
        </div>

        <div class="stat-card glass card-glow">
            <div class="flex items-center justify-between mb-3">
                <p class="text-slate-400 text-sm font-medium">Total Bookings</p>
                <div class="w-10 h-10 rounded-lg bg-blue-400/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
            </div>
            <p class="text-3xl font-bold text-white">{{ $stats['total_bookings'] }}</p>
            <div class="mt-2 flex items-center gap-2">
                <span class="text-xs text-slate-500">{{ $stats['pending_bookings'] }} pending</span>
            </div>
        </div>

        <div class="stat-card glass card-glow">
            <div class="flex items-center justify-between mb-3">
                <p class="text-slate-400 text-sm font-medium">Revenue</p>
                <div class="w-10 h-10 rounded-lg bg-emerald-400/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <p class="text-3xl font-bold text-white">₱{{ number_format($stats['revenue']) }}</p>
            <div class="mt-2 flex items-center gap-2">
                <span class="text-xs text-slate-500">Paid bookings</span>
            </div>
        </div>

        <div class="stat-card glass card-glow">
            <div class="flex items-center justify-between mb-3">
                <p class="text-slate-400 text-sm font-medium">Active Users</p>
                <div class="w-10 h-10 rounded-lg bg-purple-400/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/></svg>
                </div>
            </div>
            <p class="text-3xl font-bold text-white">{{ $stats['total_users'] }}</p>
            <div class="mt-2 flex items-center gap-2">
                <span class="text-xs text-slate-500">Registered guests</span>
            </div>
        </div>

        <div class="stat-card glass card-glow">
            <div class="flex items-center justify-between mb-3">
                <p class="text-slate-400 text-sm font-medium">Unread Inquiries</p>
                <div class="w-10 h-10 rounded-lg bg-rose-400/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
            </div>
            <p class="text-3xl font-bold text-white">{{ $stats['total_inquiries'] }}</p>
            <div class="mt-2 flex items-center gap-2">
                <a href="{{ route('admin.inquiries') }}" class="text-xs text-amber-400 hover:text-amber-300">View all →</a>
            </div>
        </div>

        <div class="stat-card glass card-glow">
            <div class="flex items-center justify-between mb-3">
                <p class="text-slate-400 text-sm font-medium">Pending Bookings</p>
                <div class="w-10 h-10 rounded-lg bg-amber-400/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <p class="text-3xl font-bold text-white">{{ $stats['pending_bookings'] }}</p>
            <div class="mt-2 flex items-center gap-2">
                <a href="{{ route('admin.bookings') }}" class="text-xs text-amber-400 hover:text-amber-300">Manage →</a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <div class="glass rounded-xl p-5 card-glow">
            <h3 class="text-lg font-semibold text-white mb-4">Recent Bookings</h3>
            @if($recentBookings->count() > 0)
                <div class="space-y-3">
                    @foreach($recentBookings as $booking)
                        <div class="flex items-center justify-between p-3 rounded-lg bg-white/5 hover:bg-white/10 transition-colors">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-amber-400/20 to-amber-600/20 flex items-center justify-center text-amber-400 text-xs font-bold">
                                    {{ substr($booking->user->name, 0, 2) }}
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-white">{{ $booking->user->name }}</p>
                                    <p class="text-xs text-slate-400">{{ $booking->room->room_title }} · {{ \Carbon\Carbon::parse($booking->check_in)->format('M d') }} - {{ \Carbon\Carbon::parse($booking->check_out)->format('M d') }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="badge-status badge-{{ $booking->status }}">{{ $booking->status }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-slate-500 text-sm py-8 text-center">No bookings yet.</p>
            @endif
        </div>

        <div class="glass rounded-xl p-5 card-glow">
            <h3 class="text-lg font-semibold text-white mb-4">Bookings This Year</h3>
            @if($bookingsByMonth->count() > 0)
                <div class="space-y-3">
                    @foreach($bookingsByMonth as $month => $count)
                        @php
                            $date = \Carbon\Carbon::create()->month((int)$month);
                            $maxCount = $bookingsByMonth->max();
                            $barWidth = $maxCount > 0 ? ($count / $maxCount) * 100 : 0;
                        @endphp
                        <div class="flex items-center gap-3">
                            <span class="text-xs text-slate-400 w-8">{{ $date->format('M') }}</span>
                            <div class="flex-1 h-3 rounded-full bg-white/5 overflow-hidden">
                                <div class="h-full rounded-full bg-gradient-to-r from-amber-500 to-amber-400 transition-all duration-500" style="width: {{ $barWidth }}%"></div>
                            </div>
                            <span class="text-xs text-slate-400 w-6 text-right">{{ $count }}</span>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-slate-500 text-sm py-8 text-center">No booking data for this year.</p>
            @endif
        </div>
    </div>
</div>
@endsection
