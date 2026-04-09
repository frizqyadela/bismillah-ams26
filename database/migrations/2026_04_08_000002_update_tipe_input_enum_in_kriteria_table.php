<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // MySQL tidak bisa langsung ALTER enum, jadi pakai raw query
        DB::statement("ALTER TABLE kriteria MODIFY COLUMN tipe_input 
            ENUM('manual_ketua','manual_keuangan','otomatis','semi_otomatis') NOT NULL");
    }

    public function down(): void
    {
        // Update dulu data semi_otomatis ke manual_ketua sebelum hapus enum
        DB::statement("UPDATE kriteria SET tipe_input = 'manual_ketua' WHERE tipe_input = 'semi_otomatis'");
        DB::statement("ALTER TABLE kriteria MODIFY COLUMN tipe_input 
            ENUM('manual_ketua','manual_keuangan','otomatis') NOT NULL");
    }
};

