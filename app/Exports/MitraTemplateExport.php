<?php
// ================================================================
// FILE: app/Exports/MitraTemplateExport.php
// ================================================================

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class MitraTemplateExport implements FromArray, WithHeadings, WithStyles, WithColumnWidths
{
    public function headings(): array
    {
        return [
            'nama',
            'posisi',
            'tempat_lahir',
            'tanggal_lahir',
            'jenis_kelamin',
            'pendidikan',
            'pekerjaan_lain',
            'no_telp',
            'email',
            'alamat',
            'tahun_bergabung',
        ];
    }

    public function array(): array
    {
        // Contoh data
        return [
            [
                'Contoh Nama Mitra',
                'Mitra Lapangan',
                'Padang',
                '1990-05-15',
                'L',
                'S1',
                'Guru',
                '0812-3456-7890',
                'contoh@email.com',
                'Jl. Contoh No. 1, Padang',
                date('Y'),
            ],
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill'      => ['fillType' => 'solid', 'startColor' => ['rgb' => '1F4E79']],
                'alignment' => ['horizontal' => 'center'],
            ],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 30,  // nama
            'B' => 20,  // posisi
            'C' => 20,  // tempat_lahir
            'D' => 15,  // tanggal_lahir
            'E' => 15,  // jenis_kelamin (L/P)
            'F' => 12,  // pendidikan
            'G' => 25,  // pekerjaan_lain
            'H' => 18,  // no_telp
            'I' => 25,  // email
            'J' => 40,  // alamat
            'K' => 15,  // tahun_bergabung
        ];
    }
}