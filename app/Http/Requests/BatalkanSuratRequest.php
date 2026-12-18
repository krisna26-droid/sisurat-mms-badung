<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BatalkanSuratRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('surat.batalkan') ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'alasan_batal' => trim((string) $this->input('alasan_batal')),
        ]);
    }

    public function rules(): array
    {
        return [
            'alasan_batal' => ['required', 'string', 'min:10', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'alasan_batal.required' => 'Alasan pembatalan wajib diisi.',
            'alasan_batal.min' => 'Alasan pembatalan minimal 10 karakter.',
            'alasan_batal.max' => 'Alasan pembatalan maksimal 500 karakter.',
        ];
    }
}
