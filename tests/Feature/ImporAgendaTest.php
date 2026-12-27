<?php

namespace Tests\Feature;

use App\Models\JenisSurat;
use App\Models\PenomoranCounter;
use App\Models\SuratKeluar;
use App\Models\User;
use App\Services\ImporAgendaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class ImporAgendaTest extends TestCase
{
    use RefreshDatabase;

    private const BARIS = [
        '1,01/SK/MMS/I/2026,2026-01-01,2026-01-01,I Contoh Penerima,Surat Keputusan Contoh,SK,internal,',
        '2,02/MMS/I/2026,2026-01-15,2026-01-19,Dinas Contoh,"Permohonan Data, Tahun 2026",SPER,eksternal,Catatan uji.',
    ];

    private string $berkas;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->berkas = tempnam(sys_get_temp_dir(), 'agenda');
        $this->travelTo('2026-02-10 09:00:00');
    }

    protected function tearDown(): void
    {
        @unlink($this->berkas);
        parent::tearDown();
    }

    private function tulis(array $baris = self::BARIS): void
    {
        file_put_contents($this->berkas, implode("\n", [implode(',', ImporAgendaService::KOLOM), ...$baris]) . "\n");
    }

    private function ajukan(): SuratKeluar
    {
        $this->actingAs(User::where('username', 'petugas')->firstOrFail())->post('/surat-keluar', [
            'token_pengajuan' => (string) Str::uuid(),
            'kategori' => 'internal',
            'jenis_surat_id' => JenisSurat::where('kode', 'UND')->value('id'),
            'tujuan' => 'Pekaseh Subak',
            'perihal' => 'Undangan Rapat',
        ])->assertRedirect();

        return SuratKeluar::latest('id')->firstOrFail();
    }

    public function test_tanpa_opsi_simpan_hanya_memeriksa(): void
    {
        $this->tulis();

        $this->artisan('arsip:impor-agenda', ['berkas' => $this->berkas])->assertSuccessful();

        $this->assertSame(0, SuratKeluar::count());
        $this->assertSame(0, PenomoranCounter::count());
    }

    public function test_impor_menyimpan_arsip_dan_melanjutkan_penomoran(): void
    {
        $this->tulis();

        $this->artisan('arsip:impor-agenda', ['berkas' => $this->berkas, '--simpan' => true])->assertSuccessful();
        // Dijalankan ulang tidak menggandakan data.
        $this->artisan('arsip:impor-agenda', ['berkas' => $this->berkas, '--simpan' => true])->assertSuccessful();

        $this->assertSame(2, SuratKeluar::count());
        $surat = SuratKeluar::where('nomor_surat', '02/MMS/I/2026')->firstOrFail();
        $this->assertSame('terarsip', $surat->status);
        $this->assertSame('2026-01-19', $surat->tanggal_surat->toDateString());
        $this->assertSame('2026-01-15', $surat->created_at->toDateString());
        $this->assertStringContainsString('Tanggal pengiriman: 15 Januari 2026. Catatan uji.', $surat->keterangan);

        $this->assertSame('03/MMS/II/2026', $this->ajukan()->nomor_surat);

        $this->get("/surat-keluar/{$surat->id}")->assertOk()
            ->assertSee('Dicatat di buku agenda')
            ->assertSee('dipindahkan dari buku agenda manual')
            ->assertDontSee('Nomor diterbitkan')
            ->assertDontSee('dibatalkan sebelum berkasnya diunggah');
    }

    public function test_nomor_yang_sudah_dipakai_membatalkan_seluruh_impor(): void
    {
        $this->ajukan();
        $this->tulis();

        $this->artisan('arsip:impor-agenda', ['berkas' => $this->berkas, '--simpan' => true])->assertFailed();

        $this->assertSame(1, SuratKeluar::count());
        $this->assertSame(1, PenomoranCounter::firstOrFail()->nomor_terakhir);
    }

    public function test_nomor_yang_tidak_cocok_dengan_isinya_ditolak(): void
    {
        $this->tulis([str_replace('02/MMS/I/', '02/MMS/II/', self::BARIS[1])]);

        $this->artisan('arsip:impor-agenda', ['berkas' => $this->berkas, '--simpan' => true])->assertFailed();

        $this->assertSame(0, SuratKeluar::count());
    }
}
