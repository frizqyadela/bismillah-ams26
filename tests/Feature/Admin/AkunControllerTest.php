<?php

namespace Tests\Feature\Admin;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AkunControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $adminUser;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->adminUser = User::factory()->create([
            'role' => 'admin',
            'status_aktif' => 1
        ]);
    }

    #[Test]
    public function ia_bisa_menampilkan_halaman_index_akun()
    {
        $response = $this->actingAs($this->adminUser)->get(route('admin.akun.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.akun.index');
    }

    #[Test]
    public function ia_bisa_membuat_akun_ketua_tim_baru()
    {
        $data = [
            'nama' => 'Ketua Tim Satu',
            'username' => 'ketuatim1',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'ketua_tim'
        ];

        $response = $this->actingAs($this->adminUser)->post(route('admin.akun.store'), $data);

        $response->assertRedirect(route('admin.akun.index'));
        $this->assertDatabaseHas('users', [
            'nama' => 'Ketua Tim Satu',
            'username' => 'ketuatim1',
            'role' => 'ketua_tim'
        ]);
    }

    #[Test]
    public function ia_akan_menolak_membuat_supervisor_jika_sudah_ada_supervisor_lain()
    {
        // 1. Buat supervisor pertama
        User::factory()->create([
            'nama' => 'Supervisor Lama',
            'username' => 'spv1',
            'role' => 'supervisor'
        ]);

        // 2. Coba buat supervisor kedua (harus ditolak karena aturan role tunggal)
        $data = [
            'nama' => 'Supervisor Baru',
            'username' => 'spv2',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'supervisor'
        ];

        $response = $this->actingAs($this->adminUser)->post(route('admin.akun.store'), $data);

        $response->assertSessionHas('error'); // Ditolak oleh gembok role tunggal
        $this->assertDatabaseMissing('users', [
            'username' => 'spv2'
        ]);
    }

    #[Test]
    public function ia_bisa_memperbarui_data_akun()
    {
        $akun = User::factory()->create([
            'nama' => 'User Lama',
            'username' => 'userlama',
            'role' => 'ketua_tim'
        ]);

        $data = [
            'nama' => 'User Diperbarui',
            'username' => 'userlama', // username sama
            'role' => 'ketua_tim'
        ];

        $response = $this->actingAs($this->adminUser)->put(route('admin.akun.update', $akun->id_user), $data);

        $response->assertRedirect(route('admin.akun.index'));
        $this->assertDatabaseHas('users', [
            'id_user' => $akun->id_user,
            'nama' => 'User Diperbarui'
        ]);
    }

    #[Test]
    public function ia_bisa_menonaktifkan_akun_pengguna()
    {
        $akun = User::factory()->create([
            'status_aktif' => 1
        ]);

        $response = $this->actingAs($this->adminUser)->patch(route('admin.akun.toggle', $akun->id_user));

        $response->assertRedirect();
        $this->assertDatabaseHas('users', [
            'id_user' => $akun->id_user,
            'status_aktif' => 0
        ]);
    }
}
