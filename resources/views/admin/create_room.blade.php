@extends('admin.index')
@section('title', 'Add Room')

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
                <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v16m8-8H4"/></svg>
            </div>
            <div>
                <h2 class="text-xl font-bold text-white">Add New Room</h2>
                <p class="text-sm text-slate-400">Create a new hotel room listing</p>
            </div>
        </div>
        <div class="gradient-divider mb-6"></div>

        <form action="{{ url('add_room') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Room Title</label>
                    <input type="text" name="title" class="form-glass" placeholder="e.g. Tagaytay Premier Suite" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Room Type</label>
                    <select name="type" class="form-glass" required>
                        <option value="Regular">Regular</option>
                        <option value="Premium">Premium</option>
                        <option value="Deluxe">Deluxe</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Price (₱/night)</label>
                    <input type="number" name="price" class="form-glass" placeholder="e.g. 3500" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Max Guests</label>
                    <input type="number" name="max_guests" class="form-glass" placeholder="e.g. 2" value="2" min="1" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Free WiFi</label>
                    <select name="wifi" class="form-glass" required>
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Contact Number</label>
                    <input type="text" name="phone" class="form-glass" placeholder="e.g. 09171234500">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-2">Description</label>
                <textarea name="description" rows="4" class="form-glass" placeholder="Describe the room, amenities, and unique features..."></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-2">Room Image</label>
                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-dashed border-white/10 rounded-xl hover:border-amber-400/30 transition-colors cursor-pointer">
                    <div class="space-y-2 text-center">
                        <svg class="mx-auto h-10 w-10 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <div class="flex text-sm text-slate-400">
                            <label class="relative cursor-pointer rounded-md font-medium text-amber-400 hover:text-amber-300">
                                <span>Upload an image</span>
                                <input type="file" name="image" class="sr-only" accept="image/*">
                            </label>
                            <p class="pl-1">or drag and drop</p>
                        </div>
                        <p class="text-xs text-slate-500">PNG, JPG, WEBP up to 10MB</p>
                    </div>
                </div>
            </div>
            <div class="flex justify-end pt-2">
                <button type="submit" class="btn-gold px-6 py-3 rounded-xl text-sm flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Add Room
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
