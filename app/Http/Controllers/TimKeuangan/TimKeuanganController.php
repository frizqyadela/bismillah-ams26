<?php
namespace App\Http\Controllers\TimKeuangan;
 
use App\Http\Controllers\Controller;
use App\Models\Periode;
use App\Models\Usulan;
use App\Models\PenilaianAdministrasi;
use App\Models\FasePeriode;
use App\Models\KegiatanMitra;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Exports\RekapAdministrasiExport;
use Maatwebsite\Excel\Facades\Excel;
 
class TimKeuanganController extends Controller
{
    private function getPeriodeAktif()
    {
        return Periode::where('status', 'aktif')->first();
    }
 
    // ── Dashboard ────────────────────────────────────────────────
    public function dashboard()
    {
        $periode = $this->getPeriodeAktif();
 
        $totalKandidat  = 0;
        $totalSudahC5   = 0;
        $faseAktif      = null;
 
        if ($periode) {
            $totalKandidat = Usulan::where('id_periode', $periode->id)
                                   ->distinct('id_mitra')->count('id_mitra');
 
            $totalSudahC5 = PenilaianAdministrasi::where('id_periode', $periode->id)->count();
 
            $faseAktif = FasePeriode::where('id_periode', $periode->id)
                                    ->where('tanggal_buka', '<=', now())
                                    ->where('tanggal_tutup', '>=', now())
                                    ->first();
        }
 
        return view('tim-keuangan.dashboard', compact(
            'periode', 'totalKandidat', 'totalSudahC5', 'faseAktif'
        ));
    }
 
    // ── Halaman input C5 ─────────────────────────────────────────
    public function penilaian()
    {
        $periode = $this->getPeriodeAktif();
 
        if (!$periode) {
            return view('tim-keuangan.penilaian', [
                'periode'      => null,
                'kandidat'     => collect(),
                'nilaiAda'     => collect(),
                'faseStatus'   => 'belum',
                'fase4'        => null,
            ]);
        }
 
        $fase4 = FasePeriode::where('id_periode', $periode->id)->where('fase', '4')->first();
 
        $faseStatus = 'belum';
        if ($fase4) {
            $now = now();
            if ($now->lt($fase4->tanggal_buka))  $faseStatus = 'belum';
            elseif ($now->gt($fase4->tanggal_tutup)) $faseStatus = 'selesai';
            else $faseStatus = 'aktif';
        }
 
        $kandidat = Usulan::with(['mitra', 'tim'])
                          ->where('id_periode', $periode->id)
                          ->get()
                          ->unique('id_mitra')
                          ->values();
 
        $nilaiAda = PenilaianAdministrasi::where('id_periode', $periode->id)
                                         ->get()
                                         ->keyBy('id_mitra');
 
        return view('tim-keuangan.penilaian', compact(
            'periode', 'kandidat', 'nilaiAda', 'faseStatus', 'fase4'
        ));
    }
 
    // ── Simpan C5 ────────────────────────────────────────────────
    public function simpanC5(Request $request)
    {
        $periode = $this->getPeriodeAktif();
        if (!$periode) return back()->with('error', 'Periode tidak aktif.');
 
        $request->validate([
            'nilai'            => 'required|array',
            'nilai.*.id_mitra' => 'required|exists:mitra,id',
            'nilai.*.c5'       => 'required|numeric|min:1|max:100',
        ], [
            'nilai.*.c5.required' => 'Nilai C5 wajib diisi untuk semua kandidat.',
            'nilai.*.c5.min'      => 'Nilai C5 minimal 1.',
            'nilai.*.c5.max'      => 'Nilai C5 maksimal 100.',
        ]);
 
        foreach ($request->nilai as $item) {
            PenilaianAdministrasi::updateOrCreate(
                [
                    'id_periode' => $periode->id,
                    'id_mitra'   => $item['id_mitra'],
                ],
                [
                    'id_penilai' => Auth::id(),
                    'c5'         => $item['c5'],
                ]
            );
        }

        // ── Log ─────────────────────────────────────────────────
        $jumlah = count($request->nilai);
        ActivityLog::catat('ubah', 'Penilaian Administrasi',
            Auth::user()->nama . ' mengisi nilai C5 (administrasi) untuk ' . $jumlah . ' kandidat periode ' . $periode->tahun
        );
 
        return back()->with('success', 'Nilai C5 berhasil disimpan.');
    }

    public function rekap(Request $request)
    {
        $periode = $this->getPeriodeAktif();
        $nilaiAda = PenilaianAdministrasi::where('id_periode', $periode?->id)->get()->keyBy('id_mitra');
        $timList  = \App\Models\Tim::orderBy('nama_tim')->get();

        $kandidat = Usulan::with(['mitra', 'tim'])
                        ->where('id_periode', $periode?->id)
                        ->get()->unique('id_mitra')->values();

        $kandidatFiltered = $kandidat
            ->when($request->tim, fn($c) => $c->filter(fn($u) => $u->id_tim == $request->tim))
            ->map(fn($u) => [
                'nama'     => $u->mitra->nama,
                'kode_mitra' => $u->mitra->kode_mitra,
                'tim'      => $u->tim->nama_tim,
                'c5'       => $nilaiAda[$u->id_mitra]->c5 ?? 0,
            ])->sortByDesc('c5')->values();

        $ringkasanTim = $timList->map(function($t) use ($kandidat, $nilaiAda) {
            $timKandidat = $kandidat->filter(fn($u) => $u->id_tim == $t->id);
            $nilaiList   = $timKandidat->map(fn($u) => $nilaiAda[$u->id_mitra]->c5 ?? 0)->filter(fn($v) => $v > 0);
            return [
                'nama_tim'  => $t->nama_tim,
                'jumlah'    => $timKandidat->count(),
                'rata'      => $nilaiList->count() ? round($nilaiList->avg(), 1) : '-',
                'tertinggi' => $nilaiList->count() ? $nilaiList->max() : '-',
                'terendah'  => $nilaiList->count() ? $nilaiList->min() : '-',
            ];
        })->filter(fn($r) => $r['jumlah'] > 0)->values();

        return view('tim-keuangan.rekap', compact(
            'periode', 'kandidat', 'kandidatFiltered',
            'nilaiAda', 'timList', 'ringkasanTim'
        ));
    }

    public function exportRekap(Request $request)
    {
        $periode = $this->getPeriodeAktif();
        if (!$periode) return back()->with('error', 'Tidak ada periode aktif.');

        $filename = 'Rekap_Nilai_Administrasi_' . $periode->tahun . '.xlsx';
        return Excel::download(new RekapAdministrasiExport($periode->id, $request->tim), $filename);
    }
}