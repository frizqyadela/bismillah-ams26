<?php
namespace App\Http\Controllers\KetuaTim;
 
use App\Http\Controllers\Controller;
use App\Models\Tim;
use App\Models\Periode;
use App\Models\Kegiatan;
use App\Models\DetailKegiatanMitra;
use App\Models\Mitra;
use App\Models\Usulan;
use App\Models\NilaiKriteriaManual;
use App\Models\KonfirmasiTeladan;
use App\Models\FasePeriode;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\HasilSmart;
use App\Models\Kriteria;
use Carbon\Carbon;
use App\Exports\NilaiKandidatTimExport;
use Maatwebsite\Excel\Facades\Excel;

class KetuaTimController extends Controller
{
    private function getTim()
    {
        return Auth::user()->timSaatIni();
    }
 
    private function getPeriodeAktif()
    {
        return Periode::where('status', 'aktif')->first();
    }
 
    public function dashboard()
    {
        $tim     = $this->getTim();
        $periode = $this->getPeriodeAktif();

        $totalMitra    = 0;
        $totalKegiatan = 0;
        $totalUsulan   = 0;
        $totalNilai    = 0;
        $faseAktif     = null;
        $usulanDikunci = false;
        $statPerBulan  = collect();
        $mitraTerlibat = collect();
        $radarData     = collect();
        $kriteriaAktif = collect();
        $dokumenTarget = 0;
        $dokumenTerkumpul = 0;
        
        if ($periode && $tim) {
            $totalMitra = \App\Models\DetailKegiatanMitra::where('id_tim', $tim->id)
                ->whereHas('kegiatan', fn($q) => $q->where('id_periode', $periode->id))
                ->distinct('id_mitra')->count('id_mitra');

            $totalKegiatan = \App\Models\Kegiatan::where('id_periode', $periode->id)
                ->whereHas('tim', fn($q) => $q->where('tim.id', $tim->id))
                ->count();

            $dokumenTarget = \App\Models\DetailKegiatanMitra::where('id_tim', $tim->id)
                ->whereHas('kegiatan', fn($q) => $q->where('id_periode', $periode->id))
                ->count();
                
            $dokumenTerkumpul = \App\Models\DetailKegiatanMitra::where('id_tim', $tim->id)
                ->whereHas('kegiatan', fn($q) => $q->where('id_periode', $periode->id))
                ->whereNotNull('tanggal_pengumpulan')
                ->count();

            $totalUsulan = Usulan::where('id_periode', $periode->id)->where('id_tim', $tim->id)->count();
            $usulanDikunci = Usulan::where('id_periode', $periode->id)->where('id_tim', $tim->id)->where('dikunci', 1)->count() == 5;

            // Hitung nilai yang sudah diisi manual_ketua (misal C2, C3)
            $totalNilai = Usulan::where('id_periode', $periode->id)->where('id_tim', $tim->id)->where('dikunci', 1)
                ->whereHas('mitra', function ($q) use ($periode, $tim) {
                    $q->whereHas('nilaiKriteriaManuals', function ($q2) use ($periode, $tim) {
                        $q2->where('id_periode', $periode->id)
                           ->where('id_tim', $tim->id)
                           ->whereHas('kriteria', fn($k) => $k->where('tipe_input', 'manual_ketua'));
                    });
                })->count();

            $kriteriaAktif = \App\Models\Kriteria::where('id_periode', $periode->id)->where('status_aktif', true)->orderBy('urutan')->get();

            $usulanTop5 = Usulan::with('mitra')->where('id_periode', $periode->id)
                ->where('id_tim', $tim->id)->where('dikunci', 1)->get();
            
            $sudahKlikSubmit = \App\Models\Usulan::where('id_periode', $periode->id)
                ->where('id_tim', $tim->id)->where('dikunci', true)->exists();
            
            $fase4Aktif = \App\Models\FasePeriode::where('id_periode', $periode->id)
                ->where('fase', '4')->where('tanggal_buka', '<=', now())->exists();
            
            $usulanDikunci = $sudahKlikSubmit || ($fase4Aktif && $totalUsulan == 5);

            $usulans = \App\Models\Usulan::with('mitra')->where('id_periode', $periode->id)->where('id_tim', $tim->id)->get();
            $nilais  = \App\Models\NilaiKriteriaManual::with('kriteria')->where('id_periode', $periode->id)->where('id_tim', $tim->id)->get()->groupBy('id_mitra');
            $totalNilai = $nilais->count();

            foreach ($usulans as $u) {
                $nm = $nilais->get($u->id_mitra) ?? collect();
                
                $kegiatanMitras = \App\Models\DetailKegiatanMitra::where('id_mitra', $u->id_mitra)
                    ->where('id_tim', $tim->id)
                    ->whereHas('kegiatan', fn($q) => $q->where('id_periode', $periode->id))
                    ->get();
                    
                $radarRow = ['nama' => $u->mitra->nama];
                
                foreach ($kriteriaAktif as $k) {
                    if (str_starts_with($k->tipe_input, 'manual')) {
                        $avg = $nm->filter(fn($m) => $m->id_kriteria == $k->id)->avg('nilai');
                        $radarRow[$k->kode] = round($avg ?? 0, 1);
                    } elseif ($k->tipe_input === 'otomatis') {
                        $radarRow[$k->kode] = $kegiatanMitras->count();
                    } elseif ($k->tipe_input === 'semi_otomatis') {
                        $c1Values = $kegiatanMitras->map(fn($km) => $km->hitungC1())->filter(fn($v) => $v !== null);
                        $radarRow[$k->kode] = $c1Values->isNotEmpty() ? round($c1Values->avg(), 1) : 0;
                    }
                }
                $radarData->push($radarRow);
            }

            $statPerBulan = \App\Models\DetailKegiatanMitra::where('id_tim', $tim->id)
                ->whereHas('kegiatan', fn($q) => $q->where('id_periode', $periode->id))
                ->with('kegiatan:id,bulan')
                ->get()->groupBy(fn($km) => $km->kegiatan->bulan)->map->count()->sortKeys();

            $mitraTerlibat = \App\Models\DetailKegiatanMitra::where('id_tim', $tim->id)
                ->whereHas('kegiatan', fn($q) => $q->where('id_periode', $periode->id))
                ->with('mitra:id,nama,posisi,status_aktif')->get()->groupBy('id_mitra')
                ->map(fn($group) => [
                    'mitra'   => $group->first()->mitra,
                    'jumlah'  => $group->count(),
                ])
                ->sort(function ($a, $b) {
                    if ($a['jumlah'] == $b['jumlah']) {
                        $namaA = $a['mitra']->nama ?? '';
                        $namaB = $b['mitra']->nama ?? '';
                        return strcasecmp($namaA, $namaB); 
                    }
                    return $b['jumlah'] <=> $a['jumlah'];
                })
                ->values();
            
            $faseAktif = \App\Models\FasePeriode::where('id_periode', $periode->id)
                ->where('tanggal_buka', '<=', now())
                ->whereDate('tanggal_tutup', '>=', now()->toDateString())
                ->first();
        }

        $smartDihitung = $periode ? \App\Models\HasilSmart::where('id_periode', $periode->id)->exists() : false;

        return view('ketua-tim.dashboard', compact(
            'tim', 'periode', 'totalMitra', 'totalKegiatan', 'totalUsulan', 
            'totalNilai', 'faseAktif', 'usulanDikunci', 'statPerBulan', 
            'mitraTerlibat', 'radarData', 'smartDihitung', 'kriteriaAktif',
            'dokumenTarget', 'dokumenTerkumpul'
        ));
    }
 
