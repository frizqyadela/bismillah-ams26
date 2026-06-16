<?php
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\Periode;
use App\Models\Kriteria;
use App\Models\AhpMatriks;
use App\Models\AhpHasilKriteria;
use App\Models\AhpHasilPeriode;
use App\Models\FasePeriode;
use App\Models\HasilSmart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
 
class PeriodeController extends Controller
{
    // ── Daftar periode ──────────────────────────────────────────
    public function index()
    {
        // Tambahkan 'hasilSmart' di dalam array withCount
        $periodeList = Periode::withCount(['kriteria', 'kegiatan', 'hasilSmart']) 
                            ->orderBy('tahun', 'desc')
                            ->orderBy('nama_periode', 'desc')
                            ->get();
                            
        $adaPeriodeAktif = $periodeList->where('status', 'aktif')->isNotEmpty();
        return view('admin.periode.index', compact('periodeList', 'adaPeriodeAktif'));
    }
 
    // API untuk mendapatkan saran nama periode berdasarkan tahun
    public function getSaranNama(Request $request)
    {
        $tahun = $request->query('tahun', date('Y'));
        $existingCount = Periode::where('tahun', $tahun)->count();
        $saran = "AMS " . $tahun . ($existingCount > 0 ? "-" . ($existingCount + 1) : "");
        
        return response()->json(['saran' => $saran]);
    }
 
    // ── Langkah 1: Form buat periode baru ───────────────────────
    public function create()
    {
        // CEK: Apakah ada periode yang masih berstatus DRAFT?
        $draftPeriode = Periode::where('status', 'draft')->first();
        if ($draftPeriode) {
            return redirect()->route('admin.periode.index')
                             ->with('error', 'Gagal! Anda masih memiliki periode yang belum selesai dikonfigurasi ('.$draftPeriode->nama_periode.'). Selesaikan draft tersebut terlebih dahulu sebelum membuat periode baru.');
        }
 
        // Pastikan kita mengambil periode yang benar-benar punya kriteria AKTIF
        $periodeSebelumnya = Periode::whereHas('kriteria', function($q) {
                $q->where('status_aktif', true);
            })
            ->with(['kriteria' => function($q) {
                $q->where('status_aktif', true)->orderBy('urutan', 'asc');
            }])
            ->orderBy('tahun', 'desc')
            ->orderBy('id_periode', 'desc')
            ->first();
 
        // Penentuan Tahun Buku berdasarkan siklus 27 September
        $now = now();
        $tahunBuku = ($now->month > 9 || ($now->month == 9 && $now->day >= 27)) ? $now->year + 1 : $now->year;
        
        // Hitung batch untuk tahun ini
        $existingCount = Periode::where('tahun', $tahunBuku)->count();
        $saranNama = "AMS " . $tahunBuku . ($existingCount > 0 ? "-" . ($existingCount + 1) : "");
 
        return view('admin.periode.create', compact('tahunBuku', 'saranNama', 'periodeSebelumnya'));
    }
 
    // ── Simpan periode baru → redirect ke langkah 2 ─────────────
    public function store(Request $request)
    {
        $now = now();
        $tahunBuku = ($now->month > 9 || ($now->month == 9 && $now->day >= 27)) ? $now->year + 1 : $now->year;
 
        $existingCount = Periode::where('tahun', $request->tahun)->count();
        $urutanSeharusnya = "AMS " . $request->tahun . ($existingCount > 0 ? "-" . ($existingCount + 1) : "");
 
        $request->validate([
            'tahun'        => 'required|integer|in:' . $tahunBuku,
            'nama_periode' => [
                'required', 
                'string', 
                \Illuminate\Validation\Rule::unique('periode', 'nama_periode'),
                function ($attribute, $value, $fail) use ($urutanSeharusnya) {
                    if ($value !== $urutanSeharusnya) {
                        $fail('Nama periode tidak sesuai. Saran: ' . $urutanSeharusnya);
                    }
                }
            ],
        ], [
            'tahun.in'            => 'Sistem mengunci tahun periode ke ' . $tahunBuku . ' karena siklus baru dimulai setiap 27 September.',
            'nama_periode.unique' => 'Nama periode "'.$request->nama_periode.'" sudah ada di sistem.',
        ]);
 
        // CEK KEMBALI: Pastikan tidak ada draft saat menyimpan (guard backend)
        if (Periode::where('status', 'draft')->exists()) {
            return redirect()->route('admin.periode.index')
                             ->with('error', 'Gagal Simpan! Sistem mendeteksi ada draft periode lain yang sedang berjalan.');
        }
 
        $periode = Periode::create([
            'tahun'        => $request->tahun,
            'nama_periode' => $request->nama_periode,
            'status'       => 'draft',
            'id_admin'     => Auth::id(),
        ]);
 
        // Jika admin memilih untuk menyalin kriteria dari periode sebelumnya
        if ($request->salin_kriteria && $request->id_periode_asal) {
            
            // Ambil kriteria dari periode asal yang AKTIF, urutkan dari C1 s.d C5
            $kriteriaAsal = Kriteria::where('id_periode', $request->id_periode_asal)
                                    ->where('status_aktif', true)
                                    ->orderBy('urutan', 'asc')
                                    ->get();
 
            if ($kriteriaAsal->isNotEmpty()) {
                foreach ($kriteriaAsal as $k) {
                    Kriteria::create([
                        'id_periode'   => $periode->id_periode,
                        'kode'         => $k->kode,
                        'nama'         => $k->nama,
                        'deskripsi'    => $k->deskripsi,
                        'tipe_input'   => $k->tipe_input,
                        'tipe_kriteria'=> $k->tipe_kriteria,
                        'rubrik'       => $k->rubrik,
                        'pengurang_skor'=> $k->pengurang_skor,
                        'masuk_ahp'    => $k->masuk_ahp,
                        'bobot_tetap'  => $k->bobot_tetap,
                        'urutan'       => $k->urutan,
                        'status_aktif' => true,
                    ]);
                }
            }
 
            // Jika opsi salin ketua tim dicentang
            if ($request->salin_ketua_tim) {
                $pimpinanAsal = \App\Models\PimpinanTim::where('id_periode', $request->id_periode_asal)->get();
                foreach ($pimpinanAsal as $p) {
                    \App\Models\PimpinanTim::create([
                        'id_user'    => $p->id_user,
                        'id_tim'     => $p->id_tim,
                        'id_periode' => $periode->id_periode,
                    ]);
                }
            }
        }
 
        return redirect()->route('admin.periode.kriteria', $periode->id_periode)
                         ->with('success', 'Periode berhasil dibuat. Lanjutkan konfigurasi kriteria.');
    }
 
