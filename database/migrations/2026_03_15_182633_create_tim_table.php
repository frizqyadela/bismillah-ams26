<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
 
return new class extends Migration {
    public function up(): void {
        Schema::create('tim', function (Blueprint $table) {
            $table->uuid('id_tim')->primary();
            $table->string('nama_tim', 100);
            $table->uuid('id_ketua')->nullable();
            $table->foreign('id_ketua')->references('id_user')->on('users')->nullOnDelete();
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('tim');
    }
};