    public function kegiatan()
    {
        $tim     = $this->getTim();
        $periode = $this->getPeriodeAktif();

        if (!$tim || !$periode) {
            return view('ketua-tim.kegiatan', [
                'kegiatan'       => collect(),
                'tim'            => $tim,
                'periode'        => $periode,
                'fase2Tutup'     => false,
                'fase4Aktif'     => false,
                'mitraTertandai' => collect(),
                'semuaMitra'     => collect(),
            ]);
        }

        $fase3 = FasePeriode::where('id_periode', $periode->id)->where('fase', '3')->first();
        $fase2Tutup = $fase3 && now()->gte($fase3->tanggal_buka);

        $fase4Aktif = FasePeriode::where('id_periode', $periode->id)
            ->where('fase', '4')
            ->where('tanggal_buka', '<=', now())
            ->exists();

        $kegiatan = Kegiatan::where('id_periode', $periode->id)
                            ->whereHas('tim', fn($q) => $q->where('tim.id', $tim->id))
                            ->orderBy('tahun_kegiatan')->orderBy('bulan')->get();
                            
        $mitraTertandai = DetailKegiatanMitra::where('id_tim', $tim->id)
                                    ->whereIn('id_kegiatan', $kegiatan->pluck('id'))
                                    ->with('mitra')
                                    ->get()->groupBy('id_kegiatan');
                                    
        $semuaMitra = Mitra::where('status_aktif', true)->orderBy('nama')->get();

        $smartDihitung = HasilSmart::where('id_periode', $periode->id)->exists();

        return view('ketua-tim.kegiatan', compact(
            'kegiatan', 'tim', 'periode', 'mitraTertandai', 'semuaMitra', 'fase2Tutup', 'fase4Aktif', 'smartDihitung'
        ));
    }
 
