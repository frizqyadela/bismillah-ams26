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
        Schema::table('periode', function (Blueprint $table) {
            $table->dropUnique(['tahun']);
            $table->string('nama_periode')->after('id_periode')->nullable();
        });

        // Isi nama_periode lama dengan "AMS {tahun}" agar tidak null
        if (DB::getDriverName() === 'sqlite') {
            DB::table('periode')->update([
                'nama_periode' => DB::raw("'AMS ' || tahun")
            ]);
        } else {
            DB::table('periode')->update([
                'nama_periode' => DB::raw("CONCAT('AMS ', tahun)")
            ]);
        }

        Schema::table('periode', function (Blueprint $table) {
            $table->string('nama_periode')->nullable(false)->unique()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('periode', function (Blueprint $table) {
            $table->dropUnique(['nama_periode']);
            $table->dropColumn('nama_periode');
            $table->year('tahun')->unique()->change();
        });
    }
};
