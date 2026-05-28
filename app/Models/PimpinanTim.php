<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PimpinanTim extends Model
{
    use HasFactory;

    protected $table = 'pimpinan_tim';

    protected $fillable = [
        'id_user',
        'id_periode',
        'id_tim',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function periode()
    {
        return $this->belongsTo(Periode::class, 'id_periode');
    }

    public function tim()
    {
        return $this->belongsTo(Tim::class, 'id_tim')->withTrashed();
    }
}
