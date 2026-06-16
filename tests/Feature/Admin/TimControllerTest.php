<?php
 
namespace Tests\Feature\Admin;
 
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Tim;
use App\Models\Periode;
 
class TimControllerTest extends TestCase
{
    use RefreshDatabase;
 
    protected $adminUser;
    protected $periode;
 
    protected function setUp(): void
    {
        parent::setUp();
        
        $this->adminUser = User::factory()->create([
            'role' => 'admin',
            'status_aktif' => 1
        ]);
 
        $this->periode = Periode::create([
            'nama_periode' => 'Periode 2026',
            'tahun' => 2026,
            'status' => 'aktif',
            'id_admin' => $this->adminUser->id_user
        ]);
    }
 
    /**
     * @test
     */
    public function ia_bisa_menampilkan_halaman_index_tim()
    {
        $response = $this->actingAs($this->adminUser)->get(route('admin.tim.index'));
 
        $response->assertStatus(200);
        $response->assertViewIs('admin.tim.index');
    }
 
    /**
     * @test
     */
    public function ia_bisa_menyimpan_data_tim_baru()
    {
        $data = [
            'nama_tim' => 'Tim Penilai 1',
        ];
 
        $response = $this->actingAs($this->adminUser)->post(route('admin.tim.store'), $data);
 
        $response->assertRedirect(route('admin.tim.index'));
        $this->assertDatabaseHas('tim', [
            'nama_tim' => 'Tim Penilai 1'
        ]);
    }
 
    /**
     * @test
     */
    public function ia_akan_menolak_input_jika_nama_tim_duplikat()
    {
        Tim::create(['nama_tim' => 'Tim Alpha']);
 
        $data = [
            'nama_tim' => 'Tim Alpha', // Duplikat
        ];
 
        $response = $this->actingAs($this->adminUser)->post(route('admin.tim.store'), $data);
 
        $response->assertSessionHasErrors(['nama_tim']);
        
        // Memastikan tidak ada dua tim bernama Tim Alpha di DB
        $this->assertEquals(1, Tim::where('nama_tim', 'Tim Alpha')->count());
    }
 
    /**
     * @test
     */
    public function ia_bisa_memperbarui_data_tim()
    {
        $tim = Tim::create(['nama_tim' => 'Tim Lama']);
 
        $data = [
            'nama_tim' => 'Tim Baru Diupdate',
        ];
 
        $response = $this->actingAs($this->adminUser)->put(route('admin.tim.update', $tim->id_tim), $data);
 
        $response->assertRedirect(route('admin.tim.index'));
        $this->assertDatabaseHas('tim', [
            'id_tim' => $tim->id_tim,
            'nama_tim' => 'Tim Baru Diupdate'
        ]);
    }
 
    /**
     * @test
     */
    public function ia_bisa_menghapus_data_tim()
    {
        $tim = Tim::create(['nama_tim' => 'Tim Dihapus']);
 
        $response = $this->actingAs($this->adminUser)->delete(route('admin.tim.destroy', $tim->id_tim));
 
        $response->assertRedirect(route('admin.tim.index'));
        $this->assertSoftDeleted('tim', [
            'id_tim' => $tim->id_tim
        ]);
    }
}
