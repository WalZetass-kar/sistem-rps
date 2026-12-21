@extends('layouts.app')
@section('title','Manajemen Reminder')
@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    <div class="flex items-center gap-3 mb-8">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-violet-500 to-purple-600 flex items-center justify-center">
            <i class="bi bi-bell text-white text-lg"></i>
        </div>
        <div>
            <h1 class="text-2xl font-bold text-white">Manajemen Reminder</h1>
            <p class="text-sm text-gray-400">Atur pengingat dan notifikasi</p>
        </div>
    </div>

    @if(session('success'))
    <div class="backdrop-blur-xl bg-green-500/10 border border-green-500/20 rounded-2xl p-4 mb-6 flex items-center gap-3">
        <div class="w-8 h-8 rounded-lg bg-green-500/20 flex items-center justify-center shrink-0">
            <i class="bi bi-check-circle text-green-400"></i>
        </div>
        <span class="text-green-300 text-sm">{{ session('success') }}</span>
    </div>
    @endif

    <div class="backdrop-blur-xl bg-white/5 border border-white/10 rounded-2xl p-6 mb-6">
        <h3 class="text-white font-semibold mb-4 flex items-center gap-2">
            <i class="bi bi-plus-circle text-violet-400"></i> Buat Reminder Baru
        </h3>
        <form action="{{ route('reminders.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
                <div>
                    <label class="block text-xs font-medium text-gray-400 mb-1.5">Judul</label>
                    <input type="text" name="judul" required
                        class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-white text-sm placeholder-gray-500 focus:border-violet-500 focus:ring-2 focus:ring-violet-500/30 focus:outline-none transition-all">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-400 mb-1.5">Tipe</label>
                    <select name="tipe" required
                        class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-white text-sm focus:border-violet-500 focus:ring-2 focus:ring-violet-500/30 focus:outline-none transition-all appearance-none cursor-pointer">
                        <option value="deadline_rps" class="bg-gray-900">Deadline RPS</option>
                        <option value="revisi" class="bg-gray-900">Revisi</option>
                        <option value="approval" class="bg-gray-900">Approval</option>
                        <option value="semester_baru" class="bg-gray-900">Semester Baru</option>
                        <option value="custom" class="bg-gray-900">Custom</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-400 mb-1.5">Channel</label>
                    <select name="channel" required
                        class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-white text-sm focus:border-violet-500 focus:ring-2 focus:ring-violet-500/30 focus:outline-none transition-all appearance-none cursor-pointer">
                        <option value="dashboard" class="bg-gray-900">Dashboard</option>
                        <option value="email" class="bg-gray-900">Email</option>
                        <option value="both" class="bg-gray-900">Keduanya</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-400 mb-1.5">Jadwal Kirim</label>
                    <input type="datetime-local" name="jadwal_kirim" required
                        class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-white text-sm focus:border-violet-500 focus:ring-2 focus:ring-violet-500/30 focus:outline-none transition-all">
                </div>
            </div>
            <div class="mb-4">
                <label class="block text-xs font-medium text-gray-400 mb-1.5">Pesan</label>
                <textarea name="pesan" rows="2" required
                    class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-white text-sm placeholder-gray-500 focus:border-violet-500 focus:ring-2 focus:ring-violet-500/30 focus:outline-none transition-all resize-none"></textarea>
            </div>
            <button class="bg-gradient-to-r from-violet-600 to-purple-600 hover:from-violet-500 hover:to-purple-500 text-white font-semibold px-6 py-2.5 rounded-xl shadow-lg shadow-violet-500/25 transition-all duration-300 hover:shadow-violet-500/40">
                <i class="bi bi-plus-lg me-1"></i>Buat Reminder
            </button>
        </form>
    </div>

    <div class="backdrop-blur-xl bg-white/5 border border-white/10 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-white/10">
                        <th class="text-left text-gray-400 font-medium px-6 py-4">Judul</th>
                        <th class="text-left text-gray-400 font-medium px-6 py-4">Tipe</th>
                        <th class="text-left text-gray-400 font-medium px-6 py-4">Channel</th>
                        <th class="text-left text-gray-400 font-medium px-6 py-4">Jadwal</th>
                        <th class="text-left text-gray-400 font-medium px-6 py-4">Status</th>
                        <th class="text-right text-gray-400 font-medium px-6 py-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                    $labels = [
                        'deadline_rps' => 'Deadline RPS',
                        'revisi' => 'Revisi',
                        'approval' => 'Approval',
                        'semester_baru' => 'Semester Baru',
                        'custom' => 'Custom',
                    ];
                    @endphp
                    @forelse($reminders as $r)
                    <tr class="border-b border-white/5 hover:bg-white/5 transition-colors">
                        <td class="px-6 py-4 text-white font-medium">{{ $r->judul }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-white/10 text-gray-300">{{ $labels[$r->tipe] ?? $r->tipe }}</span>
                        </td>
                        <td class="px-6 py-4 text-gray-300">{{ ucfirst($r->channel) }}</td>
                        <td class="px-6 py-4 text-gray-400">{{ \Carbon\Carbon::parse($r->jadwal_kirim)->format('d/m/Y H:i') }}</td>
                        <td class="px-6 py-4">
                            @if($r->is_sent)
                                <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-green-500/20 text-green-300">Terkirim</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-amber-500/20 text-amber-300">Pending</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <form action="{{ route('reminders.destroy',$r) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus reminder ini?')">
                                @csrf @method('DELETE')
                                <button class="w-8 h-8 rounded-lg bg-red-500/20 hover:bg-red-500/30 flex items-center justify-center text-red-400 transition-all ml-auto">
                                    <i class="bi bi-trash text-sm"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-gray-500 py-12">
                        <i class="bi bi-bell-slash text-4xl mb-3 block"></i>Belum ada reminder.
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($reminders->hasPages())
        <div class="px-6 py-4 border-t border-white/10">
            {{ $reminders->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
