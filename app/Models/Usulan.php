<?php
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
  
class Usulan extends Model
{
    use HasUuids;
    protected $table = 'usulan';
    protected $primaryKey = 'id_usulan';
    protected $fillable = ['id_periode', 'id_tim', 'kode_mitra', 'alasan_pengusulan', 'dikunci'];
 
    public function periode()
    {
        return $this->belongsTo(Periode::class, 'id_periode');
    }
 
    public function tim()
    {
        return $this->belongsTo(Tim::class, 'id_tim')->withTrashed();
    }
 
    public function mitra()
    {
        return $this->belongsTo(Mitra::class, 'kode_mitra', 'kode_mitra')->withTrashed();
    }
}