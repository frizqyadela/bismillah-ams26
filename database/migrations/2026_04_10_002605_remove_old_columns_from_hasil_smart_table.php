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
            $table->dropColumn(['c1_rata', 'c2_rata', 'c3_rata', 'c4_nilai', 'c5_nilai', 'skor_smart']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hasil_smart', function (Blueprint $table) {
            $table->decimal('c1_rata', 5, 2)->default(0);
            $table->decimal('c2_rata', 5, 2)->default(0);
            $table->decimal('c3_rata', 5, 2)->default(0);
            $table->integer('c4_nilai')->default(0);
            $table->decimal('c5_nilai', 5, 2)->default(0);
            $table->decimal('skor_smart', 10, 8)->default(0);
        });
    }
};
