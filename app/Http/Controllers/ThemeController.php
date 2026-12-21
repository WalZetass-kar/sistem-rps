<?php

namespace App\Http\Controllers;

use App\Models\Theme;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ThemeController extends Controller
{
    public function index()
    {
        $theme = Theme::current();
        return view('theme.index', compact('theme'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'primary_color' => 'nullable|string|max:20',
            'secondary_color' => 'nullable|string|max:20',
            'font_family' => 'nullable|string|max:100',
            'footer_text' => 'nullable|string',
            'logo' => 'nullable|image|max:2048',
            'favicon' => 'nullable|image|max:1024',
            'dark_mode' => 'boolean',
        ]);

        $theme = Theme::current();

        if ($request->hasFile('logo')) {
            if ($theme->logo) Storage::disk('public')->delete($theme->logo);
            $data['logo'] = $request->file('logo')->store('theme', 'public');
        }

        if ($request->hasFile('favicon')) {
            if ($theme->favicon) Storage::disk('public')->delete($theme->favicon);
            $data['favicon'] = $request->file('favicon')->store('theme', 'public');
        }

        $data['dark_mode'] = $request->boolean('dark_mode');
        $theme->update($data);

        return back()->with('success', 'Tema berhasil disimpan.');
    }

    public function reset()
    {
        Theme::current()->update([
            'primary_color' => '#1e40af',
            'secondary_color' => '#f97316',
            'font_family' => 'Segoe UI',
            'dark_mode' => false,
            'footer_text' => null,
        ]);

        return back()->with('success', 'Tema direset ke default.');
    }
}
