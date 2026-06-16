<?php
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\Periode;
use App\Models\Usulan;
use App\Models\Kriteria;
use App\Models\AhpHasilKriteria;
use App\Models\NilaiKriteriaManual;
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
        
        return Excel::download(new ProsesSmartExport($periode->id_periode), $fileName);
    }
 
    public function hitung(Request $request)
    {
        $periode = Periode::where('status', 'aktif')->first();
 
        if (!$periode) return back()->with('error', 'Tidak ada periode aktif.');
 
        $sudahKonfirmasi = KonfirmasiTeladan::where('id_periode', $periode->id_periode)->exists();
        if ($sudahKonfirmasi) return back()->with('error', 'Perhitungan SMART tidak dapat dilakukan lagi. Supervisor telah mengkonfirmasi Top 5 Mitra Teladan.');
 
        $usulan = Usulan::with(['mitra', 'tim'])->where('id_periode', $periode->id_periode)->get()->unique('kode_mitra')->values();
 
        if ($usulan->isEmpty()) return back()->with('error', 'Belum ada kandidat yang diusulkan.');
 
        $kriteria = Kriteria::where('id_periode', $periode->id_periode)->where('status_aktif', true)->orderBy('urutan')->get();
 
        $bobotMap = []; $sumberBobot = [];
        foreach ($kriteria as $k) {
            if ($k->masuk_ahp) {
                $ahp = AhpHasilKriteria::where('id_periode', $periode->id_periode)->where('id_kriteria', $k->id_kriteria)->first();
                $bobotMap[$k->kode] = $ahp ? (float) $ahp->bobot : 0;
                $sumberBobot[$k->kode] = 'AHP';
            } else {
                $bobotMap[$k->kode] = (float) ($k->bobot_tetap ?? 0);
                $sumberBobot[$k->kode] = 'Tetap';
            }
        }
 
        // --- OPTIMASI: Bulk Fetch Data ---
        $kodeMitras = $usulan->pluck('kode_mitra')->toArray();
        $nilaiManualGrouped = NilaiKriteriaManual::where('id_periode', $periode->id_periode)->whereIn('kode_mitra', $kodeMitras)->get()->groupBy('kode_mitra');
        $allKms = DetailKegiatanMitra::whereIn('kode_mitra', $kodeMitras)
                    ->whereHas('kegiatan', fn($q) => $q->where('id_periode', $periode->id_periode))
                    ->get()
                    ->groupBy('kode_mitra');
 
        $rawNilai = [];
        foreach ($usulan as $u) {
            $nmGroup = $nilaiManualGrouped->get($u->kode_mitra) ?? collect();
 
            // SNAPSHOT: Simpan nama tim di sini agar riwayat tidak berubah jika tim diganti namanya di masa depan
            $row = [
                'kode_mitra' => $u->kode_mitra,
                'nama'       => $u->mitra->nama ?? 'Mitra Tidak Ditemukan',
                'nama_tim'   => $u->tim->nama_tim ?? '-', 
                'tahun_bergabung' => $u->mitra->tahun_bergabung ?? date('Y'),
            ];
 
            $kmGroup = $allKms->get($u->kode_mitra) ?? collect();
 
            foreach ($kriteria as $k) {
                if ($k->tipe_input === 'otomatis') {
                    $row[$k->kode] = $kmGroup->count();
                } elseif ($k->tipe_input === 'semi_otomatis') {
                    $c1vals = $kmGroup->map(fn($km) => $km->hitungC1())->filter(fn($v) => $v !== null);
                    $row[$k->kode] = $c1vals->isNotEmpty() ? round($c1vals->avg(), 2) : 0;
                } else {
                    $nilaiKriteriaIni = $nmGroup->where('id_kriteria', $k->id_kriteria);
                    $row[$k->kode] = $nilaiKriteriaIni->isNotEmpty() ? (float) round($nilaiKriteriaIni->avg('nilai'), 2) : 0;
                }
            }
            $rawNilai[$u->kode_mitra] = $row;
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
        foreach ($rawNilai as $kodeMitra => $row) {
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
 
            $hasil[$kodeMitra] = [
                'kode_mitra'  => $kodeMitra,
                'nama'        => $row['nama'] ?? 'Mitra Tidak Ditemukan',
                'nilai_akhir' => $nilaiAkhir,
                'utility'     => $utilityMap,
                'kontribusi'  => $kontribusi,
                'raw'         => $row,
            ];
        }
 
        $kriteriaOtomatis = $kriteria->where('tipe_input', 'otomatis')->first();
        $kodeOtomatis = $kriteriaOtomatis ? $kriteriaOtomatis->kode : 'C4';
 
        uasort($hasil, function($a, $b) use ($kodeOtomatis) {
            // 1. Urutkan berdasarkan nilai akhir (tertinggi)
            if (abs($b['nilai_akhir'] - $a['nilai_akhir']) > 0.000001) {
                return $b['nilai_akhir'] <=> $a['nilai_akhir'];
            }
            
            // 2. TIE-BREAKER 1: Jika nilai akhir sama, gunakan kriteria otomatis terbanyak
            $cOta = $a['raw'][$kodeOtomatis] ?? 0;
            $cOtb = $b['raw'][$kodeOtomatis] ?? 0;
            if ($cOta != $cOtb) {
                return $cOtb <=> $cOta;
            }
 
            // 3. TIE-BREAKER 2: Jika masih sama, gunakan Tahun Bergabung (Paling Lama/Senior)
            $tahunA = $a['raw']['tahun_bergabung'] ?? 9999;
            $tahunB = $b['raw']['tahun_bergabung'] ?? 9999;
            return $tahunA <=> $tahunB; // Makin kecil tahunnya, makin senior
        });
 
        $ranking = 1;
        foreach ($hasil as $kodeMitra => $h) {
            $hasil[$kodeMitra]['ranking'] = $ranking++;
        }
 
        HasilSmart::where('id_periode', $periode->id_periode)->delete();
 
        foreach ($hasil as $h) {
            HasilSmart::create([
                'id_periode'     => $periode->id_periode,
                'kode_mitra'     => $h['kode_mitra'],
                'nilai_akhir'    => $h['nilai_akhir'],
                'ranking'        => $h['ranking'],
                'detail_evaluasi'=> json_encode($h['utility']),
                'detail_raw'     => json_encode($h['raw']),
            ]);
        }
 
        // Bangun mapping Tim dari data usulan
        $timMap = Usulan::with('tim')
            ->where('id_periode', $periode->id_periode)
            ->get()
            ->groupBy('kode_mitra')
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
 
        // --- PELATUK NOTIFIKASI KE SUPERVISOR ---
        $supervisor = \App\Models\User::where('role', 'supervisor')->get();
        if ($supervisor->isNotEmpty()) {
            \Illuminate\Support\Facades\Notification::send($supervisor, new \App\Notifications\SmartSelesaiNotification($periode->tahun));
        }
 
        return redirect()->route('admin.smart.proses')->with('success', 'Perhitungan SMART berhasil! Data telah diperbarui.');
    }
 
    public function proses()
    {
        $proses = session('smart_proses');
        $periode = Periode::where('status', 'aktif')->first();
 
        $sudahKonfirmasi = $periode ? KonfirmasiTeladan::where('id_periode', $periode->id_periode)->exists() : false;
 
        if (!$proses) {
            if (!$periode) return redirect()->route('admin.ranking.index')->with('error', 'Tidak ada data proses. Silakan jalankan perhitungan SMART terlebih dahulu.');
 
            $hasil = HasilSmart::with('mitra')->where('id_periode', $periode->id_periode)->orderBy('ranking')->get();
            $kriteria = Kriteria::where('id_periode', $periode->id_periode)->where('status_aktif', true)->orderBy('urutan')->get();
 
            if ($hasil->isEmpty()) return redirect()->route('admin.monitoring.nilai')->with('error', 'Belum ada hasil SMART. Silakan hitung terlebih dahulu.');
 
            $rawNilai = []; $bobotMap = []; $sumberBobot = []; $hasilArr = []; $minMax = [];
 
            foreach ($kriteria as $k) {
                if ($k->masuk_ahp) {
                    $ahp = AhpHasilKriteria::where('id_periode', $periode->id_periode)->where('id_kriteria', $k->id_kriteria)->first();
                    $bobotMap[$k->kode] = $ahp ? (float) $ahp->bobot : 0;
                    $sumberBobot[$k->kode] = 'AHP';
                } else {
                    $bobotMap[$k->kode] = (float) ($k->bobot_tetap ?? 0);
                    $sumberBobot[$k->kode] = 'Tetap';
                }
            }
 
            $timMap = \App\Models\Usulan::with('tim')
                ->where('id_periode', $periode->id_periode)
                ->get()
                ->groupBy('kode_mitra')
                ->map(function ($group) {
                    return $group->pluck('tim.nama_tim')->filter()->unique()->values()->toArray();
                })->toArray();
 
            foreach ($hasil as $h) {
                $raw     = json_decode($h->detail_raw, true) ?? [];
                $utility = json_decode($h->detail_evaluasi, true) ?? [];
 
                $rawNilai[$h->kode_mitra] = array_merge([
                    'kode_mitra' => $h->kode_mitra,
                    'nama'       => $h->mitra->nama ?? 'Mitra Tidak Ditemukan', 
                ], $raw);
 
                $kontribusi = [];
                foreach ($kriteria as $k) {
                    $u = $utility[$k->kode] ?? 0;
                    $kontribusi[$k->kode] = ($bobotMap[$k->kode] ?? 0) * $u;
                }
 
                $hasilArr[$h->kode_mitra] = [
                    'kode_mitra'  => $h->kode_mitra,
                    'nama'        => $h->mitra->nama ?? 'Mitra Tidak Ditemukan',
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
 
        $kriteria = Kriteria::where('id_periode', $periode->id_periode)
                            ->where('status_aktif', true)
                            ->orderBy('urutan')->get();
 
        // Ambil hasil SMART terakhir sebagai basis data awal
        $hasil = HasilSmart::with('mitra')
                           ->where('id_periode', $periode->id_periode)
                           ->orderBy('ranking')
                           ->get();
 
        if ($hasil->isEmpty()) {
            return back()->with('error', 'Hasil SMART belum dihitung. Lakukan perhitungan dulu sebelum simulasi.');
        }
 
        // Ambil bobot saat ini (dari AHP atau Bobot Tetap)
        $bobotMap = [];
        foreach ($kriteria as $k) {
            if ($k->masuk_ahp) {
                $ahk = \App\Models\AhpHasilKriteria::where('id_periode', $periode->id_periode)
                                                ->where('id_kriteria', $k->id_kriteria)->first();
                $bobotMap[$k->kode] = $ahk ? (float) $ahk->bobot : 0;
            } else {
                $bobotMap[$k->kode] = (float) ($k->bobot_tetap ?? 0);
            }
        }
 
        // Siapkan data raw mitra untuk diolah di JS
        $mitraData = $hasil->map(function($h) {
            return [
                'id_mitra'   => $h->kode_mitra,
                'kode_mitra' => $h->kode_mitra,
                'nama'       => $h->mitra->nama ?? 'Mitra Tidak Ditemukan',
                'raw'        => json_decode($h->detail_raw, true),
                'utility'    => json_decode($h->detail_evaluasi, true), 
                'ranking_asli' => $h->ranking,
                'nilai_asli'   => (float) $h->nilai_akhir,
                'tahun_bergabung' => $h->mitra->tahun_bergabung ?? 2024,
            ];
        });
 
        return view('admin.smart.sensitivitas', compact('periode', 'kriteria', 'bobotMap', 'mitraData'));
    }
}