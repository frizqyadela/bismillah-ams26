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

        $timList  = Tim::orderBy('nama_tim')->get();
        $kandidat = Usulan::with(['mitra', 'tim'])
                          ->where('id_periode', $periode->id)
                          ->get()->unique('id_mitra')->values();

        $nilaiTeknis = PenilaianTeknis::where('id_periode', $periode->id)
                                      ->get()->groupBy('id_mitra');
        $nilaiAdmin  = PenilaianAdministrasi::where('id_periode', $periode->id)
                                             ->get()->keyBy('id_mitra');

        // Build data rows
        $rows = $kandidat->map(function($u) use ($nilaiTeknis, $nilaiAdmin, $periode) {
            $nt = isset($nilaiTeknis[$u->id_mitra])
                ? $nilaiTeknis[$u->id_mitra]->first()
                : null;

            $c4 = KegiatanMitra::where('id_mitra', $u->id_mitra)
                               ->where('id_tim', $u->id_tim)
                               ->whereHas('kegiatan', fn($q) => $q->where('id_periode', $periode->id))
                               ->count();

            $na = $nilaiAdmin[$u->id_mitra] ?? null;

            return [
                'id_mitra'      => $u->id_mitra,
                'nama'          => $u->mitra->nama,
                'kode_mitra'    => $u->mitra->kode_mitra,
                'pernah_menang' => $u->mitra->pernahMenang(),
                'tim'           => $u->tim->nama_tim,
                'id_tim'        => $u->id_tim,
                'c1'            => $nt?->c1,
                'c2'            => $nt?->c2,
                'c3'            => $nt?->c3,
                'c4'            => $c4,
                'c5'            => $na?->c5,
            ];
        });

        // Apply filter
        $data = $rows
            ->when($request->tim, fn($c) => $c->filter(fn($r) => $r['id_tim'] == $request->tim))
            ->when($request->status == 'lengkap',  fn($c) => $c->filter(fn($r) => $r['c1'] && $r['c2'] && $r['c3'] && $r['c5']))
            ->when($request->status == 'belum_c5', fn($c) => $c->filter(fn($r) => $r['c1'] && $r['c2'] && $r['c3'] && !$r['c5']))
            ->when($request->status == 'belum',    fn($c) => $c->filter(fn($r) => !$r['c1'] || !$r['c2'] || !$r['c3']))
            ->values();

        $totalKandidat    = $rows->count();
        $totalLengkapC123 = $rows->filter(fn($r) => $r['c1'] && $r['c2'] && $r['c3'])->count();
        $totalLengkapC5   = $rows->filter(fn($r) => $r['c5'])->count();
        $totalLengkap     = $rows->filter(fn($r) => $r['c1'] && $r['c2'] && $r['c3'] && $r['c5'])->count();
        $siapHitung       = $totalKandidat > 0 && $totalLengkap == $totalKandidat;
        $hasilSmart       = HasilSmart::where('id_periode', $periode->id)->exists();

        // Cek apakah supervisor sudah konfirmasi top 5 — jika ya, perhitungan bersifat final
        $sudahKonfirmasi  = KonfirmasiTeladan::where('id_periode', $periode->id)->exists();

        return view('admin.monitoring.nilai', compact(
            'periode', 'data', 'timList',
            'totalKandidat', 'totalLengkapC123', 'totalLengkapC5',
            'totalLengkap', 'siapHitung', 'hasilSmart', 'sudahKonfirmasi'
        ));
    }
}