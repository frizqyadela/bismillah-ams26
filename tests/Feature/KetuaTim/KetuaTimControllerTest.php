<?php

namespace Tests\Feature\KetuaTim;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Periode;
use App\Models\Tim;
use App\Models\Mitra;
use App\Models\Kegiatan;
use App\Models\FasePeriode;
use App\Models\Usulan;
use App\Models\DetailKegiatanMitra;
use App\Models\Kriteria;
use PHPUnit\Framework\Attributes\Test;

class KetuaTimControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $ketuaUser;
    protected $tim;
    protected $periodeAktif;
    protected $kriteriaC2;
    protected $kriteriaC3;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutExceptionHandling();
        
        $this->ketuaUser = User::factory()->create([
            'role' => 'ketua_tim',
            'status_aktif' => 1
        ]);

        $this->tim = Tim::create([
            'nama_tim' => 'Tim Pengujian'
        ]);

        $this->periodeAktif = Periode::create([
            'nama_periode' => 'Periode 2026',
            'tahun' => 2026,
            'status' => 'aktif',
            'id_admin' => User::factory()->create(['role' => 'admin'])->id_user
        ]);
        
        \App\Models\PimpinanTim::create([
            'id_user' => $this->ketuaUser->id_user,
            'id_periode' => $this->periodeAktif->id_periode,
            'id_tim' => $this->tim->id_tim,
        ]);
        
        // Buat fase 3 dan 4 agar fitur berjalan
        FasePeriode::create([
            'id_periode' => $this->periodeAktif->id_periode,
            'fase' => '3',
            'tanggal_buka' => now()->addDays(5),
            'tanggal_tutup' => now()->addDays(10),
        ]);
        
        FasePeriode::create([
            'id_periode' => $this->periodeAktif->id_periode,
            'fase' => '4',
            'tanggal_buka' => now()->subDays(5),
            'tanggal_tutup' => now()->addDays(5),
        ]);

        $this->kriteriaC2 = Kriteria::create([
            'id_periode' => $this->periodeAktif->id_periode,
            'kode' => 'C2',
            'nama' => 'Pemahaman IT',
            'tipe_input' => 'manual_ketua',
            'tipe_kriteria' => 'benefit',
            'masuk_ahp' => 1,
            'status_aktif' => 1,
            'urutan' => 2
        ]);
        $this->kriteriaC3 = Kriteria::create([
            'id_periode' => $this->periodeAktif->id_periode,
            'kode' => 'C3',
            'nama' => 'Komunikasi',
            'tipe_input' => 'manual_ketua',
            'tipe_kriteria' => 'benefit',
            'masuk_ahp' => 1,
            'status_aktif' => 1,
            'urutan' => 3
        ]);
    }

    #[Test]
    public function ia_bisa_menandai_mitra_di_kegiatan()
    {
        $kegiatan = Kegiatan::create([
            'id_periode' => $this->periodeAktif->id_periode,
            'nama_kegiatan' => 'Sensus A',
            'bulan' => 7,
            'tahun_kegiatan' => 2026
        ]);
        $kegiatan->tim()->attach($this->tim->id_tim);

        $mitra = Mitra::create([
            'kode_mitra' => 'MIT-001',
            'nama' => 'Budi',
            'status_aktif' => 1
        ]);

        $response = $this->actingAs($this->ketuaUser)->post(route('ketua-tim.tandai-mitra', $kegiatan->id_kegiatan), [
            'id_mitra' => $mitra->kode_mitra
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('detail_kegiatan_mitra', [
            'id_kegiatan' => $kegiatan->id_kegiatan,
            'kode_mitra' => $mitra->kode_mitra,
            'id_tim' => $this->tim->id_tim
        ]);
    }

    #[Test]
    public function ia_bisa_mengusulkan_kandidat_jika_belum_mencapai_batas_5()
    {
        $mitra = Mitra::create([
            'kode_mitra' => 'MIT-002',
            'nama' => 'Susi',
            'status_aktif' => 1
        ]);

        $response = $this->actingAs($this->ketuaUser)->post(route('ketua-tim.simpan-usulan'), [
            'id_mitra' => $mitra->kode_mitra,
            'alasan_pengusulan' => 'Kinerja sangat baik'
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('usulan', [
            'id_periode' => $this->periodeAktif->id_periode,
            'kode_mitra' => $mitra->kode_mitra,
            'id_tim' => $this->tim->id_tim
        ]);
    }

    #[Test]
    public function ia_akan_ditolak_mengusulkan_kandidat_jika_sudah_5_kandidat()
    {
        // Setup 5 kandidat
        for ($i = 1; $i <= 5; $i++) {
            $mitra = Mitra::create([
                'kode_mitra' => 'MIT-' . (100 + $i),
                'nama' => 'Mitra ' . $i,
                'status_aktif' => 1
            ]);
            Usulan::create([
                'id_periode' => $this->periodeAktif->id_periode,
                'id_tim' => $this->tim->id_tim,
                'kode_mitra' => $mitra->kode_mitra,
            ]);
        }

        // Kandidat ke-6
        $mitra6 = Mitra::create([
            'kode_mitra' => 'MIT-106',
            'nama' => 'Mitra 6',
            'status_aktif' => 1
        ]);

        $response = $this->actingAs($this->ketuaUser)->post(route('ketua-tim.simpan-usulan'), [
            'id_mitra' => $mitra6->kode_mitra,
            'alasan_pengusulan' => 'Bagus'
        ]);

        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('usulan', [
            'kode_mitra' => $mitra6->kode_mitra
        ]);
    }

    #[Test]
    public function ia_bisa_mengunci_nominasi_jika_sudah_memilih_5_kandidat()
    {
        for ($i = 1; $i <= 5; $i++) {
            $mitra = Mitra::create([
                'kode_mitra' => 'MIT-20' . $i,
                'nama' => 'Mitra Usul ' . $i,
                'status_aktif' => 1
            ]);
            Usulan::create([
                'id_periode' => $this->periodeAktif->id_periode,
                'id_tim' => $this->tim->id_tim,
                'kode_mitra' => $mitra->kode_mitra,
            ]);
        }

        $response = $this->actingAs($this->ketuaUser)->post(route('ketua-tim.submit-nominasi'));

        $response->assertRedirect(route('ketua-tim.nilai'));
        
        $usulanDikunci = Usulan::where('id_periode', $this->periodeAktif->id_periode)
            ->where('id_tim', $this->tim->id_tim)
            ->where('dikunci', 1)
            ->count();
            
        $this->assertEquals(5, $usulanDikunci);
    }

    #[Test]
    public function ia_akan_ditolak_mengisi_nilai_jika_nominasi_belum_dikunci()
    {
        $mitra = Mitra::create([
            'kode_mitra' => 'MIT-009',
            'nama' => 'Mitra Nilai',
            'status_aktif' => 1
        ]);
        
        // Usulan tidak dikunci (dikunci = 0)
        Usulan::create([
            'id_periode' => $this->periodeAktif->id_periode,
            'id_tim' => $this->tim->id_tim,
            'kode_mitra' => $mitra->kode_mitra,
            'dikunci' => 0 
        ]);

        $response = $this->actingAs($this->ketuaUser)->post(route('ketua-tim.simpan-nilai'), [
            'nilai' => [
                [
                    'id_mitra' => $mitra->kode_mitra,
                    $this->kriteriaC2->id_kriteria => 80,
                    $this->kriteriaC3->id_kriteria => 90
                ]
            ]
        ]);

        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('nilai_kriteria_manuals', [
            'kode_mitra' => $mitra->kode_mitra
        ]);
    }

    #[Test]
    public function ia_bisa_menyimpan_nilai_teknis_jika_nominasi_sudah_dikunci_dan_fase_4_aktif()
    {
        $mitra = Mitra::create([
            'kode_mitra' => 'MIT-010',
            'nama' => 'Mitra Nilai Sukses',
            'status_aktif' => 1
        ]);
        
        // Usulan dikunci
        Usulan::create([
            'id_periode' => $this->periodeAktif->id_periode,
            'id_tim' => $this->tim->id_tim,
            'kode_mitra' => $mitra->kode_mitra,
            'dikunci' => 1 
        ]);

        $response = $this->actingAs($this->ketuaUser)->post(route('ketua-tim.simpan-nilai'), [
            'nilai' => [
                [
                    'id_mitra' => $mitra->kode_mitra,
                    $this->kriteriaC2->id_kriteria => 85,
                    $this->kriteriaC3->id_kriteria => 90
                ]
            ]
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('nilai_kriteria_manuals', [
            'id_periode' => $this->periodeAktif->id_periode,
            'id_tim' => $this->tim->id_tim,
            'kode_mitra' => $mitra->kode_mitra,
            'id_kriteria' => $this->kriteriaC2->id_kriteria,
            'nilai' => 85
        ]);
        $this->assertDatabaseHas('nilai_kriteria_manuals', [
            'id_periode' => $this->periodeAktif->id_periode,
            'id_tim' => $this->tim->id_tim,
            'kode_mitra' => $mitra->kode_mitra,
            'id_kriteria' => $this->kriteriaC3->id_kriteria,
            'nilai' => 90
        ]);
    }
}
