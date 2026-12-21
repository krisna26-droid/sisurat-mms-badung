<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Operasi surat ditolak karena aturan bisnis (mis. berkas sudah diunggah oleh pengguna lain).
 * Pesannya aman ditampilkan langsung kepada pengguna.
 */
class OperasiSuratDitolak extends RuntimeException
{
}
