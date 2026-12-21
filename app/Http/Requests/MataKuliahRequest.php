<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MataKuliahRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $id = $this->route('mata_kuliah')?->id;
        return [
            'kode_mk'  => ['required', 'string', 'max:20', Rule::unique('mata_kuliah', 'kode_mk')->ignore($id)],
            'nama_mk'  => ['required', 'string', 'max:255'],
            'sks'      => ['required', 'integer', 'min:1', 'max:6'],
            'semester' => ['required', 'integer', 'min:1', 'max:8'],
            'prodi_id' => ['required', 'exists:program_studi,id'],
        ];
    }
}
