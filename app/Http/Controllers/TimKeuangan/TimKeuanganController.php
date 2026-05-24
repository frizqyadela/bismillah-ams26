<?php
namespace App\Http\Controllers\TimKeuangan;
 
use App\Http\Controllers\Controller;
use App\Models\Periode;
use App\Models\Usulan;
use App\Models\PenilaianAdministrasi;
use App\Models\FasePeriode;
use App\Models\HasilSmart; // Tambahkan ini
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Exports\RekapAdministrasiExport;
use Maatwebsite\Excel\Facades\Excel;
 
class TimKeuanganController extends Controller
{
    private function getPeriodeAktif()
    {
        return Periode::where('status', 'aktif')->first();
    }
 
    // ── Dashboard ────────────────────────────────────────────────
    public function dashboard()
    {
        $periode = $this->getPeriodeAktif();
 
        $totalKandidat  = 0;
        $totalSudahC5   = 0;
        $faseAktif      = null;
        $topKandidatKeuangan = [];
        $rataNilaiTim   = [];
 
        if ($periode) {
            $totalKandidat = \App\Models\Usulan::where('id_periode', $periode->id)->count();
            $totalSudahC5 = \App\Models\PenilaianAdministrasi::where('id_periode', $periode->id)->count();
 
            $faseAktif = \App\Models\FasePeriode::where('id_periode', $periode->id)
                                    ->where('tanggal_buka', '<=', now())
                                    ->whereDate('tanggal_tutup', '>=', now()->toDateString())
                                    ->first();

            $semuaTim = \App\Models\Tim::all();

            $topKandidatKeuangan = \App\Models\PenilaianAdministrasi::with(['mitra'])
                ->where('id_periode', $periode->id)
                ->orderByDesc('c5')
                ->take(5)
                ->get()
                ->map(function($p) use ($semuaTim) {
                    $tim = $semuaTim->firstWhere('id', $p->id_tim);
                    return [
                        'nama'  => $p->mitra->nama ?? '-',
                        'tim'   => $tim ? $tim->nama_tim : '-',
                        'nilai' => $p->c5
                    ];
                })->toArray();

            $semuaNilaiC5 = \App\Models\PenilaianAdministrasi::where('id_periode', $periode->id)
                                ->get()
                                ->groupBy('id_tim');

            $rataNilaiTim = $semuaTim->map(function($t) use ($semuaNilaiC5) {
                $nilaiTimIni = $semuaNilaiC5->get($t->id);
                return [
                    'nama_tim'  => $t->nama_tim,
                    'rata_rata' => $nilaiTimIni && $nilaiTimIni->isNotEmpty() ? round($nilaiTimIni->avg('c5'), 2) : 0,
                ];
            })->filter(fn($t) => $t['rata_rata'] > 0)->values()->toArray();
        }
 
        return view('tim-keuangan.dashboard', compact(
            'periode', 'totalKandidat', 'totalSudahC5', 'faseAktif', 'rataNilaiTim' // Tambahkan ini
        ));
    }
 
    // ── Halaman input C5 ─────────────────────────────────────────
    public function penilaian()
    {
        $periode = $this->getPeriodeAktif();
 
        if (!$periode) {
            return view('tim-keuangan.penilaian', [
                'periode'      => null,
                'kandidat'     => collect(),
                'nilaiAda'     => collect(),
                'faseStatus'   => 'belum',
                'fase4'        => null,
                'isLocked'     => false,
            ]);
        }
 
        $fase4 = FasePeriode::where('id_periode', $periode->id)->where('fase', '4')->first();
 
        $faseStatus = 'belum';
        if ($fase4) {
            $now = now();
            if ($now->lt($fase4->tanggal_buka))  $faseStatus = 'belum';
            elseif ($now->gt(\Carbon\Carbon::parse($fase4->tanggal_tutup)->endOfDay())) $faseStatus = 'selesai';
            else $faseStatus = 'aktif';
        }

        // --- Gembok SMART: Cek apakah hasil akhir sudah dihitung ---
        $isLocked = HasilSmart::where('id_periode', $periode->id)->exists();
 
        $kandidat = Usulan::with(['mitra', 'tim'])
                          ->where('id_periode', $periode->id)
                          ->get();
 
        $nilaiAda = PenilaianAdministrasi::where('id_periode', $periode->id)
                                         ->get();
 
        $kriteria = \App\Models\Kriteria::where('id_periode', $periode->id)->get();
        
        return view('tim-keuangan.penilaian', compact(
            'periode', 'kandidat', 'nilaiAda', 'faseStatus', 'fase4', 'isLocked', 'kriteria'
        ));
    }
 
