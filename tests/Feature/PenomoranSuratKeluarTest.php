<?php

namespace Tests\Feature;

use App\Models\JenisSurat;
use App\Models\SuratKeluar;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use LogicException;
use Tests\TestCase;

class PenomoranSuratKeluarTest extends TestCase
{
    use RefreshDatabase;

    private User $petugas;
    private JenisSurat $jenis;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        $this->petugas = User::where('username', 'petugas')->firstOrFail();
        $this->jenis = JenisSurat::firstOrFail();
    }

    public function test_penomoran_surat_keluar_berurutan_dan_tanpa_duplikat(): void
    {
        $this->actingAs($this->petugas)->post('/surat-keluar', [
            'token_pengajuan' => (string) Str::uuid(),
            'kategori' => 'eksternal',
            'jenis_surat_id' => $this->jenis->id,
            'tujuan' => 'Dinas Kebudayaan Kabupaten Badung',
            'perihal' => 'Permohonan Koordinasi Program Subak',
        ])->assertRedirect();

        $this->actingAs($this->petugas)->post('/surat-keluar', [
            'token_pengajuan' => (string) Str::uuid(),
            'kategori' => 'internal',
            'jenis_surat_id' => $this->jenis->id,
            'tujuan' => 'Seluruh Pekaseh Kecamatan Mengwi',
            'perihal' => 'Undangan Rapat Paruman',
        ])->assertRedirect();

        $daftar = SuratKeluar::orderBy('id')->get();
        $this->assertCount(2, $daftar);

        $urut1 = (int) explode('/', $daftar[0]->nomor_surat)[0];
        $urut2 = (int) explode('/', $daftar[1]->nomor_surat)[0];

        $this->assertEquals($urut1 + 1, $urut2);
        $this->assertNotEquals($daftar[0]->nomor_surat, $daftar[1]->nomor_surat);
        $this->assertEquals('menunggu_unggahan', $daftar[0]->status);
    }

    public function test_idempotensi_token_mencegah_nomor_ganda_saat_dobel_submit(): void
    {
        $token = (string) Str::uuid();
        $payload = [
            'token_pengajuan' => $token,
            'kategori' => 'internal',
            'jenis_surat_id' => $this->jenis->id,
            'tujuan' => 'Pengurus MMS Badung',
            'perihal' => 'Uji Dobel Klik Submit',
        ];

        $this->actingAs($this->petugas)->post('/surat-keluar', $payload)->assertRedirect();
        $this->actingAs($this->petugas)->post('/surat-keluar', $payload)->assertRedirect();

        $this->assertEquals(1, SuratKeluar::count());
    }

    public function test_counter_reset_ke_001_pada_awal_tahun_baru(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 31, 10, 0, 0, 'Asia/Makassar'));
        $this->actingAs($this->petugas)->post('/surat-keluar', [
            'token_pengajuan' => (string) Str::uuid(),
            'kategori' => 'internal',
            'jenis_surat_id' => $this->jenis->id,
            'tujuan' => 'Pekaseh Badung',
            'perihal' => 'Surat Akhir Tahun 2026',
        ])->assertRedirect();

        Carbon::setTestNow(Carbon::create(2027, 1, 1, 8, 0, 0, 'Asia/Makassar'));
        $this->actingAs($this->petugas)->post('/surat-keluar', [
            'token_pengajuan' => (string) Str::uuid(),
            'kategori' => 'internal',
            'jenis_surat_id' => $this->jenis->id,
            'tujuan' => 'Pekaseh Badung',
            'perihal' => 'Surat Awal Tahun 2027',
        ])->assertRedirect();

        Carbon::setTestNow();

        $surat2027 = SuratKeluar::where('tahun', 2027)->firstOrFail();
        $this->assertStringStartsWith('001/', $surat2027->nomor_surat);
        
    }

    public function test_surat_keluar_bersifat_imutabel_tidak_bisa_dihapus(): void
    {
        $this->actingAs($this->petugas)->post('/surat-keluar', [
            'token_pengajuan' => (string) Str::uuid(),
            'kategori' => 'internal',
            'jenis_surat_id' => $this->jenis->id,
            'tujuan' => 'Pekaseh',
            'perihal' => 'Uji Imutabilitas',
        ]);

        $surat = SuratKeluar::firstOrFail();

        $this->expectException(LogicException::class);
        $surat->delete();
    }
}