    public function tandaiMitra(Request $request, Kegiatan $kegiatan)
    {
        $tim = $this->getTim();
        if (!$tim) return back()->with('error', 'Tim tidak ditemukan.');

        $periode = $this->getPeriodeAktif();
        if ($periode) {
            $sudahDikunci = \App\Models\Usulan::where('id_periode', $periode->id)->where('id_tim', $tim->id)->where('dikunci', 1)->exists();
            if ($sudahDikunci) {
                return back()->with('error', 'Tidak dapat mengubah data karena usulan kandidat Anda sudah dikunci.');
            }
        }
        if ($periode && HasilSmart::where('id_periode', $periode->id)->exists()) {
            return back()->with('error', 'Tidak dapat mengubah data karena perhitungan SMART sudah dilakukan.');
        }

        $fase3 = FasePeriode::where('id_periode', $periode->id)->where('fase', '3')->first();
        if ($fase3 && now()->gte($fase3->tanggal_buka)) {
            return back()->with('error', 'Pencatatan kegiatan sudah ditutup.');
        }
 
        $request->validate([
            'id_mitra' => 'required|exists:mitra,id',
        ]);

        $mitra = Mitra::find($request->id_mitra);
        if (!$mitra->status_aktif) {
            return back()->with('error', 'Mitra "' . $mitra->nama . '" tidak dapat ditambahkan karena berstatus tidak aktif.');
        }

        $sudahAda = DetailKegiatanMitra::where('id_kegiatan', $kegiatan->id)
                                  ->where('id_mitra', $request->id_mitra)
                                  ->where('id_tim', $tim->id)
                                  ->exists();
 
        if ($sudahAda) {
            return back()->with('error', 'Mitra sudah ditandai di kegiatan ini.');
        }
 
        DetailKegiatanMitra::create([
            'id_kegiatan' => $kegiatan->id,
            'id_mitra'    => $request->id_mitra,
            'id_tim'      => $tim->id,
        ]);

        ActivityLog::catat('tambah', 'Kegiatan Mitra',
            Auth::user()->nama . ' menandai mitra ' . $mitra->nama . ' pada kegiatan ' . $kegiatan->nama_kegiatan . ' (Tim: ' . $tim->nama_tim . ')'
        );
 
        return back()->with('success', 'Mitra berhasil ditandai.');
    }
 
    public function hapusTandai(DetailKegiatanMitra $kegiatanMitra)
    {
        $tim = $this->getTim();
        $periodeAktif = $this->getPeriodeAktif();

        if ($periodeAktif) {
            $sudahDikunci = \App\Models\Usulan::where('id_periode', $periodeAktif->id)->where('id_tim', $tim->id)->where('dikunci', 1)->exists();
            if ($sudahDikunci) {
                return back()->with('error', 'Tidak dapat mengubah data karena usulan kandidat Anda sudah dikunci.');
            }

            if (\App\Models\HasilSmart::where('id_periode', $periodeAktif->id)->exists()) {
                return back()->with('error', 'Tidak dapat mengubah data karena perhitungan SMART sudah dilakukan.');
            }

            $fase3 = \App\Models\FasePeriode::where('id_periode', $periodeAktif->id)->where('fase', '3')->first();
            if ($fase3 && now()->gte($fase3->tanggal_buka)) {
                return back()->with('error', 'Pencatatan kegiatan sudah ditutup.');
            }
        }

        if ($kegiatanMitra->id_tim !== $tim->id) {
            return back()->with('error', 'Tidak bisa menghapus data tim lain.');
        }

        $namaKegiatan = $kegiatanMitra->kegiatan->nama_kegiatan ?? '-';
        $namaMitra    = $kegiatanMitra->mitra->nama ?? '-';
        $kegiatanMitra->delete();

        \App\Models\ActivityLog::catat('hapus', 'Kegiatan Mitra',
            \Illuminate\Support\Facades\Auth::user()->nama . ' menghapus tanda mitra ' . $namaMitra . ' dari kegiatan ' . $namaKegiatan . ' (Tim: ' . $tim->nama_tim . ')'
        );

        return back()->with('success', 'Tanda keikutsertaan mitra dihapus.');
    }
 
