<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UnggahBerkasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('surat-keluar.unggah') ?? false;
    }

    public function rules(): array
    {
        return [
            'berkas' => ['required', 'array', 'min:1', 'max:5'],
            'berkas.*' => [
                'required',
                'file',
                'mimetypes:application/pdf,image/jpeg,image/png',
                'max:5120',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'berkas.required' => 'Pilih minimal 1 berkas surat untuk diunggah.',
            'berkas.min' => 'Pilih minimal 1 berkas surat untuk diunggah.',
            'berkas.max' => 'Maksimal 5 berkas per surat.',
            'berkas.*.required' => 'Berkas tidak valid.',
            'berkas.*.file' => 'Berkas gagal diunggah.',
            'berkas.*.mimetypes' => 'Tipe berkas harus PDF, JPG/JPEG, atau PNG.',
            'berkas.*.max' => 'Ukuran setiap berkas maksimal 5 MB.',
        ];
    }
}
