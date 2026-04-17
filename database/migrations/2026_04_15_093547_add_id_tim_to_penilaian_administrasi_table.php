<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('penilaian_administrasi', function (Blueprint $table) {
            $table->unsignedBigInteger('id_tim')->after('id_mitra')->nullable();
            $table->foreign('id_tim')->references('id')->on('tim')->onDelete('cascade');
            
            // Opsional: Hapus unique constraint lama jika ada, lalu buat yang baru
            // $table->dropUnique(['id_periode', 'id_mitra']); 
            $table->unique(['id_periode', 'id_mitra', 'id_tim'], 'unique_penilaian_tim');
        });
    }
    public function down(): void
    {
        Schema::table('penilaian_administrasi', function (Blueprint $table) {
            //
        });
    }
};
