<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Kriteria;

class DetailKegiatanMitra extends Model
{
    protected $table = 'detail_kegiatan_mitra';
    protected $fillable = [
        'id_kegiatan', 'id_mitra', 'id_tim',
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
        return $this->belongsTo(Kegiatan::class, 'id_kegiatan')->withTrashed();
    }

    public function mitra()
    {
        return $this->belongsTo(Mitra::class, 'id_mitra')->withTrashed();
    }

    public function tim()
    {
        return $this->belongsTo(Tim::class, 'id_tim')->withTrashed();
    }

    /**
     * Relasi dinamis untuk mendapatkan Ketua Tim pada saat kegiatan berlangsung.
     * Mengambil dari tabel pimpinan_tim berdasarkan id_tim dan id_periode kegiatan.
     */
    public function getKetuaAttribute()
    {
        return $this->tim?->pimpinan()
                    ->where('id_periode', $this->kegiatan?->id_periode)
                    ->first()?->user;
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
        
        // Cari kriteria C1 untuk mendapatkan angka pengurang skor
        $pengurang = 10; // default
        $kriteriaC1 = Kriteria::where('id_periode', $this->kegiatan?->id_periode)
                             ->where('kode', 'C1')
                             ->first();
        if ($kriteriaC1) {
            $pengurang = $kriteriaC1->pengurang_skor;
        }

        $nilai = 100 - ($hariTelat * $pengurang);
        return max(0.0, (float) $nilai);
    }
}
