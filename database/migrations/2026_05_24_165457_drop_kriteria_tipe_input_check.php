<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Khusus untuk PostgreSQL: Hapus constraint check sisa dari enum tipe_input
        // agar kita bisa memasukkan nilai 'semi_otomatis' tanpa error check violation.
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE kriteria DROP CONSTRAINT IF EXISTS kriteria_tipe_input_check');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
