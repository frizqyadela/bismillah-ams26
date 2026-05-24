<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mitra;
use App\Models\Tim;
use App\Models\Periode;
use App\Models\AhpHasilPeriode;
use App\Models\Usulan;
use App\Models\PenilaianTeknis;
use App\Models\PenilaianAdministrasi;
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
                $q->where('id_periode', $periode->id);
            })->count();
            $timBelumAssign = $totalTim - $timSudahAssign;
        }
        // -------------------------------------------

        $ahpValid   = false;
        $cr         = null;

        $totalKegiatan = 0;
        if ($periode) {
            $totalKegiatan = \App\Models\Kegiatan::where('id_periode', $periode->id)->count();
        }
 
        if ($periode) {
            $ahpHasil = AhpHasilPeriode::where('id_periode', $periode->id)->first();
            $ahpValid = $ahpHasil?->status_valid ?? false;
            $cr       = $ahpHasil?->cr;
        }

        // Hitung fase aktif
        $faseAktif = 0;
        if ($periode) {
            $now  = now();
            $fase = FasePeriode::where('id_periode', $periode->id)
                               ->orderBy('fase')
                               ->get();

            $sudahKonfirmasi  = \App\Models\KonfirmasiTeladan::where('id_periode', $periode->id)
                                    ->where('status_teladan', true)->exists();
            $sudahHitungSmart = HasilSmart::where('id_periode', $periode->id)->exists();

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

        $fase3 = $periode ? \App\Models\FasePeriode::where('id_periode', $periode->id)
                                                    ->where('fase', '3')->first() : null;
        $fase3Mulai = $fase3 && now()->gte($fase3->tanggal_buka);

        $statusTim = Tim::with(['pimpinan' => function($q) use ($periode) {
            if ($periode) {
                $q->where('id_periode', $periode->id);
            }
        }, 'pimpinan.user'])->get()->map(function ($tim) use ($periode, $fase3Mulai) {
            $ketuaModel = $tim->pimpinan->first()?->user;

            $usulan = ($periode && $fase3Mulai)
                ? Usulan::where('id_periode', $periode->id)->where('id_tim', $tim->id)->where('dikunci', 1)->count()
                : 0;

            $nilaiTerisi = $periode
                ? PenilaianTeknis::where('id_periode', $periode->id)->where('id_tim', $tim->id)->count()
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

        // ── BI: Nilai rata-rata C1-C5 per tim ───────────────────
        $biNilaiPerTim = collect();
        if ($periode) {
            $allTeknis = PenilaianTeknis::where('id_periode', $periode->id)->get()->groupBy('id_tim');
            $allUsulanKunci = Usulan::where('id_periode', $periode->id)->where('dikunci', 1)->pluck('id_mitra', 'id')->toArray();
            $allAdmin = PenilaianAdministrasi::where('id_periode', $periode->id)
                            ->whereIn('id_mitra', $allUsulanKunci)
                            ->get()->groupBy('id_tim');

            $biNilaiPerTim = Tim::all()->map(function($tim) use ($allTeknis, $allAdmin) {
                $teknis = $allTeknis->get($tim->id) ?? collect();
                $admin  = $allAdmin->get($tim->id) ?? collect();
                
                return [
                    'nama_tim' => $tim->nama_tim,
                    'c1'  => round($teknis->avg('c1') ?? 0, 1),
                    'c2'  => round($teknis->avg('c2') ?? 0, 1),
                    'c3'  => round($teknis->avg('c3') ?? 0, 1),
                    'c5'  => round($admin->avg('c5') ?? 0, 1),
                ];
            })->filter(fn($t) => $t['c1'] > 0 || $t['c5'] > 0)->values();
        }

        // ── BI: Progress pengisian nilai C1-C5 ──────────────────
        $biProgress = ['c1' => 0, 'c2' => 0, 'c3' => 0, 'c5' => 0, 'total' => 0];
        if ($periode) {
            $totalKandidat = Usulan::where('id_periode', $periode->id)->where('dikunci', 1)->distinct('id_mitra')->count('id_mitra');
            if ($totalKandidat > 0) {
                $c1Count = PenilaianTeknis::where('id_periode', $periode->id)->whereNotNull('c1')->distinct('id_mitra')->count('id_mitra');
                $c2Count = PenilaianTeknis::where('id_periode', $periode->id)->whereNotNull('c2')->distinct('id_mitra')->count('id_mitra');
                $c3Count = PenilaianTeknis::where('id_periode', $periode->id)->whereNotNull('c3')->distinct('id_mitra')->count('id_mitra');
                $c5Count = PenilaianAdministrasi::where('id_periode', $periode->id)->distinct('id_mitra')->count('id_mitra');
                
                $biProgress = [
                    'total' => $totalKandidat,
                    'c1'    => round(($c1Count / $totalKandidat) * 100),
                    'c2'    => round(($c2Count / $totalKandidat) * 100),
                    'c3'    => round(($c3Count / $totalKandidat) * 100),
                    'c5'    => round(($c5Count / $totalKandidat) * 100),
                ];
            }
        }

        // ── BI: Distribusi kategori nilai C5 ────────────────────
        $biDistribusi = ['Sangat Baik' => 0, 'Baik' => 0, 'Cukup' => 0, 'Kurang' => 0, 'Belum' => 0];
        if ($periode) {
            $allC5 = PenilaianAdministrasi::where('id_periode', $periode->id)->pluck('c5');
            $totalUsulan = Usulan::where('id_periode', $periode->id)->where('dikunci', 1)->distinct('id_mitra')->count('id_mitra');
            foreach ($allC5 as $c5) {
                if ($c5 >= 90)     $biDistribusi['Sangat Baik']++;
                elseif ($c5 >= 80) $biDistribusi['Baik']++;
                elseif ($c5 >= 70) $biDistribusi['Cukup']++;
                else               $biDistribusi['Kurang']++;
            }
            $biDistribusi['Belum'] = max(0, $totalUsulan - $allC5->count());
        }

        // ── BI: Top 10 mitra ranking SMART ──────────────────────
        $biTopMitra = collect();
        if ($periode) {
            $biTopMitra = HasilSmart::with('mitra')
                ->where('id_periode', $periode->id)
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
                $totalMitraKandidat = Usulan::where('id_periode', $periode->id)
                    ->where('id_tim', $tim->id)->where('dikunci', 1)->distinct('id_mitra')->count('id_mitra');
                return [
                    'nama_tim'  => $tim->nama_tim,
                    'kandidat'  => $totalMitraKandidat,
                ];
            })->filter(fn($t) => $t['kandidat'] > 0)->values();
        }

        // ── BI: Radar chart Top 5 kandidat (C1-C5) ─────────────
        $biRadarTop5 = collect();
        if ($periode) {
            $top5 = HasilSmart::with('mitra')
                ->where('id_periode', $periode->id)
                ->orderBy('ranking')
                ->take(5)
                ->get();

            $idTop5 = $top5->pluck('id_mitra')->toArray();
            $nilaiTeknis = PenilaianTeknis::where('id_periode', $periode->id)->whereIn('id_mitra', $idTop5)->get()->groupBy('id_mitra');
            $nilaiAdmin = PenilaianAdministrasi::where('id_periode', $periode->id)->whereIn('id_mitra', $idTop5)->get()->groupBy('id_mitra');
            $allKms = DetailKegiatanMitra::whereIn('id_mitra', $idTop5)
                        ->whereHas('kegiatan', fn($q) => $q->where('id_periode', $periode->id))
                        ->get()->groupBy('id_mitra');

            $biRadarTop5 = $top5->map(function($h) use ($nilaiTeknis, $nilaiAdmin, $allKms) {
                $ntGroup = $nilaiTeknis->get($h->id_mitra) ?? collect();
                $naGroup = $nilaiAdmin->get($h->id_mitra) ?? collect();
                $kmGroup = $allKms->get($h->id_mitra) ?? collect();

                return [
                    'nama'    => $h->mitra->nama ?? 'Mitra Dihapus',
                    'ranking' => $h->ranking,
                    'c1'      => round($ntGroup->avg('c1') ?? 0, 1),
                    'c2'      => round($ntGroup->avg('c2') ?? 0, 1),
                    'c3'      => round($ntGroup->avg('c3') ?? 0, 1),
                    'c4'      => $kmGroup->count(),
                    'c5'      => round($naGroup->avg('c5') ?? 0, 1),
                ];
            });
        }

        // ── BI: Tren nilai rata-rata lintas periode ──────────────
        $biTren = collect();
        $allPeriode = Periode::whereIn('status', ['aktif', 'selesai'])
            ->orderBy('id', 'asc')->get(); // Urutkan berdasarkan ID agar Batch 1 & 2 berurutan

        $biTren = $allPeriode->map(function($p) {
            $nilaiSmartAvg = HasilSmart::where('id_periode', $p->id)->avg('nilai_akhir');
            $totalKandidat = Usulan::where('id_periode', $p->id)->where('dikunci', 1)->distinct('id_mitra')->count('id_mitra');
            return [
                'nama'       => $p->nama_periode, // Gunakan nama_periode untuk tren
                'smart_avg'  => round($nilaiSmartAvg * 100, 2),
                'kandidat'   => $totalKandidat,
            ];
        });

        return view('admin.dashboard', compact(
            'totalMitra', 'totalMitraNonAktif', 'totalKegiatan', 'mitraBaru30', 'mitraBaru7', 
            'totalTim', 'timSudahAssign', 'timBelumAssign', 
            'periode', 'ahpValid', 'cr', 'statusTim', 'faseAktif', 'logAktivitas',
            'biNilaiPerTim', 'biProgress', 'biDistribusi', 'biTopMitra', 'biPartisipasi',
            'biRadarTop5', 'biTren'
        ));
    }
}