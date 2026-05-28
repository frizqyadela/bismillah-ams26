<?php
namespace App\Exports;

use App\Models\Usulan;
use App\Models\PenilaianTeknis;
use App\Models\PenilaianAdministrasi;
use App\Models\DetailKegiatanMitra;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class NilaiKandidatTimExport implements FromCollection, WithHeadings, WithStyles, WithTitle
{
    public function __construct(private int $idPeriode, private int $idTim) {}

    public function title(): string { return 'Rekap Nilai Tim'; }

    public function headings(): array
    {
        return ['No','Kode Mitra','Nama Mitra','C1 Ketepatan Waktu','C2 Kualitas Data','C3 Sikap','C4 Jml Kegiatan'];
    }

    public function collection()
    {
        $kandidat = Usulan::with(['mitra'])
            ->where('id_periode', $this->idPeriode)
            ->where('id_tim', $this->idTim)
            ->get();

        $nilaiTeknis = PenilaianTeknis::where('id_periode', $this->idPeriode)
            ->where('id_tim', $this->idTim)
            ->get()
            ->keyBy('id_mitra');
        
        return $kandidat->map(function($u, $idx) use ($nilaiTeknis) {
            $nt = $nilaiTeknis->get($u->id_mitra);

            $c4 = DetailKegiatanMitra::where('id_mitra',$u->id_mitra)->where('id_tim',$this->idTim)
                            ->whereHas('kegiatan',fn($q)=>$q->where('id_periode',$this->idPeriode))->count();
            
            return [
                $idx + 1,
                $u->mitra->kode_mitra ?? '-',
                $u->mitra->nama,
                $nt?->c1 ?? '-',
                $nt?->c2 ?? '-',
                $nt?->c3 ?? '-',
                $c4,
            ];
        });
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '1F4E79']]
            ],
        ];
    }
}
