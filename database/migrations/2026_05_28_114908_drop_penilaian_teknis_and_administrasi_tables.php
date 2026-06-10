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
        Schema::dropIfExists('penilaian_teknis');
        Schema::dropIfExists('penilaian_administrasi');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('penilaian_teknis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_periode')->constrained('periode')->onDelete('cascade');
            $table->foreignId('id_tim')->constrained('tim')->onDelete('cascade');
            $table->foreignId('id_mitra')->constrained('mitra')->onDelete('cascade');
            $table->double('c1')->nullable();
            $table->double('c2')->nullable();
            $table->double('c3')->nullable();
            $table->timestamps();
        });

        Schema::create('penilaian_administrasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_periode')->constrained('periode')->onDelete('cascade');
            $table->foreignId('id_mitra')->constrained('mitra')->onDelete('cascade');
            $table->double('c5')->nullable();
            $table->timestamps();
        });
    }
};
