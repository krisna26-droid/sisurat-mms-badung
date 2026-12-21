<?php

namespace App\Http\Requests;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSuratKeluarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('nomor.ajukan') ?? false;
    }

    protected function prepareForValidation(): void
    {
        $keterangan = $this->input('keterangan');

        $this->merge([
            'perihal' => trim((string) $this->input('perihal')),
            'tujuan' => trim((string) $this->input('tujuan')),
            'keterangan' => $keterangan !== null && trim((string) $keterangan) !== ''
                ? trim((string) $keterangan)
                : null,
        ]);
    }

    public function rules(): array
    {
        [$awalBulan, $akhirBulan] = self::rentangTanggalSurat();

        return [
            'token_pengajuan' => ['required', 'uuid'],
            'kategori' => ['required', 'in:internal,eksternal'],
            'jenis_surat_id' => [
                'required',
                Rule::exists('jenis_surat', 'id')->where('is_active', true),
            ],
            'perihal' => ['required', 'string', 'min:5', 'max:255'],
            'tujuan' => ['required', 'string', 'min:3', 'max:255'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
            // Buku agenda: tanggal surat boleh berbeda dari tanggal ambil nomor, tetapi selalu di bulan yang sama.
            'tanggal_surat' => [
                'nullable',
                'date_format:Y-m-d',
                'after_or_equal:' . $awalBulan->toDateString(),
                'before_or_equal:' . $akhirBulan->toDateString(),
            ],
        ];
    }

    /**
     * Rentang tanggal surat yang diizinkan: bulan berjalan (WITA), sama dengan bulan romawi pada nomor.
     *
     * @return array{0: Carbon, 1: Carbon}
     */
    public static function rentangTanggalSurat(): array
    {
        $sekarang = Carbon::now((string) config('penomoran.zona_waktu', 'Asia/Makassar'));

        return [$sekarang->copy()->startOfMonth(), $sekarang->copy()->endOfMonth()];
    }

    public function messages(): array
    {
        return [
            'token_pengajuan.required' => 'Token pengajuan tidak valid. Silakan muat ulang halaman.',
            'token_pengajuan.uuid' => 'Token pengajuan tidak valid. Silakan muat ulang halaman.',
            'kategori.required' => 'Kategori surat wajib dipilih.',
            'kategori.in' => 'Kategori surat harus Internal atau Eksternal.',
            'jenis_surat_id.required' => 'Jenis surat wajib dipilih.',
            'jenis_surat_id.exists' => 'Jenis surat tidak tersedia atau tidak aktif.',
            'perihal.required' => 'Perihal surat wajib diisi.',
            'perihal.min' => 'Perihal surat minimal 5 karakter.',
            'perihal.max' => 'Perihal surat maksimal 255 karakter.',
            'tujuan.required' => 'Tujuan surat wajib diisi.',
            'tujuan.min' => 'Tujuan surat minimal 3 karakter.',
            'tujuan.max' => 'Tujuan surat maksimal 255 karakter.',
            'keterangan.max' => 'Keterangan maksimal 1.000 karakter.',
            'tanggal_surat.date_format' => 'Format tanggal surat tidak valid.',
            'tanggal_surat.after_or_equal' => 'Tanggal surat harus di bulan yang sama dengan pengambilan nomor.',
            'tanggal_surat.before_or_equal' => 'Tanggal surat harus di bulan yang sama dengan pengambilan nomor.',
        ];
    }
}
