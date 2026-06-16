<?php
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
  
class Kegiatan extends Model
{
    use SoftDeletes, HasUuids;
    protected $table = 'kegiatan';
    protected $primaryKey = 'id_kegiatan';
    protected $fillable = ['id_periode', 'nama_kegiatan', 'bulan', 'tahun_kegiatan'];
 
    public function periode()
    {
        return $this->belongsTo(Periode::class, 'id_periode');
    }
 
    public function detailMitra()
    {
        return $this->hasMany(DetailKegiatanMitra::class, 'id_kegiatan');
    }
 
    // Mitra yang terlibat di kegiatan ini
    public function mitra()
    {
        return $this->belongsToMany(Mitra::class, 'detail_kegiatan_mitra', 'id_kegiatan', 'kode_mitra');
    }
 
    // Tim yang di-assign ke kegiatan ini (many-to-many)
    public function tim()
    {
        return $this->belongsToMany(Tim::class, 'detail_kegiatan_tim', 'id_kegiatan', 'id_tim');
    }
 
    // Cek apakah kegiatan ini di-assign ke tim tertentu
    public function untukTim(string $idTim): bool
    {
        return $this->tim()->where('tim.id_tim', $idTim)->exists();
    }
}