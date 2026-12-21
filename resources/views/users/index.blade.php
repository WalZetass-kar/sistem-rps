@extends('layouts.app')
@section('title', 'Kelola User')
@section('content')
<div class="px-4 lg:px-8 py-8 max-w-[1400px] mx-auto space-y-6">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl lg:text-3xl font-extrabold bg-gradient-to-r from-rose-400 via-pink-400 to-fuchsia-400 bg-clip-text text-transparent">
                <i class="bi bi-person-gear mr-2 text-rose-400"></i>Kelola User
            </h1>
            <p class="text-sm text-slate-500 mt-1">Kelola akun pengguna dan hak akses</p>
        </div>
        <a href="{{ route('users.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-rose-600 to-pink-600 hover:from-rose-500 hover:to-pink-500 text-white text-sm font-semibold rounded-xl shadow-lg shadow-rose-500/20 transition-all duration-200 hover:shadow-rose-500/40 hover:scale-[1.02]">
            <i class="bi bi-plus-lg text-sm"></i>Tambah User
        </a>
    </div>

    {{-- Search & Filter --}}
    <div class="backdrop-blur-xl bg-white/[0.03] border border-white/[0.06] rounded-2xl p-4">
        <form action="{{ route('users.index') }}" method="GET" class="flex flex-col md:flex-row gap-3 items-end">
            <div class="flex-1 w-full">
                <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5 block">Pencarian</label>
                <div class="relative">
                    <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-500 text-sm"></i>
                    <input type="text" name="search" class="w-full pl-9 pr-4 py-2.5 bg-white/[0.04] border border-white/[0.08] rounded-xl text-sm text-slate-200 placeholder-slate-500 focus:outline-none focus:border-rose-500/50 focus:ring-1 focus:ring-rose-500/20 transition-all" placeholder="Cari nama/email..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="w-full md:w-56">
                <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5 block">Role</label>
                <select name="role" class="w-full px-4 py-2.5 bg-white/[0.04] border border-white/[0.08] rounded-xl text-sm text-slate-200 focus:outline-none focus:border-rose-500/50 focus:ring-1 focus:ring-rose-500/20 transition-all appearance-none">
                    <option value="">Semua Role</option>
                    @foreach(['super_admin','admin_prodi','dosen','mahasiswa'] as $r)<option value="{{ $r }}" {{ request('role')==$r?'selected':'' }}>{{ ucfirst(str_replace('_',' ',$r)) }}</option>@endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2.5 bg-rose-600 hover:bg-rose-500 text-white text-sm font-medium rounded-xl transition-all duration-200 hover:shadow-lg hover:shadow-rose-500/20">
                    <i class="bi bi-search"></i>
                </button>
                <a href="{{ route('users.index') }}" class="px-4 py-2.5 bg-white/[0.04] hover:bg-white/[0.08] border border-white/[0.08] text-slate-400 hover:text-slate-200 text-sm font-medium rounded-xl transition-all duration-200">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Table --}}
    <div class="backdrop-blur-xl bg-white/[0.03] border border-white/[0.06] rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-white/[0.06]">
                        <th class="sticky top-0 backdrop-blur-xl bg-[#0c0e14]/80 px-5 py-3.5 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Nama</th>
                        <th class="sticky top-0 backdrop-blur-xl bg-[#0c0e14]/80 px-5 py-3.5 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Email</th>
                        <th class="sticky top-0 backdrop-blur-xl bg-[#0c0e14]/80 px-5 py-3.5 text-center text-xs font-semibold text-slate-400 uppercase tracking-wider">Role</th>
                        <th class="sticky top-0 backdrop-blur-xl bg-[#0c0e14]/80 px-5 py-3.5 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Prodi</th>
                        <th class="sticky top-0 backdrop-blur-xl bg-[#0c0e14]/80 px-5 py-3.5 text-center text-xs font-semibold text-slate-400 uppercase tracking-wider">Status</th>
                        <th class="sticky top-0 backdrop-blur-xl bg-[#0c0e14]/80 px-5 py-3.5 text-center text-xs font-semibold text-slate-400 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody data-skeleton>
                    @for($sk=0;$sk<5;$sk++)
                    <tr class="border-b border-white/[0.04] sk-row">
                        <td class="px-5 py-4"><span class="skeleton sk-line w80"></span></td>
                        <td class="px-5 py-4"><span class="skeleton sk-line w80"></span></td>
                        <td class="px-5 py-4"><span class="skeleton sk-badge"></span></td>
                        <td class="px-5 py-4"><span class="skeleton sk-line w60"></span></td>
                        <td class="px-5 py-4"><span class="skeleton sk-badge"></span></td>
                        <td class="px-5 py-4"><span class="skeleton sk-btn"></span></td>
                    </tr>
                    @endfor
                </tbody>
                <tbody data-real style="display:none">
                    @forelse($users as $u)
                    <tr class="border-b border-white/[0.04] hover:bg-white/[0.03] transition-colors duration-150 group">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-rose-500/20 to-pink-500/20 border border-rose-500/10 flex items-center justify-center text-rose-400 text-sm font-bold flex-shrink-0">{{ strtoupper(substr($u->name, 0, 1)) }}</div>
                                <span class="text-sm font-semibold text-slate-200">{{ $u->name }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-4 text-sm text-slate-400">{{ $u->email }}</td>
                        <td class="px-5 py-4 text-center">
                            @php $roleColors = ['super_admin'=>'rose','admin_prodi'=>'violet','dosen'=>'blue','mahasiswa'=>'emerald']; @endphp
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-{{ $roleColors[$u->role] ?? 'slate' }}-500/10 text-{{ $roleColors[$u->role] ?? 'slate' }}-400 border border-{{ $roleColors[$u->role] ?? 'slate' }}-500/20">{{ ucfirst(str_replace('_',' ',$u->role)) }}</span>
                        </td>
                        <td class="px-5 py-4 text-sm text-slate-400">{{ $u->prodi?->nama_prodi ?? '-' }}</td>
                        <td class="px-5 py-4 text-center">
                            @if($u->status=='aktif')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>Aktif
                            </span>
                            @else
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-500/10 text-slate-400 border border-slate-500/20">
                                <span class="w-1.5 h-1.5 rounded-full bg-slate-500"></span>{{ ucfirst($u->status) }}
                            </span>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center justify-center gap-1.5">
                                <a href="{{ route('users.edit', $u) }}" class="p-2 rounded-lg bg-amber-500/10 text-amber-400 hover:bg-amber-500/20 hover:text-amber-300 transition-all duration-200" title="Edit">
                                    <i class="bi bi-pencil text-sm"></i>
                                </a>
                                @if($u->id !== auth()->id())
                                <form action="{{ route('users.destroy', $u) }}" method="POST" class="inline" onsubmit="return confirm('Hapus user ini?')">
                                    @csrf @method('DELETE')
                                    <button class="p-2 rounded-lg bg-red-500/10 text-red-400 hover:bg-red-500/20 hover:text-red-300 transition-all duration-200" title="Hapus">
                                        <i class="bi bi-trash text-sm"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-16 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <div class="w-16 h-16 rounded-2xl bg-slate-800/50 border border-white/[0.06] flex items-center justify-center">
                                    <i class="bi bi-person-x text-3xl text-slate-600"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-slate-400">Tidak ada data user</p>
                                    <p class="text-xs text-slate-600 mt-1">Mulai dengan menambahkan user baru</p>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
        <div class="px-5 py-4 border-t border-white/[0.06] flex justify-center">
            {{ $users->links() }}
        </div>
        @endif
    </div>
</div>
@push('styles')
<style>
.pagination { gap: 6px; }
.pagination .page-item .page-link { background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); color: #94a3b8; border-radius: 10px; padding: 6px 14px; font-size: 13px; font-weight: 500; transition: all 0.2s; }
.pagination .page-item .page-link:hover { background: rgba(255,255,255,0.08); color: #e2e8f0; border-color: rgba(255,255,255,0.12); }
.pagination .page-item.active .page-link { background: linear-gradient(135deg, #f43f5e, #ec4899); border-color: transparent; color: #fff; box-shadow: 0 4px 12px rgba(244,63,94,0.3); }
.pagination .page-item.disabled .page-link { opacity: 0.3; }
</style>
@endpush
@endsection
