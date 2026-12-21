<?php

namespace App\Http\Controllers;

use App\Models\AiHistory;
use App\Models\Rps;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AiAssistantController extends Controller
{
    public function index(Rps $rps)
    {
        $this->ensureCanEditRps($rps);

        $histories = AiHistory::where('rps_id', $rps->id)
            ->where('user_id', auth()->id())
            ->latest()
            ->take(10)
            ->get();

        return view('ai-assistant.index', compact('rps', 'histories'));
    }

    public function generate(Request $request, Rps $rps)
    {
        $this->ensureCanEditRps($rps);

        $request->validate(['tipe' => 'required|in:generate_cpmk,generate_sub_cpmk,generate_deskripsi,generate_metode,generate_referensi,generate_materi', 'context' => 'nullable|string']);
        $prompts = [
            'generate_cpmk' => 'Buatkan 5 CPMK (Capaian Pembelajaran Mata Kuliah) untuk mata kuliah ' . $rps->mataKuliah?->nama_mk . '. Format: daftar bernomor, singkat dan terukur.',
            'generate_sub_cpmk' => 'Buatkan Sub CPMK untuk mata kuliah ' . $rps->mataKuliah?->nama_mk . '. ' . $request->context,
            'generate_deskripsi' => 'Buatkan deskripsi singkat mata kuliah ' . $rps->mataKuliah?->nama_mk . ' yang akademis dan informatif (2-3 paragraf).',
            'generate_metode' => 'Rekomendasikan metode pembelajaran yang tepat untuk mata kuliah ' . $rps->mataKuliah?->nama_mk . ' (ceramah, diskusi, praktikum, dll).',
            'generate_referensi' => 'Rekomendasikan 5-10 referensi buku/jurnal terkini untuk mata kuliah ' . $rps->mataKuliah?->nama_mk . '.',
            'generate_materi' => 'Buatkan outline materi untuk 16 pertemuan mata kuliah ' . $rps->mataKuliah?->nama_mk . '.',
        ];
        $prompt = $prompts[$request->tipe];
        $apiKey = config('services.openai.key');
        $hasil = 'Fitur AI memerlukan konfigurasi OpenAI API Key. Tambahkan OPENAI_API_KEY di file .env Anda.';
        $model = 'gpt-3.5-turbo';

        if ($apiKey) {
            try {
                $response = Http::withToken($apiKey)->timeout(30)->post('https://api.openai.com/v1/chat/completions', [
                    'model' => $model,
                    'messages' => [
                        ['role' => 'system', 'content' => 'Kamu adalah asisten akademik yang membantu dosen membuat RPS (Rencana Pembelajaran Semester) di Indonesia.'],
                        ['role' => 'user', 'content' => $prompt],
                    ],
                    'max_tokens' => 1000,
                ]);
                $hasil = $response->json('choices.0.message.content') ?? 'Gagal mendapatkan respons dari AI.';
            } catch (\Exception $e) {
                $hasil = 'Terjadi kesalahan saat menghubungi AI. Silakan coba lagi.';
            }
        }

        $history = AiHistory::create([
            'user_id' => auth()->id(),
            'rps_id' => $rps->id,
            'tipe' => $request->tipe,
            'prompt' => $prompt,
            'hasil' => $hasil,
            'model' => $model,
        ]);

        return response()->json(['hasil' => $hasil, 'history_id' => $history->id]);
    }
}
