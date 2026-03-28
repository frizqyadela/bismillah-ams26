<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
 
return new class extends Migration {
    public function up(): void {
        Schema::create('ahp_hasil_kriteria', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_periode')->constrained('periode')->cascadeOnDelete();
            $table->foreignId('id_kriteria')->constrained('kriteria')->cascadeOnDelete();
            $table->decimal('bobot', 10, 8)->comment('Contoh: 0.25290000');
            $table->timestamps();
            $table->unique(['id_periode', 'id_kriteria']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('ahp_hasil_kriteria');
    }
};