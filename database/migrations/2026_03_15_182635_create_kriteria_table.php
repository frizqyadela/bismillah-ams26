<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
 
return new class extends Migration {
    public function up(): void {
        Schema::create('kriteria', function (Blueprint $table) {
            $table->uuid('id_kriteria')->primary();
            $table->uuid('id_periode');
            $table->foreign('id_periode')->references('id_periode')->on('periode')->cascadeOnDelete();
            $table->string('kode', 5);
            $table->string('nama', 100);
            $table->text('deskripsi')->nullable();
            $table->enum('tipe_input', ['manual_ketua', 'manual_keuangan', 'otomatis']);
            $table->boolean('masuk_ahp')->default(true);
            $table->decimal('bobot_tetap', 5, 4)->nullable()->comment('Diisi jika masuk_ahp = false');
            $table->integer('urutan')->default(1);
            $table->boolean('status_aktif')->default(true);
            $table->timestamps();
            $table->unique(['id_periode', 'kode']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('kriteria');
    }
};