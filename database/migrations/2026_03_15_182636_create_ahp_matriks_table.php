<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
 
return new class extends Migration {
    public function up(): void {
        Schema::create('ahp_matriks', function (Blueprint $table) {
            $table->uuid('id_ahp_matriks')->primary();
            $table->uuid('id_periode');
            $table->foreign('id_periode')->references('id_periode')->on('periode')->cascadeOnDelete();
            $table->uuid('id_kriteria_1');
            $table->foreign('id_kriteria_1')->references('id_kriteria')->on('kriteria')->cascadeOnDelete();
            $table->uuid('id_kriteria_2');
            $table->foreign('id_kriteria_2')->references('id_kriteria')->on('kriteria')->cascadeOnDelete();
            $table->decimal('nilai', 10, 6)->comment('Skala Saaty 1/9 sampai 9');
            $table->timestamps();
            $table->unique(['id_periode', 'id_kriteria_1', 'id_kriteria_2'], 'uq_ahp_matriks');
        });
    }
    public function down(): void {
        Schema::dropIfExists('ahp_matriks');
    }
};