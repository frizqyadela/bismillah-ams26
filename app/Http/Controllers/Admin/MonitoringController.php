<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Periode;
use App\Models\Usulan;
use App\Models\PenilaianTeknis;
use App\Models\PenilaianAdministrasi;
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
                            ->where('id_periode', $periode->id)
                            ->where('dikunci', 1)
                            ->get();
        
        $kandidat = $semuaUsulan->groupBy('id_mitra')->map(function($group) {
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
        $nilaiTeknis = PenilaianTeknis::where('id_periode', $periode->id)->get()->groupBy('id_mitra');
        $nilaiAdmin  = PenilaianAdministrasi::where('id_periode', $periode->id)->get()->groupBy('id_mitra');

        // 3. Ambil Kegiatan Mitra
        $allKms = DetailKegiatanMitra::whereHas('kegiatan', fn($q) => $q->where('id_periode', $periode->id))
                               ->get()
                               ->groupBy('id_mitra');

        // PERBAIKAN LOGIKA: Ambil daftar ID mitra yang menang di periode SEBELUMNYA (Multi-Batch Support)
        $pernahMenangIds = KonfirmasiTeladan::where('status_teladan', true)
            ->whereHas('periode', function($q) use ($periode) {
                // Cari periode yang dibuat sebelum periode aktif saat ini
                $q->where('created_at', '<', $periode->created_at);
            })
            ->pluck('id_mitra')
            ->toArray();

        $rows = $kandidat->map(function($u) use ($nilaiTeknis, $nilaiAdmin, $periode, $allKms, $pernahMenangIds) {
            
            // Filter hanya data dari tim yang resmi mengusulkan mitra ini
            $ntGroup = collect($nilaiTeknis->get($u->id_mitra) ?? [])->whereIn('id_tim', $u->semua_id_tim);
            $c2Final = $ntGroup->isNotEmpty() ? round($ntGroup->avg('c2'), 2) : null;
            $c3Final = $ntGroup->isNotEmpty() ? round($ntGroup->avg('c3'), 2) : null;

            $naGroup = collect($nilaiAdmin->get($u->id_mitra) ?? []);
            $c5Final = $naGroup->isNotEmpty() ? round($naGroup->avg('c5'), 2) : null;

            $kmGroup = collect($allKms->get($u->id_mitra) ?? [])->whereIn('id_tim', $u->semua_id_tim);
            $c4 = $kmGroup->count();

            $c1Values = $kmGroup->map(fn($km) => $km->hitungC1())->filter(fn($v) => $v !== null);
            $c1Live = $c1Values->isNotEmpty() ? round($c1Values->avg(), 1) : null;
            $c1Final = $c1Live ?? ($ntGroup->isNotEmpty() ? round($ntGroup->avg('c1'), 2) : null);

            return [
                'id_mitra'          => $u->id_mitra,
                'nama'              => $u->mitra->nama,
                'kode_mitra'        => $u->mitra->kode_mitra ?? '-',
                'pernah_menang'     => in_array($u->id_mitra, $pernahMenangIds), // <-- Digunakan logika filter tahun
                'tim'               => $u->semua_nama_tim, 
                'semua_id_tim'      => $u->semua_id_tim,   
                'c1'                => $c1Final,
                'c2'                => $c2Final,
                'c3'                => $c3Final,
                'c4'                => $c4,
                'c5'                => $c5Final,
                'alasan_pengusulan' => $u->alasan_gabungan, 
            ];
        });

        // PERBAIKAN LOGIKA FILTER: "belum_c5" murni mencari yang C5-nya null
        $data = $rows
            ->when($request->tim, fn($c) => $c->filter(fn($r) => in_array($request->tim, $r['semua_id_tim'])))
            ->when($request->status == 'lengkap',  fn($c) => $c->filter(fn($r) => $r['c1'] !== null && $r['c2'] !== null && $r['c3'] !== null && $r['c5'] !== null))
            ->when($request->status == 'belum_c5', fn($c) => $c->filter(fn($r) => $r['c5'] === null))
            ->when($request->status == 'belum',    fn($c) => $c->filter(fn($r) => $r['c1'] === null || $r['c2'] === null || $r['c3'] === null))
            ->values();

        $totalKandidat    = $rows->count();
        $totalLengkapC123 = $rows->filter(fn($r) => $r['c1'] !== null && $r['c2'] !== null && $r['c3'] !== null)->count();
        $totalLengkapC5   = $rows->filter(fn($r) => $r['c5'] !== null)->count();
        $totalLengkap     = $rows->filter(fn($r) => $r['c1'] !== null && $r['c2'] !== null && $r['c3'] !== null && $r['c5'] !== null)->count();
        $siapHitung       = $totalKandidat > 0 && $totalLengkap == $totalKandidat;
        $hasilSmart       = HasilSmart::where('id_periode', $periode->id)->exists();
        $sudahKonfirmasi  = KonfirmasiTeladan::where('id_periode', $periode->id)->exists();

        return view('admin.monitoring.nilai', compact(
            'periode', 'data', 'timList',
            'totalKandidat', 'totalLengkapC123', 'totalLengkapC5',
            'totalLengkap', 'siapHitung', 'hasilSmart', 'sudahKonfirmasi'
        ));
    }
}