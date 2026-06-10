<?php

namespace App\Exports;

use App\Models\Mitra;
use App\Models\Kegiatan;
use App\Models\Periode;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;

class TemplateAssignMitraExport implements FromArray, WithHeadings, WithStyles, WithColumnWidths, WithTitle, WithEvents
{
    protected $kegiatan;

    public function __construct(Kegiatan $kegiatan)
    {
        $this->kegiatan = $kegiatan;
    }

    public function headings(): array
    {
        return [
            'KODE MITRA',
            'NAMA MITRA',
            'TANGGAL DEADLINE (DD-MM-YYYY)',
        ];
    }

    public function array(): array
    {
        // Ambil semua mitra aktif
        $mitras = Mitra::where('status_aktif', true)->orderBy('nama')->get();
        $data = [];

        foreach ($mitras as $mitra) {
            $data[] = [
                $mitra->kode_mitra ?? '-',
                $mitra->nama,
                '', // Kolom deadline dibiarkan kosong untuk diisi oleh user
            ];
        }

        return $data;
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
            'A' => 20, // KODE MITRA
            'B' => 40, // NAMA MITRA
            'C' => 35, // TANGGAL DEADLINE
        ];
    }

    public function title(): string
    {
        return substr('Template Assign', 0, 31);
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                // Determine valid dates based on activity
                $bulanAngka = [
                    'Januari' => 1, 'Februari' => 2, 'Maret' => 3, 'April' => 4, 'Mei' => 5, 'Juni' => 6,
                    'Juli' => 7, 'Agustus' => 8, 'September' => 9, 'Oktober' => 10, 'November' => 11, 'Desember' => 12
                ];
                $targetBulan = $bulanAngka[$this->kegiatan->bulan] ?? 1;
                $targetTahun = $this->kegiatan->tahun_kegiatan;
                $minDate = Carbon::create($targetTahun, $targetBulan, 1, 0, 0, 0);

                // Handling special September AMS cycle
                $periodeAktif = Periode::where('status', 'aktif')->first();
                if ($targetBulan == 9 && $periodeAktif && $targetTahun == ($periodeAktif->tahun - 1)) {
                    $minDate = Carbon::create($targetTahun, 9, 27, 0, 0, 0);
                }

                $validDates = [];
                // Generate 45 days of valid dates
                for ($i = 0; $i < 45; $i++) {
                    $validDates[] = $minDate->copy()->addDays($i)->format('d-m-Y');
                }
                
                $sheet = $event->sheet->getDelegate();
                
                // Write valid dates to column Z
                foreach ($validDates as $index => $date) {
                    $row = $index + 1;
                    $sheet->setCellValue("Z{$row}", $date);
                }
                
                // Hide column Z
                $sheet->getColumnDimension('Z')->setVisible(false);

                // Total mitras count
                $totalMitra = Mitra::where('status_aktif', true)->count();
                $lastRow = $totalMitra + 1; 

                if ($lastRow > 1) {
                    $validation = $sheet->getCell("C2")->getDataValidation();
                    $validation->setType(DataValidation::TYPE_LIST);
                    $validation->setErrorStyle(DataValidation::STYLE_STOP);
                    $validation->setAllowBlank(true);
                    $validation->setShowDropDown(true);
                    $validation->setErrorTitle('Input Tidak Valid');
                    $validation->setError('Pilih tanggal deadline dari dropdown yang disediakan.');
                    $validation->setFormula1('=$Z$1:$Z$45');
                    
                    // Apply to all rows in column C
                    $sheet->setDataValidation("C2:C{$lastRow}", $validation);
                }
            },
        ];
    }
}
