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
        Schema::table('kegiatan', function (Blueprint $table) {
            $table->dropColumn(['tanggal_mulai', 'tanggal_selesai']);
            $table->tinyInteger('bulan')->after('nama_kegiatan')->comment('1=Jan, 12=Des');
            $table->year('tahun_kegiatan')->after('bulan');
        });
    }

    public function down(): void
    {
        Schema::table('kegiatan', function (Blueprint $table) {
            $table->dropColumn(['bulan', 'tahun_kegiatan']);
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
        });
    }
};
