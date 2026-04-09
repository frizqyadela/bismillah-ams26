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
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\HasilSmart;
use Carbon\Carbon;

class KetuaTimController extends Controller
{
    // ── Helper: ambil tim ketua ini ─────────────────────────────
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

        if ($tim && $periode) {
            $totalMitra = KegiatanMitra::where('id_tim', $tim->id)
                ->whereHas('kegiatan', fn($q) => $q->where('id_periode', $periode->id))
                ->distinct('id_mitra')->count('id_mitra');

            $totalKegiatan = Kegiatan::where('id_periode', $periode->id)
                ->whereHas('kegiatanMitra', fn($q) => $q->where('id_tim', $tim->id))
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
        }

        return view('ketua-tim.dashboard', compact(
            'tim', 'periode', 'totalMitra', 'totalKegiatan',
            'totalUsulan', 'totalNilai', 'faseAktif', 'usulanDikunci'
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
                'mitraTertandai' => collect(),
                'semuaMitra'     => collect(),
            ]);
        }

        // Fase kegiatan ditutup saat fase 3 (usulan) sudah mulai
        $fase3 = FasePeriode::where('id_periode', $periode->id)->where('fase', '3')->first();
        $fase2Tutup = $fase3 && now()->gte($fase3->tanggal_buka);

        $kegiatan = Kegiatan::where('id_periode', $periode->id)->orderBy('bulan')->get();
        $mitraTertandai = KegiatanMitra::where('id_tim', $tim->id)
                                    ->whereIn('id_kegiatan', $kegiatan->pluck('id'))
                                    ->with('mitra')
                                    ->get()->groupBy('id_kegiatan');
        $semuaMitra = Mitra::where('status_aktif', true)->orderBy('nama')->get();

        return view('ketua-tim.kegiatan', compact(
            'kegiatan', 'tim', 'periode', 'mitraTertandai', 'semuaMitra', 'fase2Tutup'
        ));
    }
 
    // ── Tandai mitra di kegiatan ─────────────────────────────────
    public function tandaiMitra(Request $request, Kegiatan $kegiatan)
    {
        $tim = $this->getTim();
        if (!$tim) return back()->with('error', 'Tim tidak ditemukan.');
 
        $request->validate([
            'id_mitra' => 'required|exists:mitra,id',
        ]);
 
        // Cek duplikat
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
 
        return back()->with('success', 'Mitra berhasil ditandai.');
    }
 
    // ── Hapus tanda mitra dari kegiatan ─────────────────────────
    public function hapusTandai(KegiatanMitra $kegiatanMitra)
    {
        $tim = $this->getTim();
        if ($kegiatanMitra->id_tim !== $tim->id) {
            return back()->with('error', 'Tidak bisa menghapus data tim lain.');
        }
        $kegiatanMitra->delete();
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

        $mitraList    = Mitra::whereHas('kegiatanMitra', function($q) use ($tim, $periode) {
            $q->where('id_tim', $tim->id)
            ->whereHas('kegiatan', fn($q2) => $q2->where('id_periode', $periode->id));
        })->withCount(['kegiatanMitra as jumlah_kegiatan' => function($q) use ($tim, $periode) {
            $q->where('id_tim', $tim->id)
            ->whereHas('kegiatan', fn($q2) => $q2->where('id_periode', $periode->id));
        }])->orderByDesc('jumlah_kegiatan')->orderBy('nama')->get();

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

        return redirect()->route('ketua-tim.nilai')
                        ->with('success', 'Nominasi berhasil dikunci! Silakan input nilai C1, C2, C3.');
    } 
    // ── Simpan usulan ────────────────────────────────────────────
    public function simpanUsulan(Request $request)
    {
        $tim     = $this->getTim();
        $periode = $this->getPeriodeAktif();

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
 
        // Cek sudah 5
        $jumlahUsulan = Usulan::where('id_periode', $periode->id)
                               ->where('id_tim', $tim->id)->count();
        if ($jumlahUsulan >= 5) {
            return back()->with('error', 'Sudah mencapai batas 5 kandidat.');
        }
 
        // Cek duplikat
        if (Usulan::where('id_periode', $periode->id)->where('id_tim', $tim->id)
                   ->where('id_mitra', $request->id_mitra)->exists()) {
            return back()->with('error', 'Mitra sudah diusulkan.');
        }

        // Cek pernah menang di periode sebelumnya
        if (KonfirmasiTeladan::where('id_mitra', $request->id_mitra)
                              ->where('status_teladan', true)
                              ->where('id_periode', '!=', $periode->id)
                              ->exists()) {
            return back()->with('error', 'Mitra ini pernah menjadi Mitra Teladan di periode sebelumnya dan tidak dapat diusulkan kembali.');
        }
 
        Usulan::create([
            'id_periode' => $periode->id,
            'id_tim'     => $tim->id,
            'id_mitra'   => $request->id_mitra,
        ]);
 
        return back()->with('success', 'Kandidat berhasil diusulkan.');
    }
 
    // ── Hapus usulan ─────────────────────────────────────────────
    public function hapusUsulan(Usulan $usulan)
    {
        if ($usulan->dikunci) {
            return back()->with('error', 'Nominasi sudah dikunci dan tidak dapat diubah.');
        }

        $tim = $this->getTim();
        if ($usulan->id_tim !== $tim->id) {
            return back()->with('error', 'Tidak bisa menghapus usulan tim lain.');
        }
        $usulan->delete();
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

        foreach ($request->nilai as $item) {
            // Hitung C1 otomatis: rata-rata hitungC1() dari semua kegiatan_mitra kandidat ini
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
        }
 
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

        // Halaman ini aktif saat fase 2 ATAU fase 4 (input nilai)
        $kegiatan = Kegiatan::where('id_periode', $periode->id)
                            ->orderBy('bulan')->get();

        // Ambil semua kegiatan_mitra tim ini, per kegiatan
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

        $request->validate([
            'pengumpulan'                       => 'required|array',
            'pengumpulan.*.id_kegiatan_mitra'   => 'required|exists:kegiatan_mitra,id',
            'pengumpulan.*.tanggal_deadline'     => 'nullable|date',
            'pengumpulan.*.tanggal_pengumpulan'  => 'nullable|date',
        ]);

        foreach ($request->pengumpulan as $item) {
            $km = KegiatanMitra::find($item['id_kegiatan_mitra']);

            // Pastikan hanya bisa ubah data tim sendiri
            if (!$km || $km->id_tim !== $tim->id) continue;

            $km->update([
                'tanggal_deadline'    => $item['tanggal_deadline']    ?: null,
                'tanggal_pengumpulan' => $item['tanggal_pengumpulan'] ?: null,
            ]);
        }

        return back()->with('success', 'Data pengumpulan berhasil disimpan. Nilai C1 akan dihitung otomatis saat simpan nilai.');
    }

    // ── Assign banyak mitra sekaligus ────────────────────────────
    public function assignBulk(Request $request, Kegiatan $kegiatan)
    {
        $tim = $this->getTim();
        if (!$tim) return back()->with('error', 'Tim tidak ditemukan.');

        $mitraIds = $request->input('mitra_ids', []);

        // Hapus semua yang lama dari tim ini di kegiatan ini
        KegiatanMitra::where('id_kegiatan', $kegiatan->id)
                      ->where('id_tim', $tim->id)
                      ->delete();

        // Insert yang baru
        foreach ($mitraIds as $idMitra) {
            KegiatanMitra::create([
                'id_kegiatan' => $kegiatan->id,
                'id_mitra'    => $idMitra,
                'id_tim'      => $tim->id,
                'id_ketua'    => Auth::id(),
            ]);
        }

        $jumlah = count($mitraIds);
        return back()->with('success', $jumlah . ' mitra berhasil di-assign ke kegiatan ini.');
    }

    

}