<?php
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
 
class KonfirmasiTeladan extends Model
{
    use HasUuids;
    public $timestamps = false;
    protected $table = 'konfirmasi_teladan';
    protected $primaryKey = 'id_konfirmasi_teladan';
    protected $fillable = [
        'id_periode', 'kode_mitra', 'ranking_final',
        'status_teladan', 'catatan', 'id_konfirmator',
        'confirmed_at',
    ];
 
    protected $casts = [
        'status_teladan' => 'boolean',
        'confirmed_at'   => 'datetime',
    ];
 
    public function periode()
    {
        return $this->belongsTo(Periode::class, 'id_periode');
    }
 
    public function mitra()
    {
        return $this->belongsTo(Mitra::class, 'kode_mitra', 'kode_mitra')->withTrashed();
    }
 
    public function konfirmator()
    {
        return $this->belongsTo(User::class, 'id_konfirmator', 'id_user');
    }
}