<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('penilaian_administrasi', function (Blueprint $table) {
            $table->uuid('id_tim')->after('kode_mitra')->nullable();
            $table->foreign('id_tim')->references('id_tim')->on('tim')->onDelete('cascade');
            
            $table->unique(['id_periode', 'kode_mitra', 'id_tim'], 'unique_penilaian_tim');
        });
    }
    public function down(): void
    {
        Schema::table('penilaian_administrasi', function (Blueprint $table) {
            //
        });
    }
};
