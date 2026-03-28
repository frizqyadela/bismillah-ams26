<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
 
return new class extends Migration {
    public function up(): void {
        Schema::create('hasil_smart', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_periode')->constrained('periode')->cascadeOnDelete();
            $table->foreignId('id_mitra')->constrained('mitra')->cascadeOnDelete();
            $table->decimal('c1_rata', 5, 2)->comment('Rata-rata C1 dari semua tim penilai');
            $table->decimal('c2_rata', 5, 2)->comment('Rata-rata C2 dari semua tim penilai');
            $table->decimal('c3_rata', 5, 2)->comment('Rata-rata C3 dari semua tim penilai');
            $table->integer('c4_nilai')->comment('Snapshot jumlah kegiatan saat hitung');
            $table->decimal('c5_nilai', 5, 2);
            $table->decimal('skor_smart', 10, 8);
            $table->integer('poin_bonus')->default(0)->comment('Jumlah tim yang mengusulkan');
            $table->decimal('nilai_akhir', 10, 6)->comment('skor_smart + poin_bonus');
            $table->integer('ranking');
            $table->timestamps();
            $table->unique(['id_periode', 'id_mitra']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('hasil_smart');
    }
};