<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Periode;
use App\Models\Usulan;
use App\Models\PenilaianTeknis;
use App\Models\PenilaianAdministrasi;
use App\Models\DetailKegiatanMitra;
use App\Models\HasilSmart;
use App\Models\KonfirmasiTeladan;
use App\Models\Kriteria;
use App\Models\Tim;
use App\Models\AhpHasilKriteria;
use App\Models\AhpHasilPeriode;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\NilaiKandidatExport;
use App\Exports\RankingSmartExport;
use App\Exports\RekapTimExport;
use App\Exports\KegiatanMitraExport;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /**
     * Helper untuk mendapatkan periode (default: terbaru)
     */
    private function getPeriode($id = null)
    {
        if ($id) {
            return Periode::findOrFail($id);
        }

        return Periode::where('status', 'aktif')
                      ->orWhere('status', 'selesai')
                      ->orderBy('tahun', 'desc')
                      ->orderBy('id', 'desc')
                      ->first();
    }

    /**
     * Halaman laporan utama (Tahun Berjalan)
     */
    public function index()
    {
        $periode = $this->getPeriode();
        return $this->renderLaporanView($periode);
    }

    /**
     * Halaman arsip laporan (Dari Riwayat)
     */
    /**
 * Halaman arsip laporan (Dipanggil dari Riwayat)
 */
   public function arsip(Periode $periode)
    {
        return $this->renderLaporanView($periode);
    }

    /**
     * Fungsi internal untuk menyiapkan data view laporan
     */
    private function renderLaporanView($periode)
    {
        $hasil      = collect();
        $kriteria   = collect();
        $teladan    = collect();
        $hasilAhp   = null;

        if ($periode) {
            $hasil = HasilSmart::with('mitra')
                               ->where('id_periode', $periode->id)
                               ->orderBy('ranking')->get();

            $kriteria = Kriteria::where('id_periode', $periode->id)
                                ->where('status_aktif', true)
                                ->orderBy('urutan')->get();

            $teladan = KonfirmasiTeladan::with('mitra')
                                        ->where('id_periode', $periode->id)
                                        ->where('status_teladan', true)
                                        ->orderBy('ranking_final')->get();

            $hasilAhp = AhpHasilPeriode::where('id_periode', $periode->id)->first();
        }

        return view('admin.laporan.index', compact(
            'periode', 'hasil', 'kriteria', 'teladan', 'hasilAhp'
        ));
    }

    // ── Export Methods (Dibuat dinamis menerima ID Periode) ────────────

    public function exportNilai(Request $request)
    {
        $periode = $this->getPeriode($request->periode_id);
        if (!$periode) return back()->with('error', 'Tidak ada periode.');
        return Excel::download(new NilaiKandidatExport($periode->id), 'laporan_nilai_kandidat_'.str_replace(' ', '_', $periode->nama_periode).'.xlsx');
    }

    public function exportRanking(Request $request)
    {
        $periode = $this->getPeriode($request->periode_id);
        if (!$periode) return back()->with('error', 'Tidak ada periode.');
        return Excel::download(new RankingSmartExport($periode->id), 'laporan_ranking_smart_'.str_replace(' ', '_', $periode->nama_periode).'.xlsx');
    }

    public function exportRekapTim(Request $request)
    {
        $periode = $this->getPeriode($request->periode_id);
        if (!$periode) return back()->with('error', 'Tidak ada periode.');
        return Excel::download(new RekapTimExport($periode->id), 'laporan_rekap_tim_'.str_replace(' ', '_', $periode->nama_periode).'.xlsx');
    }

    public function exportKegiatan(Request $request)
    {
        $periode = $this->getPeriode($request->periode_id);
        if (!$periode) return back()->with('error', 'Tidak ada periode.');
        return Excel::download(new KegiatanMitraExport($periode->id), 'laporan_kegiatan_mitra_'.str_replace(' ', '_', $periode->nama_periode).'.xlsx');
    }

    /**
     * Export PDF Resmi (Dinamis)
     */
    public function exportPdf(Request $request)
    {
        $periode = $this->getPeriode($request->periode_id);
        if (!$periode) return back()->with('error', 'Tidak ada periode.');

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

    public function cetakRiwayat(Periode $periode)
    {
        // Kita gunakan logika yang sama dengan exportPdf
        // dengan mengirimkan periode_id secara manual melalui request simulasi
        $request = new \Illuminate\Http\Request(['periode_id' => $periode->id]);
        
        return $this->exportPdf($request);
    }
}