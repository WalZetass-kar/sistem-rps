@extends('layouts.app')

@section('title', 'Activity Timeline')

@section('content')
<div class="px-4 lg:px-6 py-6 max-w-5xl mx-auto">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-white tracking-tight flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-purple-500/15 border border-purple-500/20 flex items-center justify-center">
                <i class="bi bi-clock-history text-purple-400"></i>
            </div>
            Activity Timeline
        </h2>
        <p class="text-sm text-slate-400 mt-2 ml-[52px]">Jejak aktivitas seluruh pengguna sistem</p>
    </div>

    <div class="p-5 rounded-2xl bg-white/[.03] border border-white/[.06] backdrop-blur-sm mb-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">User ID</label>
                <input type="number" name="user_id" class="w-full px-3 py-2.5 rounded-xl bg-white/[.05] border border-white/[.08] text-slate-200 text-sm placeholder-slate-600 focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/30 transition-all" value="{{ request('user_id') }}" placeholder="Filter by User ID">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Dari Tanggal</label>
                <input type="date" name="from" class="w-full px-3 py-2.5 rounded-xl bg-white/[.05] border border-white/[.08] text-slate-200 text-sm focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/30 transition-all" value="{{ request('from') }}">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Sampai Tanggal</label>
                <input type="date" name="to" class="w-full px-3 py-2.5 rounded-xl bg-white/[.05] border border-white/[.08] text-slate-200 text-sm focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/30 transition-all" value="{{ request('to') }}">
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-blue-500/15 border border-blue-500/25 text-blue-400 text-sm font-semibold hover:bg-blue-500/25 transition-all">
                    <i class="bi bi-search"></i> Filter
                </button>
                <a href="{{ route('activity-timeline.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/[.05] border border-white/[.08] text-slate-400 text-sm font-medium hover:bg-white/[.08] hover:text-white transition-all">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <div class="rounded-2xl bg-white/[.03] border border-white/[.06] backdrop-blur-sm overflow-hidden">
        <div class="p-5">
            <div class="relative pl-8">
                <div class="absolute left-3 top-0 bottom-0 w-px bg-gradient-to-b from-white/10 via-white/[.06] to-transparent"></div>

                @forelse($logs as $log)
                @php
                    $dotStyle = match(true) {
                        str_contains($log->activity ?? '', 'create') => 'bg-emerald-500 shadow-emerald-500/40',
                        str_contains($log->activity ?? '', 'update') => 'bg-blue-500 shadow-blue-500/40',
                        str_contains($log->activity ?? '', 'delete') => 'bg-red-500 shadow-red-500/40',
                        str_contains($log->activity ?? '', 'login') => 'bg-cyan-500 shadow-cyan-500/40',
                        default => 'bg-slate-500 shadow-slate-500/40',
                    };
                @endphp
                <div class="relative mb-6 last:mb-0">
                    <div class="absolute -left-5 top-3 w-3 h-3 rounded-full {{ $dotStyle }} shadow-lg ring-4 ring-[#08090d] z-10"></div>
                    <div class="p-4 rounded-xl bg-white/[.03] border border-white/[.06] hover:bg-white/[.05] transition-colors">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="text-sm font-semibold text-white">{{ $log->activity ?? 'Activity' }}</span>
                                    <span class="text-xs text-slate-500">oleh</span>
                                    <span class="text-xs font-medium text-slate-300">{{ $log->user->name ?? 'System' }}</span>
                                </div>
                                @if($log->description)
                                    <p class="text-sm text-slate-400 mt-1.5">{{ $log->description }}</p>
                                @endif
                            </div>
                            <span class="text-xs text-slate-500 whitespace-nowrap flex-shrink-0">{{ $log->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>
                @empty
                <div class="flex flex-col items-center justify-center py-16 text-center">
                    <div class="w-14 h-14 rounded-2xl bg-white/[.04] border border-white/[.06] flex items-center justify-center mb-3">
                        <i class="bi bi-clock text-2xl text-slate-600"></i>
                    </div>
                    <p class="text-slate-500 font-medium">Belum ada aktivitas</p>
                </div>
                @endforelse
            </div>
        </div>
        <div class="px-5 py-4 border-t border-white/[.04]">{{ $logs->links() }}</div>
    </div>
</div>
@endsection
