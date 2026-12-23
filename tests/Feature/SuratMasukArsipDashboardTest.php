<?php

namespace Tests\Feature;

use App\Models\JenisSurat;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class SuratMasukArsipDashboardTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $petugas;
    private JenisSurat $jenis;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        Storage::fake('local');

        $this->admin = User::where('username', 'admin')->firstOrFail();
        $this->petugas = User::where('username', 'petugas')->firstOrFail();
        $this->jenis = JenisSurat::firstOrFail();
    }

    public function test_catat_surat_masuk_beserta_berkas_berhasil(): void
    {
        $pdf = UploadedFile::fake()->createWithContent(
            'undangan-masuk.pdf',
            "%PDF-1.4\n1 0 obj\n<<>>\nendobj\ntrailer\n<<>>\n%%EOF"
        );

        $this->actingAs($this->petugas)->post('/surat-masuk', [
            'nomor_surat_asal' => '005/120/DISBUD/2026',
            'pengirim' => 'Dinas Kebudayaan Kabupaten Badung',
            'tanggal_surat' => now('Asia/Makassar')->toDateString(),
            'tanggal_diterima' => now('Asia/Makassar')->toDateString(),
            'kategori' => 'eksternal',
            'jenis_surat_id' => $this->jenis->id,
            'perihal' => 'Undangan Rapat Evaluasi Subak',
            'berkas' => [$pdf],
        ])->assertRedirect();

        $this->assertEquals(1, SuratMasuk::count());
        $surat = SuratMasuk::firstOrFail();
        $this->assertEquals('terarsip', $surat->status);
        $this->assertEquals(1, $surat->berkas()->count());
    }

    public function test_arsip_bersama_dan_pencarian_filter_berfungsi(): void
    {
        // Admin membuat surat keluar
        $this->actingAs($this->admin)->post('/surat-keluar', [
            'token_pengajuan' => (string) Str::uuid(),
            'kategori' => 'eksternal',
            'jenis_surat_id' => $this->jenis->id,
            'tujuan' => 'Bupati Badung',
            'perihal' => 'Laporan Tahunan Subak 2026',
        ]);

        // Petugas tetap dapat melihat & mencari surat buatan Admin di arsip
        $this->actingAs($this->petugas)
            ->get('/arsip?tipe=keluar&q=Laporan+Tahunan')
            ->assertOk()
            ->assertSee('Laporan Tahunan Subak 2026');

        // Validasi rentang tanggal terbalik ditolak
        $this->actingAs($this->petugas)
            ->get('/arsip?tipe=keluar&tanggal_awal=2026-12-20&tanggal_akhir=2026-12-01')
            ->assertSessionHasErrors('tanggal_akhir');
    }

    public function test_dashboard_admin_dan_petugas_tampil_tanpa_error(): void
    {
        $this->actingAs($this->admin)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Aktivitas Surat Terbaru');

        $this->actingAs($this->petugas)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Surat Anda yang Menunggu Unggahan')
            ->assertDontSee('Aktivitas Surat Terbaru');
    }

    public function test_surat_terakhir_di_dashboard_petugas_hanya_miliknya(): void
    {
        foreach ([[$this->admin, 'Perihal Buatan Admin'], [$this->petugas, 'Perihal Buatan Petugas'], [$this->admin, 'Penutup Buatan Admin']] as [$user, $perihal]) {
            $this->actingAs($user)->post('/surat-keluar', [
                'token_pengajuan' => (string) Str::uuid(),
                'kategori' => 'internal',
                'jenis_surat_id' => $this->jenis->id,
                'tujuan' => 'Pekaseh Subak',
                'perihal' => $perihal,
            ]);
        }

        $this->actingAs($this->petugas)->get('/dashboard')
            ->assertOk()
            ->assertSee('Surat Terakhir Anda')
            ->assertSee('Perihal Buatan Petugas')
            ->assertDontSee('Perihal Buatan Admin');
    }
}
