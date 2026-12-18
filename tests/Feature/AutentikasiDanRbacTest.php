<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AutentikasiDanRbacTest extends TestCase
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

    public function test_tamu_diarahkan_ke_halaman_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/arsip')->assertRedirect('/login');
    }

    public function test_login_berhasil_dan_gagal_dengan_password_salah(): void
    {
        $this->admin->update(['password' => 'TestPass123!']);

        $this->post('/login', [
            'username' => 'admin',
            'password' => 'password-salah',
        ])->assertSessionHasErrors();

        $this->assertGuest();

        $this->post('/login', [
            'username' => 'admin',
            'password' => 'TestPass123!',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($this->admin);
    }

    public function test_pengguna_nonaktif_otomatis_dikeluarkan(): void
    {
        $this->petugas->update(['is_active' => false]);

        $this->actingAs($this->petugas)
            ->get('/dashboard')
            ->assertRedirect('/login');

        $this->assertGuest();
    }

    public function test_petugas_ditolak_mengakses_kelola_pengguna(): void
    {
        $this->actingAs($this->petugas)
            ->get('/pengguna')
            ->assertForbidden();

        $this->actingAs($this->admin)
            ->get('/pengguna')
            ->assertOk();
    }
}
