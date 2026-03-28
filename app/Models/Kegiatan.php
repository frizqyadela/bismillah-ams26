<?php
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
class Kegiatan extends Model
{
    protected $table = 'kegiatan';
    protected $fillable = ['id_periode', 'nama_kegiatan', 'bulan', 'tahun_kegiatan'];
 
    public function periode()
    {
        return $this->belongsTo(Periode::class, 'id_periode');
    }
 
    public function kegiatanMitra()
    {
        return $this->hasMany(KegiatanMitra::class, 'id_kegiatan');
    }
 
    // Mitra yang terlibat di kegiatan ini
    public function mitra()
    {
        return $this->belongsToMany(Mitra::class, 'kegiatan_mitra', 'id_kegiatan', 'id_mitra');
    }
}