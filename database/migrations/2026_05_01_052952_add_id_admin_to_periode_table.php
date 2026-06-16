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
            $row->uuid('id_admin')->nullable()->after('id_periode');
            
            // Relasi ke tabel users
            $row->foreign('id_admin')->references('id_user')->on('users')->onDelete('set null');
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
