<?php
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
class Kriteria extends Model
{
    protected $table = 'kriteria';
    protected $fillable = [
        'id_periode', 'kode', 'nama', 'deskripsi',
        'tipe_input', 'masuk_ahp', 'bobot_tetap', 'urutan', 'status_aktif'
    ];
 
    protected $casts = [
        'masuk_ahp'   => 'boolean',
        'status_aktif'=> 'boolean',
        'bobot_tetap' => 'decimal:4',
    ];
 
    public function periode()
    {
        return $this->belongsTo(Periode::class, 'id_periode');
    }
 
    public function ahpHasilKriteria()
    {
        return $this->hasMany(AhpHasilKriteria::class, 'id_kriteria');
    }
 
    // Ambil bobot untuk periode tertentu
    public function getBobot($id_periode)
    {
        if (!$this->masuk_ahp) return $this->bobot_tetap;
 
        $hasil = $this->ahpHasilKriteria()
                      ->where('id_periode', $id_periode)
                      ->first();
        return $hasil ? $hasil->bobot : null;
    }
}