<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Ambil periode aktif
        $periodeAktif = DB::table('periode')->where('status', 'aktif')->first();

        if ($periodeAktif) {
            // 2. Ambil semua tim yang punya id_ketua
            $tims = DB::table('tim')->whereNotNull('id_ketua')->get();

            foreach ($tims as $tim) {
                // 3. Masukkan ke tabel baru pimpinan_tim
                DB::table('pimpinan_tim')->insert([
                    'id_user'    => $tim->id_ketua,
                    'id_periode' => $periodeAktif->id_periode,
                    'id_tim'     => $tim->id_tim,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // 4. Hapus foreign key dan kolom id_ketua di tabel tim
        Schema::table('tim', function (Blueprint $table) {
            // Kita coba hapus foreign key-nya dulu. 
            // Biasanya namanya: tim_id_ketua_foreign
            try {
                $table->dropForeign(['id_ketua']);
            } catch (\Exception $e) {
                // Jika gagal (mungkin namanya beda), biarkan saja
            }
            $table->dropColumn('id_ketua');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tim', function (Blueprint $table) {
            $table->foreignId('id_ketua')->nullable()->constrained('users')->nullOnDelete();
        });
    }
};
