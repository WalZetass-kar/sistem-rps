<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $userId = $this->route('user')?->id;
        return [
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', Rule::unique('users', 'email')->ignore($userId)],
            'password' => [$this->isMethod('POST') ? 'required' : 'nullable', 'string', 'min:8', 'confirmed'],
            'role'     => ['required', Rule::in(['super_admin', 'admin_prodi', 'dosen', 'mahasiswa'])],
            'prodi_id' => ['nullable', 'exists:program_studi,id'],
            'status'   => ['required', Rule::in(['aktif', 'nonaktif'])],
        ];
    }
}
