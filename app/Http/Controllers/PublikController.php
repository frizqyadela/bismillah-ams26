<?php
namespace App\Http\Controllers;
  
use App\Models\Periode;
use App\Models\KonfirmasiTeladan;
use App\Models\HasilSmart;
use App\Models\Usulan;
  
class PublikController extends Controller
{
    public function hasil()
    {
        // Tampilkan periode yang sudah selesai atau aktif dengan konfirmasi
        $periode = Periode::where('status', 'selesai')
                          ->orderBy('tahun', 'desc')
                          ->first();
  
        // Kalau tidak ada yang selesai, coba yang aktif tapi sudah dikonfirmasi
        if (!$periode) {
            $periodeAktif = Periode::where('status', 'aktif')->first();
            if ($periodeAktif) {
                $sudahKonfirmasi = KonfirmasiTeladan::where('id_periode', $periodeAktif->id_periode)
                                                     ->where('status_teladan', true)
                                                     ->exists();
                if ($sudahKonfirmasi) $periode = $periodeAktif;
            }
        }
  
        $teladan      = collect();
        $hasilSmart   = collect();
        $totalFinalis = 0;
  
        if ($periode) {
            $teladan = KonfirmasiTeladan::with('mitra')
                                        ->where('id_periode', $periode->id_periode)
                                        ->where('status_teladan', true)
                                        ->orderBy('ranking_final')
                                        ->get();
  
            $hasilSmart = HasilSmart::where('id_periode', $periode->id_periode)
                                    ->get()
                                    ->keyBy('kode_mitra');
  
            $totalFinalis = Usulan::where('id_periode', $periode->id_periode)
                                  ->distinct('kode_mitra')
                                  ->count('kode_mitra');
        }
  
        return view('publik.hasil', compact('periode', 'teladan', 'hasilSmart', 'totalFinalis'));
    }
 
    public function verifikasi($nomor)
    {
        // Format: AMS/{tahun}/{ranking_final}/{kode_mitra}
        $parts = explode('/', $nomor);
        if (count($parts) != 4 || $parts[0] !== 'AMS') {
            return view('publik.verifikasi', ['valid' => false, 'nomor' => $nomor]);
        }
        
        $tahun = $parts[1];
        $ranking = (int)$parts[2];
        $kodeMitra = $parts[3];
 
        $periode = Periode::where('tahun', $tahun)->first();
        if (!$periode) {
            return view('publik.verifikasi', ['valid' => false, 'nomor' => $nomor]);
        }
 
        $konfirmasi = KonfirmasiTeladan::with(['mitra', 'konfirmator'])
                        ->where('id_periode', $periode->id_periode)
                        ->where('ranking_final', $ranking)
                        ->whereHas('mitra', function($q) use ($kodeMitra) {
                            $q->where('kode_mitra', $kodeMitra);
                        })
                        ->where('status_teladan', true)
                        ->first();
 
        if (!$konfirmasi) {
            return view('publik.verifikasi', ['valid' => false, 'nomor' => $nomor]);
        }
 
        return view('publik.verifikasi', [
            'valid' => true, 
            'konfirmasi' => $konfirmasi, 
            'nomor' => $nomor, 
            'periode' => $periode
        ]);
    }
}