@extends('layouts.app')
@section('title','Notifikasi')
@section('content')
<div class="px-4 lg:px-6 py-6 max-w-5xl mx-auto">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-white tracking-tight">Notifikasi</h2>
            <p class="text-sm text-slate-400 mt-1">Kelola notifikasi dan aktivitas terkini</p>
        </div>
        <form action="{{ route('notifications.read-all') }}" method="POST">
            @csrf
            <button class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium rounded-xl bg-white/[.06] border border-white/[.08] text-slate-300 hover:bg-white/[.1] hover:text-white transition-all duration-200">
                <i class="bi bi-check-all text-base"></i> Tandai Semua Dibaca
            </button>
        </form>
    </div>

    @if(session('success'))
    <div class="mb-6 flex items-center gap-3 px-4 py-3 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-sm font-medium">
        <i class="bi bi-check-circle-fill text-lg"></i> {{ session('success') }}
    </div>
    @endif

    <div class="space-y-2">
        @forelse($notifications as $n)
        @php
            $colorMap = ['info'=>['blue','bg-blue-500/15 border-blue-500/20 text-blue-400'],'success'=>['emerald','bg-emerald-500/15 border-emerald-500/20 text-emerald-400'],'warning'=>['amber','bg-amber-500/15 border-amber-500/20 text-amber-400'],'danger'=>['red','bg-red-500/15 border-red-500/20 text-red-400']];
            $meta = $colorMap[$n->tipe] ?? ['slate','bg-slate-500/15 border-slate-500/20 text-slate-400'];
            $colorName = $meta[0];
            $badgeClass = $meta[1];
        @endphp
        <div class="group flex items-start gap-4 p-4 rounded-2xl transition-all duration-200 {{ !$n->is_read ? 'bg-white/[.04] border border-white/[.08] shadow-lg shadow-black/10' : 'bg-white/[.02] border border-transparent hover:bg-white/[.04]' }}">
            <div class="flex-shrink-0 w-10 h-10 rounded-xl {{ $badgeClass }} border flex items-center justify-center">
                <i class="bi bi-bell-fill text-sm"></i>
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <h4 class="text-sm font-semibold text-white {{ !$n->is_read ? '' : 'text-slate-300' }}">{{ $n->judul }}</h4>
                        <p class="text-sm text-slate-400 mt-0.5">{{ $n->pesan }}</p>
                    </div>
                    <span class="text-xs text-slate-500 whitespace-nowrap flex-shrink-0">{{ $n->created_at->diffForHumans() }}</span>
                </div>
            </div>
            <div class="flex items-center gap-1.5 flex-shrink-0 opacity-0 group-hover:opacity-100 transition-opacity">
                @unless($n->is_read)
                <form action="{{ route('notifications.read',$n) }}" method="POST">
                    @csrf @method('PATCH')
                    <button class="w-8 h-8 rounded-lg bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 hover:bg-emerald-500/20 flex items-center justify-center transition-colors" title="Tandai dibaca">
                        <i class="bi bi-check text-sm"></i>
                    </button>
                </form>
                @endunless
                <form action="{{ route('notifications.destroy',$n) }}" method="POST">
                    @csrf @method('DELETE')
                    <button class="w-8 h-8 rounded-lg bg-red-500/10 border border-red-500/20 text-red-400 hover:bg-red-500/20 flex items-center justify-center transition-colors" title="Hapus">
                        <i class="bi bi-trash text-sm"></i>
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="flex flex-col items-center justify-center py-16 text-center">
            <div class="w-16 h-16 rounded-2xl bg-white/[.04] border border-white/[.06] flex items-center justify-center mb-4">
                <i class="bi bi-bell-slash text-2xl text-slate-600"></i>
            </div>
            <p class="text-slate-500 font-medium">Tidak ada notifikasi</p>
            <p class="text-sm text-slate-600 mt-1">Notifikasi baru akan muncul di sini</p>
        </div>
        @endforelse
    </div>

    <div class="mt-6">{{ $notifications->links() }}</div>
</div>
@endsection
