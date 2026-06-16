<?php
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\Periode;
use App\Models\HasilSmart;
use App\Models\Kriteria;
use App\Models\KonfirmasiTeladan;
use App\Models\Usulan;
 
class RankingController extends Controller
{
    public function index()
    {
        $periode      = Periode::where('status', 'aktif')->first();
        $hasil        = collect();
        $kriteria     = collect();
        $pernahMenang = collect();
        $timMap       = []; 
 
        if ($periode) {
            $hasil = HasilSmart::with('mitra')
                               ->where('id_periode', $periode->id_periode)
                               ->orderBy('ranking')
                               ->get();
 
            $kriteria = Kriteria::where('id_periode', $periode->id_periode)
                                ->where('status_aktif', true)
                                ->orderBy('urutan')
                                ->get();
 
            $idMitraKandidat = $hasil->pluck('kode_mitra');
 
            // PERBAIKAN LOGIKA: Hanya ambil mitra yang menang di TAHUN SEBELUM periode aktif
            $pernahMenang = KonfirmasiTeladan::whereIn('kode_mitra', $idMitraKandidat)
                                ->where('status_teladan', true)
                                ->whereHas('periode', function($q) use ($periode) {
                                    $q->where('tahun', '<', $periode->tahun); // Logika filter tahun
                                })
                                ->pluck('kode_mitra')
                                ->unique();
 
            // LOGIKA MULTI-TIM YANG PASTI BERHASIL
            $timMap = Usulan::with('tim')
                ->where('id_periode', $periode->id_periode)
                ->get()
                ->groupBy('kode_mitra')
                ->map(function ($group) {
                    return $group->pluck('tim.nama_tim')->filter()->unique()->values()->toArray();
                })->toArray();
        }
 
        return view('admin.ranking.index', compact('periode', 'hasil', 'kriteria', 'pernahMenang', 'timMap'));
    }
}