<?php
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\Periode;
use App\Models\Kriteria;
use App\Models\AhpHasilKriteria;
use App\Models\AhpHasilPeriode;
 
class KriteriaController extends Controller
{
    public function index()
    {
        $periode = Periode::where('status', 'aktif')->first();
 
        $kriteria = collect();
        $hasilKriteria = collect();
        $hasilPeriode = null;
 
        if ($periode) {
            $kriteria = Kriteria::where('id_periode', $periode->id)
                                ->where('status_aktif', true)
                                ->orderBy('urutan')
                                ->get();
 
            $hasilKriteria = AhpHasilKriteria::where('id_periode', $periode->id)
                                             ->get()
                                             ->keyBy('id_kriteria');
 
            $hasilPeriode = AhpHasilPeriode::where('id_periode', $periode->id)->first();
        }
 
        return view('admin.kriteria.index', compact('periode', 'kriteria', 'hasilKriteria', 'hasilPeriode'));
    }
}