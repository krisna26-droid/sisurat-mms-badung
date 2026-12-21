<?php

namespace Tests\Feature;

use App\Models\JenisSurat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class AntarmukaDanLokalisasiTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $petugas;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        Storage::fake('local');

        $this->admin = User::where('username', 'admin')->firstOrFail();
        $this->petugas = User::where('username', 'petugas')->firstOrFail();
    }

    public function test_seluruh_halaman_utama_terbuka_sesuai_peran(): void
    {
        $halamanBersama = ['/dashboard', '/arsip', '/arsip?tipe=masuk', '/surat-keluar/ajukan', '/surat-masuk/catat', '/profil/password'];

        foreach ($halamanBersama as $url) {
            $this->actingAs($this->petugas)->get($url)->assertOk();
            $this->actingAs($this->admin)->get($url)->assertOk();
        }

        foreach (['/pengguna', '/pengguna/tambah', "/pengguna/{$this->petugas->id}/edit"] as $url) {
            $this->actingAs($this->admin)->get($url)->assertOk();
            $this->actingAs($this->petugas)->get($url)->assertForbidden();
        }
    }

    public function test_menu_navigasi_mengikuti_hak_akses(): void
    {
        $this->actingAs($this->admin)->get('/dashboard')->assertSee('Kelola Pengguna');
        $this->actingAs($this->petugas)->get('/dashboard')->assertDontSee('Kelola Pengguna');
    }

    public function test_paginasi_berbahasa_indonesia_tanpa_kunci_terjemahan_mentah(): void
    {
        $jenis = JenisSurat::firstOrFail();
        foreach (range(1, 12) as $i) {
            $this->actingAs($this->petugas)->post('/surat-keluar', [
                'token_pengajuan' => (string) Str::uuid(),
                'kategori' => 'internal',
                'jenis_surat_id' => $jenis->id,
                'tujuan' => 'Pekaseh Subak',
                'perihal' => "Perihal surat ke-{$i}",
            ]);
        }

        $this->actingAs($this->petugas)->get('/arsip')
            ->assertOk()
            ->assertSee('Menampilkan')
            ->assertSee('Berikutnya')
            ->assertDontSee('pagination.')
            ->assertDontSee('validation.');
    }

    public function test_halaman_tidak_ditemukan_dan_ditolak_berbahasa_indonesia(): void
    {
        $this->actingAs($this->admin)->get('/surat-keluar/999999')->assertNotFound()->assertSee('Tidak ditemukan');
        $this->actingAs($this->petugas)->get('/pengguna')->assertForbidden()->assertSee('Akses ditolak');
    }

    public function test_unggahan_melebihi_batas_server_menampilkan_halaman_413(): void
    {
        $this->actingAs($this->petugas)
            ->call('POST', '/surat-masuk', [], [], [], ['CONTENT_LENGTH' => (string) (1024 ** 3)])
            ->assertStatus(413)
            ->assertSee('Ukuran berkas terlalu besar');
    }

    public function test_pesan_validasi_bawaan_tidak_tampil_sebagai_kunci(): void
    {
        $this->actingAs($this->admin)
            ->post('/pengguna', [
                'nama' => 'Pengguna Baru',
                'username' => 'pengguna.baru',
                'role_id' => $this->petugas->role_id,
                'password' => 'hanyahuruf',
                'password_confirmation' => 'hanyahuruf',
            ])
            ->assertSessionHasErrors(['password' => 'Password harus mengandung minimal satu angka.']);
    }
}
