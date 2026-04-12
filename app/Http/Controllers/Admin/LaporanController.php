<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Periode;
use App\Models\Usulan;
use App\Models\PenilaianTeknis;
use App\Models\PenilaianAdministrasi;
use App\Models\KegiatanMitra;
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

class LaporanController extends Controller
{
    private function getPeriode()
    {
        return Periode::where('status', 'aktif')
                      ->orWhere('status', 'selesai')
                      ->orderBy('tahun', 'desc')
                      ->first();
    }

    // ── Halaman laporan ──────────────────────────────────────────
    public function index()
    {
        $periode    = $this->getPeriode();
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

    // ── Export 1: Nilai C1-C5 semua kandidat ────────────────────
    public function exportNilai()
    {
        $periode = $this->getPeriode();
        if (!$periode) return back()->with('error', 'Tidak ada periode.');
        return Excel::download(new NilaiKandidatExport($periode->id), 'laporan_nilai_kandidat_'.$periode->tahun.'.xlsx');
    }

    // ── Export 2: Ranking SMART ──────────────────────────────────
    public function exportRanking()
    {
        $periode = $this->getPeriode();
        if (!$periode) return back()->with('error', 'Tidak ada periode.');
        return Excel::download(new RankingSmartExport($periode->id), 'laporan_ranking_smart_'.$periode->tahun.'.xlsx');
    }

    // ── Export 3: Rekap per tim ──────────────────────────────────
    public function exportRekapTim()
    {
        $periode = $this->getPeriode();
        if (!$periode) return back()->with('error', 'Tidak ada periode.');
        return Excel::download(new RekapTimExport($periode->id), 'laporan_rekap_tim_'.$periode->tahun.'.xlsx');
    }

    // ── Export 4: Kegiatan mitra ─────────────────────────────────
    public function exportKegiatan()
    {
        $periode = $this->getPeriode();
        if (!$periode) return back()->with('error', 'Tidak ada periode.');
        return Excel::download(new KegiatanMitraExport($periode->id), 'laporan_kegiatan_mitra_'.$periode->tahun.'.xlsx');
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

    // ── Export 5: PDF laporan resmi ──────────────────────────────
    public function exportPdf()
    {
        $periode  = $this->getPeriode();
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
}