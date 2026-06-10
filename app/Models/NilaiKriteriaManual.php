<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NilaiKriteriaManual extends Model
{
    protected $table = 'nilai_kriteria_manuals';
    protected $guarded = [];

    public function kriteria()
    {
        return $this->belongsTo(Kriteria::class, 'id_kriteria');
    }
}
