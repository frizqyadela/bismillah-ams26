<?php
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
 
class Periode extends Model
{
    use HasFactory, HasUuids;
 
    protected $table = 'periode';
    protected $primaryKey = 'id_periode';
    protected $fillable = ['nama_periode', 'tahun', 'status', 'id_admin'];

    // Relasi ke User (Admin yang membuat)
    public function admin()
    {
        return $this->belongsTo(User::class, 'id_admin');
    }
 
    // Relasi ke fase_periode
    public function fase()
    {
        return $this->hasMany(FasePeriode::class, 'id_periode');
    }
 
    // Relasi ke kriteria
    public function kriteria()
    {
        return $this->hasMany(Kriteria::class, 'id_periode');
    }
 
    // Relasi ke kegiatan
    public function kegiatan()
    {
        return $this->hasMany(Kegiatan::class, 'id_periode');
    }
 
    // Relasi ke ahp matriks
    public function ahpMatriks()
    {
        return $this->hasMany(AhpMatriks::class, 'id_periode');
    }
 
    // Relasi ke ahp hasil periode
    public function ahpHasil()
    {
        return $this->hasOne(AhpHasilPeriode::class, 'id_periode');
    }
 
    // Relasi ke usulan
    public function usulan()
    {
        return $this->hasMany(Usulan::class, 'id_periode');
    }
 
    // Relasi ke hasil smart
    public function hasilSmart()
    {
        return $this->hasMany(HasilSmart::class, 'id_periode');
    }
 
    // Cek apakah bobot AHP sudah valid
    public function ahpValid(): bool
    {
        return $this->ahpHasil && $this->ahpHasil->status_valid;
    }
 
    // Ambil fase aktif saat ini
    public function faseAktif()
    {
        return $this->fase()->where('status', 'aktif')->first();
    }
}