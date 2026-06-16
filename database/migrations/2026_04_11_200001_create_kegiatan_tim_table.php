<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kegiatan_tim', function (Blueprint $table) {
            $table->uuid('id_kegiatan');
            $table->uuid('id_tim');
            $table->timestamps();

            $table->primary(['id_kegiatan', 'id_tim']);

            $table->foreign('id_kegiatan')->references('id_kegiatan')->on('kegiatan')->onDelete('cascade');
            $table->foreign('id_tim')->references('id_tim')->on('tim')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kegiatan_tim');
    }
};
