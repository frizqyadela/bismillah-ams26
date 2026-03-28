<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
 
return new class extends Migration {
    public function up(): void {
        Schema::create('kegiatan_mitra', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_kegiatan')->constrained('kegiatan')->cascadeOnDelete();
            $table->foreignId('id_mitra')->constrained('mitra')->cascadeOnDelete();
            $table->foreignId('id_tim')->constrained('tim')->cascadeOnDelete();
            $table->foreignId('id_ketua')->constrained('users')->cascadeOnDelete();
            $table->timestamp('created_at')->useCurrent();
            $table->unique(['id_kegiatan', 'id_mitra', 'id_tim'], 'uq_kegiatan_mitra');
        });
    }
    public function down(): void {
        Schema::dropIfExists('kegiatan_mitra');
    }
};