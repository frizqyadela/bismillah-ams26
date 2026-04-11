<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ActivityLog extends Model
{
    protected $table = 'activity_logs';

    protected $fillable = [
        'user_id',
        'nama_user',
        'role',
        'aksi',
        'modul',
        'keterangan',
        'ip_address',
    ];

    // Relasi ke user (opsional, karena nama_user di-snapshot)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ── Helper statis untuk merekam aktivitas ───────────────────
    public static function catat(string $aksi, string $modul, string $keterangan): void
    {
        $user = Auth::user();

        static::create([
            'user_id'     => $user?->id,
            'nama_user'   => $user?->nama ?? 'System',
            'role'        => $user?->role ?? '-',
            'aksi'        => $aksi,
            'modul'       => $modul,
            'keterangan'  => $keterangan,
            'ip_address'  => request()->ip(),
        ]);
    }
}
