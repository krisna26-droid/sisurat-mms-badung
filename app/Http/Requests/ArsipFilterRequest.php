<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ArsipFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tipe' => ['nullable', 'in:keluar,masuk'],
            'q' => ['nullable', 'string', 'max:100'],
            'kategori' => ['nullable', 'in:internal,eksternal'],
            'jenis_surat_id' => ['nullable', 'integer', 'exists:jenis_surat,id'],
            'status' => ['nullable', 'in:menunggu_unggahan,terarsip,dibatalkan'],
            'tanggal_awal' => ['nullable', 'date'],
            'tanggal_akhir' => ['nullable', 'date', 'after_or_equal:tanggal_awal'],
        ];
    }

    public function messages(): array
    {
        return [
            'q.max' => 'Kata kunci pencarian maksimal 100 karakter.',
            'tanggal_akhir.after_or_equal' => 'Tanggal akhir tidak boleh lebih awal dari tanggal awal.',
        ];
    }
}