    // ── Langkah 2: Kelola kriteria ───────────────────────────────
    public function kriteria(Periode $periode)
    {
        $kriteria = Kriteria::where('id_periode', $periode->id_periode)->orderBy('urutan')->get();
 
        // Cek apakah fase 3 (pengusulan) atau fase 4 (penilaian) sudah dimulai
        $fase3 = FasePeriode::where('id_periode', $periode->id_periode)->where('fase', '3')->first();
        $fase4 = FasePeriode::where('id_periode', $periode->id_periode)->where('fase', '4')->first();
        $penilaianDimulai = ($fase3 && now()->gte($fase3->tanggal_buka))
                         || ($fase4 && now()->gte($fase4->tanggal_buka));
 
        // Untuk tombol Lihat Proses AHP
        $ahpValid = AhpHasilPeriode::where('id_periode', $periode->id_periode)
                                   ->where('status_valid', true)->exists();
 
        return view('admin.periode.kriteria', compact('periode', 'kriteria', 'penilaianDimulai', 'ahpValid'));
    }
 
    // ── Simpan kriteria baru ─────────────────────────────────────
    public function simpanKriteria(Request $request, Periode $periode)
    {
        $fase3 = FasePeriode::where('id_periode', $periode->id_periode)->where('fase', '3')->first();
        if ($fase3 && now()->gte($fase3->tanggal_buka)) {
            return back()->with('error', 'Akses Ditolak! Kriteria tidak dapat ditambah karena masa pengusulan & penilaian sudah dimulai.');
        }
 
        if (HasilSmart::where('id_periode', $periode->id_periode)->exists()) {
            return back()->with('error', 'Akses Ditolak! Kriteria tidak dapat ditambah karena perhitungan SMART sudah dilakukan.');
        }
 
        // --- DYNAMIC OVERRIDE FOR AUTOMATIC/SEMI-AUTOMATIC BASED ON NAME ---
        $namaLower = strtolower($request->nama);
        $isKetepatanWaktu = str_contains($namaLower, 'ketepatan waktu');
        $isJumlahKegiatan = str_contains($namaLower, 'jumlah kegiatan') || str_contains($namaLower, 'jumlah survei');
 
        if ($isKetepatanWaktu) {
            $request->merge(['tipe_input' => 'semi_otomatis']);
        } elseif ($isJumlahKegiatan) {
            $request->merge(['tipe_input' => 'otomatis']);
        } else {
            // Validasi agar selain kedua nama di atas, tipe input harus manual
            $request->validate([
                'tipe_input' => 'required|in:manual_ketua,manual_keuangan',
            ], [
                'tipe_input.in' => 'Tipe input kriteria kustom harus berupa Manual Ketua Tim atau Manual Keuangan.'
            ]);
        }
 
        $request->validate([
            'kode'          => 'required|string|max:5',
            'nama'          => 'required|string|max:100',
            'tipe_input'    => 'required|in:manual_ketua,manual_keuangan,otomatis,semi_otomatis',
            'tipe_kriteria' => 'required|in:benefit,cost',
            'masuk_ahp'     => 'required|boolean',
            'bobot_tetap'   => 'required_if:masuk_ahp,0|nullable|numeric|min:0|max:1',
        ], [
            'bobot_tetap.required_if' => 'Bobot tetap wajib diisi jika kriteria tidak dimasukkan ke dalam perhitungan AHP.'
        ]);
 
        // Cek duplikat kode
        if (Kriteria::where('id_periode', $periode->id_periode)->where('kode', $request->kode)->exists()) {
            return back()->with('error', 'Kode kriteria '.$request->kode.' sudah ada.');
        }
 
        $urutan = Kriteria::where('id_periode', $periode->id_periode)->max('urutan') + 1;
 
        Kriteria::create([
            'id_periode'    => $periode->id_periode,
            'kode'          => strtoupper($request->kode),
            'nama'          => $request->nama,
            'deskripsi'     => $request->deskripsi,
            'rubrik'        => $request->rubrik,
            'pengurang_skor'=> $request->pengurang_skor ?? 10,
            'tipe_input'    => $request->tipe_input,
            'tipe_kriteria' => $request->tipe_kriteria,
            'masuk_ahp'     => $request->masuk_ahp,
            'bobot_tetap'   => $request->masuk_ahp ? null : $request->bobot_tetap,
            'urutan'        => $urutan,
            'status_aktif'  => true,
        ]);
 
        return back()->with('success', 'Kriteria berhasil ditambahkan.');
    }
 
