<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\DigitalSignature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DigitalSignatureController extends Controller
{
    public function index()
    {
        $signature = DigitalSignature::where('user_id', auth()->id())->first();
        return view('signature.index', compact('signature'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'file_ttd' => ['required', 'image', 'mimes:png', 'max:1024'],
        ], ['file_ttd.mimes' => 'Tanda tangan harus berformat PNG (transparan).']);

        $existing = DigitalSignature::where('user_id', auth()->id())->first();
        if ($existing) Storage::disk('public')->delete($existing->file_ttd);

        $path = $request->file('file_ttd')->store('signatures', 'public');

        DigitalSignature::updateOrCreate(
            ['user_id' => auth()->id()],
            ['file_ttd' => $path]
        );

        ActivityLog::log('Upload Tanda Tangan', 'Tanda tangan digital diperbarui');
        return back()->with('success', 'Tanda tangan digital berhasil disimpan.');
    }

    public function destroy()
    {
        $sig = DigitalSignature::where('user_id', auth()->id())->first();
        if ($sig) {
            Storage::disk('public')->delete($sig->file_ttd);
            $sig->delete();
        }
        return back()->with('success', 'Tanda tangan berhasil dihapus.');
    }
}
