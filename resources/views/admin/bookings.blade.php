@extends('admin.index')
@section('title', 'All Bookings')

@section('body')
<div class="space-y-6 animate-fade-in">
    @if(session('success'))
        <div class="glass border border-emerald-500/30 text-emerald-400 px-5 py-3 rounded-xl flex items-center gap-3">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('success') }}
        </div>
    @endif

    @php
        $counts = [
            'all' => $bookings->count(),
            'pending' => $bookings->where('status', 'pending')->count(),
            'confirmed' => $bookings->where('status', 'confirmed')->count(),
            'completed' => $bookings->where('status', 'completed')->count(),
            'cancelled' => $bookings->where('status', 'cancelled')->count(),
        ];
    @endphp

    <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
        <div class="stat-card glass text-center cursor-pointer filter-stat active" data-filter="all" onclick="filterBookings('all')">
            <p class="text-2xl font-bold text-white">{{ $counts['all'] }}</p>
            <p class="text-xs text-slate-400 mt-1">All</p>
        </div>
        <div class="stat-card glass text-center cursor-pointer filter-stat" data-filter="pending" onclick="filterBookings('pending')">
            <p class="text-2xl font-bold text-amber-400">{{ $counts['pending'] }}</p>
            <p class="text-xs text-slate-400 mt-1">Pending</p>
        </div>
        <div class="stat-card glass text-center cursor-pointer filter-stat" data-filter="confirmed" onclick="filterBookings('confirmed')">
            <p class="text-2xl font-bold text-emerald-400">{{ $counts['confirmed'] }}</p>
            <p class="text-xs text-slate-400 mt-1">Confirmed</p>
        </div>
        <div class="stat-card glass text-center cursor-pointer filter-stat" data-filter="completed" onclick="filterBookings('completed')">
            <p class="text-2xl font-bold text-blue-400">{{ $counts['completed'] }}</p>
            <p class="text-xs text-slate-400 mt-1">Completed</p>
        </div>
        <div class="stat-card glass text-center cursor-pointer filter-stat" data-filter="cancelled" onclick="filterBookings('cancelled')">
            <p class="text-2xl font-bold text-red-400">{{ $counts['cancelled'] }}</p>
            <p class="text-xs text-slate-400 mt-1">Cancelled</p>
        </div>
    </div>

    <div class="glass rounded-xl p-5 card-glow">
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-blue-400/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-white">Bookings</h2>
                    <p class="text-sm text-slate-400"><span id="showing-label">All</span> <span id="showing-count">{{ $counts['all'] }}</span> bookings</p>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="table-glass w-full">
                <thead>
                    <tr>
                        <th>Ref</th>
                        <th>Guest</th>
                        <th>Room</th>
                        <th>Check In</th>
                        <th>Check Out</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Payment</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="bookings-table-body">
                    @forelse($bookings as $booking)
                    <tr class="booking-row animate-fade-in" data-status="{{ $booking->status }}">
                        <td class="font-mono text-xs text-amber-400 font-semibold">{{ $booking->booking_ref }}</td>
                        <td>
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 rounded-md bg-gradient-to-br from-amber-400/20 to-amber-600/20 flex items-center justify-center text-amber-400 text-xs font-bold">{{ substr($booking->user->name, 0, 2) }}</div>
                                <span class="text-sm text-white">{{ $booking->user->name }}</span>
                            </div>
                        </td>
                        <td class="text-sm text-slate-300">{{ $booking->room->room_title }}</td>
                        <td class="text-sm">{{ \Carbon\Carbon::parse($booking->check_in)->format('M d, Y') }}</td>
                        <td class="text-sm">{{ \Carbon\Carbon::parse($booking->check_out)->format('M d, Y') }}</td>
                        <td class="text-amber-400 font-semibold">₱{{ number_format($booking->total_price) }}</td>
                        <td><span class="badge-status badge-{{ $booking->status }}">{{ $booking->status }}</span></td>
                        <td><span class="badge-status badge-{{ $booking->payment_status }}">{{ $booking->payment_status }}</span></td>
                        <td>
                            <div class="flex items-center gap-1 flex-wrap">
                                <form action="{{ route('admin.bookings.status', $booking->id) }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="status" value="confirmed">
                                    <button type="submit" class="px-2 py-1 rounded text-xs bg-emerald-400/10 text-emerald-400 hover:bg-emerald-400/20 transition-colors" {{ $booking->status !== 'pending' ? 'disabled' : '' }}>Confirm</button>
                                </form>
                                <form action="{{ route('admin.bookings.status', $booking->id) }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="status" value="completed">
                                    <button type="submit" class="px-2 py-1 rounded text-xs bg-blue-400/10 text-blue-400 hover:bg-blue-400/20 transition-colors" {{ $booking->status !== 'confirmed' ? 'disabled' : '' }}>Complete</button>
                                </form>
                                @if($booking->status === 'cancelled')
                                    <form action="{{ route('admin.bookings.status', $booking->id) }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="status" value="pending">
                                        <button type="submit" class="px-2 py-1 rounded text-xs bg-yellow-400/10 text-yellow-400 hover:bg-yellow-400/20 transition-colors">Retract</button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.bookings.status', $booking->id) }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="status" value="cancelled">
                                        <button type="submit" class="px-2 py-1 rounded text-xs bg-red-400/10 text-red-400 hover:bg-red-400/20 transition-colors" {{ in_array($booking->status, ['completed', 'cancelled']) ? 'disabled' : '' }}>Cancel</button>
                                    </form>
                                @endif
                            </div>
                            <div class="flex items-center gap-1 mt-1 flex-wrap">
                                @if($booking->status === 'cancelled')
                                    <form action="{{ route('admin.bookings.delete', $booking->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-2 py-1 rounded text-xs bg-slate-500/20 text-slate-400 hover:bg-red-400/20 hover:text-red-400 transition-colors" onclick="return confirm('Delete this cancelled booking permanently?')">Delete</button>
                                    </form>
                                @endif
                                <form action="{{ route('admin.bookings.status', $booking->id) }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="payment_status" value="deposit">
                                    <button type="submit" class="px-2 py-1 rounded text-xs bg-purple-400/10 text-purple-400 hover:bg-purple-400/20 transition-colors" {{ $booking->payment_status !== 'unpaid' ? 'disabled' : '' }}>Deposit</button>
                                </form>
                                <form action="{{ route('admin.bookings.status', $booking->id) }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="payment_status" value="paid">
                                    <button type="submit" class="px-2 py-1 rounded text-xs bg-emerald-400/10 text-emerald-400 hover:bg-emerald-400/20 transition-colors" {{ $booking->payment_status === 'paid' ? 'disabled' : '' }}>Paid</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr id="empty-row">
                        <td colspan="9" class="text-center py-12 text-slate-500">No bookings found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function filterBookings(status) {
    document.querySelectorAll('.filter-stat').forEach(el => {
        el.classList.toggle('active', el.dataset.filter === status);
    });
    let visible = 0;
    document.querySelectorAll('.booking-row').forEach(row => {
        const match = status === 'all' || row.dataset.status === status;
        row.style.display = match ? '' : 'none';
        if (match) visible++;
    });
    document.getElementById('showing-label').textContent = status.charAt(0).toUpperCase() + status.slice(1);
    document.getElementById('showing-count').textContent = visible;
}
</script>
@endsection
