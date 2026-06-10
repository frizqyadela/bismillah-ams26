<?php
namespace App\Exports;
 
use App\Models\Usulan;
use App\Models\NilaiKriteriaManual;
use App\Models\DetailKegiatanMitra;
use App\Models\Kriteria;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
 
class NilaiKandidatExport implements FromCollection, WithHeadings, WithStyles, WithTitle
{
    public function __construct(private int $idPeriode) {}
 
    public function title(): string { return 'Nilai Kandidat'; }
 
    public function headings(): array
    {
        $kriteria = Kriteria::where('id_periode', $this->idPeriode)->orderBy('urutan')->get();
        $headers = ['No','Tim','Kode Mitra','Nama Mitra'];
        foreach ($kriteria as $k) {
            $headers[] = $k->kode . ' ' . $k->nama;
        }
        $headers[] = 'Status';
        return $headers;
    }
 
    public function collection()
    {
        $kandidat = Usulan::with(['mitra','tim'])->where('id_periode', $this->idPeriode)->get()->unique('id_mitra')->values();
        $nilaiManual = NilaiKriteriaManual::where('id_periode', $this->idPeriode)->get()->groupBy('id_mitra');
        $kriteria = Kriteria::where('id_periode', $this->idPeriode)->orderBy('urutan')->get();
        $allKms = DetailKegiatanMitra::whereHas('kegiatan', fn($q) => $q->where('id_periode', $this->idPeriode))->get()->groupBy('id_mitra');

        return $kandidat->map(function($u, $idx) use ($nilaiManual, $kriteria, $allKms) {
            $nm = collect($nilaiManual[$u->id_mitra] ?? []);
            $kmGroup = collect($allKms[$u->id_mitra] ?? []);

            $row = [
                $idx + 1,
                $u->tim->nama_tim ?? '-',
                $u->mitra->kode_mitra ?? '-',
                $u->mitra->nama ?? '-',
            ];

            $lengkap = true;

            foreach ($kriteria as $k) {
                if ($k->tipe_input === 'otomatis' || strtoupper($k->kode) === 'C4') {
                    $row[] = $kmGroup->count();
                } elseif ($k->tipe_input === 'semi_otomatis' || strtoupper($k->kode) === 'C1') {
                    $c1vals = $kmGroup->map(fn($km) => $km->hitungC1())->filter(fn($v) => $v !== null);
                    $val = $c1vals->isNotEmpty() ? round($c1vals->avg(), 1) : null;
                    $row[] = $val ?? '-';
                    if ($val === null) $lengkap = false;
                } else {
                    $valK = $nm->where('id_kriteria', $k->id);
                    $val = $valK->isNotEmpty() ? round($valK->avg('nilai'), 2) : null;
                    $row[] = $val ?? '-';
                    if ($val === null) $lengkap = false;
                }
            }

            $row[] = $lengkap ? 'Lengkap' : 'Belum Lengkap';
            return $row;
        });
    }
 
    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font'=>['bold'=>true,'color'=>['rgb'=>'FFFFFF']],'fill'=>['fillType'=>'solid','startColor'=>['rgb'=>'1F4E79']]],
        ];
    }
}