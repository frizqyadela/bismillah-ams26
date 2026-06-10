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
        Schema::table('hasil_smart', function (Blueprint $table) {
            $table->renameColumn('detail_utility', 'detail_evaluasi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hasil_smart', function (Blueprint $table) {
            $table->renameColumn('detail_evaluasi', 'detail_utility');
        });
    }
};
