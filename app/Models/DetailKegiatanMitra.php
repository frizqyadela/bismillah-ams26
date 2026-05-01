<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailKegiatanMitra extends Model
{
    protected $table = 'detail_kegiatan_mitra';
    protected $fillable = [
        'id_kegiatan', 'id_mitra', 'id_tim', 'id_ketua',
        'tanggal_deadline', 'tanggal_pengumpulan',
    ];

    public $timestamps = false;
    const CREATED_AT = 'created_at';

    protected $casts = [
        'tanggal_deadline'    => 'date',
        'tanggal_pengumpulan' => 'date',
    ];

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

    /**
     * Hitung nilai C1 (Ketepatan Waktu) untuk record ini.
     * Rumus: mulai dari 100, dikurangi 10 per hari keterlambatan, minimal 0.
     * Jika belum ada tanggal_pengumpulan → null (belum diinput).
     * Jika tepat waktu atau lebih awal → 100.
     */
    public function hitungC1(): ?float
    {
        if (!$this->tanggal_deadline || !$this->tanggal_pengumpulan) {
            return null; // belum lengkap
        }

        $selisih = $this->tanggal_pengumpulan->diffInDays($this->tanggal_deadline, false);
        // diffInDays(false): positif = dikumpulkan sebelum deadline (tepat/lebih awal)
        //                    negatif = terlambat

        if ($selisih >= 0) {
            return 100.0; // tepat waktu atau lebih awal
        }

        $hariTelat = abs($selisih);
        $nilai = 100 - ($hariTelat * 10);
        return max(0.0, (float) $nilai);
    }
}
