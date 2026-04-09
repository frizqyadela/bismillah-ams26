<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kegiatan_mitra', function (Blueprint $table) {
            $table->date('tanggal_deadline')->nullable()->after('id_ketua')
                  ->comment('Batas waktu pengumpulan dokumen survei');
            $table->date('tanggal_pengumpulan')->nullable()->after('tanggal_deadline')
                  ->comment('Tanggal aktual mitra mengumpulkan dokumen');
        });
    }

    public function down(): void
    {
        Schema::table('kegiatan_mitra', function (Blueprint $table) {
            $table->dropColumn(['tanggal_deadline', 'tanggal_pengumpulan']);
        });
    }
};
