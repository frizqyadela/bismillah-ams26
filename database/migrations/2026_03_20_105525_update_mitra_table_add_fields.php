<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mitra', function (Blueprint $table) {
            // Rename sobat_id → kode_mitra
            $table->renameColumn('sobat_id', 'kode_mitra');

            // Tambah kolom baru
            $table->string('posisi')->nullable()->after('nama');
            $table->string('tempat_lahir')->nullable()->after('posisi');
            $table->date('tanggal_lahir')->nullable()->after('tempat_lahir');
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable()->after('tanggal_lahir');
            $table->string('pendidikan')->nullable()->after('jenis_kelamin');
            $table->string('pekerjaan_lain')->nullable()->after('pendidikan');
            $table->string('no_telp')->nullable()->after('pekerjaan_lain');
            $table->string('email')->nullable()->after('no_telp');
        });
    }

    public function down(): void
    {
        Schema::table('mitra', function (Blueprint $table) {
            $table->renameColumn('kode_mitra', 'sobat_id');
            $table->dropColumn(['posisi','tempat_lahir','tanggal_lahir','jenis_kelamin','pendidikan','pekerjaan_lain','no_telp','email']);
        });
    }
};
