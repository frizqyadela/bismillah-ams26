<?php

namespace Tests\Feature\Admin;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Mitra;

class MitraControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $adminUser;

    protected function setUp(): void
    {
        parent::setUp();
        // Setup: Buat user dengan role admin
        $this->adminUser = User::factory()->create([
            'role' => 'admin',
            'status_aktif' => 1
        ]);
    }

    /**
     * @test (Nomor 1: Uji index)
     */
    public function ia_bisa_menampilkan_halaman_index_mitra()
    {
        $response = $this->actingAs($this->adminUser)->get(route('admin.mitra.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.mitra.index');
    }

    /**
     * @test (Nomor 2: Uji store valid)
     */
    public function ia_bisa_menyimpan_data_mitra_baru()
    {
        $dataMitra = [
            'nama' => 'Budi Susanto',
            'no_telp' => '081234567890',
            'email' => 'budi@example.com',
            'status_aktif' => 1,
        ];

        $response = $this->actingAs($this->adminUser)->post(route('admin.mitra.store'), $dataMitra);

        // Pastikan redirect sukses
        $response->assertRedirect(route('admin.mitra.index'));
        $response->assertSessionHas('success');

        // Pastikan data tersimpan di DB
        $this->assertDatabaseHas('mitra', [
            'nama' => 'Budi Susanto',
            'email' => 'budi@example.com'
        ]);
    }

    /**
     * @test (Nomor 3: Uji store duplikat / invalid)
     */
    public function ia_akan_menolak_input_mitra_jika_nomor_telepon_duplikat()
    {
        // 1. Buat mitra pertama
        Mitra::create([
            'kode_mitra' => 'MIT-001',
            'nama' => 'Mitra Lama',
            'no_telp' => '08111111111',
            'status_aktif' => 1
        ]);

        // 2. Coba input mitra baru dengan nomor telepon yang sama (Partisi Invalid)
        $dataMitraBaru = [
            'nama' => 'Mitra Baru',
            'no_telp' => '08111111111', // Duplikat
            'email' => 'baru@example.com',
            'status_aktif' => 1,
        ];

        $response = $this->actingAs($this->adminUser)->post(route('admin.mitra.store'), $dataMitraBaru);

        // Pastikan gagal dan kembali dengan error validasi pada field 'no_telp'
        $response->assertSessionHasErrors(['no_telp']);
        
        // Pastikan data kedua TIDAK masuk ke database
        $this->assertDatabaseMissing('mitra', [
            'nama' => 'Mitra Baru'
        ]);
    }


    /**
     * @test (Nomor 5: Uji update valid)
     */
    public function ia_bisa_memperbarui_data_mitra()
    {
        $mitra = Mitra::create([
            'kode_mitra' => 'MIT-003',
            'nama' => 'Nama Lama',
            'no_telp' => '08333333333',
            'status_aktif' => 1
        ]);

        $updateData = [
            'nama' => 'Nama Baru Diperbarui',
            'status_aktif' => 1
        ];

        $response = $this->actingAs($this->adminUser)->put(route('admin.mitra.update', $mitra->kode_mitra), $updateData);

        $response->assertRedirect(route('admin.mitra.index'));
        
        $this->assertDatabaseHas('mitra', [
            'kode_mitra' => $mitra->kode_mitra,
            'nama' => 'Nama Baru Diperbarui'
        ]);
    }

    /**
     * @test (Nomor 7: Uji destroy)
     */
    public function ia_bisa_menghapus_data_mitra()
    {
        $mitra = Mitra::create([
            'kode_mitra' => 'MIT-004',
            'nama' => 'Mitra Dihapus',
            'no_telp' => '08444444444',
            'status_aktif' => 1
        ]);

        $response = $this->actingAs($this->adminUser)->delete(route('admin.mitra.destroy', $mitra->kode_mitra));

        $response->assertRedirect(route('admin.mitra.index'));

        // Pastikan di database terhapus (atau tercatat sebagai soft delete di kolom deleted_at)
        $this->assertSoftDeleted('mitra', [
            'kode_mitra' => $mitra->kode_mitra
        ]);
    }
}
