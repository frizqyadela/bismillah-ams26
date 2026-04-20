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
        // 1. Ambil semua penilaian administrasi
        $nilaiAda = PenilaianAdministrasi::where('id_periode', $this->idPeriode)
                        ->get()->groupBy('id_mitra');

        $kandidat = Usulan::with(['mitra', 'tim'])
                        ->where('id_periode', $this->idPeriode)
                        ->when($this->idTim, fn($q) => $q->where('id_tim', $this->idTim))
                        ->get()
                        ->unique('id_mitra')
                        ->values()
                        ->sortByDesc(fn($u) => isset($nilaiAda[$u->id_mitra]) ? $nilaiAda[$u->id_mitra]->avg('c5') : 0)
                        ->values();

        return $kandidat->map(function($u, $idx) use ($nilaiAda) {
            // Ambil grup nilai untuk mitra ini
            $grupNilai = $nilaiAda[$u->id_mitra] ?? collect();
            
            // 2. PERBAIKAN LOGIKA: Cek apakah filter tim sedang aktif
            if ($this->idTim) {
                // Jika sedang filter Tim, ambil nilai C5 khusus dari tim tersebut
                $penilaian = $grupNilai->where('id_tim', $this->idTim)->first();
                $c5 = $penilaian ? $penilaian->c5 : 0;
            } else {
                // Jika rekap global (idTim null), baru gunakan rata-rata
                $c5 = $grupNilai->isNotEmpty() ? $grupNilai->avg('c5') : 0;
            }
            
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
                $c5 > 0 ? round($c5, 2) : '-',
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