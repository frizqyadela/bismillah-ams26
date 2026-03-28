<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
 
return new class extends Migration {
    public function up(): void {
        Schema::create('konfirmasi_teladan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_periode')->constrained('periode')->cascadeOnDelete();
            $table->foreignId('id_mitra')->constrained('mitra')->cascadeOnDelete();
            $table->integer('ranking_final');
            $table->boolean('status_teladan')->default(false)->comment('true jika masuk Top 5');
            $table->text('catatan')->nullable()->comment('Diisi jika ada override Kepala BPS');
            $table->foreignId('id_konfirmator')->constrained('users')->cascadeOnDelete();
            $table->timestamp('confirmed_at')->useCurrent();
            $table->unique(['id_periode', 'id_mitra']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('konfirmasi_teladan');
    }
};