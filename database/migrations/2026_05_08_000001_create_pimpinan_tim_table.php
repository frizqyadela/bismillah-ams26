<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Buat tabel pimpinan_tim (tabel jembatan)
        Schema::create('pimpinan_tim', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_user')->constrained('users')->cascadeOnDelete();
            $table->foreignId('id_periode')->constrained('periode')->cascadeOnDelete();
            $table->foreignId('id_tim')->constrained('tim')->cascadeOnDelete();
            $table->timestamps();

            // Pastikan satu user hanya memimpin satu tim dalam satu periode
            $table->unique(['id_user', 'id_periode']);
            // Pastikan satu tim hanya dipimpin satu orang dalam satu periode
            $table->unique(['id_tim', 'id_periode']);
        });

        // 2. Hapus kolom id_ketua di tabel tim (kita lakukan lewat migrasi terpisah nanti agar aman)
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pimpinan_tim');
    }
};
