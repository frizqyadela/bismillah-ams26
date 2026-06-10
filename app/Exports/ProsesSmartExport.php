<?php

namespace App\Exports;

use App\Models\HasilSmart;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ProsesSmartExport implements FromCollection, WithHeadings, WithMapping, WithTitle, ShouldAutoSize, WithStyles
{
    protected $id_periode;

    public function __construct($id_periode)
    {
        $this->id_periode = $id_periode;
    }

    public function collection()
    {
        // PASTIKAN ADA KATA "return" DI SINI
        return HasilSmart::with('mitra')
                         ->where('id_periode', $this->id_periode)
                         ->orderBy('ranking', 'asc')
                         ->get();
    }

    public function headings(): array
    {
        return [
            'Ranking',
            'Nama Mitra',
            'Kode Mitra',
            'C1 (Ketepatan Waktu) - RAW',
            'C2 (Kualitas Data) - RAW',
            'C3 (Sikap) - RAW',
            'C4 (Jumlah Kegiatan) - RAW',
            'C5 (Administrasi) - RAW',
            'C1 - Nilai Evaluasi',
            'C2 - Nilai Evaluasi',
            'C3 - Nilai Evaluasi',
            'C4 - Nilai Evaluasi',
            'C5 - Nilai Evaluasi',
            'Nilai Akhir'
        ];
    }

    public function map($row): array
    {
        // Decode data JSON yang disimpan di controller
        $raw = json_decode($row->detail_raw, true) ?? [];
        $utility = json_decode($row->detail_evaluasi, true) ?? [];

        return [
            $row->ranking,
            $row->mitra->nama ?? '-',
            $row->mitra->kode_mitra ?? '-',
            
            // Mengambil nilai asli. Gunakan default 0 jika kosong
            $raw['C1'] ?? $raw['c1'] ?? 0,
            $raw['C2'] ?? $raw['c2'] ?? 0,
            $raw['C3'] ?? $raw['c3'] ?? 0,
            $raw['C4'] ?? $raw['c4'] ?? 0,
            $raw['C5'] ?? $raw['c5'] ?? 0,
            
            // Mengambil nilai utility (telah di-scale 0-1)
            $utility['C1'] ?? $utility['c1'] ?? 0,
            $utility['C2'] ?? $utility['c2'] ?? 0,
            $utility['C3'] ?? $utility['c3'] ?? 0,
            $utility['C4'] ?? $utility['c4'] ?? 0,
            $utility['C5'] ?? $utility['c5'] ?? 0,
            
            $row->nilai_akhir,
        ];
    }

    public function title(): string
    {
        return 'Data Proses SMART';
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Memberikan warna biru (BPS) dan teks putih untuk Header baris ke-1
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']], 
                'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => '002b6a']]
            ],
        ];
    }
}