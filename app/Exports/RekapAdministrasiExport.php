<?php
namespace App\Exports;
 
use App\Models\Usulan;
use App\Models\NilaiKriteriaManual;
use App\Models\Kriteria;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
 
class RekapAdministrasiExport implements FromCollection, WithHeadings, WithStyles, WithTitle, WithColumnWidths
{
    public function __construct(private $idPeriode, private $idTim = null) {}
 
    public function title(): string { return 'Rekap Nilai Administrasi'; }
 
    public function headings(): array
    {
        $kriteria = Kriteria::where('id_periode', $this->idPeriode)->where('tipe_input', 'manual_keuangan')->orderBy('urutan')->get();
        $headers = ['No', 'Kode Mitra', 'Nama Mitra', 'Tim'];
        foreach ($kriteria as $k) {
            $headers[] = 'Nilai ' . $k->kode;
        }
        $headers[] = 'Rata-rata Administrasi';
        $headers[] = 'Kategori';
        return $headers;
    }
 
    public function collection()
    {
        $kriteria = Kriteria::where('id_periode', $this->idPeriode)->where('tipe_input', 'manual_keuangan')->orderBy('urutan')->get();
        
        // 1. Ambil semua penilaian administrasi
        $nilaiAda = NilaiKriteriaManual::where('id_periode', $this->idPeriode)
                        ->whereIn('id_kriteria', $kriteria->pluck('id_kriteria'))
                        ->get()->groupBy('kode_mitra');
 
        $kandidat = Usulan::with(['mitra', 'tim'])
                        ->where('id_periode', $this->idPeriode)
                        ->when($this->idTim, fn($q) => $q->where('id_tim', $this->idTim))
                        ->get()
                        ->unique('kode_mitra')
                        ->values()
                        ->sortByDesc(fn($u) => isset($nilaiAda[$u->kode_mitra]) ? $nilaiAda[$u->kode_mitra]->avg('nilai') : 0)
                        ->values();
 
        return $kandidat->map(function($u, $idx) use ($nilaiAda, $kriteria) {
            // Ambil grup nilai untuk mitra ini
            $grupNilai = $nilaiAda[$u->kode_mitra] ?? collect();
            
            // 2. PERBAIKAN LOGIKA: Cek apakah filter tim sedang aktif
            if ($this->idTim) {
                $penilaian = $grupNilai->where('id_tim', $this->idTim);
            } else {
                $penilaian = $grupNilai;
            }
 
            $row = [
                $idx + 1,
                $u->mitra->kode_mitra,
                $u->mitra->nama,
                $u->tim->nama_tim,
            ];
 
            foreach ($kriteria as $k) {
                $valK = $penilaian->where('id_kriteria', $k->id_kriteria);
                $val = $valK->isNotEmpty() ? round($valK->avg('nilai'), 2) : 0;
                $row[] = $val > 0 ? $val : '-';
            }
            
            $c5 = $penilaian->isNotEmpty() ? $penilaian->avg('nilai') : 0;
            
            $kategori = $c5 >= 90 ? 'Sangat Baik'
                    : ($c5 >= 80 ? 'Baik'
                    : ($c5 >= 70 ? 'Cukup'
                    : ($c5 > 0   ? 'Kurang'
                    : 'Belum Dinilai')));
 
            $row[] = $c5 > 0 ? round($c5, 2) : '-';
            $row[] = $kategori;
 
            return $row;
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
        ];
    }
}
