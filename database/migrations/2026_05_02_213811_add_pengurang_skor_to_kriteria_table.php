<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('kriteria', function (Blueprint $table) {
            $table->integer('pengurang_skor')->default(10)->after('tipe_kriteria');
        });
    }

    public function down()
    {
        Schema::table('kriteria', function (Blueprint $table) {
            $table->dropColumn('pengurang_skor');
        });
    }
};
