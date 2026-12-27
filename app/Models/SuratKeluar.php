<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use LogicException;

class SuratKeluar extends Model
{
    public const STATUS_MENUNGGU = 'menunggu_unggahan';
    public const STATUS_TERARSIP = 'terarsip';
    public const STATUS_DIBATALKAN = 'dibatalkan';

    public const STATUS_LABEL = [
        self::STATUS_MENUNGGU => 'Menunggu Unggahan',
        self::STATUS_TERARSIP => 'Terarsip',
        self::STATUS_DIBATALKAN => 'Dibatalkan',
    ];

    /** Batas hari sebelum surat menunggu unggahan diberi penanda terlambat (PRD 5.6). */
    public const TENGGAT_UNGGAH_HARI = 7;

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
            'tahun' => 'integer',
            'no_urut' => 'integer',
            'jenis_surat_id' => 'integer',
            'diajukan_oleh' => 'integer',
            'dibatalkan_oleh' => 'integer',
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

    public function scopeMenungguUnggahan(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_MENUNGGU);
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

    public function statusLabel(): string
    {
        return self::STATUS_LABEL[$this->status] ?? ucfirst((string) $this->status);
    }

    public function isDibatalkan(): bool
    {
        return $this->status === self::STATUS_DIBATALKAN;
    }

    public function isMenungguUnggahan(): bool
    {
        return $this->status === self::STATUS_MENUNGGU;
    }

    /**
     * Surat terarsip tanpa berkas: catatan yang dipindahkan dari buku agenda manual.
     */
    public function isDariBukuAgenda(): bool
    {
        return $this->diarsipkan_pada !== null && $this->berkas->isEmpty();
    }

    /**
     * Surat bernomor yang belum diunggah berkasnya lebih dari batas tenggat.
     */
    public function lewatTenggatUnggah(): bool
    {
        return $this->isMenungguUnggahan()
            && $this->created_at !== null
            && $this->created_at->lt(now()->subDays(self::TENGGAT_UNGGAH_HARI));
    }
}
