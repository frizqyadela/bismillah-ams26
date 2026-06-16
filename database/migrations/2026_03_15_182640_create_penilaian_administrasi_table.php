<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
 
return new class extends Migration {
    public function up(): void {
        Schema::create('penilaian_administrasi', function (Blueprint $table) {
            $table->uuid('id_penilaian_administrasi')->primary();
            $table->uuid('id_periode');
            $table->foreign('id_periode')->references('id_periode')->on('periode')->cascadeOnDelete();
            $table->string('kode_mitra', 20);
            $table->foreign('kode_mitra')->references('kode_mitra')->on('mitra')->cascadeOnDelete();
            $table->uuid('id_penilai');
            $table->foreign('id_penilai')->references('id_user')->on('users')->cascadeOnDelete();
            $table->decimal('c5', 5, 2)->comment('Nilai Administrasi, skala 1-100');
            $table->timestamps();
            $table->unique(['id_periode', 'kode_mitra'], 'uq_penilaian_adm');
        });
    }
    public function down(): void {
        Schema::dropIfExists('penilaian_administrasi');
    }
};