    // ── Simpan C5 ────────────────────────────────────────────────
    public function simpanC5(Request $request)
    {
        $periode = $this->getPeriodeAktif();
        if (!$periode) return back()->with('error', 'Periode tidak aktif.');

        // --- Gembok Belakang: Cegah simpan jika sudah dihitung SMART ---
        if (HasilSmart::where('id_periode', $periode->id)->exists()) {
            return back()->with('error', '🔒 Gagal Simpan: Penilaian sudah dikunci oleh Admin karena perhitungan SMART sudah dilakukan.');
        }
 
        $request->validate([
            'nilai'            => 'required|array',
            'nilai.*.id_mitra' => 'required|exists:mitra,id',
            'nilai.*.id_tim'   => 'required|exists:tim,id',
            'nilai.*.c5'       => 'required|numeric|min:1|max:100',
        ], [
            'nilai.*.c5.required' => 'Nilai C5 wajib diisi untuk semua kandidat.',
            'nilai.*.c5.min'      => 'Nilai C5 minimal 1.',
            'nilai.*.c5.max'      => 'Nilai C5 maksimal 100.',
        ]);
 
        foreach ($request->nilai as $item) {
            PenilaianAdministrasi::updateOrCreate(
                [
                    'id_periode' => $periode->id,
                    'id_mitra'   => $item['id_mitra'],
                    'id_tim'     => $item['id_tim'],
                ],
                [
                    'c5'         => $item['c5'],
                ]
            );
        }

        $jumlah = count($request->nilai);
        ActivityLog::catat('ubah', 'Penilaian Administrasi',
            Auth::user()->nama . ' mengisi nilai C5 (administrasi) untuk ' . $jumlah . ' penugasan periode ' . $periode->nama_periode
        );
 
        return back()->with('success', 'Nilai C5 berhasil disimpan.');
    }

    public function rekap(Request $request)
    {
        $periode = $this->getPeriodeAktif();
        $nilaiAda = PenilaianAdministrasi::where('id_periode', $periode?->id)->get()->groupBy('id_mitra');
        $timList  = \App\Models\Tim::orderBy('nama_tim')->get();

        $semuaUsulan = Usulan::with(['mitra', 'tim'])
                        ->where('id_periode', $periode?->id)
                        ->get();

        $kandidatGrouped = $semuaUsulan->groupBy('id_mitra')->map(function($group) use ($nilaiAda) {
            $first = $group->first();
            $naGroup = $nilaiAda->get($first->id_mitra);
            
            $rincianC5 = $group->map(function($u) use ($naGroup) {
                $nilai = $naGroup ? $naGroup->where('id_tim', $u->id_tim)->first()?->c5 : 0;
                return [
                    'nama_tim' => $u->tim->nama_tim,
                    'nilai'    => $nilai ?? 0
                ];
            })->values()->toArray();

            $c5Final = $naGroup && $naGroup->isNotEmpty() ? round($naGroup->avg('c5'), 2) : 0;
            
            return [
                'id_mitra'   => $first->id_mitra,
                'nama'       => $first->mitra->nama,
                'kode_mitra' => $first->mitra->kode_mitra ?? '-',
                'tim'        => $group->pluck('tim.nama_tim')->unique()->toArray(), 
                'c5'         => $c5Final,
                'rincian_c5' => $rincianC5,
                'all_id_tim' => $group->pluck('id_tim')->unique()->toArray(),
            ];
        });

        if ($request->tim) {
            $kandidatFiltered = $kandidatGrouped->filter(fn($item) => in_array($request->tim, $item['all_id_tim']));
        } else {
            $kandidatFiltered = $kandidatGrouped;
        }

        $kandidatFiltered = $kandidatFiltered->sortByDesc('c5')->values();

        $ringkasanTim = $timList->map(function($t) use ($semuaUsulan, $nilaiAda) {
            $timKandidat = $semuaUsulan->filter(fn($u) => $u->id_tim == $t->id);
            $nilaiList   = $timKandidat->map(function($u) use ($nilaiAda) {
                $na = $nilaiAda->get($u->id_mitra)?->where('id_tim', $u->id_tim)->first();
                return $na->c5 ?? 0;
            })->filter(fn($v) => $v > 0);
            
            return [
                'nama_tim'  => $t->nama_tim,
                'jumlah'    => $timKandidat->count(),
                'rata'      => $nilaiList->count() ? round($nilaiList->avg(), 1) : '-',
                'tertinggi' => $nilaiList->count() ? $nilaiList->max() : '-',
                'terendah'  => $nilaiList->count() ? $nilaiList->min() : '-',
            ];
        })->filter(fn($r) => $r['jumlah'] > 0)->values();

        $kandidat = $kandidatGrouped;

        return view('tim-keuangan.rekap', compact(
            'periode', 'kandidat', 'kandidatFiltered',
            'nilaiAda', 'timList', 'ringkasanTim'
        ));
    }

    public function exportRekap(Request $request)
    {
        $periode = $this->getPeriodeAktif();
        if (!$periode) return back()->with('error', 'Tidak ada periode aktif.');

        $filename = 'Rekap_Nilai_Administrasi_' . str_replace(' ', '_', $periode->nama_periode) . '.xlsx';
        return Excel::download(new RekapAdministrasiExport($periode->id, $request->tim), $filename);
    }
}