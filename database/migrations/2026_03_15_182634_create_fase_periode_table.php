<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
 
return new class extends Migration {
    public function up(): void {
        Schema::create('fase_periode', function (Blueprint $table) {
            $table->uuid('id_fase_periode')->primary();
            $table->uuid('id_periode');
            $table->foreign('id_periode')->references('id_periode')->on('periode')->cascadeOnDelete();
            $table->enum('fase', ['2', '3', '4']);
            $table->date('tanggal_buka');
            $table->date('tanggal_tutup');
            $table->enum('status', ['belum', 'aktif', 'selesai'])->default('belum');
            $table->timestamps();
            $table->unique(['id_periode', 'fase']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('fase_periode');
    }
};