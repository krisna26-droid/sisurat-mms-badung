<?php

namespace App\Policies;

use App\Models\SuratMasuk;
use App\Models\User;

class SuratMasukPolicy
{
    public function batalkan(User $user, SuratMasuk $suratMasuk): bool
    {
        return $user->can('surat.batalkan')
            && $suratMasuk->status !== SuratMasuk::STATUS_DIBATALKAN;
    }
}
