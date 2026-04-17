<?php
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
class HasilSmart extends Model
{
    protected $table = 'hasil_smart';
    protected $fillable = [
        'id_periode', 'id_mitra', 'nilai_akhir',
        'ranking', 'detail_utility', 'detail_raw',
        'catatan_override' // <--- TAMBAHKAN BARIS INI
    ];
 
    protected $casts = [
        'c1_rata'    => 'decimal:2',
        'c2_rata'    => 'decimal:2',
        'c3_rata'    => 'decimal:2',
        'c5_nilai'   => 'decimal:2',
        'skor_smart' => 'decimal:8',
        'nilai_akhir'=> 'decimal:6',
    ];
 
    public function periode()
    {
        return $this->belongsTo(Periode::class, 'id_periode');
    }
 
    public function mitra()
    {
        return $this->belongsTo(Mitra::class, 'id_mitra');
    }
}