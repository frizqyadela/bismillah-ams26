<?php
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
class HasilSmart extends Model
{
    protected $table = 'hasil_smart';
    protected $fillable = [
        'id_periode', 'id_mitra', 'nilai_akhir',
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
        return $this->belongsTo(Mitra::class, 'id_mitra')->withTrashed();
    }
}