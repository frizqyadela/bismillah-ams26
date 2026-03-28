<?php
namespace App\Exports;

use App\Models\Usulan;
use App\Models\PenilaianAdministrasi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RekapAdministrasiExport implements FromCollection, WithHeadings, WithStyles, WithTitle, WithColumnWidths
{
    public function __construct(private int $idPeriode, private ?int $idTim = null) {}

    public function title(): string { return 'Rekap Nilai Administrasi'; }

    public function headings(): array
    {
        return ['No', 'Kode Mitra', 'Nama Mitra', 'Tim', 'Nilai C5', 'Kategori'];
    }

    public function collection()
    {
        $nilaiAda = PenilaianAdministrasi::where('id_periode', $this->idPeriode)
                        ->get()->keyBy('id_mitra');

        $kandidat = Usulan::with(['mitra', 'tim'])
                        ->where('id_periode', $this->idPeriode)
                        ->when($this->idTim, fn($q) => $q->where('id_tim', $this->idTim))
                        ->get()
                        ->unique('id_mitra')
                        ->values()
                        ->sortByDesc(fn($u) => $nilaiAda[$u->id_mitra]->c5 ?? 0)
                        ->values();

        return $kandidat->map(function($u, $idx) use ($nilaiAda) {
            $c5 = $nilaiAda[$u->id_mitra]->c5 ?? 0;
            $kategori = $c5 >= 90 ? 'Sangat Baik'
                      : ($c5 >= 80 ? 'Baik'
                      : ($c5 >= 70 ? 'Cukup'
                      : ($c5 > 0   ? 'Kurang'
                      : 'Belum Dinilai')));

            return [
                $idx + 1,
                $u->mitra->kode_mitra,
                $u->mitra->nama,
                $u->tim->nama_tim,
                $c5 > 0 ? $c5 : '-',
                $kategori,
            ];
        });
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '1F4E79']],
            ],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 5,
            'B' => 15,
            'C' => 35,
            'D' => 30,
            'E' => 12,
            'F' => 15,
        ];
    }
}