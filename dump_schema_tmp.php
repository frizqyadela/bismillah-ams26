<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$tables = ['kriteria', 'mitra', 'periode', 'ahp_matriks', 'ahp_hasil_periode', 'penilaian_teknis', 'hasil_smart'];
$schema = [];
foreach ($tables as $table) {
    $schema[$table] = Illuminate\Support\Facades\Schema::getColumnListing($table);
}
echo json_encode($schema, JSON_PRETTY_PRINT);
