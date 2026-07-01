@extends('admin.index')
@section('title', 'Inquiries')

@section('body')
<div class="space-y-6 animate-fade-in">
    <div class="glass rounded-xl p-5 card-glow">
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-rose-400/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-white">Contact Inquiries</h2>
                    <p class="text-sm text-slate-400">{{ $inquiries->count() }} total messages</p>
                </div>
            </div>
        </div>

        <div class="space-y-3">
            @forelse($inquiries as $inquiry)
            <div class="glass rounded-xl p-5 border-l-4 {{ $inquiry->is_read ? 'border-l-slate-600' : 'border-l-amber-400' }} card-glow">
                <div class="flex items-start justify-between mb-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-amber-400/20 to-amber-600/20 flex items-center justify-center text-amber-400 font-bold text-sm">
                            {{ substr($inquiry->name, 0, 2) }}
                        </div>
                        <div>
                            <h4 class="text-white font-medium {{ !$inquiry->is_read ? 'text-amber-400' : '' }}">{{ $inquiry->name }}</h4>
                            <p class="text-xs text-slate-400">{{ $inquiry->email }} @if($inquiry->phone) · {{ $inquiry->phone }} @endif</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs text-slate-500">{{ $inquiry->created_at->diffForHumans() }}</span>
                        @if(!$inquiry->is_read)
                            <form action="{{ route('admin.inquiries.read', $inquiry->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="text-xs px-3 py-1.5 rounded-lg bg-amber-400/10 text-amber-400 hover:bg-amber-400/20 transition-colors">Mark Read</button>
                            </form>
                        @else
                            <span class="text-xs text-slate-500">Read</span>
                        @endif
                    </div>
                </div>
                <p class="text-sm text-slate-300 leading-relaxed">{{ $inquiry->message }}</p>
            </div>
            @empty
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-slate-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                <p class="text-slate-500">No inquiries yet.</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
