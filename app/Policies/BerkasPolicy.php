<?php

namespace App\Policies;

use App\Models\BerkasSurat;
use App\Models\User;

class BerkasPolicy
{
    public function akses(User $user, BerkasSurat $berkasSurat): bool
    {
        return $user->can('berkas.akses');
    }
}