    // ── Update kriteria ─────────────────────────────────────────
    public function updateKriteria(Request $request, Periode $periode, Kriteria $kriteria)
    {
        $fase3 = FasePeriode::where('id_periode', $periode->id_periode)->where('fase', '3')->first();
        if ($fase3 && now()->gte($fase3->tanggal_buka)) {
            return back()->with('error', 'Akses Ditolak! Kriteria tidak dapat diubah karena masa pengusulan & penilaian sudah dimulai.');
        }
 
        if (HasilSmart::where('id_periode', $periode->id_periode)->exists()) {
            return back()->with('error', 'Akses Ditolak! Kriteria tidak dapat diubah karena perhitungan SMART sudah dilakukan.');
        }
 
        // --- DYNAMIC OVERRIDE FOR AUTOMATIC/SEMI-AUTOMATIC BASED ON NAME ---
        $namaLower = strtolower($request->nama);
        $isKetepatanWaktu = str_contains($namaLower, 'ketepatan waktu');
        $isJumlahKegiatan = str_contains($namaLower, 'jumlah kegiatan') || str_contains($namaLower, 'jumlah survei');
 
        if ($isKetepatanWaktu) {
            $request->merge(['tipe_input' => 'semi_otomatis']);
        } elseif ($isJumlahKegiatan) {
            $request->merge(['tipe_input' => 'otomatis']);
        } else {
            // Validasi agar selain kedua nama di atas, tipe input harus manual
            $request->validate([
                'tipe_input' => 'required|in:manual_ketua,manual_keuangan',
            ], [
                'tipe_input.in' => 'Tipe input kriteria kustom harus berupa Manual Ketua Tim atau Manual Keuangan.'
            ]);
        }
 
        $request->validate([
            'kode'          => 'required|string|max:5',
            'nama'          => 'required|string|max:100',
            'tipe_input'    => 'required|in:manual_ketua,manual_keuangan,otomatis,semi_otomatis',
            'tipe_kriteria' => 'required|in:benefit,cost',
            'masuk_ahp'     => 'required|boolean',
            'bobot_tetap'   => 'required_if:masuk_ahp,0|nullable|numeric|min:0|max:1',
        ], [
            'bobot_tetap.required_if' => 'Bobot tetap wajib diisi jika kriteria tidak dimasukkan ke dalam perhitungan AHP.'
        ]);
 
        // Cek duplikat kode (selain kriteria ini sendiri)
        if (Kriteria::where('id_periode', $periode->id_periode)
                    ->where('kode', $request->kode)
                    ->where('id_kriteria', '!=', $kriteria->id_kriteria)
                    ->exists()) {
            return back()->with('error', 'Kode kriteria '.$request->kode.' sudah ada.');
        }
 
        $kriteria->update([
            'kode'          => strtoupper($request->kode),
            'nama'          => $request->nama,
            'deskripsi'     => $request->deskripsi,
            'rubrik'        => $request->rubrik,
            'pengurang_skor'=> $request->pengurang_skor ?? 10,
            'tipe_input'    => $request->tipe_input,
            'tipe_kriteria' => $request->tipe_kriteria,
            'masuk_ahp'     => $request->masuk_ahp,
            'bobot_tetap'   => $request->masuk_ahp ? null : $request->bobot_tetap,
        ]);
 
        return back()->with('success', 'Kriteria berhasil diperbarui.');
    }
 
    // ── Hapus kriteria ───────────────────────────────────────────
    public function hapusKriteria(Periode $periode, Kriteria $kriteria)
    {
        $fase3 = FasePeriode::where('id_periode', $periode->id_periode)->where('fase', '3')->first();
        if ($fase3 && now()->gte($fase3->tanggal_buka)) {
            return back()->with('error', 'Akses Ditolak! Kriteria tidak dapat dihapus karena masa pengusulan & penilaian sudah dimulai.');
        }
 
        // 1. CEK: Apakah perhitungan SMART sudah dilakukan untuk periode ini?
        if (\App\Models\HasilSmart::where('id_periode', $periode->id_periode)->exists()) {
            return back()->with('error', 'Gagal Hapus! Kriteria tidak bisa dihapus karena perhitungan SMART sudah dilakukan. Silakan reset data periode terlebih dahulu.');
        }
 
        // 2. CEK: Apakah kriteria ini sudah pernah dimasukkan ke perbandingan AHP?
        $sudahAdaAhp = \App\Models\AhpMatriks::where('id_kriteria_1', $kriteria->id_kriteria)
                                            ->orWhere('id_kriteria_2', $kriteria->id_kriteria)
                                            ->exists();
        
        if ($sudahAdaAhp) {
            return back()->with('error', 'Gagal Hapus! Kriteria ini sudah memiliki nilai perbandingan AHP. Silakan reset bobot AHP terlebih dahulu.');
        }
 
        // 3. Eksekusi hapus jika lolos pengecekan
        $kriteria->delete();
        return back()->with('success', 'Kriteria berhasil dihapus.');
    }
 
