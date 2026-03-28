<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hasil_smart', function (Blueprint $table) {
            $table->json('detail_utility')->nullable()->after('ranking');
            $table->json('detail_raw')->nullable()->after('detail_utility');
        });
    }
};
