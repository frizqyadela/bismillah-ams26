<?php
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
class AhpMatriks extends Model
{
    protected $table = 'ahp_matriks';
    protected $fillable = ['id_periode', 'id_kriteria_1', 'id_kriteria_2', 'nilai'];
 
    public function periode()
    {
        return $this->belongsTo(Periode::class, 'id_periode');
    }
 
    public function kriteria1()
    {
        return $this->belongsTo(Kriteria::class, 'id_kriteria_1');
    }
 
    public function kriteria2()
    {
        return $this->belongsTo(Kriteria::class, 'id_kriteria_2');
    }
}