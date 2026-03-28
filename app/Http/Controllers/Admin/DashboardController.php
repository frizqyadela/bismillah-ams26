<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mitra;
use App\Models\Tim;
use App\Models\Periode;
use App\Models\AhpHasilPeriode;
use App\Models\Usulan;
use App\Models\PenilaianTeknis;
use App\Models\FasePeriode;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMitra = Mitra::where('status_aktif', true)->count();
        $totalTim   = Tim::count();
        $periode    = Periode::where('status', 'aktif')->first();
        $ahpValid   = false;
        $cr         = null;

        if ($periode) {
            $ahpHasil = AhpHasilPeriode::where('id_periode', $periode->id)->first();
            $ahpValid = $ahpHasil?->status_valid ?? false;
            $cr       = $ahpHasil?->cr;
        }

        // Hitung fase aktif dari tanggal secara dinamis
        $faseAktif = 0;
        if ($periode) {
            $now  = now();
            $fase = FasePeriode::where('id_periode', $periode->id)
                               ->orderBy('fase')
                               ->get();

            foreach ($fase as $f) {
                if ($now->gte($f->tanggal_buka) && $now->lte($f->tanggal_tutup)) {
                    $faseAktif = intval($f->fase);
                    break;
                } elseif ($now->gt($f->tanggal_tutup)) {
                    $faseAktif = max($faseAktif, intval($f->fase));
                }
            }

            // Jika AHP sudah valid tapi fase 2 belum dimulai, set fase 1 (setup)
            if ($faseAktif === 0 && $ahpValid) {
                $faseAktif = 1;
            }

            // Jika AHP valid, fase 2 sudah selesai semua → fase 5 (hitung)
            if ($faseAktif === intval(optional($fase->last())->fase) &&
                $now->gt(optional($fase->last())->tanggal_tutup)) {
                $faseAktif = 5;
            }
        }

        // Cek apakah fase 3 sudah mulai
        $fase3 = $periode ? \App\Models\FasePeriode::where('id_periode', $periode->id)
                                                    ->where('fase', '3')->first() : null;
        $fase3Mulai = $fase3 && now()->gte($fase3->tanggal_buka);

        $statusTim = Tim::with('ketua')->get()->map(function ($tim) use ($periode, $fase3Mulai) {
            // Usulan hanya dihitung jika fase 3 sudah mulai
            $usulan = ($periode && $fase3Mulai)
                ? Usulan::where('id_periode', $periode->id)->where('id_tim', $tim->id)->count()
                : 0;

            $nilaiTerisi = $periode
                ? PenilaianTeknis::where('id_periode', $periode->id)->where('id_tim', $tim->id)->count()
                : 0;

            $persen = $usulan > 0 ? round(($nilaiTerisi / $usulan) * 100) : 0;

            return [
                'nama_tim'     => $tim->nama_tim,
                'ketua'        => $tim->ketua?->nama ?? '-',
                'usulan'       => $usulan,
                'persen_nilai' => $persen,
                'status'       => $usulan == 5 && $persen == 100 ? 'selesai'
                                : ($usulan > 0 ? 'sebagian' : 'belum'),
            ];
        });

        return view('admin.dashboard', compact(
            'totalMitra', 'totalTim', 'periode', 'ahpValid', 'cr', 'statusTim', 'faseAktif'
        ));
    }
}