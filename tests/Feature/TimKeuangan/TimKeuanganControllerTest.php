<?php

namespace Tests\Feature\TimKeuangan;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Periode;
use App\Models\Tim;
use App\Models\Mitra;
use App\Models\Usulan;
use App\Models\FasePeriode;
use App\Models\HasilSmart;
use App\Models\Kriteria;
use PHPUnit\Framework\Attributes\Test;

class TimKeuanganControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $keuanganUser;
    protected $periodeAktif;
    protected $tim;
    protected $mitra;
    protected $kriteriaC5;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutExceptionHandling();
        
        $this->keuanganUser = User::factory()->create([
            'role' => 'tim_keuangan',
            'status_aktif' => 1
        ]);

        $this->periodeAktif = Periode::create([
            'nama_periode' => 'Periode 2026',
            'tahun' => 2026,
            'status' => 'aktif',
            'id_admin' => User::factory()->create(['role' => 'admin'])->id
        ]);
        
        $ketua = User::factory()->create(['role' => 'ketua_tim']);
        
        $this->tim = Tim::create([
            'nama_tim' => 'Tim Sensus B',
            'id_ketua_tim' => $ketua->id
        ]);
        
        \App\Models\PimpinanTim::create([
            'id_user' => $ketua->id,
            'id_periode' => $this->periodeAktif->id,
            'id_tim' => $this->tim->id,
        ]);

        $this->mitra = Mitra::create([
            'kode_mitra' => 'MIT-005',
            'nama' => 'Rina',
            'status_aktif' => 1
        ]);
        
        Usulan::create([
            'id_periode' => $this->periodeAktif->id,
            'id_tim' => $this->tim->id,
            'id_mitra' => $this->mitra->id,
            'dikunci' => 1
        ]);
        
        $this->kriteriaC5 = Kriteria::create([
            'id_periode' => $this->periodeAktif->id,
            'kode' => 'C5',
            'nama' => 'Sikap',
            'tipe_input' => 'manual_keuangan',
            'tipe_kriteria' => 'benefit',
            'masuk_ahp' => 1,
            'status_aktif' => 1,
            'urutan' => 5
        ]);
    }

    #[Test]
    public function ia_bisa_menyimpan_nilai_administrasi_c5_sebelum_smart_dihitung()
    {
        // Gembok SMART = belum dihitung
        $response = $this->actingAs($this->keuanganUser)->post(route('tim-keuangan.simpan-c5'), [
            'nilai' => [
                [
                    'id_mitra' => $this->mitra->id,
                    'id_tim' => $this->tim->id,
                    $this->kriteriaC5->id => 95
                ]
            ]
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('nilai_kriteria_manuals', [
            'id_periode' => $this->periodeAktif->id,
            'id_tim' => $this->tim->id,
            'id_mitra' => $this->mitra->id,
            'id_kriteria' => $this->kriteriaC5->id,
            'nilai' => 95
        ]);
    }

    #[Test]
    public function ia_akan_ditolak_menyimpan_nilai_c5_jika_smart_sudah_dihitung()
    {
        // Simulasi SMART sudah dihitung oleh Admin
        HasilSmart::create([
            'id_periode' => $this->periodeAktif->id,
            'id_mitra' => $this->mitra->id,
            'nilai_akhir' => 0.850,
            'ranking' => 1,
            'detail_raw' => '[]',
            'detail_evaluasi' => '[]',
        ]);

        // Karena kita set withoutExceptionHandling(), jika ada validasi/error kita harus catch
        // Tetapi di controller, dia return back()->with('error', ...).
        // Jadi withExceptionHandling() lebih baik dihidupkan untuk test ini jika kita mengecek pesan session.
        // Tetapi karena kita tidak mematikan ValidationException, ini aman.
        // Jika withoutExceptionHandling aktif, `back()` tanpa URL default akan exception.
        // Mari kita matikan setUp punya tanpa exception handling sementara.
        $this->withExceptionHandling();
        
        $response = $this->actingAs($this->keuanganUser)->post(route('tim-keuangan.simpan-c5'), [
            'nilai' => [
                [
                    'id_mitra' => $this->mitra->id,
                    'id_tim' => $this->tim->id,
                    $this->kriteriaC5->id => 100
                ]
            ]
        ]);

        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('nilai_kriteria_manuals', [
            'nilai' => 100
        ]);
    }
}
