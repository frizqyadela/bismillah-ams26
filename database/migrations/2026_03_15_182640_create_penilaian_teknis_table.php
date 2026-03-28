<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
 
return new class extends Migration {
    public function up(): void {
        Schema::create('penilaian_teknis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_periode')->constrained('periode')->cascadeOnDelete();
            $table->foreignId('id_mitra')->constrained('mitra')->cascadeOnDelete();
            $table->foreignId('id_tim')->constrained('tim')->cascadeOnDelete();
            $table->foreignId('id_penilai')->constrained('users')->cascadeOnDelete();
            $table->decimal('c1', 5, 2)->comment('Ketepatan Waktu, skala 1-100');
            $table->decimal('c2', 5, 2)->comment('Kualitas Data, skala 1-100');
            $table->decimal('c3', 5, 2)->comment('Sikap, skala 1-100');
            $table->timestamps();
            $table->unique(['id_periode', 'id_mitra', 'id_tim'], 'uq_penilaian_teknis');
        });
    }
    public function down(): void {
        Schema::dropIfExists('penilaian_teknis');
    }
};