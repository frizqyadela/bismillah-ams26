<?php

namespace Tests\Feature\Admin;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Periode;
use App\Models\Tim;
use App\Models\Mitra;
use App\Models\Kriteria;
use App\Models\Usulan;
use App\Models\NilaiKriteriaManual;
use App\Models\HasilSmart;
use App\Models\KonfirmasiTeladan;
use PHPUnit\Framework\Attributes\Test;

class SmartControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $adminUser;
    protected $periodeAktif;
    protected $tim;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->adminUser = User::factory()->create([
            'role' => 'admin',
            'status_aktif' => 1
        ]);

        $this->periodeAktif = Periode::create([
            'nama_periode' => 'AMS 2026',
            'tahun' => 2026,
            'status' => 'aktif',
            'id_admin' => $this->adminUser->id_user
        ]);
        
        $ketua = User::factory()->create(['role' => 'ketua_tim']);
        
        $this->tim = Tim::create([
            'nama_tim' => 'Tim Penguji SMART'
        ]);
        
        \App\Models\PimpinanTim::create([
            'id_user' => $ketua->id_user,
            'id_periode' => $this->periodeAktif->id_periode,
            'id_tim' => $this->tim->id_tim,
        ]);
    }

    #[Test]
    public function ia_bisa_menghitung_nilai_akhir_smart_dan_menyimpannya_berdasarkan_ranking()
    {
        // 1. Kriteria C2 & C3 (Bobot tetap 0.5 masing-masing, Benefit)
        $k2 = Kriteria::create(['id_periode' => $this->periodeAktif->id_periode, 'kode' => 'C2', 'nama' => 'C2', 'tipe_input' => 'manual_ketua', 'tipe_kriteria' => 'benefit', 'masuk_ahp' => false, 'bobot_tetap' => 0.5, 'status_aktif' => true, 'urutan' => 2]);
        $k3 = Kriteria::create(['id_periode' => $this->periodeAktif->id_periode, 'kode' => 'C3', 'nama' => 'C3', 'tipe_input' => 'manual_ketua', 'tipe_kriteria' => 'benefit', 'masuk_ahp' => false, 'bobot_tetap' => 0.5, 'status_aktif' => true, 'urutan' => 3]);

        // 2. Mitra
        $mitra1 = Mitra::create(['kode_mitra' => 'M01', 'nama' => 'Mitra A', 'status_aktif' => 1]);
        $mitra2 = Mitra::create(['kode_mitra' => 'M02', 'nama' => 'Mitra B', 'status_aktif' => 1]);

        // 3. Usulan
        Usulan::create(['id_periode' => $this->periodeAktif->id_periode, 'kode_mitra' => $mitra1->kode_mitra, 'id_tim' => $this->tim->id_tim, 'dikunci' => 1]);
        Usulan::create(['id_periode' => $this->periodeAktif->id_periode, 'kode_mitra' => $mitra2->kode_mitra, 'id_tim' => $this->tim->id_tim, 'dikunci' => 1]);

        // 4. Penilaian Teknis
        // M1: C2 = 100, C3 = 50 -> Max C2, Min C3
        NilaiKriteriaManual::create(['id_periode' => $this->periodeAktif->id_periode, 'id_tim' => $this->tim->id_tim, 'kode_mitra' => $mitra1->kode_mitra, 'id_kriteria' => $k2->id_kriteria, 'nilai' => 100]);
        NilaiKriteriaManual::create(['id_periode' => $this->periodeAktif->id_periode, 'id_tim' => $this->tim->id_tim, 'kode_mitra' => $mitra1->kode_mitra, 'id_kriteria' => $k3->id_kriteria, 'nilai' => 50]);
        // M2: C2 = 50, C3 = 100 -> Min C2, Max C3
        NilaiKriteriaManual::create(['id_periode' => $this->periodeAktif->id_periode, 'id_tim' => $this->tim->id_tim, 'kode_mitra' => $mitra2->kode_mitra, 'id_kriteria' => $k2->id_kriteria, 'nilai' => 50]);
        NilaiKriteriaManual::create(['id_periode' => $this->periodeAktif->id_periode, 'id_tim' => $this->tim->id_tim, 'kode_mitra' => $mitra2->kode_mitra, 'id_kriteria' => $k3->id_kriteria, 'nilai' => 100]);

        // Eksekusi
        $response = $this->actingAs($this->adminUser)->post(route('admin.smart.hitung'));

        $response->assertRedirect(route('admin.smart.proses'));
        
        $this->assertDatabaseHas('hasil_smart', [
            'id_periode' => $this->periodeAktif->id_periode,
            'kode_mitra' => $mitra1->kode_mitra
        ]);
        
        $this->assertDatabaseHas('hasil_smart', [
            'id_periode' => $this->periodeAktif->id_periode,
            'kode_mitra' => $mitra2->kode_mitra
        ]);
    }

    #[Test]
    public function ia_akan_menggunakan_tie_breaker_c4_atau_senioritas_saat_nilai_akhir_seri()
    {
        // Kriteria
        $k2 = Kriteria::create(['id_periode' => $this->periodeAktif->id_periode, 'kode' => 'C2', 'nama' => 'C2', 'tipe_input' => 'manual_ketua', 'tipe_kriteria' => 'benefit', 'masuk_ahp' => false, 'bobot_tetap' => 1, 'status_aktif' => true, 'urutan' => 2]);
        $k4 = Kriteria::create(['id_periode' => $this->periodeAktif->id_periode, 'kode' => 'C4', 'nama' => 'C4', 'tipe_input' => 'otomatis', 'tipe_kriteria' => 'benefit', 'masuk_ahp' => false, 'bobot_tetap' => 0, 'status_aktif' => true, 'urutan' => 4]);

        // Mitra 1 (Nilai sama, C4 sedikit, Junior)
        $mitra1 = Mitra::create(['kode_mitra' => 'M1', 'nama' => 'M1', 'tahun_bergabung' => 2025, 'status_aktif' => 1]);
        // Mitra 2 (Nilai sama, C4 banyak, Junior)
        $mitra2 = Mitra::create(['kode_mitra' => 'M2', 'nama' => 'M2', 'tahun_bergabung' => 2025, 'status_aktif' => 1]);
        // Mitra 3 (Nilai sama, C4 banyak, Senior) -> Pemenang Mutlak
        $mitra3 = Mitra::create(['kode_mitra' => 'M3', 'nama' => 'M3', 'tahun_bergabung' => 2010, 'status_aktif' => 1]);

        Usulan::create(['id_periode' => $this->periodeAktif->id_periode, 'kode_mitra' => $mitra1->kode_mitra, 'id_tim' => $this->tim->id_tim]);
        Usulan::create(['id_periode' => $this->periodeAktif->id_periode, 'kode_mitra' => $mitra2->kode_mitra, 'id_tim' => $this->tim->id_tim]);
        Usulan::create(['id_periode' => $this->periodeAktif->id_periode, 'kode_mitra' => $mitra3->kode_mitra, 'id_tim' => $this->tim->id_tim]);

        // Beri C2 persis sama (agar seri di Utility 1.0)
        NilaiKriteriaManual::create(['id_periode' => $this->periodeAktif->id_periode, 'id_tim' => $this->tim->id_tim, 'kode_mitra' => $mitra1->kode_mitra, 'id_kriteria' => $k2->id_kriteria, 'nilai' => 80]);
        NilaiKriteriaManual::create(['id_periode' => $this->periodeAktif->id_periode, 'id_tim' => $this->tim->id_tim, 'kode_mitra' => $mitra2->kode_mitra, 'id_kriteria' => $k2->id_kriteria, 'nilai' => 80]);
        NilaiKriteriaManual::create(['id_periode' => $this->periodeAktif->id_periode, 'id_tim' => $this->tim->id_tim, 'kode_mitra' => $mitra3->kode_mitra, 'id_kriteria' => $k2->id_kriteria, 'nilai' => 80]);

        // Untuk C4, dikalkulasi dari DetailKegiatanMitra.
        $kegiatan = \App\Models\Kegiatan::create(['id_periode' => $this->periodeAktif->id_periode, 'nama_kegiatan' => 'K1', 'bulan' => 1, 'tahun_kegiatan' => 2026]);
        
        // M2 and M3 diberi 1 kegiatan agar C4 lebih banyak dari M1
        \App\Models\DetailKegiatanMitra::create(['id_kegiatan' => $kegiatan->id_kegiatan, 'kode_mitra' => $mitra2->kode_mitra, 'id_tim' => $this->tim->id_tim]);
        \App\Models\DetailKegiatanMitra::create(['id_kegiatan' => $kegiatan->id_kegiatan, 'kode_mitra' => $mitra3->kode_mitra, 'id_tim' => $this->tim->id_tim]);

        $this->actingAs($this->adminUser)->post(route('admin.smart.hitung'));

        // Cek ranking
        $h1 = HasilSmart::where('kode_mitra', $mitra1->kode_mitra)->first();
        $h2 = HasilSmart::where('kode_mitra', $mitra2->kode_mitra)->first();
        $h3 = HasilSmart::where('kode_mitra', $mitra3->kode_mitra)->first();

        // Ranking 1 = M3 (C4 banyak, Paling Senior)
        // Ranking 2 = M2 (C4 banyak, Junior)
        // Ranking 3 = M1 (C4 0)
        $this->assertEquals(1, $h3->ranking);
        $this->assertEquals(2, $h2->ranking);
        $this->assertEquals(3, $h1->ranking);
    }

    #[Test]
    public function ia_akan_menolak_menghitung_smart_jika_supervisor_sudah_konfirmasi_final()
    {
        $mitra1 = Mitra::create(['kode_mitra' => 'MX', 'nama' => 'MX', 'status_aktif' => 1]);
        
        KonfirmasiTeladan::create([
            'id_periode' => $this->periodeAktif->id_periode,
            'kode_mitra' => $mitra1->kode_mitra,
            'ranking_final' => 1,
            'status_teladan' => true,
            'id_konfirmator' => $this->adminUser->id_user
        ]);

        $response = $this->actingAs($this->adminUser)->post(route('admin.smart.hitung'));

        $response->assertSessionHas('error');
    }
}
