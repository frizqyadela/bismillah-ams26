<?php
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\Mitra;
use App\Models\Tim;
use App\Models\Periode;
use App\Models\AhpHasilPeriode;
use App\Models\Usulan;
use App\Models\NilaiKriteriaManual;
use App\Models\Kriteria;
use App\Models\HasilSmart;
use App\Models\FasePeriode;
use App\Models\DetailKegiatanMitra;
use App\Models\ActivityLog;
 
class DashboardController extends Controller
{
    public function index()
    {
        $totalMitra   = Mitra::where('status_aktif', true)->count();
        $totalMitraNonAktif = \App\Models\Mitra::where('status_aktif', 0)->count();
        $periode = \App\Models\Periode::where('status', 'aktif')->first();
        $mitraBaru30  = Mitra::where('status_aktif', true)->where('created_at', '>=', now()->subDays(30))->count();
        $mitraBaru7   = Mitra::where('status_aktif', true)->where('created_at', '>=', now()->subDays(7))->count();
        
        // --- PERUBAHAN: Hitung Status Assign Tim (Per Periode Aktif) ---
        $totalTim       = Tim::count();
        $timSudahAssign = 0;
        $timBelumAssign = $totalTim;
 
        if ($periode) {
            $timSudahAssign = Tim::whereHas('pimpinan', function($q) use ($periode) {
                $q->where('id_periode', $periode->id_periode);
            })->count();
            $timBelumAssign = $totalTim - $timSudahAssign;
        }
        // -------------------------------------------
 
        $ahpValid   = false;
        $cr         = null;
 
        $totalKegiatan = 0;
        if ($periode) {
            $totalKegiatan = \App\Models\Kegiatan::where('id_periode', $periode->id_periode)->count();
        }
 
        if ($periode) {
            $ahpHasil = AhpHasilPeriode::where('id_periode', $periode->id_periode)->first();
            $ahpValid = $ahpHasil?->status_valid ?? false;
            $cr       = $ahpHasil?->cr;
        }
 
        // Hitung fase aktif
        $faseAktif = 0;
        if ($periode) {
            $now  = now();
            $fase = FasePeriode::where('id_periode', $periode->id_periode)
                               ->orderBy('fase')
                               ->get();
 
            $sudahKonfirmasi  = \App\Models\KonfirmasiTeladan::where('id_periode', $periode->id_periode)
                                    ->where('status_teladan', true)->exists();
            $sudahHitungSmart = HasilSmart::where('id_periode', $periode->id_periode)->exists();
 
            if ($sudahKonfirmasi) {
                $faseAktif = 6;
            } elseif ($sudahHitungSmart) {
                $faseAktif = 5;
            } else {
                foreach ($fase as $f) {
                    if ($now->gte($f->tanggal_buka) && $now->lte(\Carbon\Carbon::parse($f->tanggal_tutup)->endOfDay())) {
                        $faseAktif = intval($f->fase);
                        break;
                    } elseif ($now->gt(\Carbon\Carbon::parse($f->tanggal_tutup)->endOfDay())) {
                        $faseAktif = max($faseAktif, intval($f->fase));
                    }
                }
 
                $fase4 = $fase->firstWhere('fase', '4');
                if ($fase4 && $now->gt(\Carbon\Carbon::parse($fase4->tanggal_tutup)->endOfDay()) && $faseAktif >= 4) {
                    $faseAktif = 4;
                }
 
                if ($faseAktif === 0 && $ahpValid) {
                    $faseAktif = 1;
                }
            }
        }
 
        $fase3 = $periode ? \App\Models\FasePeriode::where('id_periode', $periode->id_periode)
                                                    ->where('fase', '3')->first() : null;
        $fase3Mulai = $fase3 && now()->gte($fase3->tanggal_buka);
 
        $statusTim = Tim::with(['pimpinan' => function($q) use ($periode) {
            if ($periode) {
                $q->where('id_periode', $periode->id_periode);
            }
        }, 'pimpinan.user'])->get()->map(function ($tim) use ($periode, $fase3Mulai) {
            $ketuaModel = $tim->pimpinan->first()?->user;
 
            $usulan = ($periode && $fase3Mulai)
                ? Usulan::where('id_periode', $periode->id_periode)->where('id_tim', $tim->id_tim)->where('dikunci', 1)->count()
                : 0;
 
            $nilaiTerisi = $periode
                ? \App\Models\NilaiKriteriaManual::where('id_periode', $periode->id_periode)
                    ->where('id_tim', $tim->id_tim)
                    ->whereHas('kriteria', fn($q) => $q->where('tipe_input', 'manual_ketua'))
                    ->distinct('kode_mitra')->count('kode_mitra')
                : 0;
 
            $persen = $usulan > 0 ? round(($nilaiTerisi / $usulan) * 100) : 0;
 
            return [
                'nama_tim'     => $tim->nama_tim,
                'ketua'        => $ketuaModel?->nama ?? '-',
                'usulan'       => $usulan,
                'persen_nilai' => $persen,
                'status'       => $usulan == 5 && $persen == 100 ? 'selesai'
                                : ($usulan > 0 ? 'sebagian' : 'belum'),
            ];
        });
 
        // ── Log Aktivitas (50 terbaru) ───────────────────────────
        $logAktivitas = ActivityLog::with('user')
            ->orderByDesc('created_at')
            ->take(50)
            ->get();
 
        // ── Kriteria Aktif untuk Visualisasi N-Criteria ─────────
        $kriteriaAktif = collect();
        if ($periode) {
            $kriteriaAktif = Kriteria::where('id_periode', $periode->id_periode)
                                     ->where('status_aktif', true)
                                     ->orderBy('urutan')
                                     ->get();
        }
 
        // ── BI: Nilai rata-rata manual per tim ───────────────────
        $biNilaiPerTim = collect();
        if ($periode) {
            $allManual = NilaiKriteriaManual::with('kriteria')->where('id_periode', $periode->id_periode)->get()->groupBy('id_tim');
            
            $biNilaiPerTim = Tim::all()->map(function($tim) use ($allManual, $kriteriaAktif) {
                $manual = $allManual->get($tim->id_tim) ?? collect();
                $row = ['nama_tim' => $tim->nama_tim];
                
                foreach ($kriteriaAktif as $k) {
                    if (str_starts_with($k->tipe_input, 'manual')) {
                        $avg = $manual->filter(fn($m) => $m->id_kriteria == $k->id_kriteria)->avg('nilai');
                        $row[$k->kode] = round($avg ?? 0, 1);
                    } else {
                        $row[$k->kode] = 0; // Sementara otomatis diset 0 untuk bar chart tim
                    }
                }
                return $row;
            })->filter(function($t) use ($kriteriaAktif) {
                foreach ($kriteriaAktif as $k) {
                    if (str_starts_with($k->tipe_input, 'manual') && isset($t[$k->kode]) && $t[$k->kode] > 0) return true;
                }
                return false;
            })->values();
        }
 
        // ── BI: Progress pengisian nilai manual ──────────────────
        $biProgress = [];
        if ($periode) {
            $totalKandidat = Usulan::where('id_periode', $periode->id_periode)->where('dikunci', 1)->distinct('kode_mitra')->count('kode_mitra');
            if ($totalKandidat > 0) {
                foreach ($kriteriaAktif as $k) {
                    if (str_starts_with($k->tipe_input, 'manual')) {
                        $count = NilaiKriteriaManual::where('id_periode', $periode->id_periode)
                                    ->where('id_kriteria', $k->id_kriteria)->distinct('kode_mitra')->count('kode_mitra');
                        $biProgress[$k->kode] = round(($count / $totalKandidat) * 100);
                    } else {
                        $biProgress[$k->kode] = 100; // Otomatis selalu 100%
                    }
                }
                $biProgress['total'] = $totalKandidat;
            }
        }
 
        // ── BI: Distribusi Nilai Akhir SMART ────────────────────
        $biDistribusi = ['Sangat Baik (>=90)' => 0, 'Baik (80-89)' => 0, 'Cukup (70-79)' => 0, 'Kurang (<70)' => 0, 'Belum Dihitung' => 0];
        if ($periode) {
            $hasilSmart = HasilSmart::where('id_periode', $periode->id_periode)->pluck('nilai_akhir');
            $totalUsulan = Usulan::where('id_periode', $periode->id_periode)->where('dikunci', 1)->distinct('kode_mitra')->count('kode_mitra');
            
            foreach ($hasilSmart as $na) {
                $na100 = $na * 100;
                if ($na100 >= 90)     $biDistribusi['Sangat Baik (>=90)']++;
                elseif ($na100 >= 80) $biDistribusi['Baik (80-89)']++;
                elseif ($na100 >= 70) $biDistribusi['Cukup (70-79)']++;
                else                  $biDistribusi['Kurang (<70)']++;
            }
            $biDistribusi['Belum Dihitung'] = max(0, $totalUsulan - $hasilSmart->count());
        }
 
        // ── BI: Top 10 mitra ranking SMART ──────────────────────
        $biTopMitra = collect();
        if ($periode) {
            $biTopMitra = HasilSmart::with('mitra')
                ->where('id_periode', $periode->id_periode)
                ->orderBy('ranking')
                ->take(10)
                ->get()
                ->map(fn($h) => [
                    'nama'       => $h->mitra->nama ?? 'Mitra Dihapus',
                    'kode'       => $h->mitra->kode_mitra ?? '-',
                    'nilai'      => round($h->nilai_akhir * 100, 2),
                    'ranking'    => $h->ranking,
                ]);
        }
 
        // ── BI: Partisipasi kegiatan per tim ────────────────────
        $biPartisipasi = collect();
        if ($periode) {
            $biPartisipasi = Tim::all()->map(function($tim) use ($periode) {
                $totalMitraKandidat = Usulan::where('id_periode', $periode->id_periode)
                    ->where('id_tim', $tim->id_tim)->where('dikunci', 1)->distinct('kode_mitra')->count('kode_mitra');
                return [
                    'nama_tim'  => $tim->nama_tim,
                    'kandidat'  => $totalMitraKandidat,
                ];
            })->filter(fn($t) => $t['kandidat'] > 0)->values();
        }
 
        // ── BI: Radar chart Top 5 kandidat (N-Criteria) ─────────────
        $biRadarTop5 = collect();
        if ($periode) {
            $top5 = HasilSmart::with('mitra')
                ->where('id_periode', $periode->id_periode)
                ->orderBy('ranking')
                ->take(5)
                ->get();
 
            $idTop5 = $top5->pluck('kode_mitra')->toArray();
            $nilaiManual = NilaiKriteriaManual::where('id_periode', $periode->id_periode)->whereIn('kode_mitra', $idTop5)->get()->groupBy('kode_mitra');
            $allKms = DetailKegiatanMitra::whereIn('kode_mitra', $idTop5)
                        ->whereHas('kegiatan', fn($q) => $q->where('id_periode', $periode->id_periode))
                        ->get()->groupBy('kode_mitra');
 
            $biRadarTop5 = $top5->map(function($h) use ($nilaiManual, $allKms, $kriteriaAktif) {
                $nmGroup = $nilaiManual->get($h->kode_mitra) ?? collect();
                $kmGroup = $allKms->get($h->kode_mitra) ?? collect();
                
                $row = [
                    'nama'    => $h->mitra->nama ?? 'Mitra Dihapus',
                    'ranking' => $h->ranking,
                ];
                
                foreach ($kriteriaAktif as $k) {
                    if (str_starts_with($k->tipe_input, 'manual')) {
                        $avg = $nmGroup->filter(fn($m) => $m->id_kriteria == $k->id_kriteria)->avg('nilai');
                        $row[$k->kode] = round($avg ?? 0, 1);
                    } elseif ($k->tipe_input === 'otomatis') {
                        $row[$k->kode] = $kmGroup->count();
                    } elseif ($k->tipe_input === 'semi_otomatis') {
                        $c1vals = $kmGroup->map(fn($km) => $km->hitungC1())->filter(fn($v) => $v !== null);
                        $row[$k->kode] = $c1vals->isNotEmpty() ? round($c1vals->avg(), 1) : 0;
                    }
                }
                
                return $row;
            });
        }
 
        // ── BI: Tren nilai rata-rata lintas periode ──────────────
        $biTren = collect();
        $allPeriode = Periode::whereIn('status', ['aktif', 'selesai'])
            ->orderBy('id_periode', 'asc')->get(); // Urutkan berdasarkan ID agar Batch 1 & 2 berurutan
 
        $biTren = $allPeriode->map(function($p) {
            $nilaiSmartAvg = HasilSmart::where('id_periode', $p->id_periode)->avg('nilai_akhir');
            $totalKandidat = Usulan::where('id_periode', $p->id_periode)->where('dikunci', 1)->distinct('kode_mitra')->count('kode_mitra');
            return [
                'nama'       => $p->nama_periode,
                'smart_avg'  => round($nilaiSmartAvg * 100, 2),
                'kandidat'   => $totalKandidat,
            ];
        });
 
        return view('admin.dashboard', compact(
            'totalMitra', 'totalMitraNonAktif', 'totalKegiatan', 'mitraBaru30', 'mitraBaru7', 
            'totalTim', 'timSudahAssign', 'timBelumAssign', 
            'periode', 'ahpValid', 'cr', 'statusTim', 'faseAktif', 'logAktivitas',
            'biNilaiPerTim', 'biProgress', 'biDistribusi', 'biTopMitra', 'biPartisipasi',
            'biRadarTop5', 'biTren', 'kriteriaAktif'
        ));
    }
}