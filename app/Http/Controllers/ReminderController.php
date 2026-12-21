<?php
namespace App\Http\Controllers;
use App\Models\Reminder;
use Illuminate\Http\Request;

class ReminderController extends Controller {
    private const ALLOWED_TYPES = ['deadline_rps', 'revisi', 'approval', 'semester_baru', 'custom'];

    public function index() {
        $reminders = Reminder::latest()->paginate(15);
        return view('reminders.index', compact('reminders'));
    }

    public function store(Request $request) {
        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'pesan' => 'required|string',
            'tipe' => 'required|in:' . implode(',', self::ALLOWED_TYPES),
            'channel' => 'required|in:email,dashboard,both',
            'jadwal_kirim' => 'required|date',
        ]);

        Reminder::create($data + ['user_id'=>null]);
        return back()->with('success','Reminder berhasil dibuat.');
    }

    public function destroy(Reminder $reminder) {
        $reminder->delete();
        return back()->with('success','Reminder dihapus.');
    }
}
