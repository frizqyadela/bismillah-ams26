<?php
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
class Usulan extends Model
{
    protected $table = 'usulan';
    protected $fillable = ['id_periode', 'id_tim', 'id_mitra', 'alasan_pengusulan', 'dikunci'];
 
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
        return $this->belongsTo(Mitra::class, 'id_mitra')->withTrashed();
    }
}