<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('messages', function (Blueprint $table) {
            $table->uuid('id_message')->primary();
            $table->uuid('sender_id');
            $table->foreign('sender_id')->references('id_user')->on('users')->onDelete('cascade');
            $table->uuid('receiver_id');
            $table->foreign('receiver_id')->references('id_user')->on('users')->onDelete('cascade');
            $table->text('content');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
