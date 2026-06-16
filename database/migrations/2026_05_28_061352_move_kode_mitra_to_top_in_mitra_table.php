<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Migrasi ini tidak lagi diperlukan karena kode_mitra sudah menjadi PK (kolom pertama)
     * di migrasi create_mitra_table.
     */
    public function up(): void
    {
        // No-op: kode_mitra sudah di posisi pertama sebagai PK
    }

    public function down(): void
    {
        // No-op
    }
};
