<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
 
return new class extends Migration {
    public function up(): void {
        Schema::create('ahp_hasil_kriteria', function (Blueprint $table) {
            $table->uuid('id_ahp_hasil_kriteria')->primary();
            $table->uuid('id_periode');
            $table->foreign('id_periode')->references('id_periode')->on('periode')->cascadeOnDelete();
            $table->uuid('id_kriteria');
            $table->foreign('id_kriteria')->references('id_kriteria')->on('kriteria')->cascadeOnDelete();
            $table->decimal('bobot', 10, 8)->comment('Contoh: 0.25290000');
            $table->timestamps();
            $table->unique(['id_periode', 'id_kriteria']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('ahp_hasil_kriteria');
    }
};