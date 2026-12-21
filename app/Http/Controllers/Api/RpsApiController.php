<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\{Rps, ApiLog, ApiToken};
use Illuminate\Http\Request;

class RpsApiController extends Controller
{
    private function logRequest(Request $request, int $status, mixed $response): void
    {
        ApiLog::create([
            'endpoint' => $request->path(),
            'method' => $request->method(),
            'user_id' => auth()->id(),
            'ip_address' => $request->ip(),
            'status_code' => $status,
            'request_data' => $request->except(['token']),
            'response_data' => is_array($response) ? array_slice($response, 0, 5) : null,
        ]);
    }

    public function rps(Request $request)
    {
        $query = Rps::where('status', 'disetujui')->with(['mataKuliah', 'dosen', 'prodi']);
        if ($request->filled('prodi_id')) $query->where('prodi_id', $request->prodi_id);
        if ($request->filled('semester')) $query->where('semester', $request->semester);
        $data = $query->paginate(20);
        $this->logRequest($request, 200, $data->items());
        return response()->json([
            'success' => true,
            'data' => $data,
            'meta' => [
                'total' => $data->total(),
                'per_page' => $data->perPage(),
                'current_page' => $data->currentPage(),
            ],
        ]);
    }

    public function stats(Request $request)
    {
        $data = [
            'total_rps' => Rps::where('status', 'disetujui')->count(),
            'total_prodi' => \App\Models\ProgramStudi::count(),
            'total_dosen' => \App\Models\Dosen::count(),
            'total_mk' => \App\Models\MataKuliah::count(),
        ];
        $this->logRequest($request, 200, $data);
        return response()->json(['success' => true, 'data' => $data]);
    }
}
