<?php

namespace Tests\Feature\Admin;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;
use App\Models\User;
use App\Models\Periode;
use App\Models\Kriteria;

class KriteriaControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $adminUser;
    protected $periodeAktif;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->adminUser = User::factory()->create([
            'role' => 'admin',
            'status_aktif' => 1
        ]);

        $this->periodeAktif = Periode::create([
            'nama_periode' => 'Periode 2026',
            'tahun' => 2026,
            'status' => 'aktif',
            'id_admin' => $this->adminUser->id_user
        ]);
    }

    #[Test]
    public function ia_bisa_menampilkan_halaman_kriteria_ahp_dan_smart()
    {
        $response = $this->actingAs($this->adminUser)->get(route('admin.kriteria.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.kriteria.index');
    }

    #[Test]
    public function ia_bisa_memperbarui_rubrik_dan_pengurang_skor_kriteria()
    {
        $kriteria = Kriteria::create([
            'id_periode' => $this->periodeAktif->id_periode,
            'kode' => 'KRT-1',
            'nama' => 'Kinerja',
            'tipe_input' => 'manual_ketua',
            'bobot_tetap' => 0.5,
            'rubrik' => 'Kosong',
            'pengurang_skor' => 0
        ]);

        $data = [
            'rubrik' => 'Detail Penilaian Kinerja',
            'pengurang_skor' => 2
        ];

        // Karena updateRubrik menggunakan response JSON
        $response = $this->actingAs($this->adminUser)->patchJson(route('admin.kriteria.update-rubrik', $kriteria->id_kriteria), $data);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        $this->assertDatabaseHas('kriteria', [
            'id_kriteria' => $kriteria->id_kriteria,
            'rubrik' => 'Detail Penilaian Kinerja',
            'pengurang_skor' => 2
        ]);
    }

    #[Test]
    public function ia_akan_menolak_update_rubrik_jika_pengurang_skor_negatif()
    {
        $kriteria = Kriteria::create([
            'id_periode' => $this->periodeAktif->id_periode,
            'kode' => 'KRT-2',
            'nama' => 'Disiplin',
            'tipe_input' => 'manual_ketua',
            'bobot_tetap' => 0.5,
            'rubrik' => 'Kosong',
            'pengurang_skor' => 0
        ]);

        $data = [
            'rubrik' => 'Detail Penilaian',
            'pengurang_skor' => -5 // Invalid, harus minimal 0
        ];

        $response = $this->actingAs($this->adminUser)->patchJson(route('admin.kriteria.update-rubrik', $kriteria->id_kriteria), $data);

        $response->assertStatus(422); // Unprocessable Entity
        $response->assertJsonValidationErrors(['pengurang_skor']);
    }
}
