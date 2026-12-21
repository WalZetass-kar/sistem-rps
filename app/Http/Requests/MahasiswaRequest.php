<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MahasiswaRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $mhsId = $this->route('mahasiswa')?->id;
        return [
            'nim'            => ['required', 'string', 'max:20', Rule::unique('mahasiswa', 'nim')->ignore($mhsId)],
            'nama_mahasiswa' => ['required', 'string', 'max:255'],
            'prodi_id'       => ['required', 'exists:program_studi,id'],
            'angkatan'       => ['required', 'string', 'max:10'],
            'email'          => $this->isMethod('POST') ? ['required', 'email', 'unique:users,email'] : ['nullable'],
            'password'       => $this->isMethod('POST') ? ['required', 'string', 'min:8'] : ['nullable'],
        ];
    }
}
