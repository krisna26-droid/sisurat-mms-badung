<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Alur masuk aplikasi: halaman pembuka, login, dashboard, logout, kembali ke halaman pembuka.
 */
class AlurMasukTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_melihat_halaman_pembuka_bukan_login(): void
    {
        $this->travelTo('2026-02-10 09:00:00');

        $this->get('/')
            ->assertOk()
            ->assertSee('Sistem Digital Penomoran dan Pengarsipan Surat')
            ->assertSee('MAJELIS MADYA SUBAK')
            ->assertSee('images/logo-256.webp', false)
            ->assertSee('href="' . route('login') . '"', false)
            ->assertSee('01/MMS/II/2026');
    }

    public function test_contoh_nomor_di_halaman_pembuka_mengikuti_konfigurasi_pola(): void
    {
        $this->travelTo('2026-02-10 09:00:00');
        config(['penomoran.pola_format' => '{NO}/{KODE_JENIS}/MMS-BDG/{BULAN}/{TAHUN}']);

        $this->get('/')->assertOk()->assertSee('01/UND/MMS-BDG/02/2026')->assertSee('Jenis surat');
    }

    public function test_halaman_login_tetap_dapat_dibuka_langsung(): void
    {
        $this->get('/login')->assertOk()->assertSee('href="' . route('beranda') . '"', false);
    }

    public function test_pengguna_yang_sudah_masuk_diarahkan_ke_dashboard(): void
    {
        $this->seed();

        foreach (['admin', 'petugas'] as $username) {
            $user = User::where('username', $username)->firstOrFail();
            $this->actingAs($user)->get('/')->assertRedirect('/dashboard');
            $this->actingAs($user)->get('/login')->assertRedirect('/dashboard');
        }
    }

    public function test_logout_mengakhiri_sesi_dan_kembali_ke_halaman_pembuka(): void
    {
        $this->seed();

        $this->actingAs(User::where('username', 'petugas')->firstOrFail())
            ->post('/logout')
            ->assertRedirect('/');

        $this->assertGuest();
        $this->get('/')->assertOk()->assertSee('Anda berhasil keluar dari sistem.');
        $this->get('/dashboard')->assertRedirect('/login');
    }
}
