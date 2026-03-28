<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
 
return new class extends Migration {
    public function up(): void {
        Schema::create('ahp_hasil_periode', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_periode')->unique()->constrained('periode')->cascadeOnDelete();
            $table->decimal('lambda_max', 10, 6);
            $table->decimal('ci', 10, 6);
            $table->decimal('cr', 10, 6);
            $table->boolean('status_valid')->default(false)->comment('true jika CR <= 0.10');
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('ahp_hasil_periode');
    }
};