    // ── Langkah 3: Form AHP (Gembok Backend) ─────────────────────
    public function ahp(Periode $periode)
    {
        // Gembok Backend: Jika SMART sudah dihitung, blokir akses total ke halaman input AHP
        if (\App\Models\HasilSmart::where('id_periode', $periode->id_periode)->exists()) {
            return redirect()->route('admin.periode.index')
                             ->with('error', 'Akses Ditolak! Perhitungan SMART sudah dilakukan. Pengaturan bobot AHP tidak dapat diakses.');
        }
 
        // Gembok kelengkapan Kriteria (Wajib >= 2)
        $totalKriteria = Kriteria::where('id_periode', $periode->id_periode)->count();
        if ($totalKriteria < 2) {
            return redirect()->route('admin.periode.kriteria', $periode->id_periode)
                             ->with('error', 'Akses Ditolak! Anda baru memasukkan ' . $totalKriteria . ' kriteria. Sistem mewajibkan minimal 2 kriteria sebelum lanjut ke perbandingan AHP.');
        }
 
        // Gembok Kriteria Wajib (Semi-otomatis & Otomatis)
        $hasSemiOtomatis = Kriteria::where('id_periode', $periode->id_periode)->where('status_aktif', true)->where('tipe_input', 'semi_otomatis')->exists();
        $hasOtomatis = Kriteria::where('id_periode', $periode->id_periode)->where('status_aktif', true)->where('tipe_input', 'otomatis')->exists();
        if (!$hasSemiOtomatis || !$hasOtomatis) {
            return redirect()->route('admin.periode.kriteria', $periode->id_periode)
                             ->with('error', 'Akses Ditolak! Sistem mewajibkan minimal terdapat 1 kriteria bertipe Semi-otomatis (Ketepatan Waktu) dan 1 kriteria bertipe Otomatis penuh (Jumlah Kegiatan/Survei) untuk menjamin validitas perhitungan evaluasi SMART.');
        }
 
        $kriteria = Kriteria::where('id_periode', $periode->id_periode)
                            ->where('masuk_ahp', true)
                            ->where('status_aktif', true)
                            ->orderBy('urutan')
                            ->get();
 
        if ($kriteria->count() < 2) {
            return redirect()->route('admin.periode.kriteria', $periode->id_periode)
                             ->with('error', 'Minimal 2 kriteria yang masuk AHP diperlukan.');
        }
 
        // Ambil nilai matriks yang sudah ada
        $matriks = AhpMatriks::where('id_periode', $periode->id_periode)->get()
                             ->keyBy(fn($m) => $m->id_kriteria_1.'_'.$m->id_kriteria_2);
 
        // Hasil AHP jika sudah dihitung
        $hasilPeriode = AhpHasilPeriode::where('id_periode', $periode->id_periode)->first();
        $hasilKriteria = AhpHasilKriteria::where('id_periode', $periode->id_periode)->get()
                                         ->keyBy('id_kriteria');
 
        return view('admin.periode.ahp', compact(
            'periode', 'kriteria', 'matriks', 'hasilPeriode', 'hasilKriteria'
        ));
    }
 
