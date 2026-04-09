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
 
        $bobotMap = [];
        foreach ($kriteria as $k) {
            if ($k->masuk_ahp) {
                $ahp = AhpHasilKriteria::where('id_periode', $periode->id)
                                        ->where('id_kriteria', $k->id)
                                        ->first();
                $bobotMap[$k->kode] = $ahp ? $ahp->bobot : 0;
            } else {
                $bobotMap[$k->kode] = $k->bobot_tetap ?? 0;
            }
        }
 
        // ── 3. Kumpulkan nilai tiap kandidat ─────────────────────
        $nilaiTeknis = PenilaianTeknis::where('id_periode', $periode->id)
                                      ->get()->groupBy('id_mitra');

        $nilaiAdmin = PenilaianAdministrasi::where('id_periode', $periode->id)
                                           ->get()->keyBy('id_mitra');

        $rawNilai = [];
        foreach ($usulan as $u) {
            $nt = isset($nilaiTeknis[$u->id_mitra])
                ? $nilaiTeknis[$u->id_mitra]->first()
                : null;

            $na = $nilaiAdmin[$u->id_mitra] ?? null;

            $row = [
                'id_mitra' => $u->id_mitra,
                'nama'     => $u->mitra->nama,
            ];

            foreach ($kriteria as $k) {
                switch ($k->tipe_input) {
                    // Otomatis penuh: COUNT kegiatan_mitra (C4)
                    case 'otomatis':
                        $row[$k->kode] = KegiatanMitra::where('id_mitra', $u->id_mitra)
                            ->where('id_tim', $u->id_tim)
                            ->whereHas('kegiatan', fn($q) => $q->where('id_periode', $periode->id))
                            ->count();
                        break;

                    // Semi-otomatis: rata-rata hitungC1() dari deadline vs pengumpulan (C1)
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

                    // Manual keuangan: kolom di penilaian_administrasi (C5)
                    case 'manual_keuangan':
                        $col = strtolower($k->kode); // 'c5'
                        $row[$k->kode] = $na?->$col ?? 0;
                        break;

                    // Manual ketua tim: kolom di penilaian_teknis (C2, C3)
                    default:
                        $col = strtolower($k->kode); // 'c2', 'c3'
                        $row[$k->kode] = $nt?->$col ?? 0;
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
        $hasil = [];
        foreach ($rawNilai as $idMitra => $row) {
            $nilaiAkhir = 0;
            $utilityMap = [];
 
            foreach ($kriteria as $k) {
                $xi   = $row[$k->kode] ?? 0;
                $xmin = $minMax[$k->kode]['min'];
                $xmax = $minMax[$k->kode]['max'];
                $w    = $bobotMap[$k->kode] ?? 0;
                $tipe = $k->tipe_kriteria ?? 'benefit';
 
                // Hindari pembagian nol
                if ($xmax == $xmin) {
                    $u = 1;
                } elseif ($tipe === 'cost') {
                    $u = ($xmax - $xi) / ($xmax - $xmin);
                } else {
                    $u = ($xi - $xmin) / ($xmax - $xmin);
                }
 
                $utilityMap[$k->kode] = $u;
                $nilaiAkhir += $w * $u;
            }
 
            $hasil[$idMitra] = [
                'id_mitra'   => $idMitra,
                'nilai_akhir'=> $nilaiAkhir,
                'utility'    => $utilityMap,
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
        // Hapus hasil lama dulu
        HasilSmart::where('id_periode', $periode->id)->delete();
 
        foreach ($hasil as $h) {
            HasilSmart::create([
                'id_periode'  => $periode->id,
                'id_mitra'    => $h['id_mitra'],
                'nilai_akhir' => $h['nilai_akhir'],
                'ranking'     => $h['ranking'],
                'detail_utility' => json_encode($h['utility']),
                'detail_raw'     => json_encode($h['raw']),
            ]);
        }
 
        return redirect()->route('admin.ranking.index')
                         ->with('success', 'Perhitungan SMART berhasil! ' . count($hasil) . ' kandidat telah diranking.');
    }
}