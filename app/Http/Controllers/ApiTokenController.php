<?php

namespace App\Http\Controllers;

use App\Models\ApiToken;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ApiTokenController extends Controller
{
    public function index()
    {
        $tokens = ApiToken::where('user_id', auth()->id())->latest()->get();
        return view('api-tokens.index', compact('tokens'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'expires_at' => 'nullable|date|after:today',
            'abilities' => 'nullable|array',
            'abilities.*' => [Rule::in(ApiToken::ABILITY_OPTIONS)],
        ]);

        $token = ApiToken::generate(auth()->id(), $request->nama, $request->input('abilities', []));
        if ($request->expires_at) $token->update(['expires_at' => $request->expires_at]);
        return back()
            ->with('success', 'Token berhasil dibuat.')
            ->with('new_token', $token->plain_text_token);
    }

    public function destroy(ApiToken $apiToken)
    {
        abort_unless($apiToken->user_id === auth()->id() || auth()->user()->isSuperAdmin(), 403);
        $apiToken->delete();
        return back()->with('success', 'Token dihapus.');
    }
}