    // ── Usulkan Kandidat ─────────────────────────────────────────
    public function usulan()
    {
        $tim     = $this->getTim();
        $periode = $this->getPeriodeAktif();

        if (!$tim || !$periode) {
            return view('ketua-tim.usulan', [
                'tim' => $tim, 'periode' => $periode,
                'faseStatus' => 'belum', 'fase3' => null,
                'mitraList' => collect(), 'usulanAda' => [],
                'usulanList' => collect(), 'pernahMenang' => [],
                'dikunci' => false,
            ]);
        }

        $fase3 = FasePeriode::where('id_periode', $periode->id)->where('fase', '3')->first();

        $faseStatus = 'belum';
        if ($fase3) {
            $now = now();
            if ($now->lt($fase3->tanggal_buka)) $faseStatus = 'belum';
            elseif ($now->gt(\Carbon\Carbon::parse($fase3->tanggal_tutup)->endOfDay())) $faseStatus = 'selesai';
            else $faseStatus = 'aktif';
        }

        $mitraList = Mitra::whereHas('kegiatanMitra', function($q) use ($tim, $periode) {
            $q->where('id_tim', $tim->id)
              ->whereHas('kegiatan', fn($q2) => $q2->where('id_periode', $periode->id));
        })->withCount(['kegiatanMitra as jumlah_kegiatan' => function($q) use ($tim, $periode) {
            $q->where('id_tim', $tim->id)
              ->whereHas('kegiatan', fn($q2) => $q2->where('id_periode', $periode->id));
        }])->with(['kegiatanMitra' => function($q) use ($tim, $periode) {
            $q->where('id_tim', $tim->id)
              ->whereHas('kegiatan', fn($q2) => $q2->where('id_periode', $periode->id));
        }])->get();

        $mitraIds = $mitraList->pluck('id');
        $timLainMap = DetailKegiatanMitra::whereIn('id_mitra', $mitraIds)
            ->where('id_tim', '!=', $tim->id)
            ->whereHas('kegiatan', fn($q) => $q->where('id_periode', $periode->id))
            ->with('tim:id,nama_tim')
            ->get()
            ->groupBy('id_mitra')
            ->map(function($rows) {
                return $rows->pluck('tim.nama_tim')->unique()->values();
            });

        $mitraList->each(function($m) use ($timLainMap) {
            $m->nama_tim_lain = $timLainMap->get($m->id, collect());

            $c1Values = $m->kegiatanMitra->map(fn($km) => $km->hitungC1())->filter(fn($v) => $v !== null);
            $m->rata_c1 = $c1Values->isNotEmpty() ? round($c1Values->avg(), 2) : null;
        });

        // ------------------------------------------------------------------
        // PERBAIKAN URUTAN (SORTING) USULAN — JAM TERBANG PRIORITAS
        // ------------------------------------------------------------------
        $mitraList = $mitraList->sort(function($a, $b) {
            // Prioritas 1: Jumlah Kegiatan Survei (Jam Terbang)
            $cmp1 = $b->jumlah_kegiatan <=> $a->jumlah_kegiatan;
            if ($cmp1 !== 0) return $cmp1;

            // Prioritas 2: Rata-rata Nilai C1 (Kualitas Kerja)
            $c1A = $a->rata_c1 ?? -1; 
            $c1B = $b->rata_c1 ?? -1;
            $cmp2 = $c1B <=> $c1A;
            if ($cmp2 !== 0) return $cmp2;

            // Prioritas 3: Keterlibatan di Tim Lain (Fleksibilitas)
            $cmp3 = $b->nama_tim_lain->count() <=> $a->nama_tim_lain->count();
            if ($cmp3 !== 0) return $cmp3;

            // Prioritas 4: Sesuai Abjad Nama (A-Z)
            return $a->nama <=> $b->nama;
        })->values(); 

        $usulanAda    = Usulan::where('id_periode', $periode->id)->where('id_tim', $tim->id)->pluck('id_mitra')->toArray();
        $usulanList   = Usulan::with('mitra')->where('id_periode', $periode->id)->where('id_tim', $tim->id)->get();
        
        $usulanList = $usulanList->sortBy(function($u) use ($mitraList) {
            return $mitraList->search(function($m) use ($u) {
                return $m->id === $u->id_mitra;
            });
        })->values();

        $pernahMenang = KonfirmasiTeladan::where('status_teladan', true)
                ->whereHas('periode', function($q) use ($periode) {
                    $q->where('tahun', '<', $periode->tahun);
                })
                ->pluck('id_mitra')
                ->toArray();

        $dikunci = Usulan::where('id_periode', $periode->id)
                        ->where('id_tim', $tim->id)
                        ->where('dikunci', 1)
                        ->exists();

        return view('ketua-tim.usulan', compact(
            'tim', 'periode', 'fase3', 'faseStatus',
            'mitraList', 'usulanAda', 'usulanList', 'pernahMenang', 'dikunci'
        ));
    }   
 
    public function submitNominasi(Request $request)
    {
        $tim     = $this->getTim();
        $periode = $this->getPeriodeAktif();

        if (!$tim || !$periode) {
        return back()->with('error', 'Gagal! Sesi tim atau periode aktif tidak ditemukan.');
        }

        $jumlah = Usulan::where('id_periode', $periode->id)
                        ->where('id_tim', $tim->id)->count();

        if ($jumlah < 5) {
            return back()->with('error', 'Harus memilih 5 kandidat sebelum submit.');
        }

        Usulan::where('id_periode', $periode->id)
            ->where('id_tim', $tim->id)
            ->update(['dikunci' => 1]);

        ActivityLog::catat('kunci', 'Usulan',
            Auth::user()->nama . ' mengunci nominasi kandidat tim ' . $tim->nama_tim . ' (periode ' . $periode->tahun . ')'
        );

        return redirect()->route('ketua-tim.nilai')
                        ->with('success', 'Nominasi berhasil dikunci! Silakan input nilai C1, C2, C3.');
    } 

