<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use LogicException;

class SuratMasuk extends Model
{
    public const STATUS_TERARSIP = 'terarsip';
    public const STATUS_DIBATALKAN = 'dibatalkan';

    public const STATUS_LABEL = [
        self::STATUS_TERARSIP => 'Terarsip',
        self::STATUS_DIBATALKAN => 'Dibatalkan',
    ];

    protected $table = 'surat_masuk';

    protected $fillable = [
        'nomor_surat_asal',
        'pengirim',
        'kategori',
        'jenis_surat_id',
        'perihal',
        'tanggal_surat',
        'tanggal_diterima',
        'keterangan',
        'status',
        'dicatat_oleh',
        'dibatalkan_oleh',
        'dibatalkan_pada',
        'alasan_batal',
    ];

    protected function casts(): array
    {
        return [
            'jenis_surat_id' => 'integer',
            'dicatat_oleh' => 'integer',
            'dibatalkan_oleh' => 'integer',
            'tanggal_surat' => 'date',
            'tanggal_diterima' => 'date',
            'dibatalkan_pada' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::deleting(function (): void {
            throw new LogicException('Data surat masuk yang sudah tersimpan tidak dapat dihapus.');
        });

        static::updating(function (self $surat): void {
            $kolomDiizinkan = [
                'status',
                'dibatalkan_oleh',
                'dibatalkan_pada',
                'alasan_batal',
                'updated_at',
            ];

            $kolomBerubah = array_keys($surat->getDirty());
            if (array_diff($kolomBerubah, $kolomDiizinkan) !== []) {
                throw new LogicException('Data surat masuk yang sudah tersimpan tidak dapat diubah.');
            }

            if ($surat->getOriginal('status') !== self::STATUS_TERARSIP || $surat->status !== self::STATUS_DIBATALKAN) {
                throw new LogicException('Perubahan status surat masuk tidak diizinkan.');
            }
        });
    }

    public function jenisSurat(): BelongsTo
    {
        return $this->belongsTo(JenisSurat::class);
    }

    public function pencatat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dicatat_oleh');
    }

    public function pembatal(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibatalkan_oleh');
    }

    public function berkas(): HasMany
    {
        return $this->hasMany(BerkasSurat::class, 'surat_masuk_id');
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABEL[$this->status] ?? ucfirst((string) $this->status);
    }

    public function isDibatalkan(): bool
    {
        return $this->status === self::STATUS_DIBATALKAN;
    }
}
