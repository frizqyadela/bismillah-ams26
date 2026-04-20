<?php
namespace App\Http\Controllers\KetuaTim;
 
use App\Http\Controllers\Controller;
use App\Models\Tim;
use App\Models\Periode;
use App\Models\Kegiatan;
use App\Models\KegiatanMitra;
use App\Models\Mitra;
use App\Models\Usulan;
use App\Models\PenilaianTeknis;
use App\Models\KonfirmasiTeladan;
use App\Models\FasePeriode;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\HasilSmart;
use Carbon\Carbon;

class KetuaTimController extends Controller
{
    private function getTim()
    {
        return Tim::where('id_ketua', Auth::id())->first();
    }
 
    private function getPeriodeAktif()
    {
        return Periode::where('status', 'aktif')->first();
    }
 
    public function dashboard()
    {
        $tim     = $this->getTim();
        $periode = $this->getPeriodeAktif();

        // Inisialisasi variabel default
        $totalMitra    = 0;
        $totalKegiatan = 0;
        $totalUsulan   = 0;
        $totalNilai    = 0;
        $faseAktif     = null;
        $usulanDikunci = false;
        $statPerBulan  = collect();
        $mitraTerlibat = collect();
        $radarData     = collect();

        if ($tim && $periode) {
            // 1. Statistik Dasar
            $totalMitra = \App\Models\KegiatanMitra::where('id_tim', $tim->id)
                ->whereHas('kegiatan', fn($q) => $q->where('id_periode', $periode->id))
                ->distinct('id_mitra')->count('id_mitra');

            $totalKegiatan = \App\Models\Kegiatan::where('id_periode', $periode->id)
                ->whereHas('tim', fn($q) => $q->where('tim.id', $tim->id))
                ->count();

            // 2. Status Usulan & Kunci
            $totalUsulan = \App\Models\Usulan::where('id_periode', $periode->id)
                ->where('id_tim', $tim->id)->count();
            
            $sudahKlikSubmit = \App\Models\Usulan::where('id_periode', $periode->id)
                ->where('id_tim', $tim->id)->where('dikunci', true)->exists();
            
            $fase4Aktif = \App\Models\FasePeriode::where('id_periode', $periode->id)
                ->where('fase', '4')->where('tanggal_buka', '<=', now())->exists();
            
            $usulanDikunci = $sudahKlikSubmit || ($fase4Aktif && $totalUsulan == 5);

            // 3. Data Radar Chart (Profil Kompetensi)
            $usulans = \App\Models\Usulan::with('mitra')->where('id_periode', $periode->id)->where('id_tim', $tim->id)->get();
            $nilais  = \App\Models\PenilaianTeknis::where('id_periode', $periode->id)->where('id_tim', $tim->id)->get()->keyBy('id_mitra');
            $totalNilai = $nilais->count();

            foreach ($usulans as $u) {
                $nt = $nilais->get($u->id_mitra);
                
                // Ambil semua data kegiatan mitra ini untuk menghitung C1 dan C4 secara langsung
                $kegiatanMitras = \App\Models\KegiatanMitra::where('id_mitra', $u->id_mitra)
                    ->where('id_tim', $tim->id)
                    ->whereHas('kegiatan', fn($q) => $q->where('id_periode', $periode->id))
                    ->get();
                    
                $c4Count = $kegiatanMitras->count();

                // Hitung nilai C1 secara dinamis (on the fly) meskipun form nilai belum disimpan
                $c1Values = $kegiatanMitras->map(fn($km) => $km->hitungC1())->filter(fn($v) => $v !== null);
                $c1Dinamis = $c1Values->isNotEmpty() ? round($c1Values->avg(), 2) : 0;

                $radarData->push([
                    'nama' => $u->mitra->nama,
                    // Jika sudah disimpan di DB pakai yang di DB, jika belum pakai perhitungan dinamis
                    'c1'   => $nt && $nt->c1 !== null ? (float)$nt->c1 : (float)$c1Dinamis,
                    'c2'   => $nt ? (float)($nt->c2 ?? 0) : 0,
                    'c3'   => $nt ? (float)($nt->c3 ?? 0) : 0,
                    'c4'   => min($c4Count * 20, 100)
                ]);
            }

            // 4. Statistik Per Bulan
            $statPerBulan = \App\Models\KegiatanMitra::where('id_tim', $tim->id)
                ->whereHas('kegiatan', fn($q) => $q->where('id_periode', $periode->id))
                ->with('kegiatan:id,bulan')
                ->get()->groupBy(fn($km) => $km->kegiatan->bulan)->map->count()->sortKeys();

            // 5. Tabel Mitra Terlibat
            $mitraTerlibat = \App\Models\KegiatanMitra::where('id_tim', $tim->id)
                ->whereHas('kegiatan', fn($q) => $q->where('id_periode', $periode->id))
                ->with('mitra:id,nama,posisi,status_aktif')->get()->groupBy('id_mitra')
                ->map(fn($group) => [
                    'mitra'   => $group->first()->mitra,
                    'jumlah'  => $group->count(),
                ])
                ->sort(function ($a, $b) {
                    // Jika jumlah kegiatannya sama (misal sama-sama 1x)
                    if ($a['jumlah'] == $b['jumlah']) {
                        $namaA = $a['mitra']->nama ?? '';
                        $namaB = $b['mitra']->nama ?? '';
                        // Urutkan berdasarkan Abjad A-Z (Abaikan huruf besar/kecil)
                        return strcasecmp($namaA, $namaB); 
                    }
                    // Jika jumlahnya beda, urutkan dari yang terbanyak
                    return $b['jumlah'] <=> $a['jumlah'];
                })
                ->values();
            
            // 6. Ambil Fase Aktif
            $faseAktif = \App\Models\FasePeriode::where('id_periode', $periode->id)
                ->where('tanggal_buka', '<=', now())
                ->where('tanggal_tutup', '>=', now())
                ->first();
        }

        return view('ketua-tim.dashboard', compact(
            'tim', 'periode', 'totalMitra', 'totalKegiatan', 'totalUsulan', 
            'totalNilai', 'faseAktif', 'usulanDikunci', 'statPerBulan', 
            'mitraTerlibat', 'radarData'
        ));
    }
 
