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
    protected $kriteria;

    public function __construct($id_periode)
    {
        $this->id_periode = $id_periode;
        $this->kriteria = \App\Models\Kriteria::where('id_periode', $id_periode)
                                             ->where('status_aktif', true)
                                             ->orderBy('urutan')
                                             ->get();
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
        $headers = [
            'Ranking',
            'Nama Mitra',
            'Kode Mitra',
        ];

        foreach ($this->kriteria as $k) {
            $headers[] = "{$k->kode} ({$k->nama}) - RAW";
        }

        foreach ($this->kriteria as $k) {
            $headers[] = "{$k->kode} - Nilai Evaluasi";
        }

        $headers[] = 'Nilai Akhir';

        return $headers;
    }

    public function map($row): array
    {
        // Decode data JSON yang disimpan di controller
        $raw = json_decode($row->detail_raw, true) ?? [];
        $utility = json_decode($row->detail_evaluasi, true) ?? [];

        $mapped = [
            $row->ranking,
            $row->mitra->nama ?? '-',
            $row->mitra->kode_mitra ?? '-',
        ];

        foreach ($this->kriteria as $k) {
            $mapped[] = $raw[$k->kode] ?? $raw[strtolower($k->kode)] ?? 0;
        }

        foreach ($this->kriteria as $k) {
            $mapped[] = $utility[$k->kode] ?? $utility[strtolower($k->kode)] ?? 0;
        }

        $mapped[] = $row->nilai_akhir;

        return $mapped;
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