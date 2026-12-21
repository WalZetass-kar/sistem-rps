<?php

namespace App\Http\Controllers;

use App\Models\ApiSetting;
use App\Models\ApiLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SiakadController extends Controller
{
    public function index()
    {
        $settings = ApiSetting::all();
        $logs = ApiLog::latest()->take(20)->get();
        return view('siakad.index', compact('settings', 'logs'));
    }

    public function storeSetting(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'base_url' => 'required|url',
            'api_key' => 'nullable|string',
            'api_secret' => 'nullable|string',
        ]);

        ApiSetting::create($data);
        return back()->with('success', 'Konfigurasi API disimpan.');
    }

    public function sync(Request $request, ApiSetting $setting)
    {
        $request->validate(['endpoint' => 'required|in:dosen,mahasiswa,mata_kuliah,prodi']);

        $parsedUrl = parse_url($setting->base_url);
        if (!$parsedUrl || !in_array($parsedUrl['scheme'] ?? '', ['http', 'https'])) {
            return back()->with('error', 'URL API tidak valid. Hanya HTTP/HTTPS yang diizinkan.');
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $setting->api_key,
                'Accept' => 'application/json',
            ])->timeout(15)->get($setting->base_url . '/' . $request->endpoint);

            $setting->update(['last_sync_at' => now()]);

            ApiLog::create([
                'endpoint' => $setting->base_url . '/' . $request->endpoint,
                'method' => 'GET',
                'user_id' => auth()->id(),
                'ip_address' => request()->ip(),
                'status_code' => $response->status(),
                'response_data' => $response->json(),
            ]);

            return back()->with('success', 'Sinkronisasi berhasil. Status: ' . $response->status());
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal sinkronisasi. Silakan periksa konfigurasi API.');
        }
    }

    public function destroySetting(ApiSetting $setting)
    {
        $setting->delete();
        return back()->with('success', 'Konfigurasi dihapus.');
    }
}
