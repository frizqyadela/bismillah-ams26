<?php
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
 
class Mitra extends Model
{
    use HasFactory, SoftDeletes;
 
    protected $table = 'mitra';
    protected $primaryKey = 'kode_mitra';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'kode_mitra', 'nama', 'posisi', 'tempat_lahir', 'tanggal_lahir',
        'jenis_kelamin', 'pendidikan', 'pekerjaan_lain',
        'no_telp', 'email', 'alamat', 'status_aktif', 'tahun_bergabung'
    ];
 
    protected $casts = [
        'tanggal_lahir' => 'date',
        'status_aktif'  => 'boolean',
    ];
 
    // Relasi ke detail_kegiatan_mitra
    public function kegiatanMitra()
    {
        return $this->hasMany(DetailKegiatanMitra::class, 'kode_mitra', 'kode_mitra');
    }
 
    // Relasi ke usulan
    public function usulan()
    {
        return $this->hasMany(Usulan::class, 'kode_mitra', 'kode_mitra');
    }
 
    // Relasi ke nilai kriteria manual
    public function nilaiKriteriaManuals()
    {
        return $this->hasMany(NilaiKriteriaManual::class, 'kode_mitra', 'kode_mitra');
    }
 
    // Relasi ke hasil smart
    public function hasilSmart()
    {
        return $this->hasMany(HasilSmart::class, 'kode_mitra', 'kode_mitra');
    }
 
    // Relasi ke konfirmasi teladan
    public function konfirmasiTeladan()
    {
        return $this->hasMany(KonfirmasiTeladan::class, 'kode_mitra', 'kode_mitra');
    }
 
    // Hitung C4 untuk periode tertentu
    public function hitungC4($id_periode)
    {
        return $this->kegiatanMitra()
                    ->whereHas('kegiatan', fn($q) => $q->where('id_periode', $id_periode))
                    ->count();
    }
 
    // Cek apakah pernah jadi mitra teladan
    public function pernahMenang(): bool
    {
        return $this->konfirmasiTeladan()
                    ->where('status_teladan', true)
                    ->exists();
    }

    public static function generateKodeMitra(): string
    {
        $tahun  = date('Y');
        $prefix = 'MTR-' . $tahun . '-';

        $last = self::withTrashed()
                    ->where('kode_mitra', 'like', $prefix . '%')
                    ->orderBy('kode_mitra', 'desc')
                    ->first();

        if ($last) {
            $lastNumber = intval(substr($last->kode_mitra, -3));
            $newNumber  = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '001';
        }

        return $prefix . $newNumber;
    }
}