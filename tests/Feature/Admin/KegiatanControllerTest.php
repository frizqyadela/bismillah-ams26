<?php

namespace Tests\Feature\Admin;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;
use App\Models\User;
use App\Models\Kegiatan;
use App\Models\Periode;
use App\Models\FasePeriode;

class KegiatanControllerTest extends TestCase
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

        // Pastikan fase 3 belum tertutup (untuk mengizinkan penambahan/edit kegiatan)
        FasePeriode::create([
            'id_periode' => $this->periodeAktif->id_periode,
            'fase' => '3',
            'tanggal_buka' => now()->subDays(5),
            'tanggal_tutup' => now()->addDays(5), // Masih buka
        ]);
    }

    #[Test]
    public function ia_bisa_menampilkan_halaman_index_kegiatan()
    {
        $response = $this->actingAs($this->adminUser)->get(route('admin.kegiatan.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.kegiatan.index');
    }

    #[Test]
    public function ia_bisa_menyimpan_data_kegiatan_baru()
    {
        $data = [
            'nama_kegiatan' => 'Sensus Ekonomi',
            'bulan' => 5,
            'tahun_kegiatan' => 2026,
        ];

        $response = $this->actingAs($this->adminUser)->post(route('admin.kegiatan.store'), $data);

        $response->assertRedirect(route('admin.kegiatan.index'));
        $this->assertDatabaseHas('kegiatan', [
            'nama_kegiatan' => 'Sensus Ekonomi',
            'id_periode' => $this->periodeAktif->id_periode
        ]);
    }

    #[Test]
    public function ia_akan_menolak_menyimpan_kegiatan_jika_fase_3_sudah_tutup()
    {
        // Ubah fase 3 menjadi sudah tertutup di masa lalu
        FasePeriode::where('id_periode', $this->periodeAktif->id_periode)->update([
            'tanggal_tutup' => now()->subDays(1)
        ]);

        $data = [
            'nama_kegiatan' => 'Sensus Ekonomi Gagal',
            'bulan' => 5,
            'tahun_kegiatan' => 2026,
        ];

        $response = $this->actingAs($this->adminUser)->post(route('admin.kegiatan.store'), $data);

        // Harus gagal dan kembali dengan error perlindungan fase
        $response->assertRedirect(route('admin.kegiatan.index'));
        $response->assertSessionHas('error');
        
        $this->assertDatabaseMissing('kegiatan', [
            'nama_kegiatan' => 'Sensus Ekonomi Gagal'
        ]);
    }

    #[Test]
    public function ia_bisa_memperbarui_data_kegiatan()
    {
        $kegiatan = Kegiatan::create([
            'id_periode' => $this->periodeAktif->id_periode,
            'nama_kegiatan' => 'Kegiatan Lama',
            'bulan' => 4,
            'tahun_kegiatan' => 2026,
        ]);

        $data = [
            'nama_kegiatan' => 'Kegiatan Baru Diupdate',
            'bulan' => 6,
            'tahun_kegiatan' => 2026,
        ];

        $response = $this->actingAs($this->adminUser)->put(route('admin.kegiatan.update', $kegiatan->id_kegiatan), $data);

        $response->assertRedirect(route('admin.kegiatan.index'));
        $this->assertDatabaseHas('kegiatan', [
            'id_kegiatan' => $kegiatan->id_kegiatan,
            'nama_kegiatan' => 'Kegiatan Baru Diupdate',
            'bulan' => 6
        ]);
    }

    #[Test]
    public function ia_bisa_menghapus_data_kegiatan()
    {
        $kegiatan = Kegiatan::create([
            'id_periode' => $this->periodeAktif->id_periode,
            'nama_kegiatan' => 'Kegiatan Akan Dihapus',
            'bulan' => 7,
            'tahun_kegiatan' => 2026,
        ]);

        $response = $this->actingAs($this->adminUser)->delete(route('admin.kegiatan.destroy', $kegiatan->id_kegiatan));

        $response->assertRedirect(route('admin.kegiatan.index'));
        $this->assertSoftDeleted('kegiatan', [
            'id_kegiatan' => $kegiatan->id_kegiatan
        ]);
    }
}
