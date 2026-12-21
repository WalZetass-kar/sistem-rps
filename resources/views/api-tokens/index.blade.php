@extends('layouts.app')

@section('title', 'API Token Management')

@section('content')
<div class="px-4 lg:px-6 py-6 max-w-6xl mx-auto">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-white tracking-tight flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-yellow-500/15 border border-yellow-500/20 flex items-center justify-center">
                <i class="bi bi-key text-yellow-400"></i>
            </div>
            API Token Management
        </h2>
        <p class="text-sm text-slate-400 mt-2 ml-[52px]">Buat dan kelola akses token untuk API eksternal</p>
    </div>

    @if(session('new_token'))
    <div class="mb-6 flex items-start gap-3 px-4 py-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20">
        <i class="bi bi-key-fill text-emerald-400 mt-0.5"></i>
        <div class="flex-1 min-w-0">
            <p class="text-sm font-semibold text-emerald-400 mb-1">Token baru berhasil dibuat!</p>
            <div class="flex items-center gap-2">
                <code id="newToken" class="text-sm px-3 py-1.5 rounded-lg bg-black/30 text-emerald-300 font-mono break-all">{{ session('new_token') }}</code>
                <button type="button" class="flex-shrink-0 inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-emerald-500/15 border border-emerald-500/25 text-emerald-400 text-xs font-semibold hover:bg-emerald-500/25 transition-all" onclick="navigator.clipboard.writeText(document.getElementById('newToken').textContent)">
                    <i class="bi bi-clipboard"></i> Copy
                </button>
            </div>
            <p class="text-xs text-amber-400/80 mt-2"><i class="bi bi-exclamation-triangle me-1"></i>Simpan token ini! Tidak akan ditampilkan lagi.</p>
        </div>
        <button type="button" class="flex-shrink-0 w-8 h-8 rounded-lg bg-white/[.05] flex items-center justify-center text-slate-500 hover:text-white transition-colors" data-bs-dismiss="alert">
            <i class="bi bi-x text-lg"></i>
        </button>
    </div>
    @endif

    <div class="p-5 rounded-2xl bg-white/[.03] border border-white/[.06] backdrop-blur-sm mb-6">
        <h3 class="text-sm font-semibold text-white mb-4 flex items-center gap-2">
            <div class="w-6 h-6 rounded-lg bg-blue-500/15 border border-blue-500/20 flex items-center justify-center">
                <i class="bi bi-plus text-blue-400 text-xs"></i>
            </div>
            Buat Token Baru
        </h3>
        <form method="POST" action="{{ route('api-tokens.store') }}">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                <div class="md:col-span-5">
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Nama Token</label>
                    <input type="text" name="nama" class="w-full px-3 py-2.5 rounded-xl bg-white/[.05] border border-white/[.08] text-slate-200 text-sm placeholder-slate-600 focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/30 transition-all @error('nama') border-red-500/50 @enderror" required placeholder="Contoh: Mobile App">
                    @error('nama')<p class="text-xs text-red-400 mt-1.5">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-4">
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Kadaluarsa (opsional)</label>
                    <input type="date" name="expires_at" class="w-full px-3 py-2.5 rounded-xl bg-white/[.05] border border-white/[.08] text-slate-200 text-sm focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/30 transition-all" min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                </div>
                <div class="md:col-span-3">
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Hak Akses</label>
                    <div class="space-y-2">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="abilities[]" value="rps:read" class="w-4 h-4 rounded border-white/20 bg-white/[.05] text-blue-500 focus:ring-blue-500/30">
                            <span class="text-xs text-slate-300">Baca daftar RPS</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="abilities[]" value="stats:read" class="w-4 h-4 rounded border-white/20 bg-white/[.05] text-blue-500 focus:ring-blue-500/30">
                            <span class="text-xs text-slate-300">Baca statistik</span>
                        </label>
                    </div>
                    <p class="text-[11px] text-slate-600 mt-1.5">Kosongkan untuk akses penuh read-only.</p>
                </div>
            </div>
            <div class="flex justify-end mt-4">
                <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-blue-500 text-white text-sm font-semibold hover:bg-blue-600 transition-all shadow-lg shadow-blue-500/20">
                    <i class="bi bi-plus-lg"></i> Generate Token
                </button>
            </div>
        </form>
    </div>

    <div class="rounded-2xl bg-white/[.03] border border-white/[.06] backdrop-blur-sm overflow-hidden mb-6">
        <div class="px-5 py-4 border-b border-white/[.04]">
            <h3 class="text-sm font-semibold text-white flex items-center gap-2">
                <div class="w-6 h-6 rounded-lg bg-emerald-500/15 border border-emerald-500/20 flex items-center justify-center">
                    <i class="bi bi-shield-check text-emerald-400 text-xs"></i>
                </div>
                Token Aktif
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-white/[.06]">
                        <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Nama</th>
                        <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Hint</th>
                        <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Abilities</th>
                        <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Last Used</th>
                        <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Expires At</th>
                        <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Status</th>
                        <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/[.04]">
                    @forelse($tokens as $token)
                    <tr class="hover:bg-white/[.03] transition-colors">
                        <td class="px-5 py-3.5 text-white font-medium">{{ $token->nama }}</td>
                        <td class="px-5 py-3.5"><code class="text-xs px-2 py-0.5 rounded-md bg-white/[.05] text-slate-400 font-mono">{{ $token->token_hint ?? 'token-legacy' }}</code></td>
                        <td class="px-5 py-3.5 text-xs text-slate-400">
                            @if(empty($token->abilities))
                                <span class="text-slate-600">Semua read-only</span>
                            @else
                                {{ implode(', ', $token->abilities) }}
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-xs text-slate-400">{{ $token->last_used_at ? $token->last_used_at->diffForHumans() : 'Belum pernah' }}</td>
                        <td class="px-5 py-3.5 text-xs text-slate-400">{{ $token->expires_at ? $token->expires_at->format('d/m/Y') : 'Tidak ada' }}</td>
                        <td class="px-5 py-3.5">
                            @if($token->isValid())
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-emerald-500/15 text-emerald-400 border border-emerald-500/20">Valid</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-red-500/15 text-red-400 border border-red-500/20">Expired</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5">
                            <form method="POST" action="{{ route('api-tokens.destroy', $token) }}" onsubmit="return confirm('Hapus token ini?')">
                                @csrf @method('DELETE')
                                <button class="w-8 h-8 rounded-lg bg-red-500/10 border border-red-500/20 text-red-400 hover:bg-red-500/20 flex items-center justify-center transition-colors">
                                    <i class="bi bi-trash text-xs"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-12">
                        <div class="flex flex-col items-center">
                            <div class="w-12 h-12 rounded-xl bg-white/[.04] border border-white/[.06] flex items-center justify-center mb-3">
                                <i class="bi bi-key text-xl text-slate-600"></i>
                            </div>
                            <p class="text-slate-500 text-sm font-medium">Belum ada token</p>
                        </div>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="p-5 rounded-2xl bg-white/[.03] border border-white/[.06] backdrop-blur-sm">
        <h3 class="text-sm font-semibold text-white mb-4 flex items-center gap-2">
            <div class="w-6 h-6 rounded-lg bg-purple-500/15 border border-purple-500/20 flex items-center justify-center">
                <i class="bi bi-book text-purple-400 text-xs"></i>
            </div>
            Dokumentasi API
        </h3>
        <h6 class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-3">Endpoints Tersedia</h6>
        <div class="overflow-x-auto mb-6">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-white/[.06]">
                        <th class="text-left px-4 py-3 text-xs font-semibold text-slate-400 uppercase">Endpoint</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-slate-400 uppercase">Method</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-slate-400 uppercase">Deskripsi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/[.04]">
                    <tr>
                        <td class="px-4 py-3"><code class="text-xs px-2 py-0.5 rounded-md bg-white/[.05] text-slate-400 font-mono">/api/v1/rps</code></td>
                        <td class="px-4 py-3"><span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-emerald-500/15 text-emerald-400 border border-emerald-500/20">GET</span></td>
                        <td class="px-4 py-3 text-slate-300 text-xs">Daftar RPS yang disetujui (filter: prodi_id, semester)</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-3"><code class="text-xs px-2 py-0.5 rounded-md bg-white/[.05] text-slate-400 font-mono">/api/v1/stats</code></td>
                        <td class="px-4 py-3"><span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-emerald-500/15 text-emerald-400 border border-emerald-500/20">GET</span></td>
                        <td class="px-4 py-3 text-slate-300 text-xs">Statistik umum (total RPS, prodi, dosen, MK)</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <h6 class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Autentikasi</h6>
        <p class="text-xs text-slate-400 mb-4">Gunakan Bearer Token di header <code class="text-xs px-2 py-0.5 rounded-md bg-white/[.05] text-blue-400 font-mono">Authorization: Bearer YOUR_TOKEN</code></p>

        <h6 class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Contoh Request</h6>
        <pre class="p-4 rounded-xl bg-black/30 border border-white/[.05] text-xs text-slate-400 font-mono overflow-x-auto mb-0">curl -X GET "{{ url('/api/v1/rps') }}" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -H "Accept: application/json"

curl -X GET "{{ url('/api/v1/stats') }}" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -H "Accept: application/json"</pre>
    </div>
</div>
@endsection
