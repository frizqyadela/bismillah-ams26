<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Periode;
use App\Models\Usulan;
use App\Models\PenilaianTeknis;
use App\Models\PenilaianAdministrasi;
use App\Models\KegiatanMitra;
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

        // 1. Ambil Usulan tanpa membuang duplikat tim (Hanya yang SUDAH DISUBMIT / DIKUNCI)
        $semuaUsulan = Usulan::with(['mitra', 'tim'])
                            ->where('id_periode', $periode->id)
                            ->where('dikunci', 1) // 🔒 Ini gemboknya!
                            ->get();
        
        $kandidat = $semuaUsulan->groupBy('id_mitra')->map(function($group) {
            $first = $group->first();
            $first->semua_id_tim = $group->pluck('id_tim')->unique()->toArray();
            $first->semua_nama_tim = $group->pluck('tim.nama_tim')->unique()->toArray();
            return $first;
        })->values();

        // 2. Ambil nilai & GroupBy agar siap dirata-ratakan
        $nilaiTeknis = PenilaianTeknis::where('id_periode', $periode->id)->get()->groupBy('id_mitra');
        $nilaiAdmin  = PenilaianAdministrasi::where('id_periode', $periode->id)->get()->groupBy('id_mitra');

        // 3. Ambil Kegiatan Mitra (Global per Mitra)
        $allKms = KegiatanMitra::whereHas('kegiatan', fn($q) => $q->where('id_periode', $periode->id))
                               ->get()
                               ->groupBy('id_mitra');

        $rows = $kandidat->map(function($u) use ($nilaiTeknis, $nilaiAdmin, $periode, $allKms) {
            
            // C2 & C3: Rata-rata
            $ntGroup = $nilaiTeknis->get($u->id_mitra);
            $c2Final = $ntGroup && $ntGroup->isNotEmpty() ? round($ntGroup->avg('c2'), 2) : null;
            $c3Final = $ntGroup && $ntGroup->isNotEmpty() ? round($ntGroup->avg('c3'), 2) : null;

            // C5: Rata-rata
            $naGroup = $nilaiAdmin->get($u->id_mitra);
            $c5Final = $naGroup && $naGroup->isNotEmpty() ? round($naGroup->avg('c5'), 2) : null;

            // C4: Total Kegiatan lintas tim
            $kmGroup = $allKms->get($u->id_mitra) ?? collect();
            $c4 = $kmGroup->count();

            // C1: Rata-rata lintas tim
            $c1Values = $kmGroup->map(fn($km) => $km->hitungC1())->filter(fn($v) => $v !== null);
            $c1Live = $c1Values->isNotEmpty() ? round($c1Values->avg(), 1) : null;
            $c1Final = $c1Live ?? ($ntGroup && $ntGroup->isNotEmpty() ? round($ntGroup->avg('c1'), 2) : null);

            return [
                'id_mitra'      => $u->id_mitra,
                'nama'          => $u->mitra->nama,
                'kode_mitra'    => $u->mitra->kode_mitra ?? '-',
                'pernah_menang' => $u->mitra->pernahMenang(),
                'tim'           => $u->semua_nama_tim, 
                'semua_id_tim'  => $u->semua_id_tim,   
                'c1'            => $c1Final,
                'c2'            => $c2Final,
                'c3'            => $c3Final,
                'c4'            => $c4,
                'c5'            => $c5Final,
            ];
        });

        $data = $rows
            ->when($request->tim, fn($c) => $c->filter(fn($r) => in_array($request->tim, $r['semua_id_tim'])))
            ->when($request->status == 'lengkap',  fn($c) => $c->filter(fn($r) => $r['c1'] !== null && $r['c2'] !== null && $r['c3'] !== null && $r['c5'] !== null))
            ->when($request->status == 'belum_c5', fn($c) => $c->filter(fn($r) => $r['c1'] !== null && $r['c2'] !== null && $r['c3'] !== null && $r['c5'] === null))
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