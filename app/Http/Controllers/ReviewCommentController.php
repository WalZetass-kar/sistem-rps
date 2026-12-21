<?php

namespace App\Http\Controllers;

use App\Models\ReviewComment;
use App\Models\Rps;
use Illuminate\Http\Request;

class ReviewCommentController extends Controller
{
    public function store(Request $request, Rps $rps)
    {
        $this->ensureCanReviewRps($rps);
        $request->validate([
            'section'  => ['required', 'string', 'max:100'],
            'komentar' => ['required', 'string'],
        ]);
        ReviewComment::create([
            'rps_id'   => $rps->id,
            'user_id'  => auth()->id(),
            'section'  => $request->section,
            'komentar' => $request->komentar,
            'status'   => 'open',
        ]);
        return back()->with('success', 'Komentar berhasil ditambahkan.');
    }

    public function resolve(ReviewComment $comment)
    {
        $comment->loadMissing('rps');
        $this->ensureCanReviewRps($comment->rps);
        $comment->update(['status' => 'resolved']);
        return back()->with('success', 'Komentar ditandai selesai.');
    }

    public function destroy(ReviewComment $comment)
    {
        $comment->loadMissing('rps');
        abort_if(
            auth()->id() !== $comment->user_id
                && !auth()->user()->isSuperAdmin()
                && !auth()->user()->canReviewRps($comment->rps),
            403
        );
        $comment->delete();
        return back()->with('success', 'Komentar dihapus.');
    }
}
