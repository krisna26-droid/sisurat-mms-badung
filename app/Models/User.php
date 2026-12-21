<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'role_id',
        'nama',
        'username',
        'password',
        'is_active',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected ?array $cachedPermissionSlugs = null;

    protected function casts(): array
    {
        return [
            'role_id' => 'integer',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function suratKeluarDiajukan(): HasMany
    {
        return $this->hasMany(SuratKeluar::class, 'diajukan_oleh');
    }

    public function suratMasukDicatat(): HasMany
    {
        return $this->hasMany(SuratMasuk::class, 'dicatat_oleh');
    }

    public function berkasDiunggah(): HasMany
    {
        return $this->hasMany(BerkasSurat::class, 'diunggah_oleh');
    }

    public function isAdmin(): bool
    {
        return $this->role?->slug === 'admin';
    }

    public function hasPermission(string $slug): bool
    {
        if ($this->cachedPermissionSlugs === null) {
            $this->loadMissing('role.permissions');
            $this->cachedPermissionSlugs = $this->role
                ? $this->role->permissions->pluck('slug')->all()
                : [];
        }

        return in_array($slug, $this->cachedPermissionSlugs, true);
    }

    /**
     * Inisial nama untuk avatar teks (mis. "Ni Kadek Sri" → "NK").
     */
    public function inisial(): string
    {
        $kata = preg_split('/\s+/', trim((string) $this->nama)) ?: [];

        return Str::upper(collect($kata)->filter()->take(2)->map(fn ($k) => Str::substr($k, 0, 1))->implode('')) ?: '?';
    }

    /**
     * Cabut seluruh sesi aktif pengguna dan ganti remember token, sehingga cookie
     * "Ingat saya" di perangkat lain tidak bisa dipakai untuk masuk kembali.
     *
     * @param  string|null  $kecualiSessionId  sesi yang dipertahankan (sesi saat ini)
     */
    public function cabutSemuaSesi(?string $kecualiSessionId = null): void
    {
        $this->forceFill(['remember_token' => Str::random(60)])->saveQuietly();

        $query = DB::table('sessions')->where('user_id', $this->id);

        if ($kecualiSessionId !== null) {
            $query->where('id', '!=', $kecualiSessionId);
        }

        $query->delete();
    }
}
