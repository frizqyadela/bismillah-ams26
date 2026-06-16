<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
 
return new class extends Migration {
    public function up(): void {
        Schema::create('hasil_smart', function (Blueprint $table) {
            $table->uuid('id_hasil_smart')->primary();
            $table->uuid('id_periode');
            $table->foreign('id_periode')->references('id_periode')->on('periode')->cascadeOnDelete();
            $table->string('kode_mitra', 20);
            $table->foreign('kode_mitra')->references('kode_mitra')->on('mitra')->cascadeOnDelete();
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
            $table->unique(['id_periode', 'kode_mitra']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('hasil_smart');
    }
};