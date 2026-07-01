<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="glass border border-emerald-500/30 text-emerald-400 px-5 py-3 rounded-xl flex items-center gap-3">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="glass border border-red-500/30 text-red-400 px-5 py-3 rounded-xl flex items-center gap-3">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="glass border border-red-500/30 text-red-400 px-5 py-3 rounded-xl">
                    <ul class="list-disc list-inside text-sm space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="glass rounded-xl p-6 card-glow">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <img src="{{ Auth::user()->profile_photo_url }}" alt="" class="w-14 h-14 rounded-xl object-cover border border-white/10">
                        <div>
                            <h1 class="text-xl font-bold text-white">Welcome back, {{ Auth::user()->name }}!</h1>
                            <p class="text-sm text-slate-400">Member since {{ Auth::user()->created_at->format('F Y') }}</p>
                        </div>
                    </div>
                    <a href="{{ url('/#rooms') }}" class="btn-gold px-5 py-2.5 rounded-xl text-sm font-semibold">Book a Room</a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="glass rounded-xl p-5 card-glow text-center">
                    <p class="text-3xl font-bold text-amber-400">{{ $bookings->count() }}</p>
                    <p class="text-sm text-slate-400 mt-1">Total Bookings</p>
                </div>
                <div class="glass rounded-xl p-5 card-glow text-center">
                    <p class="text-3xl font-bold text-emerald-400">{{ $bookings->where('status', 'confirmed')->count() }}</p>
                    <p class="text-sm text-slate-400 mt-1">Active Stays</p>
                </div>
                <div class="glass rounded-xl p-5 card-glow text-center">
                    <p class="text-3xl font-bold text-blue-400">{{ $bookings->where('status', 'completed')->count() }}</p>
                    <p class="text-sm text-slate-400 mt-1">Completed</p>
                </div>
            </div>

            <div class="glass rounded-xl p-6 card-glow">
                <h2 class="text-lg font-semibold text-white mb-4">Your Bookings</h2>
                @if($bookings->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="table-glass w-full">
                            <thead>
                                <tr>
                                    <th>Ref</th>
                                    <th>Room</th>
                                    <th>Check In</th>
                                    <th>Check Out</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Payment</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($bookings as $booking)
                                <tr class="animate-fade-in">
                                    <td class="font-mono text-xs text-amber-400 font-semibold">{{ $booking->booking_ref }}</td>
                                    <td class="text-sm text-white">{{ $booking->room->room_title }}</td>
                                    <td class="text-sm text-slate-300">{{ \Carbon\Carbon::parse($booking->check_in)->format('M d, Y') }}</td>
                                    <td class="text-sm text-slate-300">{{ \Carbon\Carbon::parse($booking->check_out)->format('M d, Y') }}</td>
                                    <td class="text-amber-400 font-semibold">₱{{ number_format($booking->total_price) }}</td>
                                    <td><span class="badge-status badge-{{ $booking->status }}">{{ $booking->status }}</span></td>
                                    <td><span class="badge-status badge-{{ $booking->payment_status }}">{{ $booking->payment_status }}</span></td>
                                    <td>
                                        @if(in_array($booking->status, ['pending', 'confirmed']))
                                            <form action="{{ route('bookings.cancel', $booking) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="text-xs px-3 py-1.5 rounded-lg bg-red-400/10 text-red-400 hover:bg-red-400/20 transition-colors" onclick="return confirm('Cancel this booking?')">Cancel</button>
                                            </form>
                                        @elseif($booking->status === 'cancelled')
                                            <form action="{{ route('bookings.delete', $booking) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="text-xs px-3 py-1.5 rounded-lg bg-slate-500/20 text-slate-400 hover:bg-red-400/20 hover:text-red-400 transition-colors" onclick="return confirm('Delete this cancelled booking permanently?')">Delete</button>
                                            </form>
                                        @elseif($booking->status === 'completed' && !$booking->review)
                                            <a href="#" class="text-xs px-3 py-1.5 rounded-lg bg-amber-400/10 text-amber-400 hover:bg-amber-400/20 transition-colors" onclick="document.getElementById('review-form-{{ $booking->id }}').classList.toggle('hidden')">Review</a>
                                        @endif
                                    </td>
                                </tr>
                                @if($booking->status === 'completed' && !$booking->review)
                                <tr id="review-form-{{ $booking->id }}" class="hidden">
                                    <td colspan="8" class="bg-white/[0.02]">
                                        <form action="{{ route('reviews.store', $booking) }}" method="POST" class="p-4 flex items-center gap-4">
                                            @csrf
                                            <div class="flex items-center gap-1">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <label class="cursor-pointer">
                                                        <input type="radio" name="rating" value="{{ $i }}" class="hidden" required>
                                                        <svg class="w-6 h-6 text-slate-500 hover:text-amber-400 transition-colors" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                                    </label>
                                                @endfor
                                            </div>
                                            <input type="text" name="comment" class="form-glass flex-1 text-sm" placeholder="Share your experience..." required>
                                            <button type="submit" class="btn-gold px-4 py-2 rounded-lg text-xs">Submit</button>
                                        </form>
                                    </td>
                                </tr>
                                @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-slate-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <p class="text-slate-400 mb-2">No bookings yet</p>
                        <a href="{{ url('/#rooms') }}" class="text-amber-400 hover:text-amber-300 text-sm font-medium">Browse our rooms →</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
