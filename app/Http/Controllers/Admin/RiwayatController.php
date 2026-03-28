<?php
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\Periode;
use App\Models\KonfirmasiTeladan;
use App\Models\HasilSmart;
use Illuminate\Http\Request;
 
class RiwayatController extends Controller
{
    public function index(Request $request)
    {
        $periodeList = Periode::whereIn('status', ['aktif', 'selesai'])
                              ->orderBy('tahun', 'desc')
                              ->get();
 
        $tahunDipilih = $request->tahun;
 
        // Ambil semua periode yang relevan
        $periodeQuery = Periode::whereIn('status', ['aktif', 'selesai'])
                               ->when($tahunDipilih, fn($q) => $q->where('tahun', $tahunDipilih))
                               ->orderBy('tahun', 'desc')
                               ->get();
 
        $riwayat = collect();
        foreach ($periodeQuery as $p) {
            $teladan = KonfirmasiTeladan::with(['mitra', 'konfirmator'])
                                        ->where('id_periode', $p->id)
                                        ->where('status_teladan', true)
                                        ->orderBy('ranking_final')
                                        ->get();
            if ($teladan->count() > 0) {
                $riwayat[$p->id] = [
                    'periode' => $p,
                    'teladan' => $teladan,
                ];
            }
        }
 
        return view('admin.riwayat.index', compact('periodeList', 'riwayat', 'tahunDipilih'));
    }
}