<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->uuid('id_activity_log')->primary();
            $table->uuid('id_user')->nullable();
            $table->foreign('id_user')->references('id_user')->on('users')->nullOnDelete();
            $table->string('nama_user')->nullable();
            $table->string('role')->nullable();
            $table->string('aksi');
            $table->string('modul')->nullable();
            $table->text('keterangan')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