    public function simpanUsulan(Request $request)
    {
        $tim     = $this->getTim();
        $periode = $this->getPeriodeAktif();

        if ($periode && HasilSmart::where('id_periode', $periode->id)->exists()) {
            return back()->with('error', 'Tidak dapat mengubah data karena perhitungan SMART sudah dilakukan.');
        }

        $sudahDikunci = Usulan::where('id_periode', $periode->id)
                        ->where('id_tim', $tim->id)
                        ->where('dikunci', 1)->exists();

        if ($sudahDikunci) {
            return back()->with('error', 'Nominasi sudah dikunci dan tidak dapat diubah.');
        }

        if (!$tim || !$periode) return back()->with('error', 'Periode tidak aktif.');

        $request->validate([
            'id_mitra' => 'required|exists:mitra,id',
            'alasan_pengusulan' => 'nullable|string|max:1000' 
        ]);

        try {
            \Illuminate\Support\Facades\DB::transaction(function () use ($periode, $tim, $request) {
                \App\Models\Tim::where('id', $tim->id)->lockForUpdate()->first();

                $jumlahUsulan = Usulan::where('id_periode', $periode->id)
                                    ->where('id_tim', $tim->id)->count();
                if ($jumlahUsulan >= 5) {
                    throw new \Exception('Sudah mencapai batas maksimal 5 kandidat.');
                }

                if (Usulan::where('id_periode', $periode->id)->where('id_tim', $tim->id)
                        ->where('id_mitra', $request->id_mitra)->exists()) {
                    throw new \Exception('Mitra ini sudah diusulkan sebelumnya.');
                }

                Usulan::create([
                    'id_periode' => $periode->id,
                    'id_tim'     => $tim->id,
                    'id_mitra'   => $request->id_mitra,
                    'alasan_pengusulan' => $request->alasan_pengusulan,
                ]);
            });
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        $mitra = Mitra::find($request->id_mitra);
        ActivityLog::catat('tambah', 'Usulan',
            Auth::user()->nama . ' mengusulkan kandidat ' . $mitra->nama . ' dari tim ' . $tim->nama_tim . ' (periode ' . $periode->tahun . ')'
        );

        return back()->with('success', 'Kandidat berhasil diusulkan.');
    }
 
    public function hapusUsulan(Usulan $usulan)
    {
        $periodeAktif = $this->getPeriodeAktif();
        if ($periodeAktif && HasilSmart::where('id_periode', $periodeAktif->id)->exists()) {
            return back()->with('error', 'Tidak dapat mengubah data karena perhitungan SMART sudah dilakukan.');
        }

        if ($usulan->dikunci) {
            return back()->with('error', 'Nominasi sudah dikunci dan tidak dapat diubah.');
        }

        $tim = $this->getTim();
        if ($usulan->id_tim !== $tim->id) {
            return back()->with('error', 'Tidak bisa menghapus usulan tim lain.');
        }

        $namaMitra = $usulan->mitra->nama ?? '-';
        $usulan->delete();

        ActivityLog::catat('hapus', 'Usulan',
            Auth::user()->nama . ' membatalkan usulan kandidat ' . $namaMitra . ' dari tim ' . $tim->nama_tim
        );

        return back()->with('success', 'Usulan berhasil dihapus.');
    }
 
    public function nilai()
    {
        $tim     = $this->getTim();
        $periode = $this->getPeriodeAktif();

        if (!$tim || !$periode) {
            return view('ketua-tim.nilai', [
                'tim' => $tim, 'periode' => $periode,
                'faseStatus' => 'belum', 'fase4' => null,
                'kandidat' => collect(), 'nilaiAda' => collect(),
                'kriteria' => collect(), // Tambahkan ini agar tidak error
            ]);
        }

        $fase4 = FasePeriode::where('id_periode', $periode->id)->where('fase', '4')->first();

        $faseStatus = 'belum';
        if ($fase4) {
            $now = now();
            if ($now->lt($fase4->tanggal_buka)) $faseStatus = 'belum';
            elseif ($now->gt(\Carbon\Carbon::parse($fase4->tanggal_tutup)->endOfDay())) $faseStatus = 'selesai';
            else $faseStatus = 'aktif';
        }

        $kandidat = Usulan::with(['mitra.kegiatanMitra' => function($q) use ($tim, $periode) {
                        $q->where('id_tim', $tim->id)
                          ->whereHas('kegiatan', fn($q2) => $q2->where('id_periode', $periode->id));
                    }])
                    ->where('id_periode', $periode->id)
                    ->where('id_tim', $tim->id)
                    ->get();

        $mitraIds = $kandidat->pluck('id_mitra');
        $timLainMap = DetailKegiatanMitra::whereIn('id_mitra', $mitraIds)
            ->where('id_tim', '!=', $tim->id)
            ->whereHas('kegiatan', fn($q) => $q->where('id_periode', $periode->id))
            ->get()
            ->groupBy('id_mitra');

        $kandidat->each(function($usulan) use ($timLainMap) {
            $m = $usulan->mitra;
            $usulan->jumlah_kegiatan = $m->kegiatanMitra->count();
            $usulan->tim_lain_count  = $timLainMap->has($m->id) ? $timLainMap->get($m->id)->groupBy('id_tim')->count() : 0;
            $c1Values = $m->kegiatanMitra->map(fn($km) => $km->hitungC1())->filter(fn($v) => $v !== null);
            $usulan->rata_c1 = $c1Values->isNotEmpty() ? round($c1Values->avg(), 2) : null;
        });

        // ------------------------------------------------------------------
        // PERBAIKAN URUTAN (SORTING) INPUT NILAI — SINKRON DENGAN USULAN
        // ------------------------------------------------------------------
        $kandidat = $kandidat->sort(function($a, $b) {
            $cmp1 = $b->jumlah_kegiatan <=> $a->jumlah_kegiatan;
            if ($cmp1 !== 0) return $cmp1;

            $c1A = $a->rata_c1 ?? -1;
            $c1B = $b->rata_c1 ?? -1;
            $cmp2 = $c1B <=> $c1A;
            if ($cmp2 !== 0) return $cmp2;

            $cmp3 = $b->tim_lain_count <=> $a->tim_lain_count;
            if ($cmp3 !== 0) return $cmp3;

            return $a->mitra->nama <=> $b->mitra->nama;
        })->values(); 

        $nilaiAda = \App\Models\NilaiKriteriaManual::where('id_periode', $periode->id)
                                ->where('id_tim', $tim->id)
                                ->get()
                                ->groupBy('id_mitra');

        $kriteria = Kriteria::where('id_periode', $periode->id)->where('status_aktif', true)->get();
        $dikunci  = HasilSmart::where('id_periode', $periode->id)->exists();
        
        return view('ketua-tim.nilai', compact(
            'tim', 'periode', 'fase4', 'faseStatus', 'kandidat', 'nilaiAda', 'dikunci', 'kriteria'
        ));
    }
 
    public function simpanNilai(Request $request)
    {
        $tim     = $this->getTim();
        $periode = $this->getPeriodeAktif();
 
        if (!$tim || !$periode) return back()->with('error', 'Periode tidak aktif.');

        $sudahDikunci = Usulan::where('id_periode', $periode->id)
                          ->where('id_tim', $tim->id)
                          ->where('dikunci', 1)->exists();

        if (!$sudahDikunci) {
            return back()->with('error', 'Gagal! Anda harus mengunci nominasi 5 kandidat terlebih dahulu di halaman Usulan sebelum menginput nilai.');
        }

        $fase4 = \App\Models\FasePeriode::where('id_periode', $periode->id)
                                    ->where('fase', '4')
                                    ->first();

        if (!$fase4 || now()->lt($fase4->tanggal_buka)) {
            return back()->with('error', 'Gagal! Tahap penilaian (Fase 4) belum dibuka.');
        }

        if (now()->gt(\Carbon\Carbon::parse($fase4->tanggal_tutup)->endOfDay())) {
            return back()->with('error', 'Gagal! Tahap penilaian (Fase 4) sudah ditutup.');
        }

        if (HasilSmart::where('id_periode', $periode->id)->exists()) {
            return back()->with('error', 'Tidak dapat mengubah data karena perhitungan SMART sudah dilakukan.');
        }
 
        $kriteriaManual = Kriteria::where('id_periode', $periode->id)
            ->where('tipe_input', 'manual_ketua')->where('status_aktif', true)->get();

        $rules = [
            'nilai'             => 'required|array',
            'nilai.*.id_mitra'  => 'required|exists:mitra,id',
        ];
        $messages = [];
        
        foreach ($kriteriaManual as $k) {
            $rules['nilai.*.' . $k->id] = 'required|numeric|min:1|max:100';
            $messages['nilai.*.' . $k->id . '.required'] = "Nilai {$k->kode} ({$k->nama}) wajib diisi.";
        }

        $request->validate($rules, $messages);

        $namaKandidat = [];
        foreach ($request->nilai as $item) {
            foreach ($kriteriaManual as $k) {
                if (isset($item[$k->id])) {
                    \App\Models\NilaiKriteriaManual::updateOrCreate(
                        [
                            'id_periode'  => $periode->id,
                            'id_mitra'    => $item['id_mitra'],
                            'id_tim'      => $tim->id,
                            'id_kriteria' => $k->id,
                        ],
                        [
                            'id_penilai' => Auth::id(),
                            'nilai'      => $item[$k->id]
                        ]
                    );
                }
            }

            $mitra = Mitra::find($item['id_mitra']);
            if ($mitra) $namaKandidat[] = $mitra->nama;
        }

        $jumlah = count($namaKandidat);
        ActivityLog::catat('ubah', 'Penilaian Kinerja',
            Auth::user()->nama . ' mengisi nilai kinerja untuk ' . $jumlah . ' kandidat tim ' . $tim->nama_tim . ' (periode ' . $periode->tahun . ')'
        );
 
        return back()->with('success', 'Nilai berhasil disimpan.');
    }

    public function pengumpulan()
    {
        $tim     = $this->getTim();
        $periode = $this->getPeriodeAktif();
        $kegiatanMitraMap = collect();

        if (!$tim || !$periode) {
            return view('ketua-tim.pengumpulan', [
                'tim' => $tim, 'periode' => $periode,
                'kegiatan' => collect(), 'kegiatanMitraMap' => $kegiatanMitraMap, 'fase2Tutup' => false,
            ]);
        }

        $fase3 = FasePeriode::where('id_periode', $periode->id)->where('fase', '3')->first();
        $fase2Tutup = $fase3 && now()->gte($fase3->tanggal_buka);

        $kegiatan = Kegiatan::where('id_periode', $periode->id)
                            ->whereHas('tim', fn($q) => $q->where('tim.id', $tim->id))
                            ->orderBy('tahun_kegiatan')->orderBy('bulan')
                            ->get();

        $kegiatanMitraMap = DetailKegiatanMitra::where('id_tim', $tim->id)
            ->whereIn('id_kegiatan', $kegiatan->pluck('id'))
            ->with('mitra')
            ->get()
            ->groupBy('id_kegiatan');

        $kriteriaC1 = Kriteria::where('id_periode', $periode->id)->where('kode', 'C1')->first();
        $pengurangSkor = $kriteriaC1->pengurang_skor ?? 10;

        return view('ketua-tim.pengumpulan', compact('tim', 'periode', 'kegiatan', 'kegiatanMitraMap', 'fase2Tutup', 'pengurangSkor'));
    }

    public function simpanPengumpulan(Request $request)
    {
        $tim     = $this->getTim();
        $periode = $this->getPeriodeAktif();

        if (!$tim || !$periode) return back()->with('error', 'Periode tidak aktif.');

        $sudahDikunci = \App\Models\Usulan::where('id_periode', $periode->id)->where('id_tim', $tim->id)->where('dikunci', 1)->exists();
        if ($sudahDikunci) {
            return back()->with('error', 'Tidak dapat mengubah pengumpulan karena usulan kandidat Anda sudah dikunci.');
        }

        if (HasilSmart::where('id_periode', $periode->id)->exists()) {
            return back()->with('error', 'Tidak dapat mengubah data karena perhitungan SMART sudah dilakukan.');
        }

        $fase3 = FasePeriode::where('id_periode', $periode->id)->where('fase', '3')->first();
        if ($fase3 && now()->gte($fase3->tanggal_buka)) {
            return back()->with('error', 'Gagal menyimpan! Fase pencatatan kegiatan sudah ditutup.');
        }

        $request->validate([
            'pengumpulan'                       => 'required|array',
            'pengumpulan.*.id_kegiatan_mitra'   => 'required|exists:detail_kegiatan_mitra,id',
            'pengumpulan.*.tanggal_pengumpulan'  => 'nullable|date',
        ]);

        $jumlahUpdate = 0;
        foreach ($request->pengumpulan as $item) {
            $km = DetailKegiatanMitra::find($item['id_kegiatan_mitra']);
            if (!$km || $km->id_tim !== $tim->id) continue;
            $km->update([ 'tanggal_pengumpulan' => $item['tanggal_pengumpulan'] ?: null ]);
            $jumlahUpdate++;
        }

        ActivityLog::catat('ubah', 'Pengumpulan',
            Auth::user()->nama . ' memperbarui tanggal pengumpulan ' . $jumlahUpdate . ' entri kegiatan tim ' . $tim->nama_tim
        );

        return back()->with('success', 'Data pengumpulan berhasil disimpan.');
    }

    public function assignBulk(Request $request, Kegiatan $kegiatan)
    {
        $tim = $this->getTim();
        if (!$tim) return back()->with('error', 'Tim tidak ditemukan.');

        $periodeAktif = $this->getPeriodeAktif();
        if ($periodeAktif) {
            $sudahDikunci = \App\Models\Usulan::where('id_periode', $periodeAktif->id)->where('id_tim', $tim->id)->where('dikunci', 1)->exists();
            if ($sudahDikunci) {
                return back()->with('error', 'Tidak dapat mengubah data karena usulan kandidat Anda sudah dikunci.');
            }
        }
        if ($periodeAktif && HasilSmart::where('id_periode', $periodeAktif->id)->exists()) {
            return back()->with('error', 'Tidak dapat mengubah data karena perhitungan SMART sudah dilakukan.');
        }

        $fase3 = FasePeriode::where('id_periode', $periodeAktif->id)->where('fase', '3')->first();
        if ($fase3 && now()->gte($fase3->tanggal_buka)) {
            return back()->with('error', 'Gagal menyimpan! Fase pencatatan kegiatan sudah ditutup.');
        }

        $sudahKumpulIds = DetailKegiatanMitra::where('id_kegiatan', $kegiatan->id)
                                        ->where('id_tim', $tim->id)
                                        ->whereNotNull('tanggal_pengumpulan')
                                        ->pluck('id_mitra')
                                        ->toArray();

        $mitraIds  = $request->input('mitra_ids', []);
        $deadlines = $request->input('deadlines', []); 

        $existingMitraIds = DetailKegiatanMitra::where('id_kegiatan', $kegiatan->id)
                                        ->where('id_tim', $tim->id)
                                        ->pluck('id_mitra')
                                        ->toArray();

        $toDelete = array_diff($existingMitraIds, $mitraIds);
        $toAdd    = array_diff($mitraIds, $existingMitraIds);
        $toKeep   = array_intersect($existingMitraIds, $mitraIds);

        foreach($toDelete as $idHapus) {
            if(in_array($idHapus, $sudahKumpulIds)) {
                $namaM = Mitra::find($idHapus)->nama ?? 'Mitra';
                return back()->with('error', "Gagal! $namaM sudah mengumpulkan dokumen.");
            }
        }

        // --- VALIDASI TANGGAL DEADLINE ---
        $bulanAngka = [
            'Januari' => 1, 'Februari' => 2, 'Maret' => 3, 'April' => 4, 'Mei' => 5, 'Juni' => 6,
            'Juli' => 7, 'Agustus' => 8, 'September' => 9, 'Oktober' => 10, 'November' => 11, 'Desember' => 12
        ];
        $targetBulan = $bulanAngka[$kegiatan->bulan] ?? 1;
        $targetTahun = $kegiatan->tahun_kegiatan;
        $minDate = \Carbon\Carbon::create($targetTahun, $targetBulan, 1, 0, 0, 0);

        // Khusus bulan September tahun sebelumnya, mulai dari 27 September
        if ($targetBulan == 9 && $targetTahun == ($periodeAktif->tahun - 1)) {
            $minDate = \Carbon\Carbon::create($targetTahun, 9, 27, 0, 0, 0);
        }

        foreach ($deadlines as $idMitra => $dl) {
            if ($dl && in_array($idMitra, $mitraIds)) {
                $deadlineDate = \Carbon\Carbon::parse($dl);
                if ($deadlineDate->lt($minDate)) {
                    $namaM = Mitra::find($idMitra)->nama ?? 'Mitra';
                    $pesanTgl = ($targetBulan == 9 && $targetTahun == ($periodeAktif->tahun - 1)) ? '27 September' : "awal bulan tersebut";
                    return back()->with('error', "Tanggal deadline untuk $namaM tidak valid. Kegiatan ini dilaksanakan pada {$kegiatan->bulan} {$kegiatan->tahun_kegiatan}, sehingga deadline tidak boleh sebelum $pesanTgl.");
                }
            }
        }
        // ---------------------------------

        if (!empty($toDelete)) {
            DetailKegiatanMitra::where('id_kegiatan', $kegiatan->id)->where('id_tim', $tim->id)->whereIn('id_mitra', $toDelete)->delete();
        }

        foreach ($toAdd as $idMitra) {
            DetailKegiatanMitra::create([
                'id_kegiatan' => $kegiatan->id, 'id_mitra' => $idMitra, 'id_tim' => $tim->id,
                'tanggal_deadline' => $deadlines[$idMitra] ?? null, 
            ]);
        }

        foreach ($toKeep as $idMitra) {
            if (!in_array($idMitra, $sudahKumpulIds)) {
                DetailKegiatanMitra::where('id_kegiatan', $kegiatan->id)->where('id_tim', $tim->id)->whereIn('id_mitra', [$idMitra])
                            ->update(['tanggal_deadline' => $deadlines[$idMitra] ?? null]);
            }
        }

        $jumlah = count($mitraIds);
        ActivityLog::catat('ubah', 'Kegiatan Mitra',
            Auth::user()->nama . ' assign ' . $jumlah . ' mitra ke kegiatan ' . $kegiatan->nama_kegiatan . ' (Tim: ' . $tim->nama_tim . ')'
        );

        return back()->with('success', $jumlah . ' mitra berhasil diperbarui.');
    }
    public function exportNilai()
    {
        $tim = $this->getTim();
        $periode = $this->getPeriodeAktif();

        if (!$tim || !$periode) {
            return back()->with('error', 'Tidak ada periode aktif.');
        }

        $fileName = 'Rekap_Nilai_' . str_replace(' ', '_', $tim->nama_tim) . '_' . str_replace(' ', '_', $periode->nama_periode) . '.xlsx';

        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\NilaiKandidatTimExport($periode->id, $tim->id), $fileName);
    }

