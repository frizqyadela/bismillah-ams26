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
        Schema::table('detail_kegiatan_mitra', function (Blueprint $table) {
            // Hapus foreign key terlebih dahulu
            // Nama FK biasanya mengikuti nama tabel asli saat dibuat
            if (Schema::hasColumn('detail_kegiatan_mitra', 'id_ketua')) {
                try {
                    $table->dropForeign('kegiatan_mitra_id_ketua_foreign');
                } catch (\Exception $e) {
                    // Abaikan jika FK tidak ditemukan atau sudah dihapus
                }
                $table->dropColumn('id_ketua');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('detail_kegiatan_mitra', function (Blueprint $table) {
            $table->unsignedBigInteger('id_ketua')->nullable();
        });
    }
};
