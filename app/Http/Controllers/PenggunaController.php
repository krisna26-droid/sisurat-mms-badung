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
        $status = (string) $request->query('status', '');

        $users = User::with('role')
            ->when($q !== '', function ($query) use ($q): void {
                $like = '%' . addcslashes($q, '\\%_') . '%';
                $query->where(function ($sub) use ($like): void {
                    $sub->where('nama', 'like', $like)
                        ->orWhere('username', 'like', $like);
                });
            })
            ->when(in_array($status, ['aktif', 'nonaktif'], true), fn ($query) => $query->where('is_active', $status === 'aktif'))
            ->orderByDesc('is_active')
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('pengguna.index', [
            'users' => $users,
            'q' => $q,
            'status' => $status,
            'totalAktif' => User::where('is_active', true)->count(),
            'totalNonaktif' => User::where('is_active', false)->count(),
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
        $pengguna = User::create([
            'nama' => $request->string('nama')->toString(),
            'username' => $request->string('username')->toString(),
            'role_id' => $request->integer('role_id'),
            'password' => $request->string('password')->toString(),
            'is_active' => true,
        ]);

        return redirect()
            ->route('pengguna.index')
            ->with('status', "Akun {$pengguna->username} berhasil ditambahkan.");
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

        $hasil = DB::transaction(function () use ($request, $pengguna, $roleBaru): ?string {
            $sedangTurunDariAdmin = $pengguna->isAdmin() && $roleBaru->slug !== 'admin';

            if ($sedangTurunDariAdmin) {
                if ($pengguna->id === $request->user()->id) {
                    return 'Anda tidak dapat menurunkan peran akun Anda sendiri.';
                }

                if ($pengguna->is_active && $this->jumlahAdminAktifTerkunci() <= 1) {
                    return 'Sistem harus memiliki minimal satu Administrator aktif.';
                }
            }

            $pengguna->update([
                'nama' => $request->string('nama')->toString(),
                'role_id' => $roleBaru->id,
            ]);

            return null;
        });

        if ($hasil !== null) {
            return back()->withInput()->with('error', $hasil);
        }

        return redirect()
            ->route('pengguna.index')
            ->with('status', "Data akun {$pengguna->username} berhasil diperbarui.");
    }

    public function toggleStatus(Request $request, User $pengguna): RedirectResponse
    {
        if (! $pengguna->is_active) {
            $pengguna->update(['is_active' => true]);

            return back()->with('status', "Akun {$pengguna->username} berhasil diaktifkan kembali.");
        }

        if ($pengguna->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $galat = DB::transaction(function () use ($pengguna): ?string {
            if ($pengguna->isAdmin() && $this->jumlahAdminAktifTerkunci() <= 1) {
                return 'Administrator aktif terakhir tidak dapat dinonaktifkan.';
            }

            $pengguna->update(['is_active' => false]);

            return null;
        });

        if ($galat !== null) {
            return back()->with('error', $galat);
        }

        $pengguna->cabutSemuaSesi();

        return back()->with('status', "Akun {$pengguna->username} berhasil dinonaktifkan dan seluruh sesinya diakhiri.");
    }

    public function resetPassword(ResetPasswordPenggunaRequest $request, User $pengguna): RedirectResponse
    {
        if ($pengguna->id === $request->user()->id) {
            return back()->with('error', 'Untuk akun sendiri, gunakan menu Ganti Password agar password lama diverifikasi.');
        }

        $pengguna->update([
            'password' => $request->string('password')->toString(),
        ]);

        // FR-04 / K-16: akhiri seluruh sesi aktif dan cookie "Ingat saya" milik pengguna tersebut.
        $pengguna->cabutSemuaSesi();

        return back()->with('status', "Password akun {$pengguna->username} berhasil direset. Seluruh sesinya telah diakhiri.");
    }

    /**
     * Hitung Administrator aktif sambil mengunci barisnya agar dua permintaan bersamaan
     * tidak sama-sama lolos pemeriksaan "admin aktif terakhir".
     */
    private function jumlahAdminAktifTerkunci(): int
    {
        return User::where('is_active', true)
            ->whereHas('role', fn ($query) => $query->where('slug', 'admin'))
            ->lockForUpdate()
            ->get(['id'])
            ->count();
    }
}