    public function downloadTemplateAssign(Kegiatan $kegiatan)
    {
        $tim = $this->getTim();
        if (!$tim) return back()->with('error', 'Tim tidak ditemukan.');
        
        return Excel::download(new \App\Exports\TemplateAssignMitraExport($kegiatan), 'template_assign_mitra_' . $kegiatan->id . '.xlsx');
    }

    public function importAssignExcel(Request $request, Kegiatan $kegiatan)
    {
        $tim = $this->getTim();
        if (!$tim) return back()->with('error', 'Tim tidak ditemukan.');

        $periodeAktif = $this->getPeriodeAktif();
        if ($periodeAktif) {
            $sudahDikunci = \App\Models\Usulan::where('id_periode', $periodeAktif->id)->where('id_tim', $tim->id)->where('dikunci', 1)->exists();
            if ($sudahDikunci) {
                return back()->with('error', 'Tidak dapat mengimpor data karena usulan kandidat Anda sudah dikunci.');
            }
        }
        if ($periodeAktif && HasilSmart::where('id_periode', $periodeAktif->id)->exists()) {
            return back()->with('error', 'Tidak dapat mengubah data karena perhitungan SMART sudah dilakukan.');
        }

        $fase3 = FasePeriode::where('id_periode', $periodeAktif->id)->where('fase', '3')->first();
        if ($fase3 && now()->gte($fase3->tanggal_buka)) {
            return back()->with('error', 'Gagal menyimpan! Fase pencatatan kegiatan sudah ditutup.');
        }

        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
        ]);

        $importer = new \App\Imports\AssignMitraImport($kegiatan, $tim, $periodeAktif);
        Excel::import($importer, $request->file('file'));

        $pesan = "Import selesai: {$importer->berhasil} mitra berhasil di-assign/diperbarui.";
        if ($importer->dilewati > 0) {
            $pesan .= " ({$importer->dilewati} dilewati karena deadline kosong).";
        }
        
        ActivityLog::catat('import', 'Kegiatan Mitra', 
            Auth::user()->nama . ' mengimpor ' . $importer->berhasil . ' data assign mitra ke kegiatan ' . $kegiatan->nama_kegiatan
        );

        if (!empty($importer->gagal)) {
            return redirect()->back()->with('success', $pesan)->with('error_import_assign', $importer->gagal);
        }

        return back()->with('success', $pesan);
    }
}