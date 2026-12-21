<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DosenRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $dosenId = $this->route('dosen')?->id;
        return [
            'nidn'       => ['required', 'string', 'max:20', Rule::unique('dosen', 'nidn')->ignore($dosenId)],
            'nama_dosen' => ['required', 'string', 'max:255'],
            'gelar'      => ['nullable', 'string', 'max:100'],
            'prodi_id'   => ['required', 'exists:program_studi,id'],
            // User fields (only on create)
            'email'      => $this->isMethod('POST') ? ['required', 'email', 'unique:users,email'] : ['nullable'],
            'password'   => $this->isMethod('POST') ? ['required', 'string', 'min:8'] : ['nullable'],
        ];
    }
}
