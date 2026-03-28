<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
 
return new class extends Migration {
    public function up(): void {
        Schema::create('kegiatan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_periode')->constrained('periode')->cascadeOnDelete();
            $table->string('nama_kegiatan', 150);
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('kegiatan');
    }
};