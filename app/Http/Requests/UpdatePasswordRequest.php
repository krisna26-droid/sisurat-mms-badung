<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class UpdatePasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('profil.password') ?? false;
    }

    public function rules(): array
    {
        return [
            'password_saat_ini' => ['required', 'string', 'current_password'],
            'password_baru' => [
                'required',
                'string',
                'different:password_saat_ini',
                'confirmed',
                Password::min(8)->letters()->numbers(),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'password_saat_ini.required' => 'Password saat ini wajib diisi.',
            'password_saat_ini.current_password' => 'Password saat ini tidak sesuai.',
            'password_baru.required' => 'Password baru wajib diisi.',
            'password_baru.different' => 'Password baru harus berbeda dari password saat ini.',
            'password_baru.confirmed' => 'Konfirmasi password baru tidak sama.',
            'password_baru.min' => 'Password baru minimal 8 karakter.',
        ];
    }
}
