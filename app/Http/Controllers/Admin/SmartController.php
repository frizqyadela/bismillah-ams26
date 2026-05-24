<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Periode;
use App\Models\Usulan;
use App\Models\Kriteria;
use App\Models\AhpHasilKriteria;
use App\Models\PenilaianTeknis;
use App\Models\PenilaianAdministrasi;
use App\Models\DetailKegiatanMitra;
use App\Models\HasilSmart;
use App\Models\KonfirmasiTeladan;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ProsesSmartExport;

class SmartController extends Controller
{
    public function downloadProsesSmart(Request $request)
    {
        $id = $request->query('periode_id');
        $periode = $id ? Periode::find($id) : Periode::where('status', 'aktif')->first();
        
        if (!$periode) {
            return back()->with('error', 'Tidak ada periode aktif atau arsip tidak ditemukan.');
        }

        $fileName = 'Proses_Perhitungan_SMART_' . str_replace(' ', '_', $periode->nama_periode) . '.xlsx';
        
        return Excel::download(new ProsesSmartExport($periode->id), $fileName);
    }

    public function hitung(Request $request)
    {
        $periode = Periode::where('status', 'aktif')->first();

        if (!$periode) return back()->with('error', 'Tidak ada periode aktif.');

        $sudahKonfirmasi = KonfirmasiTeladan::where('id_periode', $periode->id)->exists();
        if ($sudahKonfirmasi) return back()->with('error', 'Perhitungan SMART tidak dapat dilakukan lagi. Supervisor telah mengkonfirmasi Top 5 Mitra Teladan.');

        $usulan = Usulan::with(['mitra', 'tim'])->where('id_periode', $periode->id)->get()->unique('id_mitra')->values();

        if ($usulan->isEmpty()) return back()->with('error', 'Belum ada kandidat yang diusulkan.');

        $kriteria = Kriteria::where('id_periode', $periode->id)->where('status_aktif', true)->orderBy('urutan')->get();

        $bobotMap = []; $sumberBobot = [];
        foreach ($kriteria as $k) {
            if ($k->masuk_ahp) {
                $ahp = AhpHasilKriteria::where('id_periode', $periode->id)->where('id_kriteria', $k->id)->first();
                $bobotMap[$k->kode] = $ahp ? (float) $ahp->bobot : 0;
                $sumberBobot[$k->kode] = 'AHP';
            } else {
                $bobotMap[$k->kode] = (float) ($k->bobot_tetap ?? 0);
                $sumberBobot[$k->kode] = 'Tetap';
            }
        }

        // --- OPTIMASI: Bulk Fetch Data ---
        $idMitras = $usulan->pluck('id_mitra')->toArray();
        $nilaiTeknis = PenilaianTeknis::where('id_periode', $periode->id)->whereIn('id_mitra', $idMitras)->get()->groupBy('id_mitra');
        $nilaiAdminGrouped  = PenilaianAdministrasi::where('id_periode', $periode->id)->whereIn('id_mitra', $idMitras)->get()->groupBy('id_mitra');
        $allKms = DetailKegiatanMitra::whereIn('id_mitra', $idMitras)
                    ->whereHas('kegiatan', fn($q) => $q->where('id_periode', $periode->id))
                    ->get()
                    ->groupBy('id_mitra');

        $rawNilai = [];
        foreach ($usulan as $u) {
            $ntGroup = $nilaiTeknis->get($u->id_mitra);
            $naGroup = $nilaiAdminGrouped->get($u->id_mitra);
            $c5Avg = $naGroup && $naGroup->isNotEmpty() ? round($naGroup->avg('c5'), 2) : 0;

            // SNAPSHOT: Simpan nama tim di sini agar riwayat tidak berubah jika tim diganti namanya di masa depan
            $row = [
                'id_mitra'   => $u->id_mitra,
                'nama'       => $u->mitra->nama ?? 'Mitra Tidak Ditemukan',
                'kode_mitra' => $u->mitra->kode_mitra ?? '-',
                'nama_tim'   => $u->tim->nama_tim ?? '-', 
                'tahun_bergabung' => $u->mitra->tahun_bergabung ?? date('Y'),
            ];

            $kmGroup = $allKms->get($u->id_mitra) ?? collect();

            foreach ($kriteria as $k) {
                $kodeKriteria = strtoupper(trim($k->kode));

                if ($kodeKriteria === 'C4') {
                    $row[$k->kode] = $kmGroup->count();
                } elseif ($kodeKriteria === 'C1') {
                    $c1vals = $kmGroup->map(fn($km) => $km->hitungC1())->filter(fn($v) => $v !== null);
                    $row[$k->kode] = $c1vals->isNotEmpty() ? round($c1vals->avg(), 2) : 0;
                } elseif ($kodeKriteria === 'C5') {
                    $row[$k->kode] = (float) $c5Avg;
                } else {
                    $col = strtolower($k->kode);
                    $row[$k->kode] = $ntGroup && $ntGroup->isNotEmpty() ? (float) round($ntGroup->avg($col), 2) : 0;
                }
            }
            $rawNilai[$u->id_mitra] = $row;
        }

        $minMax = [];
        foreach ($kriteria as $k) {
            $values = array_column($rawNilai, $k->kode);
            $minMax[$k->kode] = [
                'min' => count($values) > 0 ? min($values) : 0,
                'max' => count($values) > 0 ? max($values) : 0,
            ];
        }

        $hasil = [];
        foreach ($rawNilai as $idMitra => $row) {
            $nilaiAkhir = 0.0;
            $utilityMap = [];
            $kontribusi = [];

            foreach ($kriteria as $k) {
                $xi   = (float) ($row[$k->kode] ?? 0);
                $xmin = (float) $minMax[$k->kode]['min'];
                $xmax = (float) $minMax[$k->kode]['max'];
                $w    = (float) ($bobotMap[$k->kode] ?? 0);
                $tipe = $k->tipe_kriteria ?? 'benefit';

                // ANTI-CRASH: Proteksi pembagian dengan nol
                if (abs($xmax - $xmin) < 0.000001) {
                    $u = ($xmax == 0 && $tipe === 'benefit') ? 0.0 : 1.0;
                } elseif ($tipe === 'cost') {
                    $u = ($xmax - $xi) / ($xmax - $xmin);
                } else {
                    $u = ($xi - $xmin) / ($xmax - $xmin);
                }

                $utilityMap[$k->kode] = $u;
                $kontribusi[$k->kode] = $w * $u;
                $nilaiAkhir          += $w * $u;
            }

            $hasil[$idMitra] = [
                'id_mitra'    => $idMitra,
                'nama'        => $row['nama'] ?? 'Mitra Tidak Ditemukan',
                'kode_mitra'  => $row['kode_mitra'] ?? '-', 
                'nilai_akhir' => $nilaiAkhir,
                'utility'     => $utilityMap,
                'kontribusi'  => $kontribusi,
                'raw'         => $row,
            ];
        }

        uasort($hasil, function($a, $b) {
            // 1. Urutkan berdasarkan nilai akhir (tertinggi)
            if (abs($b['nilai_akhir'] - $a['nilai_akhir']) > 0.000001) {
                return $b['nilai_akhir'] <=> $a['nilai_akhir'];
            }
            
            // 2. TIE-BREAKER 1: Jika nilai akhir sama, gunakan C4 (Jumlah Kegiatan) terbanyak
            $c4a = $a['raw']['C4'] ?? 0;
            $c4b = $b['raw']['C4'] ?? 0;
            if ($c4a != $c4b) {
                return $c4b <=> $c4a;
            }

            // 3. TIE-BREAKER 2: Jika masih sama, gunakan Tahun Bergabung (Paling Lama/Senior)
            $tahunA = $a['raw']['tahun_bergabung'] ?? 9999;
            $tahunB = $b['raw']['tahun_bergabung'] ?? 9999;
            return $tahunA <=> $tahunB; // Makin kecil tahunnya, makin senior
        });

        $ranking = 1;
        foreach ($hasil as $idMitra => $h) {
            $hasil[$idMitra]['ranking'] = $ranking++;
        }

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

        // Bangun mapping Tim dari data usulan
        $timMap = Usulan::with('tim')
            ->where('id_periode', $periode->id)
            ->get()
            ->groupBy('id_mitra')
            ->map(function ($group) {
                return $group->pluck('tim.nama_tim')->filter()->unique()->values()->toArray();
            })->toArray();

        $prosesData = [
            'periode'        => $periode,
            'kriteria'       => $kriteria,
            'bobotMap'       => $bobotMap,
            'sumberBobot'    => $sumberBobot,
            'rawNilai'       => $rawNilai,
            'minMax'         => $minMax,
            'hasil'          => $hasil,
            'timMap'         => $timMap,
            'sudahKonfirmasi'=> false,
        ];

        session(['smart_proses' => $prosesData]);

        // ══════════════════════════════════════════════════════════
        // --- PELATUK NOTIFIKASI KE SUPERVISOR ---
        $supervisor = \App\Models\User::where('role', 'supervisor')->get();
        if ($supervisor->isNotEmpty()) {
            \Illuminate\Support\Facades\Notification::send($supervisor, new \App\Notifications\SmartSelesaiNotification($periode->tahun));
        }
        // ══════════════════════════════════════════════════════════

        return redirect()->route('admin.smart.proses')->with('success', 'Perhitungan SMART berhasil! Data telah diperbarui.');
    }

