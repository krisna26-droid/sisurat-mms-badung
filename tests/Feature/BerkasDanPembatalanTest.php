<?php

namespace Tests\Feature;

use App\Models\BerkasSurat;
use App\Models\JenisSurat;
use App\Models\SuratKeluar;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class BerkasDanPembatalanTest extends TestCase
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

    private function buatSuratKeluar(User $user): SuratKeluar
    {
        $this->actingAs($user)->post('/surat-keluar', [
            'token_pengajuan' => (string) Str::uuid(),
            'kategori' => 'eksternal',
            'jenis_surat_id' => $this->jenis->id,
            'tujuan' => 'Dinas Kebudayaan',
            'perihal' => 'Surat Uji Berkas',
        ]);

        return SuratKeluar::latest('id')->firstOrFail();
    }

    public function test_unggah_pdf_valid_mengubah_status_menjadi_terarsip_dan_privat(): void
    {
        $surat = $this->buatSuratKeluar($this->petugas);

        $pdfValid = UploadedFile::fake()->createWithContent(
            'surat-resmi.pdf',
            "%PDF-1.4\n1 0 obj\n<<>>\nendobj\ntrailer\n<<>>\n%%EOF"
        );

        $this->actingAs($this->petugas)
            ->post("/surat-keluar/{$surat->id}/berkas", [
                'berkas' => [$pdfValid],
            ])
            ->assertRedirect();

        $surat->refresh();
        $this->assertEquals('terarsip', $surat->status);
        $this->assertEquals(1, BerkasSurat::count());

        $berkas = BerkasSurat::firstOrFail();
        Storage::disk('local')->assertExists($berkas->path_penyimpanan);

        // User terautentikasi bisa mengakses berkas
        $this->actingAs($this->admin)
            ->get("/berkas/{$berkas->id}")
            ->assertOk();

        // Tamu ditolak mengakses berkas
        auth()->logout();
        $this->get("/berkas/{$berkas->id}")->assertRedirect('/login');
    }

    public function test_tolak_unggah_berkas_dengan_tipe_tidak_diizinkan(): void
    {
        $surat = $this->buatSuratKeluar($this->petugas);

        $fileTerlarang = UploadedFile::fake()->createWithContent(
            'skrip.txt',
            'ini bukan pdf atau gambar'
        );

        $this->actingAs($this->petugas)
            ->post("/surat-keluar/{$surat->id}/berkas", [
                'berkas' => [$fileTerlarang],
            ])
            ->assertSessionHasErrors();

        $this->assertEquals(0, BerkasSurat::count());
    }

    public function test_hanya_admin_yang_dapat_membatalkan_surat(): void
    {
        $surat = $this->buatSuratKeluar($this->petugas);

        // Petugas ditolak (403)
        $this->actingAs($this->petugas)
            ->post("/surat-keluar/{$surat->id}/batal", [
                'alasan_batal' => 'Salah input tujuan surat keluar',
            ])
            ->assertForbidden();

        // Admin berhasil membatalkan
        $this->actingAs($this->admin)
            ->post("/surat-keluar/{$surat->id}/batal", [
                'alasan_batal' => 'Salah input tujuan surat keluar',
            ])
            ->assertRedirect();

        $surat->refresh();
        $this->assertEquals('dibatalkan', $surat->status);
        $this->assertEquals('Salah input tujuan surat keluar', $surat->alasan_batal);
    }
}
