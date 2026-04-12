<?php
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\Periode;
use App\Models\HasilSmart;
use App\Models\Kriteria;
use App\Models\KonfirmasiTeladan;
 
class RankingController extends Controller
{
    public function index()
    {
        $periode      = Periode::where('status', 'aktif')->first();
        $hasil        = collect();
        $kriteria     = collect();
        $pernahMenang = collect();
 
        if ($periode) {
            $hasil = HasilSmart::with('mitra')
                               ->where('id_periode', $periode->id)
                               ->orderBy('ranking')
                               ->get();
 
            $kriteria = Kriteria::where('id_periode', $periode->id)
                                ->where('status_aktif', true)
                                ->orderBy('urutan')
                                ->get();

            // Kumpulkan id_mitra kandidat yang pernah menang di periode SEBELUMNYA
            $idMitraKandidat = $hasil->pluck('id_mitra');
            $pernahMenang = KonfirmasiTeladan::whereIn('id_mitra', $idMitraKandidat)
                                ->where('status_teladan', true)
                                ->where('id_periode', '!=', $periode->id)
                                ->pluck('id_mitra')
                                ->unique();
        }
 
        return view('admin.ranking.index', compact('periode', 'hasil', 'kriteria', 'pernahMenang'));
    }
}