<?php
namespace App\Http\Controllers\Supervisor;
  
use App\Http\Controllers\Controller;
use App\Models\Periode;
use App\Models\HasilSmart;
use App\Models\KonfirmasiTeladan;
use App\Models\Kriteria;
use App\Models\Usulan;
use App\Models\AhpHasilPeriode;
use App\Models\AhpHasilKriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
  
class SupervisorController extends Controller
{
    private function getPeriodeAktif()
    {
        return Periode::where('status', 'aktif')->first();
    }
  
    public function dashboard()
    {
        $periode   = $this->getPeriodeAktif();
        $hasil     = collect();
        $sudahKonfirmasi = false;
   
        $ahpValid  = null;
        $kriteria  = collect();
        $bobotMap  = [];
        $cr        = 0;
 
        // Data statistik partisipasi (Sama seperti Admin)
        $totalMitra = 0; // Default
        if ($periode) {
            $totalMitra = \App\Models\DetailKegiatanMitra::whereHas('kegiatan', function($q) use ($periode) {
                $q->where('id_periode', $periode->id_periode);
            })->distinct('kode_mitra')->count('kode_mitra');
        }
        $totalKegiatan = $periode ? \App\Models\Kegiatan::where('id_periode', $periode->id_periode)->count() : 0;
        $totalTim = \App\Models\Tim::count();
        
        $statusTim = collect();
        $logAktivitas = collect();
        $faseAktifIdx = 0;
 
        if ($periode) {
            $hasil = HasilSmart::with('mitra')
                               ->where('id_periode', $periode->id_periode)
                               ->orderBy('ranking')
                               ->get();
  
            $sudahKonfirmasi = KonfirmasiTeladan::where('id_periode', $periode->id_periode)
                                                 ->where('status_teladan', true)
                                                 ->exists();
  
            $ahpValid = AhpHasilPeriode::where('id_periode', $periode->id_periode)
                                        ->where('status_valid', true)
                                        ->first();
            $cr = $ahpValid ? round($ahpValid->cr, 4) : 0;
  
            $kriteria = Kriteria::where('id_periode', $periode->id_periode)
                                 ->where('status_aktif', true)
                                 ->orderBy('urutan')
                                 ->get();
  
            foreach ($kriteria as $k) {
                if ($k->masuk_ahp) {
                    $ahpKriteria = AhpHasilKriteria::where('id_periode', $periode->id_periode)
                                                    ->where('id_kriteria', $k->id_kriteria)
                                                    ->first();
                    $bobotMap[$k->id_kriteria] = $ahpKriteria ? $ahpKriteria->bobot : 0;
                } else {
                    $bobotMap[$k->id_kriteria] = $k->bobot_tetap ?? 0;
                }
            }
 
            // Hitung Progres Tim (Sama seperti Admin)
            $tims = \App\Models\Tim::with(['pimpinan.user'])->get();
            foreach ($tims as $t) {
                $countUsul = \App\Models\Usulan::where('id_periode', $periode->id_periode)->where('id_tim', $t->id_tim)->count();
                $countNilai = \App\Models\NilaiKriteriaManual::where('id_periode', $periode->id_periode)
                    ->where('id_tim', $t->id_tim)
                    ->whereHas('kriteria', fn($q) => $q->where('tipe_input', 'manual_ketua'))
                    ->distinct('kode_mitra')->count('kode_mitra');
                $isLocked = \App\Models\Usulan::where('id_periode', $periode->id_periode)->where('id_tim', $t->id_tim)->where('dikunci', 1)->exists();
                
                $status = 'belum';
                if ($countNilai >= 5) $status = 'selesai';
                elseif ($countNilai > 0 || $isLocked) $status = 'sebagian';
 
                $statusTim->push([
                    'nama_tim' => $t->nama_tim,
                    'ketua'    => $t->pimpinan->first()?->user?->nama,
                    'usulan'   => $countUsul,
                    'persen_nilai' => ($countNilai / 5) * 100,
                    'status'   => $status
                ]);
            }
 
            $logAktivitas = \App\Models\ActivityLog::latest()
                ->take(10)
                ->get();
 
            // Hitung fase aktif yang robust (Sama seperti Admin)
            $faseAktifIdx = 0;
            $now = now();
            $faseAll = \App\Models\FasePeriode::where('id_periode', $periode->id_periode)
                                ->orderBy('fase')
                                ->get();
            
            $sudahHitungSmart = HasilSmart::where('id_periode', $periode->id_periode)->exists();
 
            if ($sudahKonfirmasi) {
                $faseAktifIdx = 6;
            } elseif ($sudahHitungSmart) {
                $faseAktifIdx = 5;
            } else {
                foreach ($faseAll as $f) {
                    if ($now->gte($f->tanggal_buka) && $now->lte(\Carbon\Carbon::parse($f->tanggal_tutup)->endOfDay())) {
                        $faseAktifIdx = intval($f->fase);
                        break;
                    } elseif ($now->gt(\Carbon\Carbon::parse($f->tanggal_tutup)->endOfDay())) {
                        $faseAktifIdx = max($faseAktifIdx, intval($f->fase));
                    }
                }
 
                $fase4 = $faseAll->firstWhere('fase', '4');
                if ($fase4 && $now->gt(\Carbon\Carbon::parse($fase4->tanggal_tutup)->endOfDay()) && $faseAktifIdx >= 4) {
                    $faseAktifIdx = 4;
                }
 
                if ($faseAktifIdx === 0 && $ahpValid) {
                    $faseAktifIdx = 1;
                }
            }
        }
  
        return view('supervisor.dashboard', compact(
            'periode', 'hasil', 'sudahKonfirmasi', 'ahpValid', 'kriteria', 'bobotMap', 'cr',
            'totalMitra', 'totalKegiatan', 'totalTim', 'statusTim', 'logAktivitas', 'faseAktifIdx'
        ));
    }
  
