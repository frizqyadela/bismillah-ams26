<?php
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
  
class NilaiKriteriaManual extends Model
{
    use HasUuids;
    protected $table = 'nilai_kriteria_manuals';
    protected $primaryKey = 'id_nilai_kriteria_manual';
    protected $fillable = [
        'id_periode', 'kode_mitra', 'id_tim', 'id_kriteria', 'id_penilai', 'nilai'
    ];
 
    public function periode()
    {
        return $this->belongsTo(Periode::class, 'id_periode');
    }
 
    public function kriteria()
    {
        return $this->belongsTo(Kriteria::class, 'id_kriteria');
    }
 
    public function tim()
    {
        return $this->belongsTo(Tim::class, 'id_tim')->withTrashed();
    }
 
    public function penilai()
    {
        return $this->belongsTo(User::class, 'id_penilai', 'id_user')->withTrashed();
    }
 
    public function mitra()
    {
        return $this->belongsTo(Mitra::class, 'kode_mitra', 'kode_mitra')->withTrashed();
    }
}
