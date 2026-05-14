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
        Schema::table('penilaian_administrasi', function (Blueprint $table) {
            $table->dropForeign(['id_penilai']);
            $table->dropColumn('id_penilai');
        });

        Schema::table('penilaian_teknis', function (Blueprint $table) {
            $table->dropForeign(['id_penilai']);
            $table->dropColumn('id_penilai');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('penilaian_administrasi', function (Blueprint $table) {
            $table->foreignId('id_penilai')->nullable()->constrained('users');
        });

        Schema::table('penilaian_teknis', function (Blueprint $table) {
            $table->foreignId('id_penilai')->nullable()->constrained('users');
        });
    }
};
