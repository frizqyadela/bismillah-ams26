<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan kolom catatan_override ke tabel hasil_smart.
     * Kolom ini menyimpan alasan override/swap yang diinput supervisor,
     * sehingga catatan tidak hilang saat redirect (tidak pakai session).
     * Saat konfirmasi final, isi kolom ini dipindahkan ke konfirmasi_teladan.catatan.
     */
    public function up(): void
    {
        Schema::table('hasil_smart', function (Blueprint $table) {
            $table->text('catatan_override')->nullable()->after('ranking')
                  ->comment('Alasan override/swap oleh supervisor. Diisi saat override, dikosongkan setelah konfirmasi final.');
        });
    }

    public function down(): void
    {
        Schema::table('hasil_smart', function (Blueprint $table) {
            $table->dropColumn('catatan_override');
        });
    }
};