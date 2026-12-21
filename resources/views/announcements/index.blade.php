@extends('layouts.app')
@section('title', 'Pengumuman Akademik')
@section('content')
<div class="max-w-5xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-8">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-cyan-500 to-blue-600 flex items-center justify-center">
                <i class="bi bi-megaphone text-white text-lg"></i>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-white">Pengumuman Akademik</h1>
                <p class="text-sm text-gray-400">Kelola pengumuman dan informasi</p>
            </div>
        </div>
        @if(auth()->user()->isSuperAdmin())
            <a href="{{ route('announcements.create') }}" class="bg-gradient-to-r from-cyan-600 to-blue-600 hover:from-cyan-500 hover:to-blue-500 text-white font-semibold px-6 py-2.5 rounded-xl shadow-lg shadow-cyan-500/25 transition-all duration-300 hover:shadow-cyan-500/40">
                <i class="bi bi-plus-lg me-1"></i> Buat Pengumuman
            </a>
        @endif
    </div>

    @if(session('success'))
    <div class="backdrop-blur-xl bg-green-500/10 border border-green-500/20 rounded-2xl p-4 mb-6 flex items-center gap-3">
        <div class="w-8 h-8 rounded-lg bg-green-500/20 flex items-center justify-center shrink-0">
            <i class="bi bi-check-circle text-green-400"></i>
        </div>
        <span class="text-green-300 text-sm">{{ session('success') }}</span>
    </div>
    @endif

    @php($kategoriColors = [
        'akademik' => ['bg' => 'bg-blue-500/20', 'text' => 'text-blue-300', 'border' => 'border-blue-500'],
        'deadline' => ['bg' => 'bg-red-500/20', 'text' => 'text-red-300', 'border' => 'border-red-500'],
        'sistem' => ['bg' => 'bg-amber-500/20', 'text' => 'text-amber-300', 'border' => 'border-amber-500'],
        'semester' => ['bg' => 'bg-cyan-500/20', 'text' => 'text-cyan-300', 'border' => 'border-cyan-500'],
    ])

    @if($pinnedAnnouncements->count())
        <div class="mb-6">
            <h5 class="text-gray-400 text-sm font-semibold mb-3 flex items-center gap-2">
                <i class="bi bi-pin-angle-fill text-primary"></i> Disematkan
            </h5>
            @foreach($pinnedAnnouncements as $item)
                @php($kc = $kategoriColors[$item->kategori] ?? ['bg' => 'bg-white/10', 'text' => 'text-gray-300', 'border' => 'border-gray-500'])
                <div class="backdrop-blur-xl bg-white/5 border border-white/10 rounded-2xl p-4 mb-3 border-l-4 {{ $kc['border'] }}">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $kc['bg'] }} {{ $kc['text'] }}">{{ ucfirst($item->kategori) }}</span>
                                <i class="bi bi-pin-fill text-cyan-400 text-xs"></i>
                            </div>
                            <h4 class="text-white font-semibold text-sm mb-1">{{ $item->judul }}</h4>
                            <p class="text-gray-400 text-xs leading-relaxed">{{ Str::limit(strip_tags($item->isi), 100) }}</p>
                        </div>
                        @if(auth()->user()->isSuperAdmin())
                            <div class="flex items-center gap-1 shrink-0">
                                <form action="{{ route('announcements.pin', $item) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 flex items-center justify-center text-gray-400 hover:text-white transition-all" title="Lepas pin">
                                        <i class="bi bi-pin-angle text-sm"></i>
                                    </button>
                                </form>
                                <form action="{{ route('announcements.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus pengumuman ini?')">
                                    @csrf @method('DELETE')
                                    <button class="w-8 h-8 rounded-lg bg-red-500/20 hover:bg-red-500/30 flex items-center justify-center text-red-400 transition-all" title="Hapus">
                                        <i class="bi bi-trash text-sm"></i>
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <div class="space-y-3">
        @forelse($announcements as $item)
            @php($kc = $kategoriColors[$item->kategori] ?? ['bg' => 'bg-white/10', 'text' => 'text-gray-300', 'border' => 'border-gray-500'])
            <div class="backdrop-blur-xl bg-white/5 border border-white/10 rounded-2xl p-4 hover:bg-white/[0.07] transition-all">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $kc['bg'] }} {{ $kc['text'] }}">{{ ucfirst($item->kategori) }}</span>
                            @if($item->is_pinned)<i class="bi bi-pin-fill text-cyan-400 text-xs"></i>@endif
                        </div>
                        <h4 class="text-white font-semibold text-sm mb-1">{{ $item->judul }}</h4>
                        <p class="text-gray-400 text-xs leading-relaxed mb-2">{{ Str::limit(strip_tags($item->isi), 150) }}</p>
                        <div class="flex items-center gap-3 text-xs text-gray-500">
                            <span class="flex items-center gap-1"><i class="bi bi-person"></i>{{ $item->user->name ?? '-' }}</span>
                            <span class="flex items-center gap-1"><i class="bi bi-calendar"></i>{{ $item->published_at ? $item->published_at->format('d M Y H:i') : $item->created_at->format('d M Y H:i') }}</span>
                            @if($item->lampiran)
                                <a href="{{ Storage::url($item->lampiran) }}" target="_blank" class="flex items-center gap-1 text-cyan-400 hover:text-cyan-300 transition-colors">
                                    <i class="bi bi-paperclip"></i> Lampiran
                                </a>
                            @endif
                        </div>
                    </div>
                    @if(auth()->user()->isSuperAdmin())
                        <div class="flex items-center gap-1 shrink-0">
                            <form action="{{ route('announcements.pin', $item) }}" method="POST">
                                @csrf @method('PATCH')
                                <button class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 flex items-center justify-center text-gray-400 hover:text-white transition-all" title="{{ $item->is_pinned ? 'Lepas pin' : 'Sematkan' }}">
                                    <i class="bi bi-pin{{ $item->is_pinned ? '-fill' : '' }} text-sm"></i>
                                </button>
                            </form>
                            <form action="{{ route('announcements.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus pengumuman ini?')">
                                @csrf @method('DELETE')
                                <button class="w-8 h-8 rounded-lg bg-red-500/20 hover:bg-red-500/30 flex items-center justify-center text-red-400 transition-all" title="Hapus">
                                    <i class="bi bi-trash text-sm"></i>
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="backdrop-blur-xl bg-white/5 border border-white/10 rounded-2xl p-12 text-center">
                <i class="bi bi-megaphone text-4xl text-gray-600 mb-3 block"></i>
                <p class="text-gray-500">Belum ada pengumuman.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-6">{{ $announcements->links() }}</div>
</div>
@endsection
