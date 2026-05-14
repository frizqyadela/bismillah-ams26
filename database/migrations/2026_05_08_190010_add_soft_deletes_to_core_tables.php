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
        Schema::table('mitra', function (Blueprint $table) {
            $table->softDeletes();
        });

        Schema::table('periode', function (Blueprint $table) {
            $table->softDeletes();
        });

        Schema::table('tim', function (Blueprint $table) {
            $table->softDeletes();
        });

        Schema::table('kegiatan', function (Blueprint $table) {
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mitra', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('periode', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('tim', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('kegiatan', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};
