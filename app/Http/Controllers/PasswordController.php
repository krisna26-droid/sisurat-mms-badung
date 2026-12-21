<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdatePasswordRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PasswordController extends Controller
{
    public function edit(): View
    {
        return view('profil.password');
    }

    public function update(UpdatePasswordRequest $request): RedirectResponse
    {
        $user = $request->user();
        $pakaiIngatSaya = $request->hasCookie(Auth::guard()->getRecallerName());

        $user->update([
            'password' => $request->string('password_baru')->toString(),
        ]);

        // FR-13: akhiri sesi di perangkat lain, termasuk yang masuk lewat cookie "Ingat saya".
        $user->cabutSemuaSesi($request->session()->getId());

        // Perangkat saat ini tetap masuk (ID sesi diperbarui); cookie "Ingat saya" ikut memakai token baru.
        Auth::login($user, $pakaiIngatSaya);

        return redirect()
            ->route('profil.password.edit')
            ->with('status', 'Password berhasil diperbarui. Sesi di perangkat lain telah diakhiri.');
    }
}
