<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RpsRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $rpsId = $this->route('rps')?->id;
        return [
            'mata_kuliah_id'      => ['required', 'exists:mata_kuliah,id'],
            'tahun_akademik'      => ['required', 'string', 'max:20'],
            'semester'            => ['required', 'integer', 'min:1', 'max:8'],
            'deskripsi'           => ['nullable', 'string'],
            'cpl'                 => ['nullable', 'string'],
            'cpmk'                => ['nullable', 'string'],
            'sub_cpmk'            => ['nullable', 'string'],
            'bahan_kajian'        => ['nullable', 'string'],
            'metode_pembelajaran' => ['nullable', 'string'],
            'media_pembelajaran'  => ['nullable', 'string'],
            'pengalaman_belajar'  => ['nullable', 'string'],
            'kriteria_penilaian'  => ['nullable', 'string'],
            'bobot_penilaian'     => ['nullable', 'string'],
            'referensi_utama'     => ['nullable', 'string'],
            'referensi_pendukung' => ['nullable', 'string'],
            // Detail pertemuan
            'details'                    => ['required', 'array', 'size:16'],
            'details.*.kemampuan_akhir'  => ['nullable', 'string'],
            'details.*.materi'           => ['nullable', 'string'],
            'details.*.metode'           => ['nullable', 'string', 'max:255'],
            'details.*.waktu'            => ['nullable', 'string', 'max:100'],
            'details.*.pengalaman_belajar' => ['nullable', 'string'],
            'details.*.indikator'        => ['nullable', 'string'],
            'details.*.kriteria'         => ['nullable', 'string'],
            'details.*.bobot'            => ['nullable', 'numeric', 'min:0', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'mata_kuliah_id.required' => 'Mata kuliah wajib dipilih.',
            'tahun_akademik.required' => 'Tahun akademik wajib diisi.',
            'semester.required'       => 'Semester wajib diisi.',
            'details.required'        => 'Detail pertemuan wajib diisi.',
            'details.size'            => 'Harus ada tepat 16 pertemuan.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($v) {
            $details = $this->input('details', []);
            $total = collect($details)->sum(fn($d) => (float)($d['bobot'] ?? 0));
            if ($total > 0 && abs($total - 100) > 0.01) {
                $v->errors()->add('details', "Total bobot nilai harus 100%. Saat ini: {$total}%");
            }
        });
    }
}
