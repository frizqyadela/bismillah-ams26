<?php
namespace App\Models;
 
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
  
class User extends Authenticatable
{
    use HasFactory, Notifiable, HasUuids;

    protected $primaryKey = 'id_user';
 
    protected $fillable = ['nama', 'username', 'password', 'role', 'foto', 'status_aktif'];
 
    protected $hidden = ['password', 'remember_token'];
 
    protected $casts = ['password' => 'hashed'];
 
    // Relasi baru: Banyak penugasan tim lintas periode
    public function pimpinanTim()
    {
        return $this->hasMany(PimpinanTim::class, 'id_user');
    }

    /**
     * Helper untuk mendapatkan tim yang sedang dipimpin pada periode aktif saat ini
     */
    public function timSaatIni()
    {
        $periodeAktif = Periode::where('status', 'aktif')->first();
        if (!$periodeAktif) return null;

        $pimpinan = $this->pimpinanTim()->where('id_periode', $periodeAktif->id_periode)->first();
        return $pimpinan ? $pimpinan->tim : null;
    }

    // Periode yang dikelola/dibuat (jika role admin)
    public function periods()
    {
        return $this->hasMany(Periode::class, 'id_admin');
    }
 
    // Cek role
    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isKetuaTim(): bool { return $this->role === 'ketua_tim'; }
    public function isTimKeuangan(): bool { return $this->role === 'tim_keuangan'; }
    public function isSupervisor(): bool { return $this->role === 'supervisor'; }
    
    // Opsional: Boleh ditambahkan untuk memudahkan cek status aktif
    public function isAktif(): bool { return $this->status_aktif == 1; }

    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function receivedMessages()
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }

    /**
     * Cek apakah user sedang online (aktif dalam 5 menit terakhir)
     */
    public function isOnline()
    {
        // Untuk simulasi skripsi, kita gunakan updated_at. 
        // Jika user aktif dalam 5 menit terakhir, maka Online.
        return $this->updated_at && $this->updated_at->diffInMinutes(now()) < 5;
    }
}