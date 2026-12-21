<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AnnouncementController extends Controller
{
    public function index()
    {
        $pinnedAnnouncements = Announcement::with('user')
            ->where('is_pinned', true)
            ->latest('published_at')
            ->latest()
            ->get();

        $announcements = Announcement::with('user')
            ->where('is_pinned', false)
            ->latest('published_at')
            ->latest()
            ->paginate(15);

        return view('announcements.index', compact('announcements', 'pinnedAnnouncements'));
    }

    public function create()
    {
        return view('announcements.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'kategori' => 'required|in:akademik,deadline,sistem,semester',
            'is_pinned' => 'boolean',
            'lampiran' => 'nullable|file|max:5120|mimes:pdf,doc,docx,ppt,pptx,jpg,jpeg,png',
        ]);

        if ($request->hasFile('lampiran')) {
            $data['lampiran'] = $request->file('lampiran')->store('announcements', 'public');
        }

        $data['user_id'] = auth()->id();
        $data['is_pinned'] = $request->boolean('is_pinned');
        $data['published_at'] = now();

        Announcement::create($data);

        return redirect()->route('announcements.index')->with('success', 'Pengumuman berhasil dibuat.');
    }

    public function destroy(Announcement $announcement)
    {
        if ($announcement->lampiran) {
            Storage::disk('public')->delete($announcement->lampiran);
        }

        $announcement->delete();

        return back()->with('success', 'Pengumuman dihapus.');
    }

    public function pin(Announcement $announcement)
    {
        $announcement->update(['is_pinned' => !$announcement->is_pinned]);

        return back()->with('success', $announcement->is_pinned ? 'Pengumuman disematkan.' : 'Sematan pengumuman dilepas.');
    }

    public function togglePin(Announcement $announcement)
    {
        return $this->pin($announcement);
    }
}
