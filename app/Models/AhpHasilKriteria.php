<?php
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
class AhpHasilKriteria extends Model
{
    protected $table = 'ahp_hasil_kriteria';
    protected $fillable = ['id_periode', 'id_kriteria', 'bobot'];
 
    protected $casts = ['bobot' => 'decimal:8'];
 
    public function periode()
    {
        return $this->belongsTo(Periode::class, 'id_periode');
    }
 
    public function kriteria()
    {
        return $this->belongsTo(Kriteria::class, 'id_kriteria');
    }
}