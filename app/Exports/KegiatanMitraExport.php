<?php
namespace App\Exports;
  
use App\Models\Mitra;
use App\Models\DetailKegiatanMitra;
use App\Models\Kegiatan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
  
class KegiatanMitraExport implements FromCollection, WithHeadings, WithStyles, WithTitle
{
    private array $namaBulan = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
  
    public function __construct(private $idPeriode) {}
  
    public function title(): string { return 'Kegiatan Mitra'; }
  
    public function headings(): array
    {
        return ['No','Kode Mitra','Nama Mitra','Nama Kegiatan','Bulan','Tahun','Tim','Ketua Tim'];
    }
  
    public function collection()
    {
        $rows = collect();
        $no   = 1;
  
        $kegiatan = Kegiatan::where('id_periode', $this->idPeriode)->orderBy('bulan')->get();
  
        foreach ($kegiatan as $k) {
            $kms = DetailKegiatanMitra::with(['mitra','tim'])
                                ->where('id_kegiatan', $k->id_kegiatan)->get();
            foreach ($kms as $km) {
                $rows->push([
                    $no++,
                    $km->mitra->kode_mitra,
                    $km->mitra->nama,
                    $k->nama_kegiatan,
                    $this->namaBulan[$k->bulan],
                    $k->tahun_kegiatan,
                    $km->tim->nama_tim,
                    $km->ketua?->nama ?? '-',
                ]);
            }
        }
  
        return $rows;
    }
  
    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font'=>['bold'=>true,'color'=>['rgb'=>'FFFFFF']],'fill'=>['fillType'=>'solid','startColor'=>['rgb'=>'1F4E79']]],
        ];
    }
}