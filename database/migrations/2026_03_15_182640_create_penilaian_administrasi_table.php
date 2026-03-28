<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
 
return new class extends Migration {
    public function up(): void {
        Schema::create('penilaian_administrasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_periode')->constrained('periode')->cascadeOnDelete();
            $table->foreignId('id_mitra')->constrained('mitra')->cascadeOnDelete();
            $table->foreignId('id_penilai')->constrained('users')->cascadeOnDelete();
            $table->decimal('c5', 5, 2)->comment('Nilai Administrasi, skala 1-100');
            $table->timestamps();
            $table->unique(['id_periode', 'id_mitra'], 'uq_penilaian_adm');
        });
    }
    public function down(): void {
        Schema::dropIfExists('penilaian_administrasi');
    }
};