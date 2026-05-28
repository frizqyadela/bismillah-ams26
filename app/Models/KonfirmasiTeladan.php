<?php
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
class KonfirmasiTeladan extends Model
{
    protected $table = 'konfirmasi_teladan';
    
    protected $fillable = [
        'id_periode', 'id_mitra', 'ranking_final',
        'status_teladan', 'catatan', 'id_konfirmator', 'confirmed_at'
    ];
 
    public $timestamps = false;
    const CREATED_AT = 'confirmed_at';
 
    protected $casts = ['status_teladan' => 'boolean'];
 
    public function periode()
    {
        return $this->belongsTo(Periode::class, 'id_periode');
    }
 
    public function mitra()
    {
        return $this->belongsTo(Mitra::class, 'id_mitra')->withTrashed();
    }
 
    public function konfirmator()
    {
        return $this->belongsTo(User::class, 'id_konfirmator');
    }
}