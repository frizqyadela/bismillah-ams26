<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
 
return new class extends Migration {
    public function up(): void {
        Schema::create('kegiatan_mitra', function (Blueprint $table) {
            $table->uuid('id_detail_kegiatan_mitra')->primary();
            $table->uuid('id_kegiatan');
            $table->foreign('id_kegiatan')->references('id_kegiatan')->on('kegiatan')->cascadeOnDelete();
            $table->string('kode_mitra', 20);
            $table->foreign('kode_mitra')->references('kode_mitra')->on('mitra')->cascadeOnDelete();
            $table->uuid('id_tim');
            $table->foreign('id_tim')->references('id_tim')->on('tim')->cascadeOnDelete();
            $table->uuid('id_ketua');
            $table->foreign('id_ketua')->references('id_user')->on('users')->cascadeOnDelete();
            $table->timestamp('created_at')->useCurrent();
            $table->unique(['id_kegiatan', 'kode_mitra', 'id_tim'], 'uq_kegiatan_mitra');
        });
    }
    public function down(): void {
        Schema::dropIfExists('kegiatan_mitra');
    }
};