<?php

namespace App\Http\Requests;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSuratMasukRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('surat-masuk.catat') ?? false;
    }

    protected function prepareForValidation(): void
    {
        $keterangan = $this->input('keterangan');

        $this->merge([
            'nomor_surat_asal' => trim((string) $this->input('nomor_surat_asal')),
            'pengirim' => trim((string) $this->input('pengirim')),
            'perihal' => trim((string) $this->input('perihal')),
            'keterangan' => $keterangan !== null && trim((string)$keterangan) !== ''
                ? trim((string) $keterangan)
                : null,
        ]);
    }

    public function rules(): array
    {
        $zonaWaktu = (string) config('penomoran.zona_waktu', 'Asia/Makassar');
        $hariIni = Carbon::now($zonaWaktu)->toDateString();

        return [
            'nomor_surat_asal' => ['required', 'string', 'max:100'],
            'pengirim' => ['required', 'string', 'min:3', 'max:255'],
            'kategori' => ['required', 'in:internal,eksternal'],
            'jenis_surat_id' => [
                'nullable',
                Rule::exists('jenis_surat', 'id')->where('is_active', true),
            ],
            'perihal' => ['required', 'string', 'min:5', 'max:255'],
            'tanggal_surat' => ['required', 'date', 'before_or_equal:tanggal_diterima'],
            'tanggal_diterima' => ['required', 'date', "before_or_equal:{$hariIni}"],
            'keterangan' => ['nullable', 'string', 'max:1000'],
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
            'nomor_surat_asal.required' => 'Nomor surat asal wajib diisi.',
            'nomor_surat_asal.max' => 'Nomor surat asal maksimal 100 karakter.',
            'pengirim.required' => 'Pengirim surat wajib diisi.',
            'pengirim.min' => 'Pengirim surat minimal 3 karakter.',
            'pengirim.max' => 'Pengirim surat maksimal 255 karakter.',
            'kategori.required' => 'Kategori surat wajib dipilih.',
            'kategori.in' => 'Kategori surat harus Internal atau Eksternal.',
            'jenis_surat_id.exists' => 'Jenis surat tidak tersedia atau tidak aktif.',
            'perihal.required' => 'Perihal surat wajib diisi.',
            'perihal.min' => 'Perihal surat minimal 5 karakter.',
            'perihal.max' => 'Perihal surat maksimal 255 karakter.',
            'tanggal_surat.required' => 'Tanggal surat wajib diisi.',
            'tanggal_surat.before_or_equal' => 'Tanggal surat tidak boleh lebih baru dari tanggal diterima.',
            'tanggal_diterima.required' => 'Tanggal diterima wajib diisi.',
            'tanggal_diterima.before_or_equal' => 'Tanggal diterima tidak boleh melebihi hari ini.',
            'keterangan.max' => 'Keterangan maksimal 1.000 karakter.',
            'berkas.required' => 'Minimal 1 berkas surat masuk wajib diunggah.',
            'berkas.min' => 'Minimal 1 berkas surat masuk wajib diunggah.',
            'berkas.max' => 'Maksimal 5 berkas per surat.',
            'berkas.*.mimetypes' => 'Tipe berkas harus PDF, JPG/JPEG, atau PNG.',
            'berkas.*.max' => 'Ukuran setiap berkas maksimal 5 MB.',
        ];
    }
}
