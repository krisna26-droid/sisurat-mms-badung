<?php

namespace App\Policies;

use App\Models\SuratKeluar;
use App\Models\User;

class SuratKeluarPolicy
{
    /**
     * Proposal 1.5.1 g: seluruh pengguna dapat mengunggah dokumen surat keluar.
     * Berkas hanya bisa diunggah sekali, selama surat masih menunggu unggahan; pengunggahnya tercatat.
     */
    public function unggah(User $user, SuratKeluar $suratKeluar): bool
    {
        return $user->can('surat-keluar.unggah')
            && $suratKeluar->status === SuratKeluar::STATUS_MENUNGGU;
    }

    public function batalkan(User $user, SuratKeluar $suratKeluar): bool
    {
        return $user->can('surat.batalkan')
            && $suratKeluar->status !== SuratKeluar::STATUS_DIBATALKAN;
    }
}
