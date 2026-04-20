<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penilaian_teknis', function (Blueprint $table) {
            // Mengubah kolom c1 agar boleh berisi NULL
            $table->decimal('c1', 5, 2)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('penilaian_teknis', function (Blueprint $table) {
            // Mengembalikan ke aturan semula (Wajib Isi) jika di-rollback
            $table->decimal('c1', 5, 2)->nullable(false)->change();
        });
    }
};