    // ── Kegiatan — daftar kegiatan + centang mitra ───────────────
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
                            ->orderBy('bulan')->get();
                            
        $mitraTertandai = KegiatanMitra::where('id_tim', $tim->id)
                                    ->whereIn('id_kegiatan', $kegiatan->pluck('id'))
                                    ->with('mitra')
                                    ->get()->groupBy('id_kegiatan');
                                    
        $semuaMitra = Mitra::where('status_aktif', true)->orderBy('nama')->get();

        $smartDihitung = HasilSmart::where('id_periode', $periode->id)->exists();

        return view('ketua-tim.kegiatan', compact(
            'kegiatan', 'tim', 'periode', 'mitraTertandai', 'semuaMitra', 'fase2Tutup', 'fase4Aktif', 'smartDihitung'
        ));
    }
 
    // ── Tandai mitra di kegiatan ─────────────────────────────────
    public function tandaiMitra(Request $request, Kegiatan $kegiatan)
    {
        $tim = $this->getTim();
        if (!$tim) return back()->with('error', 'Tim tidak ditemukan.');

        $periode = $this->getPeriodeAktif();
        if ($periode && HasilSmart::where('id_periode', $periode->id)->exists()) {
            return back()->with('error', 'Tidak dapat mengubah data karena perhitungan SMART sudah dilakukan.');
        }

        // PROTEKSI FASE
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

        $sudahAda = KegiatanMitra::where('id_kegiatan', $kegiatan->id)
                                  ->where('id_mitra', $request->id_mitra)
                                  ->where('id_tim', $tim->id)
                                  ->exists();
 
        if ($sudahAda) {
            return back()->with('error', 'Mitra sudah ditandai di kegiatan ini.');
        }
 
        KegiatanMitra::create([
            'id_kegiatan' => $kegiatan->id,
            'id_mitra'    => $request->id_mitra,
            'id_tim'      => $tim->id,
            'id_ketua'    => Auth::id(),
        ]);

        ActivityLog::catat('tambah', 'Kegiatan Mitra',
            Auth::user()->nama . ' menandai mitra ' . $mitra->nama . ' pada kegiatan ' . $kegiatan->nama_kegiatan . ' (Tim: ' . $tim->nama_tim . ')'
        );
 
        return back()->with('success', 'Mitra berhasil ditandai.');
    }
 
    // ── Hapus tanda mitra dari kegiatan ─────────────────────────
    public function hapusTandai(KegiatanMitra $kegiatanMitra)
    {
        $tim = $this->getTim();
        $periodeAktif = $this->getPeriodeAktif();

        // 1. GUARD PERIODE AKTIF
        if ($periodeAktif) {
            
            // Cek SMART
            if (\App\Models\HasilSmart::where('id_periode', $periodeAktif->id)->exists()) {
                return back()->with('error', 'Tidak dapat mengubah data karena perhitungan SMART sudah dilakukan.');
            }

            // Cek Fase 3 (Pencatatan Ditutup)
            $fase3 = \App\Models\FasePeriode::where('id_periode', $periodeAktif->id)->where('fase', '3')->first();
            if ($fase3 && now()->gte($fase3->tanggal_buka)) {
                return back()->with('error', 'Pencatatan kegiatan sudah ditutup.');
            }
        }

        // 2. CEK KEPEMILIKAN TIM
        if ($kegiatanMitra->id_tim !== $tim->id) {
            return back()->with('error', 'Tidak bisa menghapus data tim lain.');
        }

        // 3. EKSEKUSI HAPUS DAN LOG AKTIVITAS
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
            elseif ($now->gt($fase3->tanggal_tutup)) $faseStatus = 'selesai';
            else $faseStatus = 'aktif';
        }

        // 1. Ambil data mitra dari database (hapus orderBy dari sini karena akan diurutkan nanti)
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

        // 2. Hitung keterlibatan di tim lain
        $mitraIds = $mitraList->pluck('id');
        $timLainMap = KegiatanMitra::whereIn('id_mitra', $mitraIds)
            ->where('id_tim', '!=', $tim->id)
            ->whereHas('kegiatan', fn($q) => $q->where('id_periode', $periode->id))
            ->with('tim:id,nama_tim')
            ->get()
            ->groupBy('id_mitra')
            ->map(function($rows) {
                return $rows->pluck('tim.nama_tim')->unique()->values();
            });

        // 3. Masukkan data tim lain & kalkulasi rata-rata C1 ke masing-masing mitra
        $mitraList->each(function($m) use ($timLainMap) {
            $m->nama_tim_lain = $timLainMap->get($m->id, collect());

            $c1Values = $m->kegiatanMitra->map(fn($km) => $km->hitungC1())->filter(fn($v) => $v !== null);
            $m->rata_c1 = $c1Values->isNotEmpty() ? round($c1Values->avg(), 2) : null;
        });

        // 4. LAKUKAN PENGURUTAN BERTINGKAT (MULTI-LEVEL SORT)
        $mitraList = $mitraList->sort(function($a, $b) {
            // Prioritas 1: Jumlah Kegiatan Survei (Tertinggi ke Terendah)
            $cmp1 = $b->jumlah_kegiatan <=> $a->jumlah_kegiatan;
            if ($cmp1 !== 0) return $cmp1;

            // Prioritas 2: Keterlibatan di Tim Lain (Tertinggi ke Terendah)
            $cmp2 = $b->nama_tim_lain->count() <=> $a->nama_tim_lain->count();
            if ($cmp2 !== 0) return $cmp2;

            // Prioritas 3: Rata-rata Nilai C1 (Tertinggi ke Terendah)
            $c1A = $a->rata_c1 ?? -1; // Anggap null sebagai -1 agar ditaruh paling bawah
            $c1B = $b->rata_c1 ?? -1;
            $cmp3 = $c1B <=> $c1A;
            if ($cmp3 !== 0) return $cmp3;

            // Prioritas 4: Sesuai Abjad Nama (A-Z) jika semuanya sama persis
            return $a->nama <=> $b->nama;
        })->values(); // Reset ulang index array agar #1, #2 berurutan sempurna

        // Data lainnya
        $usulanAda    = Usulan::where('id_periode', $periode->id)->where('id_tim', $tim->id)->pluck('id_mitra')->toArray();
        $usulanList   = Usulan::with('mitra')->where('id_periode', $periode->id)->where('id_tim', $tim->id)->get();
        $pernahMenang = KonfirmasiTeladan::where('status_teladan', true)
                ->where('id_periode', '!=', $periode->id) // Hindari mengambil data periode sekarang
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
            ->update(['dikunci' => true]);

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
                          ->where('dikunci', true)->exists();

        if ($sudahDikunci) {
            return back()->with('error', 'Nominasi sudah dikunci dan tidak dapat diubah.');
        }
 
        if (!$tim || !$periode) return back()->with('error', 'Periode tidak aktif.');
 
        $request->validate([
            'id_mitra' => 'required|exists:mitra,id',
        ]);
 
        $jumlahUsulan = Usulan::where('id_periode', $periode->id)
                               ->where('id_tim', $tim->id)->count();
        if ($jumlahUsulan >= 5) {
            return back()->with('error', 'Sudah mencapai batas 5 kandidat.');
        }
 
        if (Usulan::where('id_periode', $periode->id)->where('id_tim', $tim->id)
                   ->where('id_mitra', $request->id_mitra)->exists()) {
            return back()->with('error', 'Mitra sudah diusulkan.');
        }

        Usulan::create([
            'id_periode' => $periode->id,
            'id_tim'     => $tim->id,
            'id_mitra'   => $request->id_mitra,
        ]);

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
 
    // ── Input Nilai C1/C2/C3 ────────────────────────────────────
    public function nilai()
    {
        $tim     = $this->getTim();
        $periode = $this->getPeriodeAktif();

        if (!$tim || !$periode) {
            return view('ketua-tim.nilai', [
                'tim' => $tim, 'periode' => $periode,
                'faseStatus' => 'belum', 'fase4' => null,
                'kandidat' => collect(), 'nilaiAda' => collect(),
            ]);
        }

        $fase4 = FasePeriode::where('id_periode', $periode->id)->where('fase', '4')->first();

        $faseStatus = 'belum';
        if ($fase4) {
            $now = now();
            if ($now->lt($fase4->tanggal_buka)) $faseStatus = 'belum';
            elseif ($now->gt($fase4->tanggal_tutup)) $faseStatus = 'selesai';
            else $faseStatus = 'aktif';
        }

        // 1. Ambil data kandidat (Usulan) beserta relasi Mitra & KegiatanMitra-nya
        $kandidat = Usulan::with(['mitra.kegiatanMitra' => function($q) use ($tim, $periode) {
                        $q->where('id_tim', $tim->id)
                          ->whereHas('kegiatan', fn($q2) => $q2->where('id_periode', $periode->id));
                    }])
                    ->where('id_periode', $periode->id)
                    ->where('id_tim', $tim->id)
                    ->get();

        // 2. Hitung keterlibatan mitra kandidat di tim lain
        $mitraIds = $kandidat->pluck('id_mitra');
        $timLainMap = KegiatanMitra::whereIn('id_mitra', $mitraIds)
            ->where('id_tim', '!=', $tim->id)
            ->whereHas('kegiatan', fn($q) => $q->where('id_periode', $periode->id))
            ->get()
            ->groupBy('id_mitra');

        // 3. Masukkan variabel perhitungan ke masing-masing kandidat
        $kandidat->each(function($usulan) use ($timLainMap) {
            $m = $usulan->mitra;
            
            // Variabel Prioritas 1: Jumlah Kegiatan
            $usulan->jumlah_kegiatan = $m->kegiatanMitra->count();
            
            // Variabel Prioritas 2: Jumlah Tim Lain
            $usulan->tim_lain_count  = $timLainMap->has($m->id) ? $timLainMap->get($m->id)->groupBy('id_tim')->count() : 0;
            
            // Variabel Prioritas 3: Rata-rata Nilai C1
            $c1Values = $m->kegiatanMitra->map(fn($km) => $km->hitungC1())->filter(fn($v) => $v !== null);
            $usulan->rata_c1 = $c1Values->isNotEmpty() ? round($c1Values->avg(), 2) : null;
        });

        // 4. LAKUKAN PENGURUTAN BERTINGKAT (Sama dengan Halaman Usulan)
        $kandidat = $kandidat->sort(function($a, $b) {
            // Prioritas 1: Jumlah Kegiatan Survei (Tertinggi ke Terendah)
            $cmp1 = $b->jumlah_kegiatan <=> $a->jumlah_kegiatan;
            if ($cmp1 !== 0) return $cmp1;

            // Prioritas 2: Keterlibatan di Tim Lain (Tertinggi ke Terendah)
            $cmp2 = $b->tim_lain_count <=> $a->tim_lain_count;
            if ($cmp2 !== 0) return $cmp2;

            // Prioritas 3: Rata-rata Nilai C1 (Tertinggi ke Terendah)
            $c1A = $a->rata_c1 ?? -1;
            $c1B = $b->rata_c1 ?? -1;
            $cmp3 = $c1B <=> $c1A;
            if ($cmp3 !== 0) return $cmp3;

            // Prioritas 4: Sesuai Abjad Nama (A-Z)
            return $a->mitra->nama <=> $b->mitra->nama;
        })->values(); // Reset ulang index array

        $nilaiAda = PenilaianTeknis::where('id_periode', $periode->id)
                                ->where('id_tim', $tim->id)
                                ->get()
                                ->keyBy('id_mitra');

        // TAMBAHKAN BARIS INI: Cek apakah nominasi sudah disubmit/dikunci
        $dikunci = Usulan::where('id_periode', $periode->id)
                        ->where('id_tim', $tim->id)
                        ->where('dikunci', 1)
                        ->exists();

        // Jangan lupa tambahkan 'dikunci' ke dalam compact
        return view('ketua-tim.nilai', compact(
            'tim', 'periode', 'fase4', 'faseStatus', 'kandidat', 'nilaiAda', 'dikunci'
        ));
    }
 
    public function simpanNilai(Request $request)
    {
        $tim     = $this->getTim();
        $periode = $this->getPeriodeAktif();
 
        if (!$tim || !$periode) return back()->with('error', 'Periode tidak aktif.');

        $sudahDikunci = Usulan::where('id_periode', $periode->id)
                          ->where('id_tim', $tim->id)
                          ->where('dikunci', true)->exists();

        if (!$sudahDikunci) {
            return back()->with('error', 'Gagal! Anda harus mengunci nominasi 5 kandidat terlebih dahulu di halaman Usulan sebelum menginput nilai.');
        }

        $fase4 = \App\Models\FasePeriode::where('id_periode', $periode->id)
                                    ->where('fase', '4')
                                    ->first();

        if (!$fase4 || now()->lt($fase4->tanggal_buka)) {
            return back()->with('error', 'Gagal! Tahap penilaian (Fase 4) belum dibuka.');
        }

        if (now()->gt($fase4->tanggal_tutup)) {
            return back()->with('error', 'Gagal! Tahap penilaian (Fase 4) sudah ditutup.');
        }

        if (HasilSmart::where('id_periode', $periode->id)->exists()) {
            return back()->with('error', 'Tidak dapat mengubah data karena perhitungan SMART sudah dilakukan.');
        }
 
        $request->validate([
            'nilai'             => 'required|array',
            'nilai.*.id_mitra'  => 'required|exists:mitra,id',
            'nilai.*.c2'        => 'required|numeric|min:1|max:100',
            'nilai.*.c3'        => 'required|numeric|min:1|max:100',
        ], [
            'nilai.*.c2.required' => 'Nilai C2 wajib diisi untuk semua kandidat.',
            'nilai.*.c2.min'      => 'Nilai C2 minimal 1.',
            'nilai.*.c2.max'      => 'Nilai C2 maksimal 100.',
            'nilai.*.c3.required' => 'Nilai C3 wajib diisi.',
            'nilai.*.c3.min'      => 'Nilai C3 minimal 1.',
            'nilai.*.c3.max'      => 'Nilai C3 maksimal 100.',
        ]);

        $namaKandidat = [];
        foreach ($request->nilai as $item) {
            $kms = KegiatanMitra::where('id_mitra', $item['id_mitra'])
                ->where('id_tim', $tim->id)
                ->whereHas('kegiatan', fn($q) => $q->where('id_periode', $periode->id))
                ->get();

            $c1Values = $kms->map(fn($km) => $km->hitungC1())->filter(fn($v) => $v !== null);
            $c1 = $c1Values->isNotEmpty() ? round($c1Values->avg(), 2) : null;

            PenilaianTeknis::updateOrCreate(
                [
                    'id_periode' => $periode->id,
                    'id_mitra'   => $item['id_mitra'],
                    'id_tim'     => $tim->id,
                ],
                [
                    'id_penilai' => Auth::id(),
                    'c1'         => $c1,
                    'c2'         => $item['c2'],
                    'c3'         => $item['c3'],
                ]
            );

            $mitra = Mitra::find($item['id_mitra']);
            if ($mitra) $namaKandidat[] = $mitra->nama;
        }

        $jumlah = count($namaKandidat);
        ActivityLog::catat('ubah', 'Penilaian Teknis',
            Auth::user()->nama . ' mengisi nilai C1/C2/C3 untuk ' . $jumlah . ' kandidat tim ' . $tim->nama_tim . ' (periode ' . $periode->tahun . ')'
        );
 
        return back()->with('success', 'Nilai berhasil disimpan.');
    }

    public function pengumpulan()
    {
        $tim     = $this->getTim();
        $periode = $this->getPeriodeAktif();

        // PERBAIKAN: Inisialisasi variabel agar selalu ada meskipun data kosong
        $kegiatanMitraMap = collect();

        if (!$tim || !$periode) {
            return view('ketua-tim.pengumpulan', [
                'tim' => $tim, 
                'periode' => $periode,
                'kegiatan' => collect(), 
                'kegiatanMitraMap' => $kegiatanMitraMap, // Tambahkan ini agar tidak undefined
                'fase2Tutup' => false,
            ]);
        }

        // CEK FASE
        $fase3 = FasePeriode::where('id_periode', $periode->id)->where('fase', '3')->first();
        $fase2Tutup = $fase3 && now()->gte($fase3->tanggal_buka);

        $kegiatan = Kegiatan::where('id_periode', $periode->id)
                            ->whereHas('tim', fn($q) => $q->where('tim.id', $tim->id))
                            ->orderBy('bulan')
                            ->get();

        $kegiatanMitraMap = KegiatanMitra::where('id_tim', $tim->id)
            ->whereIn('id_kegiatan', $kegiatan->pluck('id'))
            ->with('mitra')
            ->get()
            ->groupBy('id_kegiatan');

        return view('ketua-tim.pengumpulan', compact(
            'tim', 'periode', 'kegiatan', 'kegiatanMitraMap', 'fase2Tutup'
        ));
    }

    public function simpanPengumpulan(Request $request)
    {
        $tim     = $this->getTim();
        $periode = $this->getPeriodeAktif();

        if (!$tim || !$periode) return back()->with('error', 'Periode tidak aktif.');

        if (HasilSmart::where('id_periode', $periode->id)->exists()) {
            return back()->with('error', 'Tidak dapat mengubah data karena perhitungan SMART sudah dilakukan.');
        }

        // PROTEKSI FASE
        $fase3 = FasePeriode::where('id_periode', $periode->id)->where('fase', '3')->first();
        if ($fase3 && now()->gte($fase3->tanggal_buka)) {
            return back()->with('error', 'Gagal menyimpan! Fase pencatatan kegiatan sudah ditutup.');
        }

        $request->validate([
            'pengumpulan'                       => 'required|array',
            'pengumpulan.*.id_kegiatan_mitra'   => 'required|exists:kegiatan_mitra,id',
            'pengumpulan.*.tanggal_pengumpulan'  => 'nullable|date',
        ]);

        $jumlahUpdate = 0;
        foreach ($request->pengumpulan as $item) {
            $km = KegiatanMitra::find($item['id_kegiatan_mitra']);
            if (!$km || $km->id_tim !== $tim->id) continue;

            $km->update([
                'tanggal_pengumpulan' => $item['tanggal_pengumpulan'] ?: null,
            ]);
            $jumlahUpdate++;
        }

        ActivityLog::catat('ubah', 'Pengumpulan',
            Auth::user()->nama . ' memperbarui tanggal pengumpulan ' . $jumlahUpdate . ' entri kegiatan tim ' . $tim->nama_tim
        );

        return back()->with('success', 'Data pengumpulan berhasil disimpan. Nilai C1 akan dihitung otomatis saat simpan nilai.');
    }

    public function assignBulk(Request $request, Kegiatan $kegiatan)
    {
        $tim = $this->getTim();
        if (!$tim) return back()->with('error', 'Tim tidak ditemukan.');

        $periodeAktif = $this->getPeriodeAktif();
        if ($periodeAktif && HasilSmart::where('id_periode', $periodeAktif->id)->exists()) {
            return back()->with('error', 'Tidak dapat mengubah data karena perhitungan SMART sudah dilakukan.');
        }

        // PROTEKSI FASE
        $fase3 = FasePeriode::where('id_periode', $periodeAktif->id)->where('fase', '3')->first();
        if ($fase3 && now()->gte($fase3->tanggal_buka)) {
            return back()->with('error', 'Gagal menyimpan! Fase pencatatan kegiatan sudah ditutup.');
        }

        $mitraIds = $request->input('mitra_ids', []);
        $tanggalDeadline = $request->input('tanggal_deadline') ?: null;

        $mitraTidakAktif = Mitra::whereIn('id', $mitraIds)->where('status_aktif', false)->pluck('nama')->toArray();
        if (!empty($mitraTidakAktif)) {
            return back()->with('error', 'Mitra berikut tidak dapat di-assign karena berstatus tidak aktif: ' . implode(', ', $mitraTidakAktif) . '.');
        }

        $existingMitraIds = KegiatanMitra::where('id_kegiatan', $kegiatan->id)
                                         ->where('id_tim', $tim->id)
                                         ->pluck('id_mitra')
                                         ->toArray();

        $toDelete = array_diff($existingMitraIds, $mitraIds);
        $toAdd    = array_diff($mitraIds, $existingMitraIds);
        $toKeep   = array_intersect($existingMitraIds, $mitraIds);

        if (!empty($toDelete)) {
            KegiatanMitra::where('id_kegiatan', $kegiatan->id)
                         ->where('id_tim', $tim->id)
                         ->whereIn('id_mitra', $toDelete)
                         ->delete();
        }

        foreach ($toAdd as $idMitra) {
            KegiatanMitra::create([
                'id_kegiatan'      => $kegiatan->id,
                'id_mitra'         => $idMitra,
                'id_tim'           => $tim->id,
                'id_ketua'         => Auth::id(),
                'tanggal_deadline' => $tanggalDeadline,
            ]);
        }

        if (!empty($toKeep) && $tanggalDeadline) {
            KegiatanMitra::where('id_kegiatan', $kegiatan->id)
                         ->where('id_tim', $tim->id)
                         ->whereIn('id_mitra', $toKeep)
                         ->update(['tanggal_deadline' => $tanggalDeadline]);
        }

        $jumlah = count($mitraIds);

        ActivityLog::catat('ubah', 'Kegiatan Mitra',
            Auth::user()->nama . ' assign ' . $jumlah . ' mitra ke kegiatan ' . $kegiatan->nama_kegiatan . ' (Tim: ' . $tim->nama_tim . ')'
        );

        return back()->with('success', $jumlah . ' mitra berhasil di-assign ke kegiatan ini.');
    }
}