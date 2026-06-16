<?php
namespace App\Models;
  
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
  
class AhpMatriks extends Model
{
    use HasUuids;
    protected $table = 'ahp_matriks';
    protected $primaryKey = 'id_ahp_matriks';
    protected $fillable = ['id_periode', 'id_kriteria_1', 'id_kriteria_2', 'nilai'];
  
    public function periode()
    {
        return $this->belongsTo(Periode::class, 'id_periode', 'id_periode');
    }
  
    public function kriteria1()
    {
        return $this->belongsTo(Kriteria::class, 'id_kriteria_1', 'id_kriteria');
    }
  
    public function kriteria2()
    {
        return $this->belongsTo(Kriteria::class, 'id_kriteria_2', 'id_kriteria');
    }
}