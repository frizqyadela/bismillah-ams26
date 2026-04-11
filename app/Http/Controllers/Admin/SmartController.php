<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Periode;
use App\Models\Usulan;
use App\Models\Kriteria;
use App\Models\AhpHasilKriteria;
use App\Models\PenilaianTeknis;
use App\Models\PenilaianAdministrasi;
use App\Models\KegiatanMitra;
use App\Models\HasilSmart;
use Illuminate\Http\Request;

class SmartController extends Controller
{
    /**
     * Jalankan perhitungan SMART, simpan hasil, lalu tampilkan halaman proses.
     */
    public function hitung(Request $request)
    {
        $periode = Periode::where('status', 'aktif')->first();

        if (!$periode) {
            return back()->with('error', 'Tidak ada periode aktif.');
        }

        // ── 1. Ambil semua kandidat unik ─────────────────────────
        $usulan = Usulan::with(['mitra', 'tim'])
                        ->where('id_periode', $periode->id)
                        ->get()
                        ->unique('id_mitra')
                        ->values();

        if ($usulan->isEmpty()) {
            return back()->with('error', 'Belum ada kandidat yang diusulkan.');
        }

        // ── 2. Ambil kriteria dan bobot ───────────────────────────
        $kriteria = Kriteria::where('id_periode', $periode->id)
                            ->where('status_aktif', true)
                            ->orderBy('urutan')
                            ->get();

        $bobotMap   = [];
        $sumberBobot = []; // untuk ditampilkan di halaman proses
        foreach ($kriteria as $k) {
            if ($k->masuk_ahp) {
                $ahp = AhpHasilKriteria::where('id_periode', $periode->id)
                                        ->where('id_kriteria', $k->id)
                                        ->first();
                $bobotMap[$k->kode]    = $ahp ? (float) $ahp->bobot : 0;
                $sumberBobot[$k->kode] = 'AHP';
            } else {
                $bobotMap[$k->kode]    = (float) ($k->bobot_tetap ?? 0);
                $sumberBobot[$k->kode] = 'Tetap';
            }
        }

        // ── 3. Kumpulkan nilai mentah tiap kandidat ──────────────
        $nilaiTeknis = PenilaianTeknis::where('id_periode', $periode->id)
                                      ->get()->groupBy('id_mitra');

        $nilaiAdmin  = PenilaianAdministrasi::where('id_periode', $periode->id)
                                             ->get()->keyBy('id_mitra');

        // Map usulan: id_mitra → nama_tim (untuk ditampilkan)
        $timMap = [];
        foreach ($usulan as $u) {
            $timMap[$u->id_mitra] = $u->tim->nama_tim ?? '-';
        }

        $rawNilai = [];
        foreach ($usulan as $u) {
            $nt = isset($nilaiTeknis[$u->id_mitra])
                ? $nilaiTeknis[$u->id_mitra]->first()
                : null;

            $na = $nilaiAdmin[$u->id_mitra] ?? null;

            $row = [
                'id_mitra' => $u->id_mitra,
                'nama'     => $u->mitra->nama,
                'sobat_id' => $u->mitra->sobat_id,
            ];

            foreach ($kriteria as $k) {
                switch ($k->tipe_input) {
                    case 'otomatis':
                        $row[$k->kode] = KegiatanMitra::where('id_mitra', $u->id_mitra)
                            ->where('id_tim', $u->id_tim)
                            ->whereHas('kegiatan', fn($q) => $q->where('id_periode', $periode->id))
                            ->count();
                        break;

                    case 'semi_otomatis':
                        $kms = KegiatanMitra::where('id_mitra', $u->id_mitra)
                            ->where('id_tim', $u->id_tim)
                            ->whereHas('kegiatan', fn($q) => $q->where('id_periode', $periode->id))
                            ->get();
                        $c1vals = $kms->map(fn($km) => $km->hitungC1())
                                      ->filter(fn($v) => $v !== null);
                        $row[$k->kode] = $c1vals->isNotEmpty()
                            ? round($c1vals->avg(), 2)
                            : 0;
                        break;

                    case 'manual_keuangan':
                        $col = strtolower($k->kode);
                        $row[$k->kode] = (float) ($na?->$col ?? 0);
                        break;

                    default:
                        $col = strtolower($k->kode);
                        $row[$k->kode] = (float) ($nt?->$col ?? 0);
                        break;
                }
            }

            $rawNilai[$u->id_mitra] = $row;
        }

        // ── 4. Hitung min & max tiap kriteria ────────────────────
        $minMax = [];
        foreach ($kriteria as $k) {
            $values = array_column($rawNilai, $k->kode);
            $minMax[$k->kode] = [
                'min' => min($values),
                'max' => max($values),
            ];
        }

        // ── 5. Normalisasi utility & hitung nilai akhir ──────────
        // Akumulasi dilakukan dalam float penuh — TIDAK ada round() di tengah
        // agar hasil konsisten dengan perhitungan manual.
        $hasil = [];
        foreach ($rawNilai as $idMitra => $row) {
            $nilaiAkhir  = 0.0;
            $utilityMap  = [];
            $kontribusi  = []; // w × u tiap kriteria, untuk detail proses

            foreach ($kriteria as $k) {
                $xi   = (float) ($row[$k->kode] ?? 0);
                $xmin = (float) $minMax[$k->kode]['min'];
                $xmax = (float) $minMax[$k->kode]['max'];
                $w    = (float) ($bobotMap[$k->kode] ?? 0);
                $tipe = $k->tipe_kriteria ?? 'benefit';

                if ($xmax == $xmin) {
                    $u = 1.0;
                } elseif ($tipe === 'cost') {
                    $u = ($xmax - $xi) / ($xmax - $xmin);
                } else {
                    $u = ($xi - $xmin) / ($xmax - $xmin);
                }

                $utilityMap[$k->kode]  = $u;
                $kontribusi[$k->kode]  = $w * $u;
                $nilaiAkhir           += $w * $u;
            }

            $hasil[$idMitra] = [
                'id_mitra'   => $idMitra,
                'nama'       => $row['nama'],
                'sobat_id'   => $row['sobat_id'],
                'nilai_akhir'=> $nilaiAkhir,
                'utility'    => $utilityMap,
                'kontribusi' => $kontribusi,
                'raw'        => $row,
            ];
        }

        // ── 6. Urutkan dan beri ranking ───────────────────────────
        uasort($hasil, fn($a, $b) => $b['nilai_akhir'] <=> $a['nilai_akhir']);

        $ranking = 1;
        foreach ($hasil as $idMitra => $h) {
            $hasil[$idMitra]['ranking'] = $ranking++;
        }

        // ── 7. Simpan ke tabel hasil_smart ───────────────────────
        HasilSmart::where('id_periode', $periode->id)->delete();

        foreach ($hasil as $h) {
            HasilSmart::create([
                'id_periode'     => $periode->id,
                'id_mitra'       => $h['id_mitra'],
                'nilai_akhir'    => $h['nilai_akhir'],
                'ranking'        => $h['ranking'],
                'detail_utility' => json_encode($h['utility']),
                'detail_raw'     => json_encode($h['raw']),
            ]);
        }

        // ── 8. Kemas data proses untuk ditampilkan ───────────────
        $prosesData = [
            'periode'     => $periode,
            'kriteria'    => $kriteria,
            'bobotMap'    => $bobotMap,
            'sumberBobot' => $sumberBobot,
            'rawNilai'    => $rawNilai,
            'minMax'      => $minMax,
            'hasil'       => $hasil,
            'timMap'      => $timMap,
        ];

        // Simpan ke session agar bisa diakses oleh halaman GET
        session(['smart_proses' => $prosesData]);

        return redirect()->route('admin.smart.proses')
                         ->with('success', 'Perhitungan SMART berhasil! ' . count($hasil) . ' kandidat telah diranking.');
    }

