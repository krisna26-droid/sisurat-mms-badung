<?php

namespace App\Http\Controllers;

use App\Http\Requests\ResetPasswordPenggunaRequest;
use App\Http\Requests\StorePenggunaRequest;
use App\Http\Requests\UpdatePenggunaRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PenggunaController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $users = User::with('role')
            ->when($q !== '', function ($query) use ($q): void {
                $query->where(function ($sub) use ($q): void {
                    $sub->where('nama', 'like', "%{$q}%")
                        ->orWhere('username', 'like', "%{$q}%");
                });
            })
            ->orderByDesc('is_active')
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('pengguna.index', [
            'users' => $users,
            'q' => $q,
        ]);
    }

    public function create(): View
    {
        return view('pengguna.form', [
            'pengguna' => new User(),
            'roles' => Role::orderBy('nama')->get(),
            'isEdit' => false,
        ]);
    }

    public function store(StorePenggunaRequest $request): RedirectResponse
    {
        User::create([
            'nama' => $request->string('nama')->toString(),
            'username' => $request->string('username')->toString(),
            'role_id' => $request->integer('role_id'),
            'password' => $request->string('password')->toString(),
            'is_active' => true,
        ]);

        return redirect()
            ->route('pengguna.index')
            ->with('status', 'Akun pengguna berhasil ditambahkan.');
    }

    public function edit(User $pengguna): View
    {
        return view('pengguna.form', [
            'pengguna' => $pengguna->load('role'),
            'roles' => Role::orderBy('nama')->get(),
            'isEdit' => true,
        ]);
    }

    public function update(UpdatePenggunaRequest $request, User $pengguna): RedirectResponse
    {
        $roleBaru = Role::findOrFail($request->integer('role_id'));
        $sedangTurunDariAdmin = $pengguna->isAdmin() && $roleBaru->slug !== 'admin';

        if ($sedangTurunDariAdmin) {
            if ($pengguna->id === $request->user()->id) {
                return back()
                    ->withInput()
                    ->with('error', 'Anda tidak dapat menurunkan peran akun Anda sendiri.');
            }

            if ($pengguna->is_active && $this->jumlahAdminAktif() <= 1) {
                return back()
                    ->withInput()
                    ->with('error', 'Sistem harus memiliki minimal satu Administrator aktif.');
            }
        }

        $pengguna->update([
            'nama' => $request->string('nama')->toString(),
            'role_id' => $roleBaru->id,
        ]);

        return redirect()
            ->route('pengguna.index')
            ->with('status', "Data akun {$pengguna->username} berhasil diperbarui.");
    }

    public function toggleStatus(Request $request, User $pengguna): RedirectResponse
    {
        if ($pengguna->is_active) {
            if ($pengguna->id === $request->user()->id) {
                return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
            }

            if ($pengguna->isAdmin() && $this->jumlahAdminAktif() <= 1) {
                return back()->with('error', 'Administrator aktif terakhir tidak dapat dinonaktifkan.');
            }

            $pengguna->update(['is_active' => false]);
            DB::table('sessions')->where('user_id', $pengguna->id)->delete();

            return back()->with('status', "Akun {$pengguna->username} berhasil dinonaktifkan.");
        }

        $pengguna->update(['is_active' => true]);

        return back()->with('status', "Akun {$pengguna->username} berhasil diaktifkan kembali.");
    }

    public function resetPassword(ResetPasswordPenggunaRequest $request, User $pengguna): RedirectResponse
    {
        $pengguna->update([
            'password' => $request->string('password')->toString(),
        ]);

        // Akhiri seluruh sesi aktif milik pengguna tersebut (FR-04 / K-16)
        DB::table('sessions')->where('user_id', $pengguna->id)->delete();

        return back()->with('status', "Password akun {$pengguna->username} berhasil direset.");
    }

    private function jumlahAdminAktif(): int
    {
        return User::where('is_active', true)
            ->whereHas('role', fn($query) => $query->where('slug', 'admin'))
            ->count();
    }
}
