<?php

namespace App\Policies;

use App\Models\SuratKeluar;
use App\Models\User;

class SuratKeluarPolicy
{
    public function unggah(User $user, SuratKeluar $suratKeluar): bool
    {
        if (! $user->can('surat-keluar.unggah')) {
            return false;
        }

        if ($suratKeluar->status !== SuratKeluar::STATUS_MENUNGGU) {
            return false;
        }

        return $user->isAdmin() || (int) $suratKeluar->diajukan_oleh === (int) $user->id;
    }

    public function batalkan(User $user, SuratKeluar $suratKeluar): bool
    {
        return $user->can('surat.batalkan')
            && $suratKeluar->status !== SuratKeluar::STATUS_DIBATALKAN;
    }
}
