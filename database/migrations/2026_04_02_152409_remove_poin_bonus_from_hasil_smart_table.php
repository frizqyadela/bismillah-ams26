<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hasil_smart', function (Blueprint $table) {
            $table->dropColumn('poin_bonus');
        });
    }

    public function down(): void
    {
        Schema::table('hasil_smart', function (Blueprint $table) {
            $table->integer('poin_bonus')->default(0)->after('c5_nilai');
        });
    }
};