<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\CampusSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CampusSettingController extends Controller
{
    public function index()
    {
        $setting = CampusSetting::get();
        return view('settings.campus', compact('setting'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'nama_kampus'   => ['required', 'string', 'max:255'],
            'alamat'        => ['nullable', 'string'],
            'telepon'       => ['nullable', 'string', 'max:30'],
            'email'         => ['nullable', 'email'],
            'website'       => ['nullable', 'url'],
            'nama_direktur' => ['nullable', 'string', 'max:255'],
            'nama_kaprodi'  => ['nullable', 'string', 'max:255'],
            'footer_pdf'    => ['nullable', 'string'],
            'header_pdf'    => ['nullable', 'string'],
            'tahun_aktif'   => ['nullable', 'string', 'max:20'],
            'logo'          => ['nullable', 'image', 'max:2048'],
            'hero_image'    => ['nullable', 'image', 'max:5120'],
        ]);

        $setting = CampusSetting::get();

        if ($request->hasFile('logo')) {
            if ($setting->logo) Storage::disk('public')->delete($setting->logo);
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        if ($request->hasFile('hero_image')) {
            if ($setting->hero_image) Storage::disk('public')->delete($setting->hero_image);
            $data['hero_image'] = $request->file('hero_image')->store('heroes', 'public');
        }

        $setting->update($data);
        ActivityLog::log('Update Pengaturan Kampus', 'Pengaturan kampus diperbarui');
        return back()->with('success', 'Pengaturan kampus berhasil disimpan.');
    }
}
