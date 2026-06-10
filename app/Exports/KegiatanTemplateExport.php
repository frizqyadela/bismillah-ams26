<?php
namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class KegiatanTemplateExport implements FromArray, WithHeadings, WithStyles, WithColumnWidths
{
    public function headings(): array
    {
        return [
            'nama_kegiatan',
            'bulan',
            'tahun_kegiatan',
            'tim',
        ];
    }

    public function array(): array
    {
        return [
            [
                'Survei Angkatan Kerja Nasional (Sakernas)',
                'Februari',
                date('Y'),
                'Sosial',
            ],
            [
                'Penyusunan Publikasi Daerah Dalam Angka',
                '2',
                date('Y'),
                'Neraca, IPDS',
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
            'A' => 45,  // nama_kegiatan
            'B' => 15,  // bulan
            'C' => 18,  // tahun_kegiatan
            'D' => 30,  // tim
        ];
    }
}
