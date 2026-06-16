<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Support\Facades\Auth;
  
class ActivityLog extends Model
{
    use HasUuids;
    protected $table = 'activity_logs';
    protected $primaryKey = 'id_activity_log';
 
    protected $fillable = [
        'id_user',
        'nama_user',
        'role',
        'aksi',
        'modul',
        'keterangan',
        'ip_address',
    ];
 
    // Relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
 
    // Helper statis untuk merekam aktivitas
    public static function catat(string $aksi, string $modul, string $keterangan): void
    {
        $user = Auth::user();
 
        static::create([
            'id_user'     => $user?->id_user,
            'nama_user'   => $user?->nama ?? 'System',
            'role'        => $user?->role ?? '-',
            'aksi'        => $aksi,
            'modul'       => $modul,
            'keterangan'  => $keterangan,
            'ip_address'  => request()->ip(),
        ]);
    }
}
