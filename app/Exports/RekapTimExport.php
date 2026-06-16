<?php
namespace App\Exports;
  
use App\Models\Tim;
use App\Models\Usulan;
use App\Models\NilaiKriteriaManual;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
  
class RekapTimExport implements FromCollection, WithHeadings, WithStyles, WithTitle
{
    public function __construct(private $idPeriode) {}
  
    public function title(): string { return 'Rekap Per Tim'; }
  
    public function headings(): array
    {
        return ['No','Nama Tim','Ketua Tim','Jml Kandidat Diusulkan','Jml Nilai Terisi','Status'];
    }
  
    public function collection()
    {
        // Gunakan relasi pimpinan yang difilter berdasarkan periode yang sedang diekspor
        $timList = Tim::with(['pimpinan' => function($q) {
            $q->where('id_periode', $this->idPeriode);
        }, 'pimpinan.user'])->get();
 
        return $timList->map(function($t, $idx) {
            $usulan      = Usulan::where('id_periode',$this->idPeriode)->where('id_tim',$t->id_tim)->count();
            $nilaiTerisi = NilaiKriteriaManual::where('id_periode', $this->idPeriode)
                ->where('id_tim', $t->id_tim)
                ->whereHas('kriteria', fn($q) => $q->where('tipe_input', 'manual_ketua'))
                ->distinct('kode_mitra')->count('kode_mitra');
            
            // Ambil nama ketua dari relasi pimpinan periode tersebut
            $namaKetua   = $t->pimpinan->first()?->user?->nama ?? '-';
            
            $status      = $usulan == 5 && $nilaiTerisi == 5 ? 'Selesai' : ($usulan > 0 ? 'Sebagian' : 'Belum');
            return [$idx+1, $t->nama_tim, $namaKetua, $usulan, $nilaiTerisi, $status];
        });
    }
  
    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font'=>['bold'=>true,'color'=>['rgb'=>'FFFFFF']],'fill'=>['fillType'=>'solid','startColor'=>['rgb'=>'1F4E79']]],
        ];
    }
}