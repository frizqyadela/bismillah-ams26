<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
 
return new class extends Migration {
    public function up(): void {
        Schema::create('penilaian_teknis', function (Blueprint $table) {
            $table->uuid('id_penilaian_teknis')->primary();
            $table->uuid('id_periode');
            $table->foreign('id_periode')->references('id_periode')->on('periode')->cascadeOnDelete();
            $table->string('kode_mitra', 20);
            $table->foreign('kode_mitra')->references('kode_mitra')->on('mitra')->cascadeOnDelete();
            $table->uuid('id_tim');
            $table->foreign('id_tim')->references('id_tim')->on('tim')->cascadeOnDelete();
            $table->uuid('id_penilai');
            $table->foreign('id_penilai')->references('id_user')->on('users')->cascadeOnDelete();
            $table->decimal('c1', 5, 2)->comment('Ketepatan Waktu, skala 1-100');
            $table->decimal('c2', 5, 2)->comment('Kualitas Data, skala 1-100');
            $table->decimal('c3', 5, 2)->comment('Sikap, skala 1-100');
            $table->timestamps();
            $table->unique(['id_periode', 'kode_mitra', 'id_tim'], 'uq_penilaian_teknis');
        });
    }
    public function down(): void {
        Schema::dropIfExists('penilaian_teknis');
    }
};