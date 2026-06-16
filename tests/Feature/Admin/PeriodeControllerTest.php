<?php

namespace Tests\Feature\Admin;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Periode;
use App\Models\Kriteria;
use PHPUnit\Framework\Attributes\Test;

class PeriodeControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $adminUser;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->adminUser = User::factory()->create([
            'role' => 'admin',
            'status_aktif' => 1,
            'password' => bcrypt('password123') // Untuk pengujian reset data
        ]);

        for ($i = 1; $i <= 5; $i++) {
            \App\Models\Mitra::create([
                'kode_mitra' => 'MIT-' . $i,
                'nama' => 'Mitra ' . $i,
                'status_aktif' => 1
            ]);
        }
    }

    #[Test]
    public function ia_akan_menolak_membuat_periode_jika_format_nama_tidak_sesuai_urutan()
    {
        $tahun = date('Y');
        
        $response = $this->actingAs($this->adminUser)->post(route('admin.periode.store'), [
            'tahun' => $tahun,
            'nama_periode' => 'AMS ' . $tahun . ' Asal-asalan' // Salah format
        ]);

        $response->assertSessionHasErrors('nama_periode');
        $this->assertDatabaseCount('periode', 0);
    }

    #[Test]
    public function ia_bisa_menyimpan_jadwal_fase_jika_tanggal_linear()
    {
        $periode = Periode::create([
            'nama_periode' => 'AMS 2026',
            'tahun' => 2026,
            'status' => 'draft',
            'id_admin' => $this->adminUser->id_user
        ]);

        $response = $this->actingAs($this->adminUser)->post(route('admin.periode.simpan-jadwal', $periode->id_periode), [
            'fase2_buka'  => '2026-02-01',
            'fase3_buka'  => '2026-03-01',
            'fase3_tutup' => '2026-04-01',
            'fase4_tutup' => '2026-05-01',
        ]);

        $response->assertRedirect(route('admin.periode.index'));
        $this->assertDatabaseHas('fase_periode', [
            'id_periode' => $periode->id_periode,
            'fase' => '3',
            'tanggal_buka' => '2026-03-01 00:00:00',
        ]);
        
        // Periode diaktifkan setelah jadwal disimpan
        $this->assertDatabaseHas('periode', [
            'id_periode' => $periode->id_periode,
            'status' => 'aktif'
        ]);
    }

    #[Test]
    public function ia_akan_menolak_jadwal_fase_jika_tanggal_fase_mundur_atau_tidak_linear()
    {
        $periode = Periode::create([
            'nama_periode' => 'AMS 2026',
            'tahun' => 2026,
            'status' => 'draft',
            'id_admin' => $this->adminUser->id_user
        ]);

        $response = $this->actingAs($this->adminUser)->post(route('admin.periode.simpan-jadwal', $periode->id_periode), [
            'fase2_buka'  => '2026-04-01',
            'fase3_buka'  => '2026-02-01', // Mundur! Error
            'fase3_tutup' => '2026-05-01',
            'fase4_tutup' => '2026-06-01',
        ]);

        $response->assertSessionHasErrors('fase3_buka');
        $this->assertDatabaseMissing('fase_periode', [
            'id_periode' => $periode->id_periode
        ]);
    }

    #[Test]
    public function ia_akan_menolak_perhitungan_ahp_jika_rasio_konsistensi_lebih_dari_10_persen()
    {
        $periode = Periode::create([
            'nama_periode' => 'AMS 2026',
            'tahun' => 2026,
            'status' => 'draft',
            'id_admin' => $this->adminUser->id_user
        ]);

        $k1 = Kriteria::create(['id_periode' => $periode->id_periode, 'kode' => 'C1', 'nama' => 'Ketepatan Waktu', 'tipe_input' => 'semi_otomatis', 'tipe_kriteria' => 'cost', 'masuk_ahp' => true, 'status_aktif' => true, 'urutan' => 1]);
        $k2 = Kriteria::create(['id_periode' => $periode->id_periode, 'kode' => 'C2', 'nama' => 'Kualitas Data', 'tipe_input' => 'manual_ketua', 'tipe_kriteria' => 'benefit', 'masuk_ahp' => true, 'status_aktif' => true, 'urutan' => 2]);
        $k3 = Kriteria::create(['id_periode' => $periode->id_periode, 'kode' => 'C3', 'nama' => 'Jumlah Kegiatan', 'tipe_input' => 'otomatis', 'tipe_kriteria' => 'benefit', 'masuk_ahp' => true, 'status_aktif' => true, 'urutan' => 3]);

        // Input matriks asal-asalan (A > B, B > C, tapi C > A -> inkonsisten parah)
        $payload = [
            "nilai_{$k1->id_kriteria}_{$k2->id_kriteria}" => 9,
            "nilai_{$k1->id_kriteria}_{$k3->id_kriteria}" => 1/9,
            "nilai_{$k2->id_kriteria}_{$k3->id_kriteria}" => 9,
        ];

        $response = $this->actingAs($this->adminUser)->post(route('admin.periode.hitung-ahp', $periode->id_periode), $payload);

        $response->assertSessionHas('error');
        // Pastikan ditolak dan disuruh kembali
        $this->assertDatabaseMissing('ahp_hasil_periode', [
            'id_periode' => $periode->id_periode
        ]);
    }

    #[Test]
    public function ia_bisa_menyimpan_hasil_ahp_jika_matriks_konsisten()
    {
        $periode = Periode::create([
            'nama_periode' => 'AMS 2026',
            'tahun' => 2026,
            'status' => 'draft',
            'id_admin' => $this->adminUser->id_user
        ]);

        $k1 = Kriteria::create(['id_periode' => $periode->id_periode, 'kode' => 'C1', 'nama' => 'Ketepatan Waktu', 'tipe_input' => 'semi_otomatis', 'tipe_kriteria' => 'cost', 'masuk_ahp' => true, 'status_aktif' => true, 'urutan' => 1]);
        $k2 = Kriteria::create(['id_periode' => $periode->id_periode, 'kode' => 'C2', 'nama' => 'Kualitas Data', 'tipe_input' => 'manual_ketua', 'tipe_kriteria' => 'benefit', 'masuk_ahp' => true, 'status_aktif' => true, 'urutan' => 2]);
        $k3 = Kriteria::create(['id_periode' => $periode->id_periode, 'kode' => 'C3', 'nama' => 'Jumlah Kegiatan', 'tipe_input' => 'otomatis', 'tipe_kriteria' => 'benefit', 'masuk_ahp' => true, 'status_aktif' => true, 'urutan' => 3]);

        // Input matriks konsisten sempurna
        $payload = [
            "nilai_{$k1->id_kriteria}_{$k2->id_kriteria}" => 2,
            "nilai_{$k1->id_kriteria}_{$k3->id_kriteria}" => 4,
            "nilai_{$k2->id_kriteria}_{$k3->id_kriteria}" => 2,
        ];

        $response = $this->actingAs($this->adminUser)->post(route('admin.periode.hitung-ahp', $periode->id_periode), $payload);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('ahp_hasil_periode', [
            'id_periode' => $periode->id_periode,
            'status_valid' => true
        ]);
    }

    #[Test]
    public function ia_akan_menolak_reset_data_jika_password_admin_salah()
    {
        $periode = Periode::create([
            'nama_periode' => 'AMS 2026',
            'tahun' => 2026,
            'status' => 'aktif',
            'id_admin' => $this->adminUser->id_user
        ]);

        $response = $this->actingAs($this->adminUser)->post(route('admin.periode.reset-data', $periode->id_periode), [
            'password_konfirmasi' => 'password_salah_total'
        ]);

        $response->assertSessionHas('error');
    }

    #[Test]
    public function ia_bisa_melakukan_reset_data_dengan_password_admin_yang_benar()
    {
        $periode = Periode::create([
            'nama_periode' => 'AMS 2026',
            'tahun' => 2026,
            'status' => 'aktif',
            'id_admin' => $this->adminUser->id_user
        ]);

        $tim = \App\Models\Tim::create(['nama_tim' => 'Tim 1']);
        \App\Models\PimpinanTim::create(['id_user' => $this->adminUser->id_user, 'id_periode' => $periode->id_periode, 'id_tim' => $tim->id_tim]);
        $mitra = \App\Models\Mitra::create(['kode_mitra' => 'M01', 'nama' => 'M', 'status_aktif' => 1]);

        // Buat data dummy untuk di-reset
        \App\Models\Usulan::create([
            'id_periode' => $periode->id_periode,
            'kode_mitra' => $mitra->kode_mitra,
            'id_tim' => $tim->id_tim
        ]);

        $response = $this->actingAs($this->adminUser)->post(route('admin.periode.reset-data', $periode->id_periode), [
            'password_konfirmasi' => 'password123'
        ]);
 
        $response->assertRedirect();
        $this->assertDatabaseMissing('usulan', [
            'id_periode' => $periode->id_periode
        ]);
    }

    #[Test]
    public function ia_akan_menolak_akses_ahp_jika_kriteria_wajib_tidak_lengkap()
    {
        $periode = Periode::create([
            'nama_periode' => 'AMS 2026',
            'tahun' => 2026,
            'status' => 'draft',
            'id_admin' => $this->adminUser->id_user
        ]);

        // Hanya masukkan kriteria manual, tidak ada semi_otomatis atau otomatis
        Kriteria::create(['id_periode' => $periode->id_periode, 'kode' => 'C1', 'nama' => 'Manual 1', 'tipe_input' => 'manual_ketua', 'tipe_kriteria' => 'benefit', 'masuk_ahp' => true, 'status_aktif' => true, 'urutan' => 1]);
        Kriteria::create(['id_periode' => $periode->id_periode, 'kode' => 'C2', 'nama' => 'Manual 2', 'tipe_input' => 'manual_keuangan', 'tipe_kriteria' => 'benefit', 'masuk_ahp' => true, 'status_aktif' => true, 'urutan' => 2]);

        $response = $this->actingAs($this->adminUser)->get(route('admin.periode.ahp', $periode->id_periode));

        $response->assertRedirect(route('admin.periode.kriteria', $periode->id_periode));
        $response->assertSessionHas('error');
    }

    #[Test]
    public function ia_akan_menolak_hitung_ahp_jika_kriteria_wajib_tidak_lengkap()
    {
        $periode = Periode::create([
            'nama_periode' => 'AMS 2026',
            'tahun' => 2026,
            'status' => 'draft',
            'id_admin' => $this->adminUser->id_user
        ]);

        $k1 = Kriteria::create(['id_periode' => $periode->id_periode, 'kode' => 'C1', 'nama' => 'Manual 1', 'tipe_input' => 'manual_ketua', 'tipe_kriteria' => 'benefit', 'masuk_ahp' => true, 'status_aktif' => true, 'urutan' => 1]);
        $k2 = Kriteria::create(['id_periode' => $periode->id_periode, 'kode' => 'C2', 'nama' => 'Manual 2', 'tipe_input' => 'manual_keuangan', 'tipe_kriteria' => 'benefit', 'masuk_ahp' => true, 'status_aktif' => true, 'urutan' => 2]);

        $payload = [
            "nilai_{$k1->id_kriteria}_{$k2->id_kriteria}" => 1,
        ];

        $response = $this->actingAs($this->adminUser)->post(route('admin.periode.hitung-ahp', $periode->id_periode), $payload);

        $response->assertRedirect(route('admin.periode.kriteria', $periode->id_periode));
        $response->assertSessionHas('error');
    }
}
