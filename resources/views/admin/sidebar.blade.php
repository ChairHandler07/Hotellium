<aside class="w-64 glass border-r border-white/5 flex flex-col shrink-0">
    <div class="p-6 border-b border-white/5">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center text-navy-900 font-bold text-lg">
                JA
            </div>
            <div>
                <h1 class="text-white font-bold text-lg">Hotellium</h1>
                <p class="text-amber-400/70 text-xs font-medium">Admin Panel</p>
            </div>
        </div>
    </div>

    <nav class="flex-1 p-4 space-y-1 overflow-y-auto">
        <a href="{{ url('/home') }}" class="sidebar-link {{ request()->is('home') ? 'active' : '' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            Dashboard
        </a>

        <div class="pt-4 pb-2">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 px-3">Room Management</p>
        </div>

        <a href="{{ url('/create_room') }}" class="sidebar-link {{ request()->is('create_room') ? 'active' : '' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v16m8-8H4"/>
            </svg>
            Add Room
        </a>

        <a href="{{ url('/view_room') }}" class="sidebar-link {{ request()->is('view_room') ? 'active' : '' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
            </svg>
            View Rooms
        </a>

        <div class="pt-4 pb-2">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 px-3">Bookings</p>
        </div>

        <a href="{{ route('admin.bookings') }}" class="sidebar-link {{ request()->routeIs('admin.bookings') ? 'active' : '' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            All Bookings
        </a>

        <div class="pt-4 pb-2">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 px-3">Support</p>
        </div>

        <a href="{{ route('admin.inquiries') }}" class="sidebar-link {{ request()->routeIs('admin.inquiries') ? 'active' : '' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
            Inquiries
            @php $unreadCount = \App\Models\ContactInquiry::where('is_read', false)->count(); @endphp
            @if($unreadCount > 0)
                <span class="ml-auto bg-red-500/20 text-red-400 text-xs px-2 py-0.5 rounded-full border border-red-500/30">{{ $unreadCount }}</span>
            @endif
        </a>
    </nav>

    <div class="p-4 border-t border-white/5">
        <div class="flex items-center gap-3">
            <img src="{{ Auth::user()->profile_photo_url }}" alt="" class="w-9 h-9 rounded-lg object-cover border border-white/10">
            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-white truncate">{{ Auth::user()->name }}</p>
                <p class="text-xs text-amber-400/60">Administrator</p>
            </div>
        </div>
    </div>
</aside>
