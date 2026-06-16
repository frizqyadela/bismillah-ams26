<?php
namespace App\Models;
  
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
  
class FasePeriode extends Model
{
    use HasUuids;
    protected $table = 'fase_periode';
    protected $primaryKey = 'id_fase_periode';
    protected $fillable = [
        'id_periode',
        'fase',
        'tanggal_buka',
        'tanggal_tutup',
        'status',
    ];
    protected $casts = [
        'tanggal_buka'  => 'date',
        'tanggal_tutup' => 'date',
    ];
 
    public function periode()
    {
        return $this->belongsTo(Periode::class, 'id_periode', 'id_periode');
    }

    // Status dinamis berdasarkan tanggal
    public function getStatusDinamisAttribute(): string
    {
        $now = now();
        if ($now->lt($this->tanggal_buka)) return 'belum';
        if ($now->gt($this->tanggal_tutup)) return 'selesai';
        return 'aktif';
    }
}
