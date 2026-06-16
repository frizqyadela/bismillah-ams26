<?php
namespace App\Http\Controllers\TimKeuangan;
  
use App\Http\Controllers\Controller;
use App\Models\Periode;
use App\Models\Usulan;
use App\Models\FasePeriode;
use App\Models\HasilSmart;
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
        $rataNilaiTim   = collect();
        $kriteriaKeuangan = collect();
  
        if ($periode) {
            $totalKandidat = \App\Models\Usulan::where('id_periode', $periode->id_periode)->where('dikunci', 1)->distinct('kode_mitra')->count('kode_mitra');
 
            $kriteriaKeuangan = \App\Models\Kriteria::where('id_periode', $periode->id_periode)
                ->where('tipe_input', 'manual_keuangan')
                ->orderBy('urutan')->get();
            
            $idKriteriaKeuangan = $kriteriaKeuangan->pluck('id_kriteria')->toArray();
 
            if (count($idKriteriaKeuangan) > 0) {
                // Total kandidat yang sudah dinilai SEMUA kriteria keuangan
                $totalSudahC5 = \App\Models\Usulan::where('id_periode', $periode->id_periode)->where('dikunci', 1)
                    ->whereHas('mitra', function ($q) use ($periode, $idKriteriaKeuangan) {
                        $q->whereHas('nilaiKriteriaManuals', function ($q2) use ($periode, $idKriteriaKeuangan) {
                            $q2->where('id_periode', $periode->id_periode)
                               ->whereIn('id_kriteria', $idKriteriaKeuangan);
                        }, '>=', count($idKriteriaKeuangan));
                    })->distinct('kode_mitra')->count('kode_mitra');
            }
 
            $faseAktif = \App\Models\FasePeriode::where('id_periode', $periode->id_periode)
                                    ->where('tanggal_buka', '<=', now())
                                    ->whereDate('tanggal_tutup', '>=', now()->toDateString())
                                    ->first();
 
            $semuaTim = \App\Models\Tim::all();
 
            $semuaNilai = \App\Models\NilaiKriteriaManual::where('id_periode', $periode->id_periode)
                                ->whereIn('id_kriteria', $idKriteriaKeuangan)
                                ->get()
                                ->groupBy('id_tim');
 
            $rataNilaiTim = $semuaTim->map(function($t) use ($semuaNilai, $kriteriaKeuangan) {
                $nilaiTimIni = $semuaNilai->get($t->id_tim) ?? collect();
                
                $row = ['nama_tim' => $t->nama_tim, 'has_score' => false];
                foreach ($kriteriaKeuangan as $k) {
                    $avg = $nilaiTimIni->filter(fn($n) => $n->id_kriteria == $k->id_kriteria)->avg('nilai');
                    $row[$k->kode] = round($avg ?? 0, 1);
                    if ($row[$k->kode] > 0) $row['has_score'] = true;
                }
                return $row;
            })->filter(fn($t) => $t['has_score'])->values();
        }
  
        return view('tim-keuangan.dashboard', compact(
            'periode', 'totalKandidat', 'totalSudahC5', 'faseAktif', 'rataNilaiTim', 'kriteriaKeuangan'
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
  
        $fase4 = FasePeriode::where('id_periode', $periode->id_periode)->where('fase', '4')->first();
  
        $faseStatus = 'belum';
        if ($fase4) {
            $now = now();
            if ($now->lt($fase4->tanggal_buka))  $faseStatus = 'belum';
            elseif ($now->gt(\Carbon\Carbon::parse($fase4->tanggal_tutup)->endOfDay())) $faseStatus = 'selesai';
            else $faseStatus = 'aktif';
        }
 
        // --- Gembok SMART: Cek apakah hasil akhir sudah dihitung ---
        $isLocked = HasilSmart::where('id_periode', $periode->id_periode)->exists();
  
        $kandidat = Usulan::with(['mitra', 'tim'])
                          ->where('id_periode', $periode->id_periode)
                          ->get();
  
        $nilaiAda = \App\Models\NilaiKriteriaManual::where('id_periode', $periode->id_periode)
                                         ->whereHas('kriteria', fn($q) => $q->where('tipe_input', 'manual_keuangan'))
                                         ->get();
  
        $kriteria = \App\Models\Kriteria::where('id_periode', $periode->id_periode)->get();
        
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
        if (HasilSmart::where('id_periode', $periode->id_periode)->exists()) {
            return back()->with('error', '🔒 Gagal Simpan: Penilaian sudah dikunci oleh Admin karena perhitungan SMART sudah dilakukan.');
        }
  
        $kriteriaAdmin = \App\Models\Kriteria::where('id_periode', $periode->id_periode)
            ->where('tipe_input', 'manual_keuangan')->where('status_aktif', true)->get();
 
        $rules = [
            'nilai'            => 'required|array',
            'nilai.*.id_mitra' => 'required|exists:mitra,kode_mitra',
            'nilai.*.id_tim'   => 'required|exists:tim,id_tim',
        ];
        $messages = [];
        
        foreach ($kriteriaAdmin as $k) {
            $rules['nilai.*.' . $k->id_kriteria] = 'required|numeric|min:1|max:100';
            $messages['nilai.*.' . $k->id_kriteria . '.required'] = "Nilai {$k->kode} ({$k->nama}) wajib diisi.";
        }
 
        $request->validate($rules, $messages);
  
        foreach ($request->nilai as $item) {
            foreach ($kriteriaAdmin as $k) {
                if (isset($item[$k->id_kriteria])) {
                    \App\Models\NilaiKriteriaManual::updateOrCreate(
                        [
                            'id_periode'  => $periode->id_periode,
                            'kode_mitra'  => $item['id_mitra'],
                            'id_tim'      => $item['id_tim'],
                            'id_kriteria' => $k->id_kriteria,
                        ],
                        [
                            'id_penilai' => Auth::id(),
                            'nilai'      => $item[$k->id_kriteria]
                        ]
                    );
                }
            }
        }
 
        $jumlah = count($request->nilai);
        ActivityLog::catat('ubah', 'Penilaian Administrasi',
            Auth::user()->nama . ' mengisi nilai administrasi untuk ' . $jumlah . ' penugasan periode ' . $periode->nama_periode
        );
  
        return back()->with('success', 'Nilai administrasi berhasil disimpan.');
    }
 
    // ── Export Template ──────────────────────────────────────────
    public function downloadTemplate()
    {
        $periode = $this->getPeriodeAktif();
        if (!$periode) return back()->with('error', 'Tidak ada periode aktif.');
 
        $filename = 'Template_Penilaian_Keuangan_' . str_replace(' ', '_', $periode->nama_periode) . '.xlsx';
        return Excel::download(new \App\Exports\TemplateNilaiKeuanganExport($periode->id_periode), $filename);
    }
 
    // ── Import Excel ─────────────────────────────────────────────
    public function importExcel(Request $request)
    {
        $periode = $this->getPeriodeAktif();
        if (!$periode) return back()->with('error', 'Periode tidak aktif.');
 
        if (HasilSmart::where('id_periode', $periode->id_periode)->exists()) {
            return back()->with('error', '🔒 Gagal Import: Penilaian sudah dikunci oleh Admin karena perhitungan SMART sudah dilakukan.');
        }
 
        $fase4 = FasePeriode::where('id_periode', $periode->id_periode)->where('fase', '4')->first();
        if ($fase4) {
            $now = now();
            if ($now->gt(\Carbon\Carbon::parse($fase4->tanggal_tutup)->endOfDay())) {
                return back()->with('error', 'Gagal Import: Masa penilaian (Fase 4) telah berakhir.');
            }
        }
 
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
        ]);
 
        $importer = new \App\Imports\NilaiKeuanganImport($periode->id_periode);
        Excel::import($importer, $request->file('file'));
 
        $pesan = "Import selesai: {$importer->berhasil} data usulan berhasil diperbarui.";
        if ($importer->dilewati > 0) {
            $pesan .= " ({$importer->dilewati} baris dilewati karena data tidak lengkap/tidak valid).";
        }
 
        ActivityLog::catat('import', 'Penilaian Administrasi', 
            Auth::user()->nama . ' mengimpor ' . $importer->berhasil . ' data nilai keuangan periode ' . $periode->nama_periode
        );
 
        if (!empty($importer->gagal)) {
            return redirect()->back()->with('success', $pesan)->with('error_import', $importer->gagal);
        }
 
        return redirect()->back()->with('success', $pesan);
    }
 
    public function rekap(Request $request)
    {
        $periode = $this->getPeriodeAktif();
        $kriteriaAdmin = \App\Models\Kriteria::where('id_periode', $periode?->id_periode)->where('tipe_input', 'manual_keuangan')->first();
        $idKriteriaAdmin = $kriteriaAdmin ? $kriteriaAdmin->id_kriteria : null;
 
        $nilaiAda = \App\Models\NilaiKriteriaManual::where('id_periode', $periode?->id_periode)
            ->where('id_kriteria', $idKriteriaAdmin)
            ->get()->groupBy('kode_mitra');
 
        $timList  = \App\Models\Tim::orderBy('nama_tim')->get();
 
        $semuaUsulan = Usulan::with(['mitra', 'tim'])
                        ->where('id_periode', $periode?->id_periode)
                        ->get();
 
        $kandidatGrouped = $semuaUsulan->groupBy('kode_mitra')->map(function($group) use ($nilaiAda) {
            $first = $group->first();
            $naGroup = $nilaiAda->get($first->kode_mitra);
            
            $rincianC5 = $group->map(function($u) use ($naGroup) {
                $nilai = $naGroup ? $naGroup->where('id_tim', $u->id_tim)->first()?->nilai : 0;
                return [
                    'nama_tim' => $u->tim->nama_tim,
                    'nilai'    => $nilai ?? 0
                ];
            })->values()->toArray();
 
            $c5Final = $naGroup && $naGroup->isNotEmpty() ? round($naGroup->avg('nilai'), 2) : 0;
            
            return [
                'id_mitra'   => $first->kode_mitra,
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
            $timKandidat = $semuaUsulan->filter(fn($u) => $u->id_tim == $t->id_tim);
            $nilaiList   = $timKandidat->map(function($u) use ($nilaiAda) {
                $na = $nilaiAda->get($u->kode_mitra)?->where('id_tim', $u->id_tim)->first();
                return $na->nilai ?? 0;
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
        return Excel::download(new RekapAdministrasiExport($periode->id_periode, $request->tim), $filename);
    }
}
