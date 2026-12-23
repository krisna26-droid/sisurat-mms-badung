<?php

namespace App\Http\Controllers;

use App\Services\NomorSuratService;
use Illuminate\View\View;

/**
 * Halaman pembuka publik. Pengguna yang sudah masuk diarahkan ke dashboard oleh middleware "guest".
 */
class BerandaController extends Controller
{
    public function __invoke(NomorSuratService $nomorSuratService): View
    {
        $bagian = $nomorSuratService->contohBagianNomor();

        return view('welcome', [
            'bagianNomor' => $bagian,
            'contohNomor' => implode('/', array_column($bagian, 'nilai')),
        ]);
    }
}