    public function proses()
    {
        $proses = session('smart_proses');
        $periode = Periode::where('status', 'aktif')->first();

        $sudahKonfirmasi = $periode ? KonfirmasiTeladan::where('id_periode', $periode->id)->exists() : false;

        if (!$proses) {
            if (!$periode) return redirect()->route('admin.ranking.index')->with('error', 'Tidak ada data proses. Silakan jalankan perhitungan SMART terlebih dahulu.');

            $hasil = HasilSmart::with('mitra')->where('id_periode', $periode->id)->orderBy('ranking')->get();
            $kriteria = Kriteria::where('id_periode', $periode->id)->where('status_aktif', true)->orderBy('urutan')->get();

            if ($hasil->isEmpty()) return redirect()->route('admin.monitoring.nilai')->with('error', 'Belum ada hasil SMART. Silakan hitung terlebih dahulu.');

            $rawNilai = []; $bobotMap = []; $sumberBobot = []; $hasilArr = []; $minMax = [];

            foreach ($kriteria as $k) {
                if ($k->masuk_ahp) {
                    $ahp = AhpHasilKriteria::where('id_periode', $periode->id)->where('id_kriteria', $k->id)->first();
                    $bobotMap[$k->kode] = $ahp ? (float) $ahp->bobot : 0;
                    $sumberBobot[$k->kode] = 'AHP';
                } else {
                    $bobotMap[$k->kode] = (float) ($k->bobot_tetap ?? 0);
                    $sumberBobot[$k->kode] = 'Tetap';
                }
            }

            $timMap = \App\Models\Usulan::with('tim')
                ->where('id_periode', $periode->id)
                ->get()
                ->groupBy('id_mitra')
                ->map(function ($group) {
                    return $group->pluck('tim.nama_tim')->filter()->unique()->values()->toArray();
                })->toArray();

            foreach ($hasil as $h) {
                $raw     = json_decode($h->detail_raw, true) ?? [];
                $utility = json_decode($h->detail_utility, true) ?? [];

                $rawNilai[$h->id_mitra] = array_merge([
                    'id_mitra'   => $h->id_mitra, 
                    'nama'       => $h->mitra->nama ?? 'Mitra Tidak Ditemukan', 
                    'kode_mitra' => $h->mitra->kode_mitra ?? '-'
                ], $raw);

                $kontribusi = [];
                foreach ($kriteria as $k) {
                    $u = $utility[$k->kode] ?? 0;
                    $kontribusi[$k->kode] = ($bobotMap[$k->kode] ?? 0) * $u;
                }

                $hasilArr[$h->id_mitra] = [
                    'id_mitra'    => $h->id_mitra,
                    'nama'        => $h->mitra->nama ?? 'Mitra Tidak Ditemukan',
                    'kode_mitra'  => $h->mitra->kode_mitra ?? '-',
                    'nilai_akhir' => (float) $h->nilai_akhir,
                    'utility'     => $utility,
                    'kontribusi'  => $kontribusi,
                    'raw'         => $raw,
                    'ranking'     => $h->ranking,
                ];
            }

            foreach ($kriteria as $k) {
                $values = array_column($rawNilai, $k->kode);
                $minMax[$k->kode] = [
                    'min' => count($values) > 0 ? min($values) : 0,
                    'max' => count($values) > 0 ? max($values) : 0,
                ];
            }

            $proses = compact('periode', 'kriteria', 'bobotMap', 'sumberBobot', 'rawNilai', 'minMax', 'timMap');
            $proses['hasil'] = $hasilArr;
        }

        $proses['sudahKonfirmasi'] = $sudahKonfirmasi;

        return view('admin.ranking.proses', $proses);
    }
    /**
     * Fitur Analisis Sensitivitas (Simulasi Ranking)
     * Bisa diakses oleh Admin & Supervisor
     */
    public function sensitivitas()
    {
        $periode = Periode::where('status', 'aktif')->first();
        if (!$periode) return back()->with('error', 'Tidak ada periode aktif.');

        $kriteria = Kriteria::where('id_periode', $periode->id)
                            ->where('status_aktif', true)
                            ->orderBy('urutan')->get();

        // Ambil hasil SMART terakhir sebagai basis data awal
        $hasil = HasilSmart::with('mitra')
                           ->where('id_periode', $periode->id)
                           ->orderBy('ranking')
                           ->get();

        if ($hasil->isEmpty()) {
            return back()->with('error', 'Hasil SMART belum dihitung. Lakukan perhitungan dulu sebelum simulasi.');
        }

        // Ambil bobot saat ini (dari AHP atau Bobot Tetap)
        $bobotMap = [];
        foreach ($kriteria as $k) {
            if ($k->masuk_ahp) {
                $ahk = \App\Models\AhpHasilKriteria::where('id_periode', $periode->id)
                                                ->where('id_kriteria', $k->id)->first();
                $bobotMap[$k->kode] = $ahk ? (float) $ahk->bobot : 0;
            } else {
                $bobotMap[$k->kode] = (float) ($k->bobot_tetap ?? 0);
            }
        }

        // Siapkan data raw mitra untuk diolah di JS
        $mitraData = $hasil->map(function($h) {
            return [
                'id_mitra'   => $h->id_mitra,
                'nama'       => $h->mitra->nama ?? 'Mitra Tidak Ditemukan',
                'kode_mitra' => $h->mitra->kode_mitra ?? '-',
                'raw'        => json_decode($h->detail_raw, true),
                'utility'    => json_decode($h->detail_utility, true), 
                'ranking_asli' => $h->ranking,
                'nilai_asli'   => (float) $h->nilai_akhir,
                'tahun_bergabung' => $h->mitra->tahun_bergabung ?? 2024,
            ];
        });

        return view('admin.smart.sensitivitas', compact('periode', 'kriteria', 'bobotMap', 'mitraData'));
    }
}