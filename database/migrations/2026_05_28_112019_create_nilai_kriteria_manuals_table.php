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
        Schema::create('nilai_kriteria_manuals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_periode')->constrained('periode')->cascadeOnDelete();
            $table->foreignId('id_mitra')->constrained('mitra')->cascadeOnDelete();
            $table->foreignId('id_tim')->nullable()->constrained('tim')->cascadeOnDelete();
            $table->foreignId('id_kriteria')->constrained('kriteria')->cascadeOnDelete();
            $table->foreignId('id_penilai')->nullable()->constrained('users')->cascadeOnDelete();
            $table->decimal('nilai', 5, 2);
            $table->timestamps();

            $table->index(['id_periode', 'id_mitra', 'id_kriteria']);
        });

        // MENGAMBIL DATA KRITERIA LAMA UNTUK MAPPING
        $kriterias = \Illuminate\Support\Facades\DB::table('kriteria')->get();
        $kriteriaMap = [];
        foreach($kriterias as $k) {
            $kriteriaMap[strtolower($k->kode)] = $k->id;
        }

        // MIGRASI DATA DARI penilaian_teknis KE nilai_kriteria_manuals
        $teknis = \Illuminate\Support\Facades\DB::table('penilaian_teknis')->get();
        foreach($teknis as $t) {
            // Migrasi C2
            if (isset($kriteriaMap['c2'])) {
                \Illuminate\Support\Facades\DB::table('nilai_kriteria_manuals')->insert([
                    'id_periode' => $t->id_periode, 'id_mitra' => $t->id_mitra, 'id_tim' => $t->id_tim, 'id_kriteria' => $kriteriaMap['c2'], 'nilai' => $t->c2, 'created_at' => $t->created_at, 'updated_at' => $t->updated_at
                ]);
            }
            // Migrasi C3
            if (isset($kriteriaMap['c3'])) {
                \Illuminate\Support\Facades\DB::table('nilai_kriteria_manuals')->insert([
                    'id_periode' => $t->id_periode, 'id_mitra' => $t->id_mitra, 'id_tim' => $t->id_tim, 'id_kriteria' => $kriteriaMap['c3'], 'nilai' => $t->c3, 'created_at' => $t->created_at, 'updated_at' => $t->updated_at
                ]);
            }
        }

        // MIGRASI DATA DARI penilaian_administrasi KE nilai_kriteria_manuals
        $admin = \Illuminate\Support\Facades\DB::table('penilaian_administrasi')->get();
        foreach($admin as $a) {
            if (isset($kriteriaMap['c5'])) {
                \Illuminate\Support\Facades\DB::table('nilai_kriteria_manuals')->insert([
                    'id_periode' => $a->id_periode, 'id_mitra' => $a->id_mitra, 'id_tim' => null, 'id_kriteria' => $kriteriaMap['c5'], 'nilai' => $a->c5, 'created_at' => $a->created_at, 'updated_at' => $a->updated_at
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nilai_kriteria_manuals');
    }
};