    public function ranking()
    {
        $periode = $this->getPeriodeAktif();
  
        if (!$periode) {
            return view('supervisor.ranking', [
                'periode'         => null,
                'hasil'           => collect(),
                'kriteria'        => collect(),
                'konfirmasi'      => collect(),
                'sudahKonfirmasi' => false,
                'pernahMenang'    => collect(),
            ]);
        }
  
        $hasil = HasilSmart::with('mitra')
                           ->where('id_periode', $periode->id_periode)
                           ->orderBy('ranking')
                           ->get();
  
        $kriteria = Kriteria::where('id_periode', $periode->id_periode)
                            ->where('status_aktif', true)
                            ->orderBy('urutan')
                            ->get();
  
        $konfirmasi = KonfirmasiTeladan::where('id_periode', $periode->id_periode)
                                        ->where('status_teladan', true)
                                        ->orderBy('ranking_final')
                                        ->get()
                                        ->keyBy('kode_mitra');
  
        $sudahKonfirmasi = $konfirmasi->count() > 0;
  
        $semuaUsulan = Usulan::with(['mitra', 'tim'])
                            ->where('id_periode', $periode->id_periode)
                            ->get()
                            ->sortBy('mitra.nama')
                            ->values();
  
        $top5Sistem = $hasil->take(5);
  
        $idMitraKandidat = $hasil->pluck('kode_mitra');
  
        // LOGIKA FILTER PERNAH MENANG (Cek semua periode SEBELUM periode saat ini)
        $pernahMenang = KonfirmasiTeladan::whereIn('kode_mitra', $idMitraKandidat)
                            ->where('status_teladan', true)
                            ->where('id_periode', '!=', $periode->id_periode)
                            ->whereHas('periode', function($q) use ($periode) {
                                $q->where('created_at', '<', $periode->created_at);
                            })
                            ->pluck('kode_mitra')
                            ->unique();
  
        return view('supervisor.ranking', compact(
            'periode', 'hasil', 'kriteria', 'konfirmasi', 'sudahKonfirmasi',
            'semuaUsulan', 'top5Sistem', 'pernahMenang'
        ));
    }
  
