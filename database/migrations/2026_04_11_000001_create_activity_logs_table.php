<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama_user')->nullable();   // snapshot nama saat aksi
            $table->string('role')->nullable();        // snapshot role saat aksi
            $table->string('aksi');                    // login, logout, tambah, ubah, hapus, dll.
            $table->string('modul')->nullable();       // Mitra, Tim, Penilaian, dsb.
            $table->text('keterangan')->nullable();    // detail pesan yang ditampilkan
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
