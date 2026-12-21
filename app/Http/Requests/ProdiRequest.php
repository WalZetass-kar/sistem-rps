<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProdiRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $id = $this->route('prodi')?->id;
        return [
            'kode_prodi' => ['required', 'string', 'max:20', Rule::unique('program_studi', 'kode_prodi')->ignore($id)],
            'nama_prodi' => ['required', 'string', 'max:255'],
            'jenjang'    => ['required', Rule::in(['D1', 'D2', 'D3', 'D4', 'S1', 'S2'])],
        ];
    }
}
