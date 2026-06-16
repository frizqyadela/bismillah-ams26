<?php
namespace App\Exports;
  
use App\Models\HasilSmart;
use App\Models\Usulan;
use App\Models\Kriteria;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
  
class RankingSmartExport implements FromCollection, WithHeadings, WithStyles, WithTitle
{
    public function __construct(private $idPeriode) {}
  
    public function title(): string { return 'Ranking SMART'; }
  
    public function headings(): array
    {
        $kriteria = Kriteria::where('id_periode', $this->idPeriode)->where('status_aktif',true)->orderBy('urutan')->pluck('kode')->toArray();
        return array_merge(['Ranking','Kode Mitra','Nama Mitra','Tim'], $kriteria, ['Nilai Akhir SMART']);
    }
  
    public function collection()
    {
        $hasil    = HasilSmart::with('mitra')->where('id_periode',$this->idPeriode)->orderBy('ranking')->get();
        $kriteria = Kriteria::where('id_periode',$this->idPeriode)->where('status_aktif',true)->orderBy('urutan')->get();
  
        return $hasil->map(function($h) use ($kriteria) {
            $detail = json_decode($h->detail_raw, true) ?? [];
            
            // Perbaikan multi-tim
            $timList = Usulan::with('tim')
                        ->where('id_periode', $this->idPeriode)
                        ->where('kode_mitra', $h->kode_mitra)
                        ->get()
                        ->pluck('tim.nama_tim')
                        ->unique()
                        ->implode(', ');
 
            $row = [$h->ranking, $h->mitra->kode_mitra, $h->mitra->nama, $timList ?: '-'];
            
            foreach ($kriteria as $k) { 
                $row[] = $detail[$k->kode] ?? '-'; 
            }
            $row[] = round($h->nilai_akhir, 6);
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