    /**
     * Tampilkan halaman proses perhitungan SMART (tahap demi tahap).
     */
    public function proses()
    {
        $proses = session('smart_proses');

        // Jika tidak ada data proses di session, coba ambil dari DB
        if (!$proses) {
            $periode = Periode::where('status', 'aktif')->first();
            if (!$periode) {
                return redirect()->route('admin.ranking.index')
                                 ->with('error', 'Tidak ada data proses. Silakan jalankan perhitungan SMART terlebih dahulu.');
            }

            $hasil    = HasilSmart::with('mitra')->where('id_periode', $periode->id)->orderBy('ranking')->get();
            $kriteria = Kriteria::where('id_periode', $periode->id)->where('status_aktif', true)->orderBy('urutan')->get();

            if ($hasil->isEmpty()) {
                return redirect()->route('admin.monitoring.nilai')
                                 ->with('error', 'Belum ada hasil SMART. Silakan hitung terlebih dahulu.');
            }

            // Rekonstruksi dari DB
            $rawNilai   = [];
            $utilityAll = [];
            $bobotMap   = [];
            $sumberBobot = [];
            $timMap     = [];
            $hasilArr   = [];
            $minMax     = [];

            foreach ($kriteria as $k) {
                if ($k->masuk_ahp) {
                    $ahp = AhpHasilKriteria::where('id_periode', $periode->id)->where('id_kriteria', $k->id)->first();
                    $bobotMap[$k->kode]    = $ahp ? (float) $ahp->bobot : 0;
                    $sumberBobot[$k->kode] = 'AHP';
                } else {
                    $bobotMap[$k->kode]    = (float) ($k->bobot_tetap ?? 0);
                    $sumberBobot[$k->kode] = 'Tetap';
                }
            }

            foreach ($hasil as $h) {
                $raw     = json_decode($h->detail_raw, true) ?? [];
                $utility = json_decode($h->detail_utility, true) ?? [];

                $rawNilai[$h->id_mitra] = array_merge(['id_mitra' => $h->id_mitra, 'nama' => $h->mitra->nama, 'sobat_id' => $h->mitra->sobat_id], $raw);

                $kontribusi = [];
                foreach ($kriteria as $k) {
                    $u = $utility[$k->kode] ?? 0;
                    $kontribusi[$k->kode] = ($bobotMap[$k->kode] ?? 0) * $u;
                }

                $hasilArr[$h->id_mitra] = [
                    'id_mitra'    => $h->id_mitra,
                    'nama'        => $h->mitra->nama,
                    'sobat_id'    => $h->mitra->sobat_id,
                    'nilai_akhir' => (float) $h->nilai_akhir,
                    'utility'     => $utility,
                    'kontribusi'  => $kontribusi,
                    'raw'         => $raw,
                    'ranking'     => $h->ranking,
                ];

                $usulanRow = \App\Models\Usulan::with('tim')
                    ->where('id_periode', $periode->id)
                    ->where('id_mitra', $h->id_mitra)
                    ->first();
                $timMap[$h->id_mitra] = $usulanRow?->tim->nama_tim ?? '-';
            }

            // Rekonstruksi minMax dari rawNilai
            foreach ($kriteria as $k) {
                $values = array_column($rawNilai, $k->kode);
                $minMax[$k->kode] = ['min' => min($values), 'max' => max($values)];
            }

            $proses = compact('periode', 'kriteria', 'bobotMap', 'sumberBobot', 'rawNilai', 'minMax', 'timMap');
            $proses['hasil'] = $hasilArr;
        }

        return view('admin.ranking.proses', $proses);
    }
}