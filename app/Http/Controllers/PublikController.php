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
                $sudahKonfirmasi = KonfirmasiTeladan::where('id_periode', $periodeAktif->id)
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
                                        ->where('id_periode', $periode->id)
                                        ->where('status_teladan', true)
                                        ->orderBy('ranking_final')
                                        ->get();
 
            $hasilSmart = HasilSmart::where('id_periode', $periode->id)
                                    ->get()
                                    ->keyBy('id_mitra');
 
            $totalFinalis = Usulan::where('id_periode', $periode->id)
                                  ->distinct('id_mitra')
                                  ->count('id_mitra');
        }
 
        return view('publik.hasil', compact('periode', 'teladan', 'hasilSmart', 'totalFinalis'));
    }
}