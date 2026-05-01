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
        Schema::rename('kegiatan_mitra', 'detail_kegiatan_mitra');
        Schema::rename('kegiatan_tim', 'detail_kegiatan_tim');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::rename('detail_kegiatan_mitra', 'kegiatan_mitra');
        Schema::rename('detail_kegiatan_tim', 'kegiatan_tim');
    }
};
