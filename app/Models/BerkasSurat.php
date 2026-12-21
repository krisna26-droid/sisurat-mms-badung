<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

class BerkasSurat extends Model
{
    public const UPDATED_AT = null;

    /** MIME yang diizinkan (dicek dari isi biner berkas, bukan ekstensi). */
    public const MIME_DIIZINKAN = ['application/pdf', 'image/jpeg', 'image/png'];

    public const MAKS_BERKAS = 5;

    public const MAKS_UKURAN_KB = 5120;

    protected $table = 'berkas_surat';

    protected $fillable = [
        'surat_keluar_id',
        'surat_masuk_id',
        'nama_asli',
        'path',
        'mime_type',
        'ukuran_byte',
        'hash_sha256',
        'diunggah_oleh',
    ];

    protected function casts(): array
    {
        return [
            'surat_keluar_id' => 'integer',
            'surat_masuk_id' => 'integer',
            'ukuran_byte' => 'integer',
            'diunggah_oleh' => 'integer',
            'created_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $berkas): void {
            $punyaKeluar = $berkas->surat_keluar_id !== null;
            $punyaMasuk = $berkas->surat_masuk_id !== null;

            if ($punyaKeluar === $punyaMasuk) {
                throw new LogicException('Berkas surat harus terhubung ke tepat satu surat keluar atau surat masuk.');
            }
        });

        static::updating(function (): void {
            throw new LogicException('Berkas surat yang sudah tersimpan tidak dapat diubah.');
        });

        static::deleting(function (): void {
            throw new LogicException('Berkas surat yang sudah tersimpan tidak dapat dihapus.');
        });
    }

    public function suratKeluar(): BelongsTo
    {
        return $this->belongsTo(SuratKeluar::class);
    }

    public function suratMasuk(): BelongsTo
    {
        return $this->belongsTo(SuratMasuk::class);
    }

    public function pengunggah(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diunggah_oleh');
    }

    public function isPdf(): bool
    {
        return $this->mime_type === 'application/pdf';
    }

    public function labelTipe(): string
    {
        return match ($this->mime_type) {
            'application/pdf' => 'PDF',
            'image/jpeg' => 'JPG',
            'image/png' => 'PNG',
            default => strtoupper((string) str($this->mime_type)->afterLast('/')),
        };
    }

    public function ukuranTerbaca(): string
    {
        $byte = (int) $this->ukuran_byte;

        if ($byte >= 1048576) {
            return number_format($byte / 1048576, 1, ',', '.') . ' MB';
        }

        return number_format(max($byte, 1) / 1024, 0, ',', '.') . ' KB';
    }
}
