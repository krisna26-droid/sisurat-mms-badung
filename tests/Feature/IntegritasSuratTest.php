<?php

namespace Tests\Feature;

use App\Models\BerkasSurat;
use App\Models\JenisSurat;
use App\Models\PenomoranCounter;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class IntegritasSuratTest extends TestCase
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
        $this->jenis = JenisSurat::where('kode', 'UND')->firstOrFail();
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function ajukan(User $user, array $timpa = []): SuratKeluar
    {
        $this->actingAs($user)->post('/surat-keluar', $timpa + [
            'token_pengajuan' => (string) Str::uuid(),
            'kategori' => 'internal',
            'jenis_surat_id' => $this->jenis->id,
            'tujuan' => 'Pekaseh Subak Badung',
            'perihal' => 'Undangan Paruman Pekaseh',
        ])->assertRedirect();

        return SuratKeluar::latest('id')->firstOrFail();
    }

    private function pdf(string $nama = 'surat.pdf'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($nama, "%PDF-1.4\n1 0 obj\n<<>>\nendobj\ntrailer\n<<>>\n%%EOF");
    }

    public function test_dashboard_menampilkan_nama_pengaju_dan_surat_tertunda_milik_petugas(): void
    {
        $this->ajukan($this->admin, ['perihal' => 'Surat Milik Administrator']);
        $milikPetugas = $this->ajukan($this->petugas, ['perihal' => 'Surat Milik Petugas']);

        // Petugas: hanya surat tertunda miliknya, sapaan memakai nama akun.
        $this->actingAs($this->petugas)->get('/dashboard')
            ->assertOk()
            ->assertSee('Petugas MMS Badung')
            ->assertSee('Surat Milik Petugas')
            ->assertSee($milikPetugas->nomor_surat)
            ->assertDontSee('Surat Milik Administrator');

        // Admin: seluruh surat tertunda beserta nama pengajunya (regresi kolom created_by/nama_lengkap).
        $this->actingAs($this->admin)->get('/dashboard')
            ->assertOk()
            ->assertSee('Surat Milik Petugas')
            ->assertSee('Surat Milik Administrator')
            ->assertSee('Petugas MMS Badung')
            ->assertSee('Ringkasan Tahun');
    }

    public function test_dashboard_menandai_surat_lewat_tenggat_tujuh_hari(): void
    {
        Carbon::setTestNow(now()->subDays(9));
        $this->ajukan($this->petugas);
        Carbon::setTestNow();

        $this->actingAs($this->petugas)->get('/dashboard')
            ->assertOk()
            ->assertSee('lebih dari 7 hari sejak nomor terbit', false)
            ->assertSee('Lewat 7 hari', false);
    }

    public function test_format_nomor_mengikuti_buku_agenda_mms(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 2, 2, 9, 0, 0, 'Asia/Makassar'));
        $sk = JenisSurat::where('kode', 'SK')->firstOrFail();

        $umum = $this->ajukan($this->petugas);
        $keputusan = $this->ajukan($this->petugas, ['jenis_surat_id' => $sk->id]);
        $eksternal = $this->ajukan($this->petugas, ['kategori' => 'eksternal']);

        // Satu urutan untuk semua jenis & kategori; kode jenis hanya muncul untuk SK.
        $this->assertSame('01/MMS/II/2026', $umum->nomor_surat);
        $this->assertSame('02/SK/MMS/II/2026', $keputusan->nomor_surat);
        $this->assertSame('03/MMS/II/2026', $eksternal->nomor_surat);
    }

    public function test_nilai_awal_counter_go_live_melanjutkan_buku_agenda_lalu_reset_tahun_berikutnya(): void
    {
        config(['penomoran.nilai_awal_counter' => 130, 'penomoran.tahun_counter_awal' => 2026]);

        Carbon::setTestNow(Carbon::create(2026, 12, 30, 9, 0, 0, 'Asia/Makassar'));
        $pertama = $this->ajukan($this->petugas);
        $this->assertSame('131/MMS/XII/2026', $pertama->nomor_surat);

        Carbon::setTestNow(Carbon::create(2027, 1, 2, 9, 0, 0, 'Asia/Makassar'));
        $tahunBaru = $this->ajukan($this->petugas);
        $this->assertSame('01/MMS/I/2027', $tahunBaru->nomor_surat);
        $this->assertSame(1, PenomoranCounter::where('tahun', 2027)->value('nomor_terakhir'));
    }

    public function test_nilai_awal_diabaikan_bila_go_live_di_tahun_berbeda(): void
    {
        // Nomor terakhir buku agenda 2026 diisi, tetapi nomor pertama baru terbit Januari 2027.
        config(['penomoran.nilai_awal_counter' => 130, 'penomoran.tahun_counter_awal' => 2026]);

        Carbon::setTestNow(Carbon::create(2027, 1, 5, 9, 0, 0, 'Asia/Makassar'));
        $surat = $this->ajukan($this->petugas);

        $this->assertSame('01/MMS/I/2027', $surat->nomor_surat);
    }

    public function test_tanggal_surat_keluar_boleh_diisi_dalam_bulan_yang_sama(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 11, 2, 9, 0, 0, 'Asia/Makassar'));

        // Buku agenda no. 117: nomor diambil 2 November untuk surat bertanggal 25 November.
        $surat = $this->ajukan($this->petugas, ['tanggal_surat' => '2026-11-25']);
        $this->assertSame('2026-11-25', $surat->tanggal_surat->toDateString());
        $this->assertSame('01/MMS/XI/2026', $surat->nomor_surat);
        $this->assertSame('2026-11-02', $surat->created_at->toDateString());

        // Tanpa isian, tanggal surat = hari pengambilan nomor.
        $tanpaTanggal = $this->ajukan($this->petugas);
        $this->assertSame('2026-11-02', $tanpaTanggal->tanggal_surat->toDateString());
    }

    public function test_tanggal_surat_di_luar_bulan_pengambilan_ditolak(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 11, 2, 9, 0, 0, 'Asia/Makassar'));
        $pesan = 'Tanggal surat harus di bulan yang sama dengan pengambilan nomor.';

        foreach (['2026-10-31', '2026-12-01', '2020-11-10'] as $tanggal) {
            $this->actingAs($this->petugas)->post('/surat-keluar', [
                'token_pengajuan' => (string) Str::uuid(),
                'kategori' => 'internal',
                'jenis_surat_id' => $this->jenis->id,
                'tujuan' => 'Pekaseh Subak Badung',
                'perihal' => 'Undangan Paruman Pekaseh',
                'tanggal_surat' => $tanggal,
            ])->assertSessionHasErrors(['tanggal_surat' => $pesan]);
        }

        $this->assertSame(0, SuratKeluar::count());
    }

    public function test_jenis_surat_dari_buku_agenda_tersedia_dan_tanpa_kode_di_nomor(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 8, 9, 0, 0, 'Asia/Makassar'));

        foreach (['PMB' => 'Surat Pembayaran', 'PSN' => 'Surat Pesanan / Order', 'BA' => 'Berita Acara'] as $kode => $nama) {
            $jenis = JenisSurat::where('kode', $kode)->firstOrFail();
            $this->assertSame($nama, $jenis->nama);

            $surat = $this->ajukan($this->petugas, ['jenis_surat_id' => $jenis->id]);
            $this->assertMatchesRegularExpression('#^\d{2,}/MMS/XII/2026$#', $surat->nomor_surat);
        }
    }

    public function test_unggah_ulang_ke_surat_terarsip_tidak_menambah_berkas(): void
    {
        $surat = $this->ajukan($this->petugas);

        $this->actingAs($this->petugas)->post("/surat-keluar/{$surat->id}/berkas", ['berkas' => [$this->pdf()]])
            ->assertRedirect("/surat-keluar/{$surat->id}");

        $this->actingAs($this->petugas)->post("/surat-keluar/{$surat->id}/berkas", ['berkas' => [$this->pdf('kedua.pdf')]])
            ->assertRedirect("/surat-keluar/{$surat->id}")
            ->assertSessionHas('error', 'Berkas surat ini sudah diunggah sebelumnya.');

        $this->assertSame(1, BerkasSurat::where('surat_keluar_id', $surat->id)->count());
        $this->assertCount(1, Storage::disk('local')->allFiles('surat/keluar'));
    }

    public function test_berkas_tidak_bisa_diunggah_ke_surat_dibatalkan(): void
    {
        $surat = $this->ajukan($this->petugas);
        $this->actingAs($this->admin)->post("/surat-keluar/{$surat->id}/batal", ['alasan_batal' => 'Salah memilih jenis surat'])
            ->assertRedirect();

        $this->actingAs($this->petugas)->post("/surat-keluar/{$surat->id}/berkas", ['berkas' => [$this->pdf()]])
            ->assertSessionHas('error');

        $this->assertSame(0, BerkasSurat::count());
        $this->assertSame([], Storage::disk('local')->allFiles());
    }

    public function test_petugas_lain_boleh_mengunggah_berkas_surat_keluar_sesuai_proposal(): void
    {
        // Proposal 1.5.1 g: seluruh pengguna dapat mengunggah dokumen surat keluar.
        $petugasLain = User::factory()->create();
        $surat = $this->ajukan($petugasLain);

        $this->actingAs($this->petugas)->post("/surat-keluar/{$surat->id}/berkas", ['berkas' => [$this->pdf()]])
            ->assertRedirect("/surat-keluar/{$surat->id}")
            ->assertSessionHas('status');

        $this->assertSame(SuratKeluar::STATUS_TERARSIP, $surat->fresh()->status);
        $this->assertSame($this->petugas->id, BerkasSurat::firstOrFail()->diunggah_oleh);
    }

    public function test_unggah_lebih_dari_lima_berkas_ditolak(): void
    {
        $surat = $this->ajukan($this->petugas);
        $berkas = array_map(fn ($i) => $this->pdf("b{$i}.pdf"), range(1, 6));

        $this->actingAs($this->petugas)->post("/surat-keluar/{$surat->id}/berkas", ['berkas' => $berkas])
            ->assertSessionHasErrors(['berkas' => 'Maksimal 5 berkas per surat.']);

        $this->assertSame(0, BerkasSurat::count());
    }

    public function test_pratinjau_dan_unduh_berkas_mengirim_header_aman(): void
    {
        $surat = $this->ajukan($this->petugas);
        $this->actingAs($this->petugas)->post("/surat-keluar/{$surat->id}/berkas", ['berkas' => [$this->pdf('Surat <ttd>.pdf')]]);
        $berkas = BerkasSurat::firstOrFail();

        $this->assertSame('Surat _ttd_.pdf', $berkas->nama_asli);
        $this->assertSame(64, strlen($berkas->hash_sha256));

        $this->actingAs($this->admin)->get("/berkas/{$berkas->id}")
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf')
            ->assertHeader('X-Content-Type-Options', 'nosniff');

        $unduh = $this->actingAs($this->admin)->get("/berkas/{$berkas->id}/unduh")->assertOk();
        $this->assertStringContainsString('attachment', (string) $unduh->headers->get('Content-Disposition'));
    }

    public function test_surat_masuk_tersimpan_atomik_dan_cek_duplikat(): void
    {
        $data = [
            'nomor_surat_asal' => '005/412/DISBUD/2026',
            'pengirim' => 'Dinas Kebudayaan Kabupaten Badung',
            'tanggal_surat' => now('Asia/Makassar')->subDay()->toDateString(),
            'tanggal_diterima' => now('Asia/Makassar')->toDateString(),
            'kategori' => 'eksternal',
            'perihal' => 'Undangan Rapat Koordinasi',
        ];

        $this->actingAs($this->petugas)->getJson('/surat-masuk/cek-duplikat?' . http_build_query($data))
            ->assertOk()->assertJson(['duplikat' => false]);

        $this->actingAs($this->petugas)->post('/surat-masuk', $data + ['berkas' => [$this->pdf()]])
            ->assertRedirect();

        $surat = SuratMasuk::firstOrFail();
        $this->assertSame(SuratMasuk::STATUS_TERARSIP, $surat->status);
        $this->assertSame(1, $surat->berkas()->count());
        Storage::disk('local')->assertExists($surat->berkas()->first()->path);

        $this->actingAs($this->petugas)->getJson('/surat-masuk/cek-duplikat?' . http_build_query($data))
            ->assertOk()
            ->assertJson(['duplikat' => true, 'surat' => ['status' => 'Terarsip', 'url' => route('surat-masuk.show', $surat)]]);
    }

    public function test_surat_masuk_tanpa_berkas_ditolak_dan_tidak_tersimpan(): void
    {
        $this->actingAs($this->petugas)->post('/surat-masuk', [
            'nomor_surat_asal' => '01/X/2026',
            'pengirim' => 'Pekaseh Sading',
            'tanggal_surat' => now('Asia/Makassar')->toDateString(),
            'tanggal_diterima' => now('Asia/Makassar')->toDateString(),
            'kategori' => 'internal',
            'perihal' => 'Laporan Gotong Royong',
        ])->assertSessionHasErrors(['berkas' => 'Minimal 1 berkas surat masuk wajib diunggah.']);

        $this->assertSame(0, SuratMasuk::count());
    }

    public function test_pembatalan_wajib_alasan_dan_tidak_bisa_diulang(): void
    {
        $surat = $this->ajukan($this->petugas);

        $this->actingAs($this->admin)->post("/surat-keluar/{$surat->id}/batal", ['alasan_batal' => 'pendek'])
            ->assertSessionHasErrors(['alasan_batal' => 'Alasan pembatalan minimal 10 karakter.']);

        $this->actingAs($this->admin)->post("/surat-keluar/{$surat->id}/batal", ['alasan_batal' => 'Tujuan surat salah ketik'])
            ->assertRedirect("/surat-keluar/{$surat->id}");

        $this->actingAs($this->admin)->post("/surat-keluar/{$surat->id}/batal", ['alasan_batal' => 'Alasan kedua yang berbeda'])
            ->assertRedirect("/surat-keluar/{$surat->id}");

        $surat->refresh();
        $this->assertSame(SuratKeluar::STATUS_DIBATALKAN, $surat->status);
        $this->assertSame('Tujuan surat salah ketik', $surat->alasan_batal);
        $this->assertSame($this->admin->id, $surat->dibatalkan_oleh);
    }

    public function test_arsip_pencarian_dan_filter_rentang_tanggal(): void
    {
        $this->ajukan($this->petugas, ['perihal' => 'Permohonan Perbaikan Bendungan']);
        $this->ajukan($this->petugas, ['perihal' => 'Undangan Paruman Agung']);

        $this->actingAs($this->petugas)->get('/arsip?tipe=keluar&q=bendungan')
            ->assertOk()
            ->assertSee('Permohonan Perbaikan Bendungan')
            ->assertDontSee('Undangan Paruman Agung');

        $hariIni = now('Asia/Makassar')->toDateString();
        $this->actingAs($this->petugas)->get("/arsip?tipe=keluar&tanggal_awal={$hariIni}&tanggal_akhir={$hariIni}")
            ->assertOk()
            ->assertSee('Undangan Paruman Agung');

        $this->actingAs($this->petugas)->get('/arsip?tipe=keluar&tanggal_awal=2020-01-01&tanggal_akhir=2020-01-31')
            ->assertOk()
            ->assertSee('Tidak ada surat keluar yang cocok');

        $this->actingAs($this->petugas)->get('/arsip?tipe=keluar&tanggal_awal=01/12/2026')
            ->assertSessionHasErrors('tanggal_awal');
    }
}
