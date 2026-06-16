<?php
 
namespace App\Exports;
 
use App\Models\Usulan;
use App\Models\Kriteria;
use App\Models\NilaiKriteriaManual;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
 
class TemplateNilaiKeuanganExport implements FromArray, WithHeadings, WithStyles, WithColumnWidths, WithTitle
{
    protected $idPeriode;
    protected $kriteriaKeuangan;
 
    public function __construct($idPeriode)
    {
        $this->idPeriode = $idPeriode;
        $this->kriteriaKeuangan = Kriteria::where('id_periode', $idPeriode)
            ->where('tipe_input', 'manual_keuangan')
            ->orderBy('urutan')
            ->get();
    }
 
    public function headings(): array
    {
        $headings = [
            'KODE MITRA',
            'NAMA MITRA',
            'ID TIM',
            'ASAL TIM',
        ];
 
        foreach ($this->kriteriaKeuangan as $k) {
            $headings[] = "NILAI {$k->kode} ({$k->nama})";
        }
 
        return $headings;
    }
 
    public function array(): array
    {
        // Ambil semua usulan yang dikunci pada periode aktif
        $usulans = Usulan::with(['mitra', 'tim'])
            ->where('id_periode', $this->idPeriode)
            ->get();
 
        // Ambil nilai yang sudah ada (jika ada)
        $nilaiAda = NilaiKriteriaManual::where('id_periode', $this->idPeriode)
            ->whereHas('kriteria', fn($q) => $q->where('tipe_input', 'manual_keuangan'))
            ->get();
 
        $data = [];
 
        foreach ($usulans as $u) {
            $row = [
                $u->kode_mitra,
                $u->mitra->nama ?? '-',
                $u->id_tim,
                $u->tim->nama_tim ?? '-',
            ];
 
            foreach ($this->kriteriaKeuangan as $k) {
                // Cari nilai yang ada
                $nilai = $nilaiAda->where('kode_mitra', $u->kode_mitra)
                                  ->where('id_tim', $u->id_tim)
                                  ->where('id_kriteria', $k->id_kriteria)
                                  ->first();
                $row[] = $nilai ? $nilai->nilai : '';
            }
 
            $data[] = $row;
        }
 
        return $data;
    }
 
    public function styles(Worksheet $sheet): array
    {
        $lastColumn = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(4 + $this->kriteriaKeuangan->count());
        
        $styles = [
            1 => [
                'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill'      => ['fillType' => 'solid', 'startColor' => ['rgb' => '1F4E79']],
                'alignment' => ['horizontal' => 'center'],
            ],
        ];
 
        // Buat kolom KODE Mitra (A) dan ID Tim (C) menjadi abu-abu dan readonly
        $totalRows = Usulan::where('id_periode', $this->idPeriode)->count() + 1;
        if ($totalRows > 1) {
            $sheet->getStyle("A2:A{$totalRows}")->applyFromArray([
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'EAEAEA']],
            ]);
            $sheet->getStyle("C2:C{$totalRows}")->applyFromArray([
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'EAEAEA']],
            ]);
            // Lock the sheet except for input columns
            $sheet->getProtection()->setSheet(true);
            $sheet->getProtection()->setPassword('AMSBPS');
            
            // Allow editing on value columns
            $startCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(5);
            $sheet->getStyle("{$startCol}2:{$lastColumn}{$totalRows}")->getProtection()->setLocked(\PhpOffice\PhpSpreadsheet\Style\Protection::PROTECTION_UNPROTECTED);
        }
 
        return $styles;
    }
 
    public function columnWidths(): array
    {
        $widths = [
            'A' => 15, // KODE MITRA
            'B' => 40, // NAMA MITRA
            'C' => 12, // ID TIM
            'D' => 30, // ASAL TIM
        ];
 
        $colIndex = 5; // Start from column E
        foreach ($this->kriteriaKeuangan as $k) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex);
            $widths[$colLetter] = 30; // Lebar untuk kolom nilai
            $colIndex++;
        }
 
        return $widths;
    }
 
    public function title(): string
    {
        return 'Template Nilai';
    }
}
