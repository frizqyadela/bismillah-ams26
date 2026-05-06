<?php
namespace App\Models;
 
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
 
class User extends Authenticatable
{
    use HasFactory, Notifiable;
 
    protected $fillable = ['nama', 'username', 'password', 'role', 'foto', 'status_aktif'];
 
    protected $hidden = ['password', 'remember_token'];
 
    protected $casts = ['password' => 'hashed'];
 
    // Relasi: user memimpin satu tim (One-to-One)
    public function tim()
    {
        return $this->hasOne(Tim::class, 'id_ketua');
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