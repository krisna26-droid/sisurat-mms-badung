<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

class BerkasSurat extends Model
{
    public const UPDATED_AT = null;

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
}
