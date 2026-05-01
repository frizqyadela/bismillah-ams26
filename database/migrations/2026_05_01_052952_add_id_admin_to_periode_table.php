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
        Schema::table('periode', function (Blueprint $row) {
            $row->unsignedBigInteger('id_admin')->nullable()->after('id');
            
            // Relasi ke tabel users
            $row->foreign('id_admin')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('periode', function (Blueprint $row) {
            $row->dropForeign(['id_admin']);
            $row->dropColumn('id_admin');
        });
    }
};
