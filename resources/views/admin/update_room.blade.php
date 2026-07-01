@extends('admin.index')
@section('title', 'Update Room')

@section('body')
<div class="max-w-3xl mx-auto space-y-6 animate-fade-in">
    @if(session('success'))
        <div class="glass border border-emerald-500/30 text-emerald-400 px-5 py-3 rounded-xl flex items-center gap-3">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('success') }}
        </div>
    @endif

    <div class="glass rounded-xl p-6 card-glow">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 rounded-lg bg-amber-400/10 flex items-center justify-center">
                <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
            </div>
            <div>
                <h2 class="text-xl font-bold text-white">Update Room</h2>
                <p class="text-sm text-slate-400">Editing: {{ $data->room_title }}</p>
            </div>
        </div>
        <div class="gradient-divider mb-6"></div>

        <form action="{{ url('edit_room', $data->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Room Title</label>
                    <input type="text" name="title" class="form-glass" value="{{ $data->room_title }}" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Room Type</label>
                    <select name="type" class="form-glass" required>
                        <option value="Regular" @if($data->room_type == 'Regular') selected @endif>Regular</option>
                        <option value="Premium" @if($data->room_type == 'Premium') selected @endif>Premium</option>
                        <option value="Deluxe" @if($data->room_type == 'Deluxe') selected @endif>Deluxe</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Price (₱/night)</label>
                    <input type="number" name="price" class="form-glass" value="{{ $data->price }}" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Max Guests</label>
                    <input type="number" name="max_guests" class="form-glass" value="{{ $data->max_guests ?? 2 }}" min="1" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Free WiFi</label>
                    <select name="wifi" class="form-glass" required>
                        <option value="yes" @if($data->wifi == 'yes') selected @endif>Yes</option>
                        <option value="no" @if($data->wifi == 'no') selected @endif>No</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Contact Number</label>
                    <input type="text" name="phone" class="form-glass" value="{{ $data->phone }}">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-2">Description</label>
                <textarea name="description" rows="4" class="form-glass">{{ $data->description }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-2">Current Image</label>
                @if($data->image)
                    <div class="mb-3">
                        <img src="/room/{{ $data->image }}" alt="" class="h-32 w-48 object-cover rounded-lg border border-white/10">
                    </div>
                @endif
                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-dashed border-white/10 rounded-xl hover:border-amber-400/30 transition-colors cursor-pointer">
                    <div class="space-y-2 text-center">
                        <svg class="mx-auto h-10 w-10 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <div class="flex text-sm text-slate-400">
                            <label class="relative cursor-pointer rounded-md font-medium text-amber-400 hover:text-amber-300">
                                <span>Replace image</span>
                                <input type="file" name="image" class="sr-only" accept="image/*">
                            </label>
                            <p class="pl-1">or leave empty to keep current</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ url('view_room') }}" class="btn-ghost-gold px-6 py-3 rounded-xl text-sm">Cancel</a>
                <button type="submit" class="btn-gold px-6 py-3 rounded-xl text-sm flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                    Update Room
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
