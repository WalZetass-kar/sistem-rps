@extends('layouts.app')

@section('title', 'Audit Security Log')

@section('content')
<div class="px-4 lg:px-6 py-6 max-w-7xl mx-auto">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-white tracking-tight flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-red-500/15 border border-red-500/20 flex items-center justify-center">
                <i class="bi bi-shield-lock text-red-400"></i>
            </div>
            Audit Security Log
        </h2>
        <p class="text-sm text-slate-400 mt-2 ml-[52px]">Pantau aktivitas keamanan sistem secara real-time</p>
    </div>

    <div class="p-5 rounded-2xl bg-white/[.03] border border-white/[.06] backdrop-blur-sm mb-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Event Type</label>
                <select name="event" class="w-full px-3 py-2.5 rounded-xl bg-white/[.05] border border-white/[.08] text-slate-200 text-sm focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/30 transition-all">
                    <option value="">Semua Event</option>
                    @foreach($events as $event)
                        <option value="{{ $event }}" {{ request('event') == $event ? 'selected' : '' }}>{{ $event }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">User ID</label>
                <input type="number" name="user_id" class="w-full px-3 py-2.5 rounded-xl bg-white/[.05] border border-white/[.08] text-slate-200 text-sm placeholder-slate-600 focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/30 transition-all" value="{{ request('user_id') }}" placeholder="Filter by User ID">
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-blue-500/15 border border-blue-500/25 text-blue-400 text-sm font-semibold hover:bg-blue-500/25 transition-all">
                    <i class="bi bi-search"></i> Filter
                </button>
                <a href="{{ route('security-logs.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/[.05] border border-white/[.08] text-slate-400 text-sm font-medium hover:bg-white/[.08] hover:text-white transition-all">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <div class="rounded-2xl bg-white/[.03] border border-white/[.06] backdrop-blur-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-white/[.06]">
                        <th class="text-left px-5 py-4 text-xs font-semibold text-slate-400 uppercase tracking-wider">Event</th>
                        <th class="text-left px-5 py-4 text-xs font-semibold text-slate-400 uppercase tracking-wider">User</th>
                        <th class="text-left px-5 py-4 text-xs font-semibold text-slate-400 uppercase tracking-wider">IP Address</th>
                        <th class="text-left px-5 py-4 text-xs font-semibold text-slate-400 uppercase tracking-wider">User Agent</th>
                        <th class="text-left px-5 py-4 text-xs font-semibold text-slate-400 uppercase tracking-wider">Detail</th>
                        <th class="text-left px-5 py-4 text-xs font-semibold text-slate-400 uppercase tracking-wider">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/[.04]">
                    @forelse($logs as $log)
                    <tr class="hover:bg-white/[.03] transition-colors">
                        <td class="px-5 py-3.5">
                            @php
                                $colorMap = match(true) {
                                    str_contains($log->event, 'brute_force') => 'bg-red-500/15 text-red-400 border-red-500/20',
                                    str_contains($log->event, 'login_failed') => 'bg-red-500/15 text-red-400 border-red-500/20',
                                    str_contains($log->event, 'role_change') => 'bg-amber-500/15 text-amber-400 border-amber-500/20',
                                    str_contains($log->event, 'password_change') => 'bg-amber-500/15 text-amber-400 border-amber-500/20',
                                    str_contains($log->event, 'login_success') => 'bg-emerald-500/15 text-emerald-400 border-emerald-500/20',
                                    default => 'bg-slate-500/15 text-slate-400 border-slate-500/20',
                                };
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold border {{ $colorMap }}">{{ $log->event }}</span>
                        </td>
                        <td class="px-5 py-3.5 text-slate-300">{{ $log->user->name ?? 'System' }}</td>
                        <td class="px-5 py-3.5"><code class="text-xs px-2 py-0.5 rounded-md bg-white/[.05] text-slate-400 font-mono">{{ $log->ip_address }}</code></td>
                        <td class="px-5 py-3.5 text-slate-400 text-xs" title="{{ $log->user_agent }}">{{ Str::limit($log->user_agent, 30) }}</td>
                        <td class="px-5 py-3.5">
                            @if($log->details)
                                <button class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-blue-500/10 border border-blue-500/20 text-blue-400 text-xs font-medium hover:bg-blue-500/20 transition-colors" data-bs-toggle="collapse" data-bs-target="#detail-{{ $log->id }}">
                                    <i class="bi bi-eye text-xs"></i> Lihat
                                </button>
                            @else
                                <span class="text-slate-600">-</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-slate-500 text-xs">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                    </tr>
                    @if($log->details)
                    <tr class="collapse" id="detail-{{ $log->id }}">
                        <td colspan="6" class="px-5 py-3">
                            <pre class="text-xs p-4 rounded-xl bg-black/30 border border-white/[.05] text-slate-400 font-mono overflow-x-auto mb-0">{{ json_encode($log->details, JSON_PRETTY_PRINT) }}</pre>
                        </td>
                    </tr>
                    @endif
                    @empty
                    <tr><td colspan="6" class="text-center py-16">
                        <div class="flex flex-col items-center">
                            <div class="w-14 h-14 rounded-2xl bg-white/[.04] border border-white/[.06] flex items-center justify-center mb-3">
                                <i class="bi bi-shield-check text-2xl text-slate-600"></i>
                            </div>
                            <p class="text-slate-500 font-medium">Belum ada security log</p>
                        </div>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4 border-t border-white/[.04]">{{ $logs->links() }}</div>
    </div>
</div>
@endsection