    public function konfirmasi(Request $request)
    {
        $periode = $this->getPeriodeAktif();
        if (!$periode) return back()->with('error', 'Tidak ada periode aktif.');
  
        $sudahKonfirmasi = KonfirmasiTeladan::where('id_periode', $periode->id_periode)
                                             ->where('status_teladan', true)
                                             ->exists();
        if ($sudahKonfirmasi) {
            return back()->with('error', 'Konfirmasi sudah dilakukan dan tidak dapat diulang.');
        }
  
        $hasil = HasilSmart::with('mitra')
                           ->where('id_periode', $periode->id_periode)
                           ->orderBy('ranking')
                           ->take(5)
                           ->get();
  
        if ($hasil->count() < 5) {
            return back()->with('error', 'Hasil SMART belum lengkap. Minimal 5 kandidat diperlukan.');
        }
  
        KonfirmasiTeladan::where('id_periode', $periode->id_periode)->delete();
  
        foreach ($hasil as $h) {
            KonfirmasiTeladan::create([
                'id_periode'     => $periode->id_periode,
                'kode_mitra'     => $h->kode_mitra,
                'ranking_final'  => $h->ranking,
                'status_teladan' => true,
                'id_konfirmator' => Auth::id(),
                'confirmed_at'   => now(),
                'catatan'        => $h->catatan_override ?? null,
            ]);
        }
  
        $targetUsers = \App\Models\User::whereIn('role', ['admin', 'ketua_tim', 'tim_keuangan'])->get();
        if ($targetUsers->isNotEmpty()) {
            \Illuminate\Support\Facades\Notification::send($targetUsers, new \App\Notifications\PemenangDiumumkanNotification($periode->nama_periode));
        }
  
        return redirect()->route('supervisor.ranking')
                         ->with('success', 'Top 5 mitra teladan berhasil dikonfirmasi secara final!');
    }
  
    public function override(Request $request)
    {
        $periode = $this->getPeriodeAktif();
        if (!$periode) return back()->with('error', 'Tidak ada periode aktif.');
  
        if ($periode->status === 'selesai') {
            return back()->with('error', 'Periode sudah ditutup. Override tidak dapat dilakukan.');
        }
  
        $sudahKonfirmasi = KonfirmasiTeladan::where('id_periode', $periode->id_periode)
                                             ->where('status_teladan', true)
                                             ->exists();
        if ($sudahKonfirmasi) {
            return back()->with('error', 'Konfirmasi sudah dilakukan dan bersifat final. Override tidak diizinkan.');
        }
  
        $request->validate([
            'id_mitra_diganti' => 'required|exists:mitra,kode_mitra',
            'id_mitra_baru'    => 'required|exists:mitra,kode_mitra|different:id_mitra_diganti',
            'catatan'          => 'required|string|min:10|max:500',
        ]);
  
        $idMitraDiganti = $request->id_mitra_diganti;
        $idMitraBaru    = $request->id_mitra_baru;
  
        $hasilDiganti = HasilSmart::with('mitra')
                            ->where('id_periode', $periode->id_periode)
                            ->where('kode_mitra', $idMitraDiganti)
                            ->first();
        $hasilBaru    = HasilSmart::with('mitra')
                            ->where('id_periode', $periode->id_periode)
                            ->where('kode_mitra', $idMitraBaru)
                            ->first();
  
        if (!$hasilDiganti || !$hasilBaru) {
            return back()->with('error', 'Data kandidat tidak ditemukan.');
        }
  
        $rankingDiganti = $hasilDiganti->ranking;
        $rankingBaru    = $hasilBaru->ranking;
  
        if ($rankingDiganti > 5) {
            return back()->with('error', 'Mitra yang akan diganti harus berada di Top 5.');
        }
  
        $namaDiganti = $hasilDiganti->mitra->nama ?? 'Mitra Lama';
        $namaBaru    = $hasilBaru->mitra->nama ?? 'Mitra Baru';
  
        if ($rankingBaru <= 5) {
            $keterangan = "[SWAP #{$rankingDiganti} ↔ #{$rankingBaru}] {$namaDiganti} ↔ {$namaBaru}: " . $request->catatan;
 
            $hasilDiganti->update(['ranking' => $rankingBaru,   'catatan_override' => $keterangan]);
            $hasilBaru->update(['ranking'    => $rankingDiganti, 'catatan_override' => $keterangan]);
 
            $pesan = "Draf Swap berhasil! {$namaDiganti} (#{$rankingDiganti}) ↔ {$namaBaru} (#{$rankingBaru}) telah ditukar.";
        } else {
            $keterangan = "[OVERRIDE #{$rankingDiganti}] {$namaDiganti} diganti {$namaBaru}: " . $request->catatan;
 
            $hasilDiganti->update([
                'ranking' => $rankingBaru, 
                'catatan_override' => $keterangan 
            ]); 
            
            $hasilBaru->update([
                'ranking' => $rankingDiganti, 
                'catatan_override' => $keterangan
            ]);
  
            $pesan = "Draf Override berhasil! {$namaBaru} naik ke posisi #{$rankingDiganti} menggantikan {$namaDiganti}.";
        }
  
        return redirect()->route('supervisor.ranking')
                         ->with('success', $pesan . ' Anda dapat mengeceknya di tabel sebelum menekan Konfirmasi Final.');
    }
  
