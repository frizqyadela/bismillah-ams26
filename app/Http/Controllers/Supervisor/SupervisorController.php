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
 
        return view('supervisor.ranking', compact(
            'periode', 'hasil', 'kriteria', 'konfirmasi', 'sudahKonfirmasi'
        ));
    }
 
    // ── Konfirmasi Top 5 dari sistem ─────────────────────────────
    public function konfirmasi(Request $request)
    {
        $periode = $this->getPeriodeAktif();
        if (!$periode) return back()->with('error', 'Tidak ada periode aktif.');
 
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
 
    // ── Override ranking (ganti salah satu dari Top 5) ───────────
    public function override(Request $request)
    {
        $periode = $this->getPeriodeAktif();
        if (!$periode) return back()->with('error', 'Tidak ada periode aktif.');
 
        $request->validate([
            'id_mitra_lama' => 'required|exists:mitra,id',
            'id_mitra_baru' => 'required|exists:mitra,id|different:id_mitra_lama',
            'ranking_final' => 'required|integer|min:1|max:5',
            'catatan'       => 'required|string|max:500',
        ]);
 
        // Hapus yang lama
        KonfirmasiTeladan::where('id_periode', $periode->id)
                          ->where('id_mitra', $request->id_mitra_lama)
                          ->delete();
 
        // Tambahkan yang baru
        KonfirmasiTeladan::create([
            'id_periode'    => $periode->id,
            'id_mitra'      => $request->id_mitra_baru,
            'ranking_final' => $request->ranking_final,
            'status_teladan'=> true,
            'id_konfirmator'=> Auth::id(),
            'confirmed_at'  => now(),
            'catatan'       => 'Override: ' . $request->catatan,
        ]);
 
        return back()->with('success', 'Ranking berhasil dioverride.');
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
}