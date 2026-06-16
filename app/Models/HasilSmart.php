<?php
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
  
class HasilSmart extends Model
{
    use HasUuids;
    protected $table = 'hasil_smart';
    protected $primaryKey = 'id_hasil_smart';
    protected $fillable = [
        'id_periode', 'kode_mitra', 'nilai_akhir',
        'ranking', 'detail_evaluasi', 'detail_raw',
        'catatan_override',
    ];
 
    protected $casts = [
        'nilai_akhir' => 'decimal:6',
    ];
 
    public function periode()
    {
        return $this->belongsTo(Periode::class, 'id_periode');
    }
 
    public function mitra()
    {
        return $this->belongsTo(Mitra::class, 'kode_mitra', 'kode_mitra')->withTrashed();
    }
}