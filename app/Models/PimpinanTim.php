<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
  
class PimpinanTim extends Model
{
    use HasFactory, HasUuids;
 
    protected $table = 'pimpinan_tim';
    protected $primaryKey = 'id_pimpinan_tim';
 
    protected $fillable = [
        'id_user',
        'id_periode',
        'id_tim',
    ];
 
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
 
    public function periode()
    {
        return $this->belongsTo(Periode::class, 'id_periode', 'id_periode');
    }
 
    public function tim()
    {
        return $this->belongsTo(Tim::class, 'id_tim', 'id_tim')->withTrashed();
    }
}
