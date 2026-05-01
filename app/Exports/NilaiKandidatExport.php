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
 
class NilaiKandidatExport implements FromCollection, WithHeadings, WithStyles, WithTitle
{
    public function __construct(private int $idPeriode) {}
 
    public function title(): string { return 'Nilai Kandidat'; }
 
    public function headings(): array
    {
        return ['No','Tim','Kode Mitra','Nama Mitra','C1 Ketepatan Waktu','C2 Kualitas Data','C3 Sikap','C4 Jml Kegiatan','C5 Administrasi','Status'];
    }
 
    public function collection()
    {
        $kandidat = Usulan::with(['mitra','tim'])->where('id_periode', $this->idPeriode)->get()->unique('id_mitra')->values();
        $nilaiTeknis = PenilaianTeknis::where('id_periode', $this->idPeriode)->get()->groupBy('id_mitra');
        
        // PERBAIKAN: Gunakan groupBy, bukan keyBy
        $nilaiAdmin  = PenilaianAdministrasi::where('id_periode', $this->idPeriode)->get()->groupBy('id_mitra');

        return $kandidat->map(function($u, $idx) use ($nilaiTeknis, $nilaiAdmin) {
            $nt = isset($nilaiTeknis[$u->id_mitra]) ? $nilaiTeknis[$u->id_mitra]->first() : null;
            
            // PERBAIKAN: Hitung rata-rata C5 dari grup penilaian
            $naGroup = $nilaiAdmin[$u->id_mitra] ?? collect();
            $c5Avg = $naGroup->isNotEmpty() ? $naGroup->avg('c5') : null;

            $c4 = DetailKegiatanMitra::where('id_mitra',$u->id_mitra)->where('id_tim',$u->id_tim)
                            ->whereHas('kegiatan',fn($q)=>$q->where('id_periode',$this->idPeriode))->count();

            $lengkap = $nt && $nt->c1 && $nt->c2 && $nt->c3 && $c5Avg; // Gunakan c5Avg untuk cek kelengkapan
            return [
                $idx + 1,
                $u->tim->nama_tim,
                $u->mitra->kode_mitra,
                $u->mitra->nama,
                $nt?->c1 ?? '-',
                $nt?->c2 ?? '-',
                $nt?->c3 ?? '-',
                $c4,
                $c5Avg ? round($c5Avg, 2) : '-', // Tampilkan rata-rata yang sudah dibulatkan
                $lengkap ? 'Lengkap' : 'Belum Lengkap',
            ];
        });
    }
 
    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font'=>['bold'=>true,'color'=>['rgb'=>'FFFFFF']],'fill'=>['fillType'=>'solid','startColor'=>['rgb'=>'1F4E79']]],
        ];
    }
}