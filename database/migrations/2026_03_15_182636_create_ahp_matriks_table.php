<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
 
return new class extends Migration {
    public function up(): void {
        Schema::create('ahp_matriks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_periode')->constrained('periode')->cascadeOnDelete();
            $table->foreignId('id_kriteria_1')->constrained('kriteria')->cascadeOnDelete();
            $table->foreignId('id_kriteria_2')->constrained('kriteria')->cascadeOnDelete();
            $table->decimal('nilai', 10, 6)->comment('Skala Saaty 1/9 sampai 9');
            $table->timestamps();
            $table->unique(['id_periode', 'id_kriteria_1', 'id_kriteria_2'], 'uq_ahp_matriks');
        });
    }
    public function down(): void {
        Schema::dropIfExists('ahp_matriks');
    }
};