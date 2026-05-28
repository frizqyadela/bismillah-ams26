<?php
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
class PenilaianAdministrasi extends Model
{
    protected $table = 'penilaian_administrasi';
    protected $fillable = ['id_periode', 'id_mitra', 'id_tim', 'c5'];
 
    protected $casts = ['c5' => 'decimal:2'];
 
    public function periode()
    {
        return $this->belongsTo(Periode::class, 'id_periode');
    }
 
    public function mitra()
    {
        return $this->belongsTo(Mitra::class, 'id_mitra')->withTrashed();
    }
 
    public function penilai()
    {
        // Secara dinamis merujuk ke pimpinan tim di periode tersebut
        return $this->tim?->pimpinan()
                    ->where('id_periode', $this->id_periode)
                    ->first()?->user();
    }
}