    // ── Hitung AHP ──────────────────────────────────────────────
    public function hitungAhp(Request $request, Periode $periode)
    {
        if (HasilSmart::where('id_periode', $periode->id_periode)->exists()) {
            return redirect()->route('admin.kriteria.index')
                ->with('error', 'Bobot AHP tidak dapat diubah karena perhitungan SMART sudah dilakukan.');
        }
 
        // Gembok kelengkapan Kriteria (Wajib >= 2)
        $totalKriteria = Kriteria::where('id_periode', $periode->id_periode)->count();
        if ($totalKriteria < 2) {
            return redirect()->route('admin.periode.kriteria', $periode->id_periode)
                             ->with('error', 'Gagal! Anda baru memasukkan ' . $totalKriteria . ' kriteria. Sistem mewajibkan minimal 2 kriteria sebelum menghitung bobot AHP.');
        }
 
        // Gembok Kriteria Wajib (Semi-otomatis & Otomatis)
        $hasSemiOtomatis = Kriteria::where('id_periode', $periode->id_periode)->where('status_aktif', true)->where('tipe_input', 'semi_otomatis')->exists();
        $hasOtomatis = Kriteria::where('id_periode', $periode->id_periode)->where('status_aktif', true)->where('tipe_input', 'otomatis')->exists();
        if (!$hasSemiOtomatis || !$hasOtomatis) {
            return redirect()->route('admin.periode.kriteria', $periode->id_periode)
                             ->with('error', 'Gagal! Sistem mewajibkan minimal terdapat 1 kriteria bertipe Semi-otomatis (Ketepatan Waktu) dan 1 kriteria bertipe Otomatis penuh (Jumlah Kegiatan/Survei) sebelum menghitung bobot AHP.');
        }
 
        $kriteria = Kriteria::where('id_periode', $periode->id_periode)
                            ->where('masuk_ahp', true)
                            ->where('status_aktif', true)
                            ->orderBy('urutan')
                            ->get();
 
        $n = $kriteria->count();
        $ids = $kriteria->pluck('id_kriteria')->toArray();
 
        // Simpan nilai matriks (Tetap disimpan agar Admin tidak perlu input ulang dari awal jika salah)
        AhpMatriks::where('id_periode', $periode->id_periode)->delete();
 
        $matriksNilai = [];
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                if ($i === $j) {
                    $matriksNilai[$i][$j] = 1;
                } elseif ($i < $j) {
                    $key = 'nilai_'.$ids[$i].'_'.$ids[$j];
                    $val = floatval($request->input($key, 1));
                    $matriksNilai[$i][$j] = $val;
                    $matriksNilai[$j][$i] = 1 / $val;
 
                    AhpMatriks::create([
                        'id_periode'    => $periode->id_periode,
                        'id_kriteria_1' => $ids[$i],
                        'id_kriteria_2' => $ids[$j],
                        'nilai'         => $val,
                    ]);
                }
            }
        }
 
        // Hitung jumlah kolom
        $sumKolom = array_fill(0, $n, 0);
        for ($j = 0; $j < $n; $j++) {
            for ($i = 0; $i < $n; $i++) {
                $sumKolom[$j] += $matriksNilai[$i][$j];
            }
        }
 
        // Normalisasi & hitung bobot
        $bobot = array_fill(0, $n, 0);
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $bobot[$i] += $matriksNilai[$i][$j] / $sumKolom[$j];
            }
            $bobot[$i] /= $n;
        }
 
        // Hitung lambda max
        $lambdaMax = 0;
        for ($i = 0; $i < $n; $i++) {
            $sumBaris = 0;
            for ($j = 0; $j < $n; $j++) {
                $sumBaris += $matriksNilai[$i][$j] * $bobot[$j];
            }
            // ANTI-CRASH: Cek jika bobot > 0 untuk menghindari Division by Zero
            $lambdaMax += $bobot[$i] > 0 ? ($sumBaris / $bobot[$i]) : 0;
        }
        $lambdaMax /= $n;
 
        // CI dan CR
        $ci = ($lambdaMax - $n) / ($n - 1);
        $riTable = [0, 0, 0, 0.52, 0.89, 1.11, 1.25, 1.35, 1.40, 1.45, 1.49];
        $ri = $riTable[$n] ?? 1.49;
        $cr = $ri > 0 ? $ci / $ri : 0;
        $valid = $cr <= 0.10;
 
        // ─── GUARD BACKEND AHP (CRITICAL) ──────────────────────────
        // Jika CR > 0.10, LANGSUNG DITOLAK. Jangan simpan ke hasil!
        if (!$valid) {
            // Hapus hasil AHP sebelumnya (jika ada) agar sistem kembali terkunci (tidak valid)
            AhpHasilKriteria::where('id_periode', $periode->id_periode)->delete();
            AhpHasilPeriode::where('id_periode', $periode->id_periode)->delete();
            
            return redirect()->route('admin.periode.ahp', $periode->id_periode)
                             ->with('error', 'Gagal menyimpan! Rasio Konsistensi (CR) = '.round($cr, 3).' (> 0.10). Sesuai teori AHP, bobot tidak logis/tidak valid dan ditolak oleh sistem. Silakan sesuaikan kembali!');
        }
        // ───────────────────────────────────────────────────────────
        
        // Simpan hasil HANYA JIKA lolos pengecekan validasi di atas
        AhpHasilKriteria::where('id_periode', $periode->id_periode)->delete();
        AhpHasilPeriode::where('id_periode', $periode->id_periode)->delete();
 
        // Hitung total bobot tetap dari kriteria yang tidak masuk AHP
        $bobotTetapTotal = \App\Models\Kriteria::where('id_periode', $periode->id_periode)
                                                ->where('masuk_ahp', false)
                                                ->where('status_aktif', true)
                                                ->sum('bobot_tetap');
 
        // Sisa bobot untuk kriteria AHP = 1 - total bobot tetap
        $sisaBobot = 1 - $bobotTetapTotal;
 
        foreach ($ids as $idx => $id) {
            AhpHasilKriteria::create([
                'id_periode'  => $periode->id_periode,
                'id_kriteria' => $id,
                'bobot'       => $bobot[$idx] * $sisaBobot,
            ]);
        }
 
        AhpHasilPeriode::create([
            'id_periode'   => $periode->id_periode,
            'lambda_max'   => $lambdaMax,
            'ci'           => $ci,
            'cr'           => $cr,
            'status_valid' => true,
        ]);
 
        return redirect()->route('admin.periode.ahp', $periode->id_periode)
                        ->with('success', 'Bobot AHP valid dan berhasil disimpan! CR = '.round($cr, 4).' ≤ 0.10 ✓ Klik "Lanjut ke Jadwal" untuk meneruskan.');
    }
 
    // ── Langkah 4: Jadwal fase ───────────────────────────────────
    public function jadwal(Periode $periode)
    {
        $fase = FasePeriode::where('id_periode', $periode->id_periode)->get()->keyBy('fase');
        $ahpValid = AhpHasilPeriode::where('id_periode', $periode->id_periode)
                                   ->where('status_valid', true)->exists();
 
        if (!$ahpValid) {
            return redirect()->route('admin.periode.ahp', $periode->id_periode)
                             ->with('error', 'Selesaikan konfigurasi AHP terlebih dahulu.');
        }
 
        $smartDihitung = HasilSmart::where('id_periode', $periode->id_periode)->exists();
 
        return view('admin.periode.jadwal', compact('periode', 'fase', 'smartDihitung'));
    }
 
    // ── Simpan jadwal & aktifkan ────────────────────────────────
    public function simpanJadwal(Request $request, Periode $periode)
    {
        // PRIORITAS 1: Cek status selesai
        if ($periode->status === 'selesai') {
            return redirect()->route('admin.periode.index')
                             ->with('error', 'Gagal! Periode ' . $periode->nama_periode . ' telah ditutup. Jadwal tidak dapat diubah lagi.');
        }
 
        // PRIORITAS 2: Cek perhitungan SMART
        if (HasilSmart::where('id_periode', $periode->id_periode)->exists()) {
            return redirect()->route('admin.periode.jadwal', $periode->id_periode)
                ->with('error', 'Jadwal tidak dapat diubah karena perhitungan SMART sudah dilakukan.');
        }
 
        // PRIORITAS 3: Cek Ketersediaan Data Master Mitra (Wajib >= 5)
        $jumlahMitra = \App\Models\Mitra::where('status_aktif', true)->count();
        if ($jumlahMitra < 5) {
            return redirect()->route('admin.periode.jadwal', $periode->id_periode)
                             ->with('error', 'Gagal mengatur jadwal! Sistem mewajibkan minimal 5 Mitra aktif untuk bisa dinominasikan. Saat ini hanya ada ' . $jumlahMitra . ' mitra. Silakan tambah data di menu Data Mitra terlebih dahulu.');
        }
 
        $year = $periode->tahun;
        $prevYear = $year - 1;
        $startYear = "$prevYear-09-27";
        $endYear = "$year-09-26";
 
        $request->validate([
            'fase2_buka'   => "required|date|after_or_equal:$startYear|before_or_equal:$endYear",
            'fase3_buka'   => "required|date|after:fase2_buka|before_or_equal:$endYear",
            'fase3_tutup'  => "required|date|after:fase3_buka|before_or_equal:$endYear",
            'fase4_tutup'  => "required|date|after:fase3_tutup|before_or_equal:$endYear",
        ], [
            'fase2_buka.after_or_equal'  => "Tanggal buka Fase 2 tidak boleh sebelum 27 September tahun $prevYear.",
            'fase2_buka.before_or_equal' => "Tanggal buka Fase 2 tidak boleh setelah 26 September tahun $year.",
            'fase3_buka.after'           => 'Fase 3 harus dibuka setelah Fase 2.',
            'fase3_buka.before_or_equal' => "Tanggal buka Fase 3 tidak boleh setelah 26 September tahun $year.",
            'fase3_tutup.after'          => 'Fase 3 ditutup harus setelah Fase 3 dibuka.',
            'fase3_tutup.before_or_equal'=> "Tanggal tutup Fase 3 tidak boleh setelah 26 September tahun $year.",
            'fase4_tutup.after'          => 'Fase 4 ditutup harus setelah Fase 3 ditutup.',
            'fase4_tutup.before_or_equal'=> "Tanggal tutup Fase 4 tidak boleh setelah 26 September tahun $year.",
        ]);
 
        FasePeriode::where('id_periode', $periode->id_periode)->delete();
 
        // Fase 2
        FasePeriode::create([
            'id_periode'    => $periode->id_periode,
            'fase'          => '2',
            'tanggal_buka'  => $request->fase2_buka,
            'tanggal_tutup' => $request->fase3_buka,
            'status'        => 'belum',
        ]);
 
        // Fase 3
        FasePeriode::create([
            'id_periode'    => $periode->id_periode,
            'fase'          => '3',
            'tanggal_buka'  => $request->fase3_buka,
            'tanggal_tutup' => $request->fase3_tutup,
            'status'        => 'belum',
        ]);
 
        // Fase 4
        FasePeriode::create([
            'id_periode'    => $periode->id_periode,
            'fase'          => '4',
            'tanggal_buka'  => $request->fase3_tutup,
            'tanggal_tutup' => $request->fase4_tutup,
            'status'        => 'belum',
        ]);
 
        // Aktifkan periode
        Periode::where('status', 'aktif')->update(['status' => 'selesai']);
        $periode->update(['status' => 'aktif']);
 
        // --- TAMBAHKAN FITUR NOTIFIKASI OTOMATIS DI SINI ---
        $targetUsers = \App\Models\User::whereIn('role', ['ketua_tim', 'tim_keuangan'])->get();
        if ($targetUsers->isNotEmpty()) {
            \Illuminate\Support\Facades\Notification::send($targetUsers, new \App\Notifications\FaseBaruNotification($periode->nama_periode));
        }
 
        return redirect()->route('admin.periode.index')
                         ->with('success', 'Periode '.$periode->nama_periode.' berhasil diaktifkan!');
    }
 
    // ── Proses AHP (halaman detail perhitungan) ──────────────────
    public function prosesAhp(Periode $periode)
    {
        $kriteria = Kriteria::where('id_periode', $periode->id_periode)
                            ->where('masuk_ahp', true)
                            ->where('status_aktif', true)
                            ->orderBy('urutan')
                            ->get();
 
        $hasilPeriode  = AhpHasilPeriode::where('id_periode', $periode->id_periode)->first();
        $hasilKriteria = AhpHasilKriteria::where('id_periode', $periode->id_periode)
                                          ->get()->keyBy('id_kriteria');
 
        if (!$hasilPeriode) {
            return redirect()->route('admin.periode.ahp', $periode->id_periode)
                             ->with('error', 'Belum ada hasil AHP. Silakan hitung terlebih dahulu.');
        }
 
        $n   = $kriteria->count();
        $ids = $kriteria->pluck('id_kriteria')->toArray();
 
        // ── Rekonstruksi matriks penuh dari DB ───────────────────
        $matriksDb = AhpMatriks::where('id_periode', $periode->id_periode)->get()
                               ->keyBy(fn($m) => $m->id_kriteria_1.'_'.$m->id_kriteria_2);
 
        $matriks = [];
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                if ($i === $j) {
                    $matriks[$i][$j] = 1.0;
                } elseif ($i < $j) {
                    $key = $ids[$i].'_'.$ids[$j];
                    $matriks[$i][$j] = isset($matriksDb[$key]) ? (float) $matriksDb[$key]->nilai : 1.0;
                    $matriks[$j][$i] = 1 / $matriks[$i][$j];
                }
            }
        }
 
        // ── Jumlah kolom ─────────────────────────────────────────
        $sumKolom = array_fill(0, $n, 0.0);
        for ($j = 0; $j < $n; $j++) {
            for ($i = 0; $i < $n; $i++) {
                $sumKolom[$j] += $matriks[$i][$j];
            }
        }
 
        // ── Matriks ternormalisasi ────────────────────────────────
        $matriksNorm = [];
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $matriksNorm[$i][$j] = $matriks[$i][$j] / $sumKolom[$j];
            }
        }
 
        // ── Bobot prioritas (rata-rata baris normalisasi) ─────────
        $bobotAhp = [];
        for ($i = 0; $i < $n; $i++) {
            $bobotAhp[$i] = array_sum($matriksNorm[$i]) / $n;
        }
 
        // ── Weighted Sum Vector & λ per baris ────────────────────
        $weightedSum = array_fill(0, $n, 0.0);
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $weightedSum[$i] += $matriks[$i][$j] * $bobotAhp[$j];
            }
        }
 
        $lambdaPerBaris = [];
        for ($i = 0; $i < $n; $i++) {
            $lambdaPerBaris[$i] = $bobotAhp[$i] > 0 ? $weightedSum[$i] / $bobotAhp[$i] : 0;
        }
 
        // ── Bobot tetap (kriteria non-AHP) ───────────────────────
        $bobotTetapTotal = Kriteria::where('id_periode', $periode->id_periode)
                                   ->where('masuk_ahp', false)
                                   ->where('status_aktif', true)
                                   ->sum('bobot_tetap');
        $sisaBobot = 1 - $bobotTetapTotal;
 
        // ── Bobot final (setelah dikalikan sisa bobot) ────────────
        $bobotFinal = [];
        foreach ($ids as $idx => $id) {
            $bobotFinal[$id] = $bobotAhp[$idx] * $sisaBobot;
        }
 
        // ── RI Table ─────────────────────────────────────────────
        $riTable = [0, 0, 0, 0.52, 0.89, 1.11, 1.25, 1.35, 1.40, 1.45, 1.49];
        $ri      = $riTable[$n] ?? 1.49;
 
        return view('admin.periode.proses-ahp', compact(
            'periode', 'kriteria', 'hasilPeriode', 'hasilKriteria',
            'n', 'ids', 'matriks', 'sumKolom',
            'matriksNorm', 'bobotAhp',
            'weightedSum', 'lambdaPerBaris',
            'bobotTetapTotal', 'sisaBobot', 'bobotFinal',
            'ri', 'riTable'
        ));
    }
 
    // ── Hapus periode ────────────────────────────────────────────
    public function destroy(Periode $periode)
    {
        if ($periode->status === 'aktif' || $periode->status === 'selesai') {
            return redirect()->route('admin.periode.index')
                             ->with('error', 'Gagal Hapus! Periode aktif atau yang sudah selesai tidak bisa dihapus demi menjaga riwayat data.');
        }
        $periode->delete();
        return redirect()->route('admin.periode.index')
                         ->with('success', 'Periode berhasil dihapus.');
    }
 
    // ── Edit Jadwal/Fase (Halaman Form) ──────────────────────────
    public function edit(Periode $periode)
    {
        // PRIORITAS 1: Cek status selesai
        if ($periode->status === 'selesai') {
            return redirect()->route('admin.periode.index')
                             ->with('error', 'Gagal! Periode ' . $periode->nama_periode . ' telah ditutup. Jadwal tidak dapat diubah lagi.');
        }
 
        // PRIORITAS 2: Cek perhitungan SMART
        $smartSudahDihitung = \App\Models\HasilSmart::where('id_periode', $periode->id_periode)->exists();
        
        if ($smartSudahDihitung) {
            return redirect()->route('admin.periode.index')
                             ->with('error', 'Jadwal Terkunci! Selesaikan atau Reset perhitungan SMART terlebih dahulu jika ingin mengubah jadwal.');
        }
 
        $fase = FasePeriode::where('id_periode', $periode->id_periode)->get()->keyBy('fase');
        return view('admin.periode.edit', compact('periode', 'fase'));
    }
 
    // ── Update Jadwal/Fase (Proses Simpan) ───────────────────────
    public function update(Request $request, Periode $periode)
    {
        // PRIORITAS 1: Cek status selesai
        if ($periode->status === 'selesai') {
            return redirect()->route('admin.periode.index')
                             ->with('error', 'Gagal menyimpan! Periode ' . $periode->nama_periode . ' telah ditutup secara permanen.');
        }
 
        // PRIORITAS 2: Cek perhitungan SMART
        $smartSudahDihitung = \App\Models\HasilSmart::where('id_periode', $periode->id_periode)->exists();
        
        if ($smartSudahDihitung) {
            return redirect()->route('admin.periode.index')
                             ->with('error', '🔒 Gagal menyimpan: Jadwal telah dikunci permanen oleh sistem karena telah memasuki tahap perhitungan (SMART).');
        }
 
        // PRIORITAS 3: Cek Ketersediaan Data Master Mitra (Wajib >= 5)
        $jumlahMitra = \App\Models\Mitra::where('status_aktif', true)->count();
        if ($jumlahMitra < 5) {
            return redirect()->back()
                             ->with('error', 'Gagal mengatur jadwal! Sistem mewajibkan minimal 5 Mitra aktif untuk bisa dinominasikan. Saat ini hanya ada ' . $jumlahMitra . ' mitra. Silakan tambah data di menu Data Mitra terlebih dahulu.');
        }
 
        $year = $periode->tahun;
        $prevYear = $year - 1;
        $startYear = "$prevYear-09-27";
        $endYear = "$year-09-26";
 
        $request->validate([
            'fase2_buka'  => "required|date|after_or_equal:$startYear|before_or_equal:$endYear",
            'fase3_buka'  => "required|date|after:fase2_buka|before_or_equal:$endYear",
            'fase3_tutup' => "required|date|after:fase3_buka|before_or_equal:$endYear",
            'fase4_tutup' => "required|date|after:fase3_tutup|before_or_equal:$endYear",
        ], [
            'fase2_buka.after_or_equal'  => "Tanggal buka Fase 2 tidak boleh sebelum 27 September tahun $prevYear.",
            'fase2_buka.before_or_equal' => "Tanggal buka Fase 2 tidak boleh setelah 26 September tahun $year.",
            'fase3_buka.after'           => 'Fase 3 harus dibuka setelah Fase 2.',
            'fase3_buka.before_or_equal' => "Tanggal buka Fase 3 tidak boleh setelah 26 September tahun $year.",
            'fase3_tutup.after'          => 'Fase 3 ditutup harus setelah Fase 3 dibuka.',
            'fase3_tutup.before_or_equal'=> "Tanggal tutup Fase 3 tidak boleh setelah 26 September tahun $year.",
            'fase4_tutup.after'          => 'Fase 4 ditutup harus setelah Fase 3 ditutup.',
            'fase4_tutup.before_or_equal'=> "Tanggal tutup Fase 4 tidak boleh setelah 26 September tahun $year.",
        ]);
 
        FasePeriode::where('id_periode', $periode->id_periode)->delete();
 
        FasePeriode::create([
            'id_periode'    => $periode->id_periode,
            'fase'          => '2',
            'tanggal_buka'  => $request->fase2_buka,
            'tanggal_tutup' => $request->fase3_buka,
            'status'        => 'belum',
        ]);
        FasePeriode::create([
            'id_periode'    => $periode->id_periode,
            'fase'          => '3',
            'tanggal_buka'  => $request->fase3_buka,
            'tanggal_tutup' => $request->fase3_tutup,
            'status'        => 'belum',
        ]);
        FasePeriode::create([
            'id_periode'    => $periode->id_periode,
            'fase'          => '4',
            'tanggal_buka'  => $request->fase3_tutup,
            'tanggal_tutup' => $request->fase4_tutup,
            'status'        => 'belum',
        ]);
 
        return redirect()->route('admin.periode.index')
                        ->with('success', 'Jadwal periode berhasil diperbarui.');
    }
 
    public function resetData(Request $request, \App\Models\Periode $periode)
    {
        // 1. VALIDASI INPUT: Pastikan password konfirmasi dikirim
        $request->validate([
            'password_konfirmasi' => 'required',
        ], [
            'password_konfirmasi.required' => 'Password konfirmasi wajib diisi untuk melakukan reset data.',
        ]);
 
        // 2. PROTEKSI STATUS: Jangan biarkan periode yang sudah 'selesai' di-reset
        if ($periode->status === 'selesai') {
            return redirect()->route('admin.periode.index')
                             ->with('error', 'Gagal! Periode ' . $periode->nama_periode . ' telah ditutup. Data permanen tidak dapat di-reset.');
        }
 
        // 3. VERIFIKASI PASSWORD: Cek apakah password yang dimasukkan cocok dengan password Admin
        if (!Hash::check($request->password_konfirmasi, Auth::user()->password)) {
        return redirect()->route('admin.periode.index')
                        ->with('error', 'Gagal Reset! Password konfirmasi yang Anda masukkan salah.');
        }
 
        // 4. EKSEKUSI PENGHAPUSAN
        \App\Models\NilaiKriteriaManual::where('id_periode', $periode->id_periode)->delete();
        \App\Models\Usulan::where('id_periode', $periode->id_periode)->delete();
        \App\Models\HasilSmart::where('id_periode', $periode->id_periode)->delete();
        \App\Models\KonfirmasiTeladan::where('id_periode', $periode->id_periode)->delete();
        \App\Models\DetailKegiatanMitra::whereHas('kegiatan', fn($q) => $q->where('id_periode', $periode->id_periode))->delete();
 
        return redirect()->route('admin.periode.index')
                        ->with('success', 'Keamanan Terverifikasi. Semua data penilaian periode '.$periode->nama_periode.' telah berhasil direset sepenuhnya.');
    }
 
    public function tutup(Periode $periode)
    {
        // Pastikan sudah ada konfirmasi teladan
        $sudahKonfirmasi = \App\Models\KonfirmasiTeladan::where('id_periode', $periode->id_periode)
                                                        ->where('status_teladan', true)
                                                        ->exists();
 
        if (!$sudahKonfirmasi) {
            return back()->with('error', 'Periode tidak bisa ditutup sebelum Kepala BPS mengkonfirmasi Top 5 mitra teladan.');
        }
 
        $periode->update(['status' => 'selesai']);
 
        return redirect()->route('admin.periode.index')
                        ->with('success', 'Periode ' . $periode->nama_periode . ' berhasil ditutup.');
    }
}