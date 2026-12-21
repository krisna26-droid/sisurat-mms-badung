<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class KeamananSesiDanPenggunaTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $petugas;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        $this->admin = User::where('username', 'admin')->firstOrFail();
        $this->petugas = User::where('username', 'petugas')->firstOrFail();
    }

    private function buatSesi(User $user, string $id): void
    {
        DB::table('sessions')->insert([
            'id' => $id,
            'user_id' => $user->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'test',
            'payload' => base64_encode('a:0:{}'),
            'last_activity' => time(),
        ]);
    }

    public function test_tamu_yang_membuka_menu_pengguna_diarahkan_ke_login(): void
    {
        $this->get('/pengguna')->assertRedirect('/login');
        $this->get('/pengguna/tambah')->assertRedirect('/login');
    }

    public function test_halaman_terautentikasi_mengirim_header_keamanan(): void
    {
        $this->actingAs($this->admin)
            ->get('/pengguna')
            ->assertOk()
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow');

        $this->get('/login')->assertHeader('X-Frame-Options', 'SAMEORIGIN');
    }

    public function test_reset_password_oleh_admin_mencabut_sesi_dan_cookie_ingat_saya(): void
    {
        $this->petugas->forceFill(['remember_token' => 'token-lama'])->save();
        $this->buatSesi($this->petugas, 'sesi-petugas-hp');

        $this->actingAs($this->admin)
            ->patch("/pengguna/{$this->petugas->id}/reset-password", [
                'password' => 'PasswordBaru123',
                'password_confirmation' => 'PasswordBaru123',
            ])
            ->assertSessionHas('status');

        $this->petugas->refresh();
        $this->assertTrue(Hash::check('PasswordBaru123', $this->petugas->password));
        $this->assertNotSame('token-lama', $this->petugas->remember_token);
        $this->assertSame(0, DB::table('sessions')->where('user_id', $this->petugas->id)->count());
    }

    public function test_admin_tidak_bisa_mereset_password_sendiri_lewat_menu_pengguna(): void
    {
        $this->actingAs($this->admin)
            ->patch("/pengguna/{$this->admin->id}/reset-password", [
                'password' => 'PasswordBaru123',
                'password_confirmation' => 'PasswordBaru123',
            ])
            ->assertSessionHas('error');

        $this->assertTrue(Hash::check('Admin1234', $this->admin->fresh()->password));
    }

    public function test_ganti_password_sendiri_mencabut_sesi_lain_dan_memutar_remember_token(): void
    {
        $this->petugas->forceFill(['remember_token' => 'token-lama'])->save();
        $this->buatSesi($this->petugas, 'sesi-perangkat-lain');

        $this->actingAs($this->petugas)
            ->put('/profil/password', [
                'password_saat_ini' => 'Petugas1234',
                'password_baru' => 'GantiSendiri99',
                'password_baru_confirmation' => 'GantiSendiri99',
            ])
            ->assertRedirect('/profil/password')
            ->assertSessionHas('status');

        $this->petugas->refresh();
        $this->assertTrue(Hash::check('GantiSendiri99', $this->petugas->password));
        $this->assertNotSame('token-lama', $this->petugas->remember_token);
        $this->assertFalse(DB::table('sessions')->where('id', 'sesi-perangkat-lain')->exists());
        $this->assertAuthenticatedAs($this->petugas);
    }

    public function test_ganti_password_menolak_password_lama_salah_dan_pesan_berbahasa_indonesia(): void
    {
        $this->actingAs($this->petugas)
            ->from('/profil/password')
            ->put('/profil/password', [
                'password_saat_ini' => 'salah',
                'password_baru' => '12345678',
                'password_baru_confirmation' => '12345678',
            ])
            ->assertSessionHasErrors([
                'password_saat_ini' => 'Password saat ini tidak sesuai.',
                'password_baru' => 'Password baru harus mengandung minimal satu huruf.',
            ]);
    }

    public function test_nonaktifkan_akun_mencabut_sesi_dan_menolak_diri_sendiri(): void
    {
        $this->buatSesi($this->petugas, 'sesi-petugas');

        $this->actingAs($this->admin)
            ->patch("/pengguna/{$this->petugas->id}/status")
            ->assertSessionHas('status');

        $this->assertFalse($this->petugas->fresh()->is_active);
        $this->assertSame(0, DB::table('sessions')->where('user_id', $this->petugas->id)->count());

        $this->actingAs($this->admin)
            ->patch("/pengguna/{$this->admin->id}/status")
            ->assertSessionHas('error');
        $this->assertTrue($this->admin->fresh()->is_active);
    }

    public function test_administrator_aktif_terakhir_tidak_bisa_diturunkan_perannya(): void
    {
        $adminKedua = User::factory()->admin()->create();
        $petugasRoleId = $this->petugas->role_id;

        // Masih ada 2 admin aktif: admin kedua boleh diturunkan.
        $this->actingAs($this->admin)
            ->put("/pengguna/{$adminKedua->id}", ['nama' => $adminKedua->nama, 'role_id' => $petugasRoleId])
            ->assertRedirect('/pengguna');
        $this->assertFalse($adminKedua->fresh()->isAdmin());

        // Admin tidak bisa menurunkan perannya sendiri.
        $this->actingAs($this->admin)
            ->put("/pengguna/{$this->admin->id}", ['nama' => $this->admin->nama, 'role_id' => $petugasRoleId])
            ->assertSessionHas('error');
        $this->assertTrue($this->admin->fresh()->isAdmin());
    }

    public function test_tambah_pengguna_dan_username_unik(): void
    {
        $data = [
            'nama' => 'Ni Kadek Sri',
            'username' => 'Kadek.Sri',
            'role_id' => $this->petugas->role_id,
            'password' => 'Rahasia123',
            'password_confirmation' => 'Rahasia123',
        ];

        $this->actingAs($this->admin)->post('/pengguna', $data)->assertRedirect('/pengguna');
        $this->assertDatabaseHas('users', ['username' => 'kadek.sri', 'is_active' => true]);

        $this->actingAs($this->admin)->post('/pengguna', $data)
            ->assertSessionHasErrors(['username' => 'Username sudah dipakai.']);
    }

    public function test_menjalankan_ulang_seeder_tidak_mereset_password_admin(): void
    {
        $this->admin->update(['password' => 'SudahDiganti99']);

        $this->seed();

        $this->assertTrue(Hash::check('SudahDiganti99', $this->admin->fresh()->password));
    }
}