    public function riwayat()
    {
        $periodeList = Periode::whereIn('status', ['aktif', 'selesai'])
                            ->orderBy('tahun', 'desc')->get();
  
        $periodeDipilih = request('periode_id');
  
        $periodeQuery = Periode::whereIn('status', ['aktif', 'selesai'])
                            ->when($periodeDipilih, fn($q) => $q->where('id_periode', $periodeDipilih))
                            ->orderBy('tahun', 'desc')->get();
  
        $riwayat = collect();
        foreach ($periodeQuery as $p) {
            $teladan = KonfirmasiTeladan::with(['mitra', 'konfirmator'])
                                         ->where('id_periode', $p->id_periode)
                                         ->where('status_teladan', true)
                                         ->orderBy('ranking_final')->get();
            if ($teladan->count() > 0) {
                $riwayat[$p->id_periode] = ['periode' => $p, 'teladan' => $teladan];
            }
        }
  
        return view('supervisor.riwayat', compact('periodeList', 'riwayat', 'periodeDipilih'));
    }
  
    public function cetakRiwayat(Periode $periode)
    {
        $teladan  = KonfirmasiTeladan::with('mitra')
                                      ->where('id_periode', $periode->id_periode)
                                      ->where('status_teladan', true)
                                      ->orderBy('ranking_final')->get();
  
        $hasil    = HasilSmart::with('mitra')
                               ->where('id_periode', $periode->id_periode)
                               ->orderBy('ranking')->get()->keyBy('kode_mitra');
  
        $kriteria = Kriteria::where('id_periode', $periode->id_periode)
                            ->where('status_aktif', true)
                            ->orderBy('urutan')->get();
  
        $hasilAhp = AhpHasilPeriode::where('id_periode', $periode->id_periode)->first();
  
        $bobotMap = [];
        foreach ($kriteria as $k) {
            if ($k->masuk_ahp) {
                $ahk = AhpHasilKriteria::where('id_periode', $periode->id_periode)
                                        ->where('id_kriteria', $k->id_kriteria)->first();
                $bobotMap[$k->kode] = $ahk ? round($ahk->bobot * 100, 2) : 0;
            } else {
                $bobotMap[$k->kode] = round(($k->bobot_tetap ?? 0) * 100, 2);
            }
        }
  
        return view('admin.laporan.pdf', compact(
            'periode', 'teladan', 'hasil', 'kriteria', 'hasilAhp', 'bobotMap'
        ));
    }
  
    public function sensitivitas()
    {
        $periode = $this->getPeriodeAktif();
        if (!$periode) return back()->with('error', 'Tidak ada periode aktif.');
  
        $kriteria = Kriteria::where('id_periode', $periode->id_periode)
                            ->where('status_aktif', true)
                            ->orderBy('urutan')->get();
  
        $hasil = HasilSmart::with('mitra')
                           ->where('id_periode', $periode->id_periode)
                           ->orderBy('ranking')
                           ->get();
  
        if ($hasil->isEmpty()) {
            return back()->with('error', 'Hasil SMART belum dihitung. Silakan tunggu Admin melakukan perhitungan.');
        }
 
        $bobotMap = [];
        foreach ($kriteria as $k) {
            if ($k->masuk_ahp) {
                $ahk = AhpHasilKriteria::where('id_periode', $periode->id_periode)
                                                ->where('id_kriteria', $k->id_kriteria)->first();
                $bobotMap[$k->kode] = $ahk ? (float) $ahk->bobot : 0;
            } else {
                $bobotMap[$k->kode] = (float) ($k->bobot_tetap ?? 0);
            }
        }
 
        $mitraData = $hasil->map(function($h) {
            return [
                'id_mitra'   => $h->kode_mitra,
                'nama'       => $h->mitra->nama,
                'kode_mitra' => $h->mitra->kode_mitra,
                'raw'        => json_decode($h->detail_raw, true),
                'utility'    => json_decode($h->detail_evaluasi, true), 
                'ranking_asli' => $h->ranking,
                'nilai_asli'   => (float) $h->nilai_akhir,
                'tahun_bergabung' => $h->mitra->tahun_bergabung ?? 2024,
            ];
        });
 
        return view('supervisor.sensitivitas', compact('periode', 'kriteria', 'bobotMap', 'mitraData'));
    }
}