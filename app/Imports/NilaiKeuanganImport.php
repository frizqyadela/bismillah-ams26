<?php
 
namespace App\Imports;
 
use App\Models\Kriteria;
use App\Models\NilaiKriteriaManual;
use App\Models\Usulan;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
 
class NilaiKeuanganImport implements ToCollection, WithHeadingRow
{
    protected $idPeriode;
    protected $kriteriaKeuangan;
    public $berhasil = 0;
    public $dilewati = 0;
    public $gagal = [];
 
    public function __construct($idPeriode)
    {
        $this->idPeriode = $idPeriode;
        $this->kriteriaKeuangan = Kriteria::where('id_periode', $idPeriode)
            ->where('tipe_input', 'manual_keuangan')
            ->orderBy('urutan')
            ->get();
    }
 
    public function collection(Collection $rows)
    {
        // Ambil semua usulan valid
        $usulans = Usulan::where('id_periode', $this->idPeriode)->get();
 
        foreach ($rows as $index => $row) {
            $barisExcel = $index + 2; // +1 untuk header, +1 karena index mulai dari 0
 
            // Support both 'kode_mitra' and older 'id_mitra' in spreadsheet
            $kodeMitra = $row['kode_mitra'] ?? $row['id_mitra'] ?? null;
            $idTim = $row['id_tim'] ?? null;
 
            if (!$kodeMitra || !$idTim) {
                $this->dilewati++;
                continue;
            }
 
            // Validasi apakah usulan ini valid
            $usulanValid = $usulans->where('kode_mitra', $kodeMitra)->where('id_tim', $idTim)->first();
            if (!$usulanValid) {
                $this->gagal[] = "Baris {$barisExcel}: Data Mitra/Tim tidak terdaftar dalam usulan periode ini.";
                $this->dilewati++;
                continue;
            }
 
            $barisBerhasil = false;
 
            foreach ($this->kriteriaKeuangan as $k) {
                // Header excel digenerate menjadi slug oleh WithHeadingRow
                // Format header asli: NILAI C5 (Nama Kriteria)
                // Oleh Excel import diubah menjadi: nilai_c5_nama_kriteria
                // Kita akan mencoba mencari berdasarkan awalan "nilai_{$k->kode}" (dalam huruf kecil)
                
                $kodeKriteriaSlug = 'nilai_' . strtolower($k->kode);
                
                // Cari key di row yang berawalan dengan kodeKriteriaSlug
                $colKey = collect($row->keys())->first(function ($key) use ($kodeKriteriaSlug) {
                    return str_starts_with($key, $kodeKriteriaSlug);
                });
 
                if ($colKey && isset($row[$colKey])) {
                    $nilai = $row[$colKey];
                    
                    if (is_numeric($nilai) && $nilai >= 1 && $nilai <= 100) {
                        NilaiKriteriaManual::updateOrCreate(
                            [
                                'id_periode'  => $this->idPeriode,
                                'kode_mitra'  => $kodeMitra,
                                'id_tim'      => $idTim,
                                'id_kriteria' => $k->id_kriteria,
                            ],
                            [
                                'id_penilai' => Auth::id_user ?? Auth::id(),
                                'nilai'      => $nilai
                            ]
                        );
                        $barisBerhasil = true;
                    } else {
                        $this->gagal[] = "Baris {$barisExcel}: Nilai untuk {$k->kode} tidak valid (harus angka 1-100).";
                    }
                }
            }
 
            if ($barisBerhasil) {
                $this->berhasil++;
            }
        }
    }
}
