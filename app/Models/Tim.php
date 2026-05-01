<?php
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
 
class Tim extends Model
{
    use HasFactory;
 
    protected $table = 'tim';
    protected $fillable = ['nama_tim', 'id_ketua'];
 
    // Relasi ke user (ketua tim)
    public function ketua()
    {
        return $this->belongsTo(User::class, 'id_ketua');
    }
 
    // Relasi ke detail_kegiatan_mitra
    public function kegiatanMitra()
    {
        return $this->hasMany(DetailKegiatanMitra::class, 'id_tim');
    }
 
    // Relasi ke usulan
    public function usulan()
    {
        return $this->hasMany(Usulan::class, 'id_tim');
    }
 
    // Relasi ke penilaian teknis
    public function penilaianTeknis()
    {
        return $this->hasMany(PenilaianTeknis::class, 'id_tim');
    }
 
    // Mitra yang pernah dipakai tim ini (via detail_kegiatan_mitra)
    public function riwayatMitra()
    {
        return $this->belongsToMany(Mitra::class, 'detail_kegiatan_mitra', 'id_tim', 'id_mitra')
                    ->distinct();
    }

    // Tim ini di-assign ke kegiatan apa saja (many-to-many)
    public function kegiatan()
    {
        return $this->belongsToMany(Kegiatan::class, 'detail_kegiatan_tim', 'id_tim', 'id_kegiatan');
    }
}