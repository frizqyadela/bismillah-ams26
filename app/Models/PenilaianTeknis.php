<?php
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
class PenilaianTeknis extends Model
{
    protected $table = 'penilaian_teknis';
    protected $fillable = ['id_periode', 'id_mitra', 'id_tim', 'c1', 'c2', 'c3'];
 
    protected $casts = [
        'c1' => 'decimal:2',
        'c2' => 'decimal:2',
        'c3' => 'decimal:2',
    ];
 
    public function periode()
    {
        return $this->belongsTo(Periode::class, 'id_periode');
    }
 
    public function mitra()
    {
        return $this->belongsTo(Mitra::class, 'id_mitra')->withTrashed();
    }
 
    public function tim()
    {
        return $this->belongsTo(Tim::class, 'id_tim')->withTrashed();
    }
 
    public function penilai()
    {
        // Dinamis merujuk ke ketua tim pada periode tersebut
        return $this->tim?->pimpinan()
                    ->where('id_periode', $this->id_periode)
                    ->first()?->user;
    }
}