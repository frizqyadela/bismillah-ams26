<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
 
return new class extends Migration {
    public function up(): void {
        Schema::create('konfirmasi_teladan', function (Blueprint $table) {
            $table->uuid('id_konfirmasi_teladan')->primary();
            $table->uuid('id_periode');
            $table->foreign('id_periode')->references('id_periode')->on('periode')->cascadeOnDelete();
            $table->string('kode_mitra', 20);
            $table->foreign('kode_mitra')->references('kode_mitra')->on('mitra')->cascadeOnDelete();
            $table->integer('ranking_final');
            $table->boolean('status_teladan')->default(false)->comment('true jika masuk Top 5');
            $table->text('catatan')->nullable()->comment('Diisi jika ada override Kepala BPS');
            $table->uuid('id_konfirmator');
            $table->foreign('id_konfirmator')->references('id_user')->on('users')->cascadeOnDelete();
            $table->timestamp('confirmed_at')->useCurrent();
            $table->unique(['id_periode', 'kode_mitra']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('konfirmasi_teladan');
    }
};