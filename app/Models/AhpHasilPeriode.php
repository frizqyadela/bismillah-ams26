<?php
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
class AhpHasilPeriode extends Model
{
    protected $table = 'ahp_hasil_periode';
    protected $fillable = ['id_periode', 'lambda_max', 'ci', 'cr', 'status_valid'];
 
    protected $casts = [
        'status_valid' => 'boolean',
        'lambda_max'   => 'decimal:6',
        'ci'           => 'decimal:6',
        'cr'           => 'decimal:6',
    ];
 
    public function periode()
    {
        return $this->belongsTo(Periode::class, 'id_periode');
    }
}