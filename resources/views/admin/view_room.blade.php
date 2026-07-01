@extends('admin.index')
@section('title', 'View Rooms')

@section('body')
<div class="space-y-6 animate-fade-in">
    @if(session('success'))
        <div class="glass border border-emerald-500/30 text-emerald-400 px-5 py-3 rounded-xl flex items-center gap-3">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('success') }}
        </div>
    @endif

    <div class="glass rounded-xl p-5 card-glow">
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-amber-400/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-white">All Rooms</h2>
                    <p class="text-sm text-slate-400">{{ $data->count() }} rooms total</p>
                </div>
            </div>
            <a href="{{ url('create_room') }}" class="btn-gold px-4 py-2.5 rounded-xl text-sm flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add Room
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="table-glass w-full">
                <thead>
                    <tr>
                        <th class="rounded-tl-xl">Room</th>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Price</th>
                        <th>WiFi</th>
                        <th>Guests</th>
                        <th class="rounded-tr-xl">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $room)
                    <tr class="animate-fade-in">
                        <td>
                            <div class="w-14 h-10 rounded-lg overflow-hidden bg-white/5">
                                @if($room->image)
                                    <img src="/room/{{ $room->image }}" alt="" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-slate-500 text-xs">No img</div>
                                @endif
                            </div>
                        </td>
                        <td class="font-medium text-white">{{ $room->room_title }}</td>
                        <td><span class="text-xs px-2.5 py-1 rounded-full bg-amber-400/10 text-amber-400 border border-amber-400/20">{{ $room->room_type }}</span></td>
                        <td class="text-amber-400 font-semibold">₱{{ number_format($room->price) }}</td>
                        <td>
                            @if($room->wifi == 'yes')
                                <span class="text-emerald-400 text-xs">✓ WiFi</span>
                            @else
                                <span class="text-slate-500 text-xs">✗ No WiFi</span>
                            @endif
                        </td>
                        <td class="text-slate-300">{{ $room->max_guests ?? 2 }} max</td>
                        <td>
                            <div class="flex items-center gap-2">
                                <a href="{{ url('room_update', $room->id) }}" class="px-3 py-1.5 rounded-lg bg-blue-400/10 text-blue-400 hover:bg-blue-400/20 text-xs font-medium transition-colors">Edit</a>
                                <a href="{{ url('room_delete', $room->id) }}" class="px-3 py-1.5 rounded-lg bg-red-400/10 text-red-400 hover:bg-red-400/20 text-xs font-medium transition-colors" onclick="return confirm('Delete this room?')">Delete</a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
