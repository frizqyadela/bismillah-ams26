<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up()
    {
        Schema::table('penilaian_administrasi', function (Blueprint $table) {
            // Menghapus aturan unik yang lama
            $table->dropUnique('uq_penilaian_adm'); 

            // Membuat aturan unik yang baru (Boleh dobel asal id_tim nya beda)
            $table->unique(['id_periode', 'kode_mitra', 'id_tim'], 'uq_penilaian_adm_tim');
        });
    }

    public function down(): void
    {
        //
    }
};
