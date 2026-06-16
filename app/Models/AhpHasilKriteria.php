<?php
namespace App\Models;
  
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
  
class AhpHasilKriteria extends Model
{
    use HasUuids;
    protected $table = 'ahp_hasil_kriteria';
    protected $primaryKey = 'id_ahp_hasil_kriteria';
    protected $fillable = ['id_periode', 'id_kriteria', 'bobot'];
  
    protected $casts = ['bobot' => 'decimal:8'];
  
    public function periode()
    {
        return $this->belongsTo(Periode::class, 'id_periode', 'id_periode');
    }
  
    public function kriteria()
    {
        return $this->belongsTo(Kriteria::class, 'id_kriteria', 'id_kriteria');
    }
}