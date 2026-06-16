<?php
namespace App\Http\Controllers\Admin;
  
use App\Http\Controllers\Controller;
use App\Models\Periode;
use App\Models\Kriteria;
use App\Models\AhpHasilKriteria;
use App\Models\AhpHasilPeriode;
use App\Models\FasePeriode;
use App\Models\HasilSmart;
  
class KriteriaController extends Controller
{
    public function index()
    {
        $periode = Periode::where('status', 'aktif')->first();
  
        $kriteria = collect();
        $hasilKriteria = collect();
        $hasilPeriode = null;
        $penilaianDimulai = false;
        $ahpValid = false;
  
        if ($periode) {
            $kriteria = Kriteria::where('id_periode', $periode->id_periode)
                                ->where('status_aktif', true)
                                ->orderBy('urutan')
                                ->get();
  
            $hasilKriteria = AhpHasilKriteria::where('id_periode', $periode->id_periode)
                                             ->get()
                                             ->keyBy('id_kriteria');
  
            $hasilPeriode = AhpHasilPeriode::where('id_periode', $periode->id_periode)->first();
 
            $ahpValid = $hasilPeriode && $hasilPeriode->status_valid;
 
            // Cek apakah fase 3 (pengusulan) atau fase 4 (penilaian) sudah dimulai
            $fase3 = FasePeriode::where('id_periode', $periode->id_periode)->where('fase', '3')->first();
            $fase4 = FasePeriode::where('id_periode', $periode->id_periode)->where('fase', '4')->first();
            $penilaianDimulai = ($fase3 && now()->gte($fase3->tanggal_buka))
                             || ($fase4 && now()->gte($fase4->tanggal_buka));
        }
 
        $smartDihitung = $periode
            ? HasilSmart::where('id_periode', $periode->id_periode)->exists()
            : false;
  
        return view('admin.kriteria.index', compact(
            'periode', 'kriteria', 'hasilKriteria', 'hasilPeriode', 'penilaianDimulai', 'ahpValid', 'smartDihitung'
        ));
    }
 
    public function updateRubrik(\Illuminate\Http\Request $request, $id)
    {
        $request->validate([
            'rubrik' => 'required|string',
            'pengurang_skor' => 'required|numeric|min:0'
        ]);
 
        $kriteria = Kriteria::findOrFail($id);
        $kriteria->rubrik = $request->rubrik;
        $kriteria->pengurang_skor = $request->pengurang_skor;
        $kriteria->save();
 
        return response()->json([
            'success' => true,
            'message' => 'Rubrik berhasil diperbarui'
        ]);
    }
}