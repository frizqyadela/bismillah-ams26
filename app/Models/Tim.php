<?php
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
  
class Tim extends Model
{
    use HasFactory, SoftDeletes, HasUuids;
 
    protected $table = 'tim';
    protected $primaryKey = 'id_tim';
    protected $fillable = ['nama_tim'];
 
    // Relasi ke pimpinan_tim (dinamis per periode)
    public function pimpinan()
    {
        return $this->hasMany(PimpinanTim::class, 'id_tim');
    }

    /**
     * Helper untuk mendapatkan ketua tim pada periode aktif saat ini
     */
    public function ketuaSaatIni()
    {
        $periodeAktif = Periode::where('status', 'aktif')->first();
        if (!$periodeAktif) return null;

        $pimpinan = $this->pimpinan()->where('id_periode', $periodeAktif->id_periode)->first();
        return $pimpinan ? $pimpinan->user : null;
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
 
    // Relasi ke nilai kriteria manual
    public function nilaiKriteriaManuals()
    {
        return $this->hasMany(NilaiKriteriaManual::class, 'id_tim');
    }
 
    // Mitra yang pernah dipakai tim ini (via detail_kegiatan_mitra)
    public function riwayatMitra()
    {
        return $this->belongsToMany(Mitra::class, 'detail_kegiatan_mitra', 'id_tim', 'kode_mitra')
                    ->distinct();
    }

    // Tim ini di-assign ke kegiatan apa saja (many-to-many)
    public function kegiatan()
    {
        return $this->belongsToMany(Kegiatan::class, 'detail_kegiatan_tim', 'id_tim', 'id_kegiatan');
    }
}