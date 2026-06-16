<?php

namespace Tests\Feature\Supervisor;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Periode;
use App\Models\Mitra;
use App\Models\HasilSmart;
use App\Models\KonfirmasiTeladan;
use PHPUnit\Framework\Attributes\Test;

class SupervisorControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $supervisorUser;
    protected $periodeAktif;
    protected $mitras;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->supervisorUser = User::factory()->create([
            'role' => 'supervisor',
            'status_aktif' => 1
        ]);

        $this->periodeAktif = Periode::create([
            'nama_periode' => 'Periode 2026',
            'tahun' => 2026,
            'status' => 'aktif',
            'id_admin' => User::factory()->create(['role' => 'admin'])->id_user
        ]);

        $this->mitras = collect();
        for ($i = 1; $i <= 5; $i++) {
            $mitra = Mitra::create([
                'kode_mitra' => 'MIT-30' . $i,
                'nama' => 'Mitra Teladan ' . $i,
                'status_aktif' => 1
            ]);
            $this->mitras->push($mitra);

            HasilSmart::create([
                'id_periode' => $this->periodeAktif->id_periode,
                'kode_mitra' => $mitra->kode_mitra,
                'nilai_akhir' => (100 - $i) / 100, // 0.99, 0.98, ...
                'ranking' => $i,
                'detail_raw' => '[]',
                'detail_evaluasi' => '[]',
            ]);
        }
    }

    #[Test]
    public function ia_bisa_mengkonfirmasi_hasil_akhir_smart_sebagai_teladan()
    {
        $response = $this->actingAs($this->supervisorUser)->post(route('supervisor.konfirmasi'));

        $response->assertRedirect(route('supervisor.ranking'));
        
        $jumlahKonfirmasi = KonfirmasiTeladan::where('id_periode', $this->periodeAktif->id_periode)
            ->where('status_teladan', true)
            ->count();
            
        $this->assertEquals(5, $jumlahKonfirmasi);
    }

    #[Test]
    public function ia_bisa_mengoverride_atau_swap_ranking_kandidat()
    {
        $mitra1 = $this->mitras[0]; // Ranking 1
        $mitra2 = $this->mitras[1]; // Ranking 2

        $response = $this->actingAs($this->supervisorUser)->post(route('supervisor.override'), [
            'id_mitra_diganti' => $mitra1->kode_mitra,
            'id_mitra_baru' => $mitra2->kode_mitra,
            'catatan' => 'Pertimbangan khusus dari pimpinan'
        ]);

        $response->assertRedirect(route('supervisor.ranking'));

        $hasil1 = HasilSmart::where('kode_mitra', $mitra1->kode_mitra)->first();
        $hasil2 = HasilSmart::where('kode_mitra', $mitra2->kode_mitra)->first();

        $this->assertEquals(2, $hasil1->ranking);
        $this->assertEquals(1, $hasil2->ranking);
        $this->assertStringContainsString('Pertimbangan khusus', $hasil1->catatan_override);
    }

    #[Test]
    public function ia_akan_ditolak_mengoverride_jika_sudah_dikonfirmasi_final()
    {
        // Set sudah konfirmasi
        foreach ($this->mitras as $idx => $mitra) {
            KonfirmasiTeladan::create([
                'id_periode' => $this->periodeAktif->id_periode,
                'kode_mitra' => $mitra->kode_mitra,
                'ranking_final' => $idx + 1,
                'status_teladan' => true,
                'id_konfirmator' => $this->supervisorUser->id_user,
            ]);
        }

        $mitra1 = $this->mitras[0];
        $mitra2 = $this->mitras[1];

        $response = $this->actingAs($this->supervisorUser)->post(route('supervisor.override'), [
            'id_mitra_diganti' => $mitra1->kode_mitra,
            'id_mitra_baru' => $mitra2->kode_mitra,
            'catatan' => 'Telat swap'
        ]);

        $response->assertSessionHas('error');
        
        // Ranking tetap
        $hasil1 = HasilSmart::where('kode_mitra', $mitra1->kode_mitra)->first();
        $this->assertEquals(1, $hasil1->ranking);
    }
}
