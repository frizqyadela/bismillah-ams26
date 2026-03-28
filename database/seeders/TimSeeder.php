<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tim;

class TimSeeder extends Seeder
{
    public function run(): void
    {
        $tim = [
            'Statistik Ketenagakerjaan dan Kependudukan',
            'Statistik Kesejahteraan Rakyat',
            'Statistik Ketahanan Sosial',
            'Statistik Tanaman Pangan, Hortikultura, dan Perkebunan',
            'Statistik Peternakan, Perikanan dan Kehutanan',
            'Statistik Industri dan Pertambangan Energi dan Konstruksi',
            'Statistik Distribusi',
            'Statistik Harga',
            'Statistik KTIP',
            'Statistik Neraca Pengeluaran dan Analisis',
            'Pengolahan dan Manajemen Mitra',
            'Diseminasi dan TI',
        ];

        foreach ($tim as $nama) {
            Tim::create(['nama_tim' => $nama]);
        }
    }
}