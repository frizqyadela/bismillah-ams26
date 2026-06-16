<?php
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\Periode;
use App\Models\Usulan;
use App\Models\NilaiKriteriaManual;
use App\Models\DetailKegiatanMitra;
use App\Models\HasilSmart;
use App\Models\Tim;
use App\Models\KonfirmasiTeladan;
use Illuminate\Http\Request;
 
class MonitoringController extends Controller
{
    public function nilai(Request $request)
    {
        $periode = Periode::where('status', 'aktif')->first();
 
        if (!$periode) {
            return view('admin.monitoring.nilai', [
                'periode'          => null,
                'data'             => collect(),
                'timList'          => collect(),
                'totalKandidat'    => 0,
                'totalLengkapC123' => 0,
                'totalLengkapC5'   => 0,
                'totalLengkap'     => 0,
                'siapHitung'       => false,
                'hasilSmart'       => false,
                'sudahKonfirmasi'  => false,
            ]);
        }
 
        $timList = Tim::orderBy('nama_tim')->get();
 
        // 1. Ambil Usulan (Hanya yang SUDAH DISUBMIT / DIKUNCI)
        $semuaUsulan = Usulan::with(['mitra', 'tim'])
                            ->where('id_periode', $periode->id_periode)
                            ->where('dikunci', 1)
                            ->get();
        
        $kandidat = $semuaUsulan->groupBy('kode_mitra')->map(function($group) {
            $first = $group->first();
            $first->semua_id_tim = $group->pluck('id_tim')->unique()->toArray();
            $first->semua_nama_tim = $group->pluck('tim.nama_tim')->unique()->toArray();
            
            // Menambahkan label Nama Tim pada setiap alasan justifikasi
            $first->alasan_gabungan = $group->filter(fn($u) => !empty($u->alasan_pengusulan))
                ->map(function($u) {
                    return "<strong>" . ($u->tim->nama_tim ?? 'Tim') . ":</strong> " . $u->alasan_pengusulan;
                })
                ->unique()
                ->implode('<br>');
            
            return $first;
        })->values();
 
        // 2. Ambil nilai & GroupBy agar siap dirata-ratakan
        $nilaiManual = NilaiKriteriaManual::with('kriteria')->where('id_periode', $periode->id_periode)->get()->groupBy('kode_mitra');
 
        // 3. Ambil Kegiatan Mitra
        $allKms = DetailKegiatanMitra::whereHas('kegiatan', fn($q) => $q->where('id_periode', $periode->id_periode))
                               ->get()
                               ->groupBy('kode_mitra');
 
        // PERBAIKAN LOGIKA: Ambil daftar ID mitra yang menang di periode SEBELUMNYA (Multi-Batch Support)
        $pernahMenangIds = KonfirmasiTeladan::where('status_teladan', true)
            ->whereHas('periode', function($q) use ($periode) {
                // Cari periode yang dibuat sebelum periode aktif saat ini
                $q->where('created_at', '<', $periode->created_at);
            })
            ->pluck('kode_mitra')
            ->toArray();
 
        $kriteriaAktif = $periode->kriteria()->orderBy('kode')->get();
 
        $rows = $kandidat->map(function($u) use ($nilaiManual, $periode, $allKms, $pernahMenangIds, $kriteriaAktif) {
            
            // Filter hanya data dari tim yang resmi mengusulkan mitra ini
            $nmGroup = collect($nilaiManual->get($u->kode_mitra) ?? []);
            $kmGroup = collect($allKms->get($u->kode_mitra) ?? [])->whereIn('id_tim', $u->semua_id_tim);
 
            $kriteriaValues = [];
            $isLengkap = true;
            $isLengkapKetua = true;
            $isLengkapKeuangan = true;
 
            foreach ($kriteriaAktif as $k) {
                $val = null;
                if ($k->tipe_input == 'semi_otomatis') {
                    $c1Values = $kmGroup->map(fn($km) => $km->hitungC1())->filter(fn($v) => $v !== null);
                    $val = $c1Values->isNotEmpty() ? round($c1Values->avg(), 1) : null;
                } elseif ($k->tipe_input == 'otomatis') {
                    $val = $kmGroup->count();
                } else {
                    $kData = $nmGroup->filter(fn($m) => $m->kriteria->kode == $k->kode);
                    if ($k->tipe_input == 'manual_ketua') {
                        $kData = $kData->whereIn('id_tim', $u->semua_id_tim);
                    }
                    $val = $kData->isNotEmpty() ? round($kData->avg('nilai'), 2) : null;
                }
                
                $kriteriaValues[$k->kode] = $val;
                
                if ($val === null) {
                    $isLengkap = false;
                    if ($k->tipe_input != 'manual_keuangan') {
                        $isLengkapKetua = false;
                    }
                    if ($k->tipe_input == 'manual_keuangan') {
                        $isLengkapKeuangan = false;
                    }
                }
            }
 
            return array_merge([
                'kode_mitra'        => $u->kode_mitra,
                'nama'              => $u->mitra->nama,
                'pernah_menang'     => in_array($u->kode_mitra, $pernahMenangIds),
                'tim'               => $u->semua_nama_tim, 
                'semua_id_tim'      => $u->semua_id_tim,
                'alasan_pengusulan' => $u->alasan_gabungan,
                'is_lengkap'        => $isLengkap,
                'is_lengkap_ketua'  => $isLengkapKetua,
                'is_lengkap_keuangan'=> $isLengkapKeuangan,
            ], $kriteriaValues);
        });
 
        // Filter: 
        // - lengkap: is_lengkap == true
        // - belum_c5 (belum lengkap keuangan): is_lengkap_ketua == true && is_lengkap_keuangan == false
        // - belum: is_lengkap_ketua == false
        $data = $rows
            ->when($request->tim, fn($c) => $c->filter(fn($r) => in_array($request->tim, $r['semua_id_tim'])))
            ->when($request->status == 'lengkap',  fn($c) => $c->filter(fn($r) => $r['is_lengkap']))
            ->when($request->status == 'belum_c5', fn($c) => $c->filter(fn($r) => $r['is_lengkap_ketua'] && !$r['is_lengkap_keuangan']))
            ->when($request->status == 'belum',    fn($c) => $c->filter(fn($r) => !$r['is_lengkap_ketua']))
            ->values();
 
        $totalKandidat    = $rows->count();
        $totalLengkapKetua= $rows->filter(fn($r) => $r['is_lengkap_ketua'])->count();
        $totalLengkapKeu  = $rows->filter(fn($r) => $r['is_lengkap_keuangan'])->count();
        $totalLengkap     = $rows->filter(fn($r) => $r['is_lengkap'])->count();
        
        $siapHitung       = $totalKandidat > 0 && $totalLengkap == $totalKandidat;
        $hasilSmart       = HasilSmart::where('id_periode', $periode->id_periode)->exists();
        $sudahKonfirmasi  = KonfirmasiTeladan::where('id_periode', $periode->id_periode)->exists();
 
        return view('admin.monitoring.nilai', compact(
            'periode', 'kriteriaAktif', 'data', 'timList',
            'totalKandidat', 'totalLengkapKetua', 'totalLengkapKeu',
            'totalLengkap', 'siapHitung', 'hasilSmart', 'sudahKonfirmasi'
        ));
    }
}
