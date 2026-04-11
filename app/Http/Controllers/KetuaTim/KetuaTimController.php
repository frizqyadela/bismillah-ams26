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
 
    // ── Dashboard ───────────────────────────────────────────────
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

        // Data statistik untuk grafik
        $statPerBulan      = collect();
        $topMitra          = collect();
        $statPendidikan    = collect();
        $statStatusMitra   = ['aktif' => 0, 'nonaktif' => 0];
        $mitraTerlibat     = collect();

        if ($tim && $periode) {
            $totalMitra = KegiatanMitra::where('id_tim', $tim->id)
                ->whereHas('kegiatan', fn($q) => $q->where('id_periode', $periode->id))
                ->distinct('id_mitra')->count('id_mitra');

            $totalKegiatan = Kegiatan::where('id_periode', $periode->id)
                ->whereHas('tim', fn($q) => $q->where('tim.id', $tim->id))
                ->count();

            $fase3 = FasePeriode::where('id_periode', $periode->id)->where('fase', '3')->first();
            $fase3Mulai = $fase3 && now()->gte($fase3->tanggal_buka);

            $totalUsulan = $fase3Mulai
                ? Usulan::where('id_periode', $periode->id)->where('id_tim', $tim->id)->count()
                : 0;

            $usulanDikunci = $fase3Mulai && Usulan::where('id_periode', $periode->id)
                ->where('id_tim', $tim->id)->where('dikunci', true)->exists();

            $totalNilai = PenilaianTeknis::where('id_periode', $periode->id)
                ->where('id_tim', $tim->id)->count();

            $faseAktif = FasePeriode::where('id_periode', $periode->id)
                ->where('tanggal_buka', '<=', now())
                ->where('tanggal_tutup', '>=', now())
                ->first();

            // ── Grafik 1: Jumlah keikutsertaan mitra per bulan ──────
            $statPerBulan = KegiatanMitra::where('id_tim', $tim->id)
                ->whereHas('kegiatan', fn($q) => $q->where('id_periode', $periode->id))
                ->with('kegiatan:id,bulan')
                ->get()
                ->groupBy(fn($km) => $km->kegiatan->bulan)
                ->map(fn($group) => $group->count())
                ->sortKeys();

            // ── Grafik 2: Top 10 mitra paling aktif (jumlah kegiatan) ─
            $topMitra = KegiatanMitra::where('id_tim', $tim->id)
                ->whereHas('kegiatan', fn($q) => $q->where('id_periode', $periode->id))
                ->with('mitra:id,nama')
                ->get()
                ->groupBy('id_mitra')
                ->map(fn($group) => [
                    'nama'       => $group->first()->mitra->nama ?? '-',
                    'jumlah'     => $group->count(),
                ])
                ->sortByDesc('jumlah')
                ->take(10)
                ->values();

            // ── Grafik 3: Distribusi pendidikan mitra yang dipakai ───
            $idMitraTerlibat = KegiatanMitra::where('id_tim', $tim->id)
                ->whereHas('kegiatan', fn($q) => $q->where('id_periode', $periode->id))
                ->distinct('id_mitra')
                ->pluck('id_mitra');

            $statPendidikan = Mitra::whereIn('id', $idMitraTerlibat)
                ->whereNotNull('pendidikan')
                ->get()
                ->groupBy('pendidikan')
                ->map(fn($g) => $g->count())
                ->sortDesc();

            // ── Grafik 4: Status aktif vs tidak aktif ───────────────
            $mitraObj = Mitra::whereIn('id', $idMitraTerlibat)->get();
            $statStatusMitra = [
                'aktif'    => $mitraObj->where('status_aktif', true)->count(),
                'nonaktif' => $mitraObj->where('status_aktif', false)->count(),
            ];

            // ── Tabel: daftar mitra + jumlah kegiatan ───────────────
            $mitraTerlibat = KegiatanMitra::where('id_tim', $tim->id)
                ->whereHas('kegiatan', fn($q) => $q->where('id_periode', $periode->id))
                ->with('mitra:id,nama,posisi,status_aktif')
                ->get()
                ->groupBy('id_mitra')
                ->map(fn($group) => [
                    'mitra'   => $group->first()->mitra,
                    'jumlah'  => $group->count(),
                ])
                ->sortByDesc('jumlah')
                ->values();
        }

        return view('ketua-tim.dashboard', compact(
            'tim', 'periode', 'totalMitra', 'totalKegiatan',
            'totalUsulan', 'totalNilai', 'faseAktif', 'usulanDikunci',
            'statPerBulan', 'topMitra', 'statPendidikan', 'statStatusMitra', 'mitraTerlibat'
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
                'fase4Aktif'     => false, // <-- TAMBAHAN: Cegah error saat periode kosong
                'mitraTertandai' => collect(),
                'semuaMitra'     => collect(),
            ]);
        }

        $fase3 = FasePeriode::where('id_periode', $periode->id)->where('fase', '3')->first();
        $fase2Tutup = $fase3 && now()->gte($fase3->tanggal_buka);

        // <-- TAMBAHAN: Cek apakah Fase 4 (Input Nilai) sudah dimulai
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

        // <-- TAMBAHAN: Masukkan 'fase4Aktif' ke dalam compact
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
 
        $request->validate([
            'id_mitra' => 'required|exists:mitra,id',
        ]);

        // Cek: mitra tidak aktif tidak boleh di-assign ke kegiatan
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

        // ── Log ─────────────────────────────────────────────────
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
        if ($periodeAktif && HasilSmart::where('id_periode', $periodeAktif->id)->exists()) {
            return back()->with('error', 'Tidak dapat mengubah data karena perhitungan SMART sudah dilakukan.');
        }

        if ($kegiatanMitra->id_tim !== $tim->id) {
            return back()->with('error', 'Tidak bisa menghapus data tim lain.');
        }

        $namaKegiatan = $kegiatanMitra->kegiatan->nama_kegiatan ?? '-';
        $namaMitra    = $kegiatanMitra->mitra->nama ?? '-';
        $kegiatanMitra->delete();

        // ── Log ─────────────────────────────────────────────────
        ActivityLog::catat('hapus', 'Kegiatan Mitra',
            Auth::user()->nama . ' menghapus tanda mitra ' . $namaMitra . ' dari kegiatan ' . $namaKegiatan . ' (Tim: ' . $tim->nama_tim . ')'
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

        $mitraList = Mitra::whereHas('kegiatanMitra', function($q) use ($tim, $periode) {
            $q->where('id_tim', $tim->id)
            ->whereHas('kegiatan', fn($q2) => $q2->where('id_periode', $periode->id));
        })->withCount(['kegiatanMitra as jumlah_kegiatan' => function($q) use ($tim, $periode) {
            $q->where('id_tim', $tim->id)
            ->whereHas('kegiatan', fn($q2) => $q2->where('id_periode', $periode->id));
        }])->orderByDesc('jumlah_kegiatan')->orderBy('nama')->get();

        // Hitung berapa tim lain yang juga memakai mitra ini di periode yang sama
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

        // Tambahkan info tim lain ke setiap mitra
        $mitraList->each(function($m) use ($timLainMap) {
            $m->nama_tim_lain = $timLainMap->get($m->id, collect());
        });

        $usulanAda    = Usulan::where('id_periode', $periode->id)->where('id_tim', $tim->id)->pluck('id_mitra')->toArray();
        $usulanList   = Usulan::with('mitra')->where('id_periode', $periode->id)->where('id_tim', $tim->id)->get();
        $pernahMenang = KonfirmasiTeladan::where('status_teladan', true)->pluck('id_mitra')->toArray();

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

        $jumlah = Usulan::where('id_periode', $periode->id)
                        ->where('id_tim', $tim->id)->count();

        if ($jumlah < 5) {
            return back()->with('error', 'Harus memilih 5 kandidat sebelum submit.');
        }

        Usulan::where('id_periode', $periode->id)
            ->where('id_tim', $tim->id)
            ->update(['dikunci' => true]);

        // ── Log ─────────────────────────────────────────────────
        ActivityLog::catat('kunci', 'Usulan',
            Auth::user()->nama . ' mengunci nominasi kandidat tim ' . $tim->nama_tim . ' (periode ' . $periode->tahun . ')'
        );

        return redirect()->route('ketua-tim.nilai')
                        ->with('success', 'Nominasi berhasil dikunci! Silakan input nilai C1, C2, C3.');
    } 

    // ── Simpan usulan ────────────────────────────────────────────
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

        // ── Log ─────────────────────────────────────────────────
        $mitra = Mitra::find($request->id_mitra);
        ActivityLog::catat('tambah', 'Usulan',
            Auth::user()->nama . ' mengusulkan kandidat ' . $mitra->nama . ' dari tim ' . $tim->nama_tim . ' (periode ' . $periode->tahun . ')'
        );
 
        return back()->with('success', 'Kandidat berhasil diusulkan.');
    }
 
    // ── Hapus usulan ─────────────────────────────────────────────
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

        // ── Log ─────────────────────────────────────────────────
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

        $kandidat = Usulan::with('mitra')
                        ->where('id_periode', $periode->id)
                        ->where('id_tim', $tim->id)
                        ->get();

        $nilaiAda = PenilaianTeknis::where('id_periode', $periode->id)
                                ->where('id_tim', $tim->id)
                                ->get()
                                ->keyBy('id_mitra');

        return view('ketua-tim.nilai', compact(
            'tim', 'periode', 'fase4', 'faseStatus', 'kandidat', 'nilaiAda'
        ));
    }
 
    // ── Simpan nilai ─────────────────────────────────────────────
    public function simpanNilai(Request $request)
    {
        $tim     = $this->getTim();
        $periode = $this->getPeriodeAktif();
 
        if (!$tim || !$periode) return back()->with('error', 'Periode tidak aktif.');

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

        // ── Log ─────────────────────────────────────────────────
        $jumlah = count($namaKandidat);
        ActivityLog::catat('ubah', 'Penilaian Teknis',
            Auth::user()->nama . ' mengisi nilai C1/C2/C3 untuk ' . $jumlah . ' kandidat tim ' . $tim->nama_tim . ' (periode ' . $periode->tahun . ')'
        );
 
        return back()->with('success', 'Nilai berhasil disimpan.');
    }

    // ── Halaman input tanggal pengumpulan per kegiatan ──────────
        public function pengumpulan()
        {
            $tim     = $this->getTim();
            $periode = $this->getPeriodeAktif();

            if (!$tim || !$periode) {
                return view('ketua-tim.pengumpulan', [
                    'tim' => $tim, 'periode' => $periode,
                    'kegiatan' => collect(), 'fase2Tutup' => false,
                ]);
            }

            // PERBAIKAN: Menambahkan filter whereHas agar hanya kegiatan tim ini yang muncul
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
                'tim', 'periode', 'kegiatan', 'kegiatanMitraMap'
            ));
        }

    // ── Simpan tanggal deadline + pengumpulan ───────────────────
    public function simpanPengumpulan(Request $request)
    {
        $tim     = $this->getTim();
        $periode = $this->getPeriodeAktif();

        if (!$tim || !$periode) return back()->with('error', 'Periode tidak aktif.');

        if (HasilSmart::where('id_periode', $periode->id)->exists()) {
            return back()->with('error', 'Tidak dapat mengubah data karena perhitungan SMART sudah dilakukan.');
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
                // deadline TIDAK diubah di sini — sudah diset saat assign mitra
                'tanggal_pengumpulan' => $item['tanggal_pengumpulan'] ?: null,
            ]);
            $jumlahUpdate++;
        }

        // ── Log ─────────────────────────────────────────────────
        ActivityLog::catat('ubah', 'Pengumpulan',
            Auth::user()->nama . ' memperbarui tanggal pengumpulan ' . $jumlahUpdate . ' entri kegiatan tim ' . $tim->nama_tim
        );

        return back()->with('success', 'Data pengumpulan berhasil disimpan. Nilai C1 akan dihitung otomatis saat simpan nilai.');
    }

    // ── Assign banyak mitra sekaligus ────────────────────────────
    public function assignBulk(Request $request, Kegiatan $kegiatan)
    {
        $tim = $this->getTim();
        if (!$tim) return back()->with('error', 'Tim tidak ditemukan.');

        $periodeAktif = $this->getPeriodeAktif();
        if ($periodeAktif && HasilSmart::where('id_periode', $periodeAktif->id)->exists()) {
            return back()->with('error', 'Tidak dapat mengubah data karena perhitungan SMART sudah dilakukan.');
        }

        $mitraIds = $request->input('mitra_ids', []);
        $tanggalDeadline = $request->input('tanggal_deadline') ?: null;

        // Cek: filter mitra yang tidak aktif dari daftar assign
        $mitraTidakAktif = Mitra::whereIn('id', $mitraIds)->where('status_aktif', false)->pluck('nama')->toArray();
        if (!empty($mitraTidakAktif)) {
            return back()->with('error', 'Mitra berikut tidak dapat di-assign karena berstatus tidak aktif: ' . implode(', ', $mitraTidakAktif) . '.');
        }

        KegiatanMitra::where('id_kegiatan', $kegiatan->id)
                      ->where('id_tim', $tim->id)
                      ->delete();

        foreach ($mitraIds as $idMitra) {
            KegiatanMitra::create([
                'id_kegiatan'      => $kegiatan->id,
                'id_mitra'         => $idMitra,
                'id_tim'           => $tim->id,
                'id_ketua'         => Auth::id(),
                'tanggal_deadline' => $tanggalDeadline,
            ]);
        }

        $jumlah = count($mitraIds);

        // ── Log ─────────────────────────────────────────────────
        ActivityLog::catat('ubah', 'Kegiatan Mitra',
            Auth::user()->nama . ' assign ' . $jumlah . ' mitra ke kegiatan ' . $kegiatan->nama_kegiatan . ' (Tim: ' . $tim->nama_tim . ')'
        );

        return back()->with('success', $jumlah . ' mitra berhasil di-assign ke kegiatan ini.');
    }
}