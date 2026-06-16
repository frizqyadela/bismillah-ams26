<?php
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\KonfirmasiTeladan;
use App\Models\Periode;
use App\Models\HasilSmart;
use App\Models\Kriteria;
use App\Models\AhpHasilKriteria;
 
class SertifikatController extends Controller
{
    /**
     * Tampilkan halaman cetak sertifikat untuk satu mitra teladan.
     * Hanya bisa diakses jika mitra masuk Top 5 yang sudah dikonfirmasi supervisor.
     */
    public function cetak(Periode $periode, $idMitra)
    {
        // Pastikan konfirmasi sudah ada dan mitra ini masuk Top 5
        $konfirmasi = KonfirmasiTeladan::with(['mitra', 'konfirmator', 'periode'])
            ->where('id_periode', $periode->id_periode)
            ->where('kode_mitra', $idMitra)
            ->where('status_teladan', true)
            ->firstOrFail();
 
        // Ambil nilai akhir SMART untuk ditampilkan di sertifikat
        $hasilSmart = HasilSmart::where('id_periode', $periode->id_periode)
            ->where('kode_mitra', $idMitra)
            ->first();
 
        // Ambil kriteria aktif beserta bobotnya
        $kriteriaList = Kriteria::where('id_periode', $periode->id_periode)
            ->where('status_aktif', true)
            ->orderBy('urutan')
            ->get();
 
        // Bangun array breakdown kriteria untuk halaman 2
        $detailUtility = $hasilSmart ? (json_decode($hasilSmart->detail_evaluasi, true) ?? []) : [];
        $detailRaw     = $hasilSmart ? (json_decode($hasilSmart->detail_raw, true) ?? []) : [];
 
        $breakdownKriteria = $kriteriaList->map(function ($k) use ($detailUtility, $detailRaw, $periode) {
            // Ambil bobot: dari AHP atau bobot_tetap
            if ($k->masuk_ahp) {
                $ahp   = AhpHasilKriteria::where('id_periode', $periode->id_periode)
                                          ->where('id_kriteria', $k->id_kriteria)
                                          ->first();
                $bobot = $ahp ? (float) $ahp->bobot : 0;
            } else {
                $bobot = (float) ($k->bobot_tetap ?? 0);
            }
 
            $utilityNilai  = isset($detailUtility[$k->kode]) ? (float) $detailUtility[$k->kode] : 0;
            $rawNilai      = isset($detailRaw[$k->kode])     ? $detailRaw[$k->kode]              : null;
            $nilaiTerbobot = $utilityNilai * $bobot;
 
            return [
                'kode'          => $k->kode,
                'nama'          => $k->nama,
                'deskripsi'     => $k->deskripsi,
                'bobot'         => $bobot,
                'utility'       => round($utilityNilai, 4),
                'raw'           => $rawNilai,
                'nilai_terbobot'=> round($nilaiTerbobot, 4),
            ];
        })->values()->toArray();
 
        // Nomor sertifikat: AMS/{tahun}/{ranking_final}/{kode_mitra}
        $nomorSertifikat = sprintf(
            'AMS/%s/%02d/%s',
            $periode->tahun,
            $konfirmasi->ranking_final,
            $konfirmasi->mitra->kode_mitra
        );
 
        return view('admin.sertifikat.cetak', compact(
            'periode',
            'konfirmasi',
            'hasilSmart',
            'nomorSertifikat',
            'breakdownKriteria'
        ));
    }
 
    /**
     * Tampilkan daftar semua sertifikat Top 5 dalam satu halaman (untuk cetak massal).
     */
    public function cetakSemua(Periode $periode)
    {
        $sudahKonfirmasi = KonfirmasiTeladan::where('id_periode', $periode->id_periode)
            ->where('status_teladan', true)
            ->exists();
 
        if (!$sudahKonfirmasi) {
            return back()->with('error', 'Supervisor belum mengkonfirmasi Top 5. Sertifikat belum dapat dicetak.');
        }
 
        $teladan = KonfirmasiTeladan::with(['mitra', 'konfirmator', 'periode'])
            ->where('id_periode', $periode->id_periode)
            ->where('status_teladan', true)
            ->orderBy('ranking_final')
            ->get();
 
        $hasilMap = HasilSmart::where('id_periode', $periode->id_periode)
            ->get()->keyBy('kode_mitra');
 
        // Ambil kriteria dan bobot sekali saja
        $kriteriaList = Kriteria::where('id_periode', $periode->id_periode)
            ->where('status_aktif', true)
            ->orderBy('urutan')
            ->get();
 
        $bobotMap = [];
        foreach ($kriteriaList as $k) {
            if ($k->masuk_ahp) {
                $ahp = AhpHasilKriteria::where('id_periode', $periode->id_periode)
                                        ->where('id_kriteria', $k->id_kriteria)
                                        ->first();
                $bobotMap[$k->kode] = $ahp ? (float) $ahp->bobot : 0;
            } else {
                $bobotMap[$k->kode] = (float) ($k->bobot_tetap ?? 0);
            }
        }
 
        // Bangun nomor sertifikat dan breakdown untuk masing-masing
        $sertifikatData = $teladan->map(function ($k) use ($periode, $hasilMap, $kriteriaList, $bobotMap) {
            $hs            = $hasilMap[$k->kode_mitra] ?? null;
            $detailUtility = $hs ? (json_decode($hs->detail_evaluasi, true) ?? []) : [];
            $detailRaw     = $hs ? (json_decode($hs->detail_raw, true) ?? []) : [];
 
            $breakdownKriteria = $kriteriaList->map(function ($kr) use ($detailUtility, $detailRaw, $bobotMap) {
                $utilityNilai  = isset($detailUtility[$kr->kode]) ? (float) $detailUtility[$kr->kode] : 0;
                $rawNilai      = $detailRaw[$kr->kode] ?? null;
                $bobot         = $bobotMap[$kr->kode] ?? 0;
                return [
                    'kode'          => $kr->kode,
                    'nama'          => $kr->nama,
                    'deskripsi'     => $kr->deskripsi,
                    'bobot'         => $bobot,
                    'utility'       => round($utilityNilai, 4),
                    'raw'           => $rawNilai,
                    'nilai_terbobot'=> round($utilityNilai * $bobot, 4),
                ];
            })->values()->toArray();
 
            return [
                'konfirmasi'        => $k,
                'hasilSmart'        => $hs,
                'nomorSertifikat'   => sprintf('AMS/%s/%02d/%s', $periode->tahun, $k->ranking_final, $k->mitra->kode_mitra),
                'breakdownKriteria' => $breakdownKriteria,
            ];
        });
 
        return view('admin.sertifikat.cetak-semua', compact('periode', 'sertifikatData'));
    }
}