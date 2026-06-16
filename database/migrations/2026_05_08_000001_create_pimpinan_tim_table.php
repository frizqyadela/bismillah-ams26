<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pimpinan_tim', function (Blueprint $table) {
            $table->uuid('id_pimpinan_tim')->primary();
            $table->uuid('id_user');
            $table->foreign('id_user')->references('id_user')->on('users')->cascadeOnDelete();
            $table->uuid('id_periode');
            $table->foreign('id_periode')->references('id_periode')->on('periode')->cascadeOnDelete();
            $table->uuid('id_tim');
            $table->foreign('id_tim')->references('id_tim')->on('tim')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['id_user', 'id_periode']);
            $table->unique(['id_tim', 'id_periode']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pimpinan_tim');
    }
};
