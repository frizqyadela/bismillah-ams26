<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
 
class Kriteria extends Model
{
    use HasUuids;
    protected $table = 'kriteria';
    protected $primaryKey = 'id_kriteria';
    protected $fillable = [
        'id_periode', 'kode', 'nama', 'deskripsi', 'rubrik', 'pengurang_skor',
        'tipe_input', 'tipe_kriteria', 'masuk_ahp', 'bobot_tetap', 'urutan', 'status_aktif'
    ];

    protected $casts = [
        'masuk_ahp'   => 'boolean',
        'status_aktif'=> 'boolean',
        'bobot_tetap' => 'decimal:4',
    ];

    const TIPE_INPUT_LABELS = [
        'manual_ketua'    => 'Manual – Ketua Tim',
        'manual_keuangan' => 'Manual – Tim Keuangan',
        'semi_otomatis'   => 'Semi-otomatis (C1)',
        'otomatis'        => 'Otomatis penuh (C4)',
    ];

    public function getTipeInputLabelAttribute(): string
    {
        return self::TIPE_INPUT_LABELS[$this->tipe_input] ?? $this->tipe_input;
    }

    public function periode()
    {
        return $this->belongsTo(Periode::class, 'id_periode');
    }

    public function ahpHasilKriteria()
    {
        return $this->hasMany(AhpHasilKriteria::class, 'id_kriteria');
    }

    // Ambil bobot untuk periode tertentu
    public function getBobot($id_periode)
    {
        if (!$this->masuk_ahp) return $this->bobot_tetap;

        $hasil = $this->ahpHasilKriteria()
                      ->where('id_periode', $id_periode)
                      ->first();
        return $hasil ? $hasil->bobot : null;
    }
}
