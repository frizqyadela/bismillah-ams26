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
 
    // ── Dashboard ────────────────────────────────────────────────
    public function dashboard()
    {
        $periode   = $this->getPeriodeAktif();
        $hasil     = collect();
        $sudahKonfirmasi = false;
 
        $ahpValid  = null;
        $kriteria  = collect();
        $bobotMap  = [];

        if ($periode) {
            $hasil = HasilSmart::with('mitra')
                               ->where('id_periode', $periode->id)
                               ->orderBy('ranking')
                               ->get();

            $sudahKonfirmasi = KonfirmasiTeladan::where('id_periode', $periode->id)
                                                 ->where('status_teladan', true)
                                                 ->exists();

            $ahpValid = AhpHasilPeriode::where('id_periode', $periode->id)
                                        ->where('status_valid', true)
                                        ->first();

            $kriteria = Kriteria::where('id_periode', $periode->id)
                                 ->where('status_aktif', true)
                                 ->orderBy('urutan')
                                 ->get();

            foreach ($kriteria as $k) {
                if ($k->masuk_ahp) {
                    $ahpKriteria = AhpHasilKriteria::where('id_periode', $periode->id)
                                                    ->where('id_kriteria', $k->id)
                                                    ->first();
                    $bobotMap[$k->id] = $ahpKriteria ? $ahpKriteria->bobot : 0;
                } else {
                    $bobotMap[$k->id] = $k->bobot_tetap ?? 0;
                }
            }
        }

        return view('supervisor.dashboard', compact('periode', 'hasil', 'sudahKonfirmasi', 'ahpValid', 'kriteria', 'bobotMap'));
    }
 
    // ── Halaman ranking + konfirmasi ─────────────────────────────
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
                           ->where('id_periode', $periode->id)
                           ->orderBy('ranking')
                           ->get();
 
        $kriteria = Kriteria::where('id_periode', $periode->id)
                            ->where('status_aktif', true)
                            ->orderBy('urutan')
                            ->get();
 
        $konfirmasi = KonfirmasiTeladan::where('id_periode', $periode->id)
                                        ->where('status_teladan', true)
                                        ->orderBy('ranking_final')
                                        ->get()
                                        ->keyBy('id_mitra');

        $sudahKonfirmasi = $konfirmasi->count() > 0;

        // Semua mitra yang diusulkan (semua tim) — untuk dropdown override
        $semuaUsulan = Usulan::with(['mitra', 'tim'])
                            ->where('id_periode', $periode->id)
                            ->get()
                            ->sortBy('mitra.nama')
                            ->values();

        // Top 5 sistem (ranking SMART 1–5) — untuk pilihan posisi yang bisa diganti
        $top5Sistem = $hasil->take(5);

        // Tandai mitra yang pernah menang di periode sebelumnya
        $idMitraKandidat = $hasil->pluck('id_mitra');
        $pernahMenang = KonfirmasiTeladan::whereIn('id_mitra', $idMitraKandidat)
                            ->where('status_teladan', true)
                            ->where('id_periode', '!=', $periode->id)
                            ->pluck('id_mitra')
                            ->unique();

        return view('supervisor.ranking', compact(
            'periode', 'hasil', 'kriteria', 'konfirmasi', 'sudahKonfirmasi',
            'semuaUsulan', 'top5Sistem', 'pernahMenang'
        ));
    }
 
    // ── Konfirmasi Top 5 dari sistem ─────────────────────────────
    public function konfirmasi(Request $request)
    {
        $periode = $this->getPeriodeAktif();
        if (!$periode) return back()->with('error', 'Tidak ada periode aktif.');

        // Blok jika sudah pernah dikonfirmasi
        $sudahKonfirmasi = KonfirmasiTeladan::where('id_periode', $periode->id)
                                             ->where('status_teladan', true)
                                             ->exists();
        if ($sudahKonfirmasi) {
            return back()->with('error', 'Konfirmasi sudah dilakukan dan tidak dapat diulang.');
        }
 
        $hasil = HasilSmart::with('mitra')
                           ->where('id_periode', $periode->id)
                           ->orderBy('ranking')
                           ->take(5)
                           ->get();
 
        if ($hasil->count() < 5) {
            return back()->with('error', 'Hasil SMART belum lengkap. Minimal 5 kandidat diperlukan.');
        }
 
        // Hapus konfirmasi lama
        KonfirmasiTeladan::where('id_periode', $periode->id)->delete();
 
        foreach ($hasil as $h) {
            KonfirmasiTeladan::create([
                'id_periode'    => $periode->id,
                'id_mitra'      => $h->id_mitra,
                'ranking_final' => $h->ranking,
                'status_teladan'=> true,
                'id_konfirmator'=> Auth::id(),
                'confirmed_at'  => now(),
                'catatan'       => null,
            ]);
        }
 
        return redirect()->route('supervisor.ranking')
                         ->with('success', 'Top 5 mitra teladan berhasil dikonfirmasi!');
    }
 
    // ── Override ranking — dinonaktifkan setelah konfirmasi ──────
    public function override(Request $request)
    {
        $periode = $this->getPeriodeAktif();
        if (!$periode) return back()->with('error', 'Tidak ada periode aktif.');

        // Blok override jika periode sudah ditutup
        if ($periode->status === 'selesai') {
            return back()->with('error', 'Periode sudah ditutup. Override tidak dapat dilakukan.');
        }

        // Blok override setelah konfirmasi — proses sudah final
        $sudahKonfirmasi = KonfirmasiTeladan::where('id_periode', $periode->id)
                                             ->where('status_teladan', true)
                                             ->exists();
        if ($sudahKonfirmasi) {
            return back()->with('error', 'Konfirmasi sudah dilakukan dan bersifat final. Override tidak diizinkan.');
        }

        return back()->with('error', 'Aksi override tidak tersedia.');
    }

    public function riwayat()
    {
        $periodeList = Periode::whereIn('status', ['aktif', 'selesai'])
                            ->orderBy('tahun', 'desc')->get();

        $tahunDipilih = request('tahun');

        $periodeQuery = Periode::whereIn('status', ['aktif', 'selesai'])
                            ->when($tahunDipilih, fn($q) => $q->where('tahun', $tahunDipilih))
                            ->orderBy('tahun', 'desc')->get();

        $riwayat = collect();
        foreach ($periodeQuery as $p) {
            $teladan = KonfirmasiTeladan::with(['mitra', 'konfirmator'])
                                        ->where('id_periode', $p->id)
                                        ->where('status_teladan', true)
                                        ->orderBy('ranking_final')->get();
            if ($teladan->count() > 0) {
                $riwayat[$p->id] = ['periode' => $p, 'teladan' => $teladan];
            }
        }

        return view('supervisor.riwayat', compact('periodeList', 'riwayat', 'tahunDipilih'));
    }

    // ── Cetak laporan resmi dari halaman riwayat ─────────────────
    public function cetakRiwayat(Periode $periode)
    {
        $teladan  = KonfirmasiTeladan::with('mitra')
                                      ->where('id_periode', $periode->id)
                                      ->where('status_teladan', true)
                                      ->orderBy('ranking_final')->get();

        $hasil    = HasilSmart::with('mitra')
                               ->where('id_periode', $periode->id)
                               ->orderBy('ranking')->get()->keyBy('id_mitra');

        $kriteria = Kriteria::where('id_periode', $periode->id)
                            ->where('status_aktif', true)
                            ->orderBy('urutan')->get();

        $hasilAhp = AhpHasilPeriode::where('id_periode', $periode->id)->first();

        $bobotMap = [];
        foreach ($kriteria as $k) {
            if ($k->masuk_ahp) {
                $ahk = AhpHasilKriteria::where('id_periode', $periode->id)
                                        ->where('id_kriteria', $k->id)->first();
                $bobotMap[$k->kode] = $ahk ? round($ahk->bobot * 100, 2) : 0;
            } else {
                $bobotMap[$k->kode] = round(($k->bobot_tetap ?? 0) * 100, 2);
            }
        }

        return view('admin.laporan.pdf', compact(
            'periode', 'teladan', 'hasil', 'kriteria', 'hasilAhp', 'bobotMap'
        ));
    }
}