<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use LogicException;

class SuratKeluar extends Model
{
    public const STATUS_MENUNGGU = 'menunggu_unggahan';
    public const STATUS_TERARSIP = 'terarsip';
    public const STATUS_DIBATALKAN = 'dibatalkan';

    protected $table = 'surat_keluar';

    protected $fillable = [
        'token_pengajuan',
        'lingkup',
        'tahun',
        'no_urut',
        'nomor_surat',
        'kategori',
        'jenis_surat_id',
        'perihal',
        'tujuan',
        'tanggal_surat',
        'keterangan',
        'status',
        'diajukan_oleh',
        'diarsipkan_pada',
        'dibatalkan_oleh',
        'dibatalkan_pada',
        'alasan_batal',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_surat' => 'date',
            'diarsipkan_pada' => 'datetime',
            'dibatalkan_pada' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::deleting(function (): void {
            throw new LogicException('Data surat keluar yang sudah tersimpan tidak dapat dihapus.');
        });

        static::updating(function (self $surat): void {
            $kolomDiizinkan = [
                'status',
                'diarsipkan_pada',
                'dibatalkan_oleh',
                'dibatalkan_pada',
                'alasan_batal',
                'updated_at',
            ];

            $kolomBerubah = array_keys($surat->getDirty());
            if (array_diff($kolomBerubah, $kolomDiizinkan) !== []) {
                throw new LogicException('Data nomor dan isi surat keluar tidak dapat diubah.');
            }

            $statusLama = $surat->getOriginal('status');
            $statusBaru = $surat->status;

            $transisiValid = ($statusLama === self::STATUS_MENUNGGU && $statusBaru === self::STATUS_TERARSIP)
                || (in_array($statusLama, [self::STATUS_MENUNGGU, self::STATUS_TERARSIP], true) && $statusBaru === self::STATUS_DIBATALKAN);

            if (! $transisiValid) {
                throw new LogicException("Transisi status surat keluar dari {$statusLama} ke {$statusBaru} tidak diizinkan.");
            }
        });
    }

    public function jenisSurat(): BelongsTo
    {
        return $this->belongsTo(JenisSurat::class);
    }

    public function pengaju(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diajukan_oleh');
    }

    public function pembatal(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibatalkan_oleh');
    }

    public function berkas(): HasMany
    {
        return $this->hasMany(BerkasSurat::class, 'surat_keluar_id');
    }
    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
