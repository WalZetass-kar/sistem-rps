<?php

namespace App\Http\Controllers;

use App\Models\Attachment;
use App\Models\Rps;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AttachmentController extends Controller
{
    public function index(Rps $rps)
    {
        $this->ensureCanAccessRps($rps);

        $attachments = $rps->attachments()->with('user')->latest()->get();
        return view('attachments.index', compact('rps', 'attachments'));
    }

    public function store(Request $request, Rps $rps)
    {
        $this->ensureCanEditRps($rps);

        $request->validate([
            'file' => 'required|file|max:10240|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,jpg,jpeg,png,zip',
            'kategori' => 'required|in:sap,modul,ppt,kontrak,rubrik,lainnya',
        ]);

        $file = $request->file('file');
        $path = $file->store('attachments/rps-' . $rps->id, 'public');

        Attachment::create([
            'rps_id' => $rps->id,
            'user_id' => auth()->id(),
            'nama_file' => $file->getClientOriginalName(),
            'path_file' => $path,
            'mime_type' => $file->getMimeType(),
            'ukuran' => $file->getSize(),
            'kategori' => $request->kategori,
        ]);

        return back()->with('success', 'File berhasil diupload.');
    }

    public function download(Attachment $attachment)
    {
        $attachment->loadMissing('rps');
        $this->ensureCanAccessRps($attachment->rps);

        return Storage::disk('public')->download($attachment->path_file, $attachment->nama_file);
    }

    public function destroy(Attachment $attachment)
    {
        $attachment->loadMissing('rps');
        abort_unless(
            $this->user()->isSuperAdmin()
                || $this->user()->canReviewRps($attachment->rps)
                || $this->user()->canEditRps($attachment->rps)
                || auth()->id() === $attachment->user_id,
            403
        );

        Storage::disk('public')->delete($attachment->path_file);
        $attachment->delete();

        return back()->with('success', 'Lampiran dihapus.');
    }
}
