<?php
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
class KegiatanMitra extends Model
{
    protected $table = 'kegiatan_mitra';
    protected $fillable = ['id_kegiatan', 'id_mitra', 'id_tim', 'id_ketua'];
 
    public $timestamps = false;
    const CREATED_AT = 'created_at';
 
    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class, 'id_kegiatan');
    }
 
    public function mitra()
    {
        return $this->belongsTo(Mitra::class, 'id_mitra');
    }
 
    public function tim()
    {
        return $this->belongsTo(Tim::class, 'id_tim');
    }
 
    public function ketua()
    {
        return $this->belongsTo(User::class, 'id_ketua');
    }
}