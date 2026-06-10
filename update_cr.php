<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$riTable = [0, 0, 0, 0.52, 0.89, 1.11, 1.25, 1.35, 1.40, 1.45, 1.49];

$hasils = \App\Models\AhpHasilPeriode::all();
foreach ($hasils as $hasil) {
    $n = \App\Models\AhpHasilKriteria::where('id_periode', $hasil->id_periode)->count();
    $ri = $riTable[$n] ?? 1.49;
    
    if ($ri > 0) {
        $newCr = $hasil->ci / $ri;
        $hasil->cr = $newCr;
        $hasil->status_valid = ($newCr <= 0.10);
        $hasil->save();
        echo "Updated Periode ID: {$hasil->id_periode}, N: {$n}, Old CR: {$hasil->cr}, New CR: {$newCr}\n";
    }
}
