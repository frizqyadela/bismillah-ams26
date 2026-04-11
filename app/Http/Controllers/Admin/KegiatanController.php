<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\Periode;
use App\Models\Tim;
use App\Models\HasilSmart;
use Illuminate\Http\Request;

class KegiatanController extends Controller
{
    public function index(Request $request)
    {
        $periode = Periode::latest()->first();

        $query = Kegiatan::with('tim')->newQuery();

        if ($periode) {
            $query->where('id_periode', $periode->id);
        }

        if ($request->search) {
            $query->where('nama_kegiatan', 'like', '%'.$request->search.'%');
        }

        $kegiatan = $query->orderBy('bulan', 'asc')->paginate(15)->withQueryString();

        $smartDihitung = $periode
            ? HasilSmart::where('id_periode', $periode->id)->exists()
            : false;

        return view('admin.kegiatan.index', compact('kegiatan', 'periode', 'smartDihitung'));
    }

    public function create()
    {
        $periode = Periode::latest()->first();

        if (!$periode) {
            return redirect()->route('admin.kegiatan.index')
                             ->with('error', 'Belum ada periode aktif. Buat periode terlebih dahulu.');
        }

        $timList = Tim::orderBy('nama_tim')->get();

        return view('admin.kegiatan.create', compact('periode', 'timList'));
    }

    public function store(Request $request)
    {
        $periode = Periode::latest()->first();
        if ($periode && HasilSmart::where('id_periode', $periode->id)->exists()) {
            return redirect()->route('admin.kegiatan.index')
                ->with('error', 'Jadwal tidak dapat diubah karena perhitungan SMART sudah dilakukan.');
        }

        $request->validate([
            'nama_kegiatan'  => 'required|string|max:150',
            'bulan'          => 'required|integer|min:1|max:12',
            'tahun_kegiatan' => 'required|integer|min:2020|max:2099',
            'id_periode'     => 'required|exists:periode,id',
            'tim_ids'        => 'nullable|array',
            'tim_ids.*'      => 'exists:tim,id',
        ]);

        $kegiatan = Kegiatan::create($request->only(['nama_kegiatan', 'bulan', 'tahun_kegiatan', 'id_periode']));

        // Sync tim yang di-assign
        $kegiatan->tim()->sync($request->input('tim_ids', []));

        return redirect()->route('admin.kegiatan.index')
                        ->with('success', 'Kegiatan berhasil ditambahkan.');
    }

    public function edit(Kegiatan $kegiatan)
    {
        $periode = Periode::latest()->first();
        $timList = Tim::orderBy('nama_tim')->get();
        $assignedTimIds = $kegiatan->tim()->pluck('tim.id')->toArray();

        return view('admin.kegiatan.edit', compact('kegiatan', 'periode', 'timList', 'assignedTimIds'));
    }

    public function update(Request $request, Kegiatan $kegiatan)
    {
        $periode = Periode::latest()->first();
        if ($periode && HasilSmart::where('id_periode', $periode->id)->exists()) {
            return redirect()->route('admin.kegiatan.index')
                ->with('error', 'Jadwal tidak dapat diubah karena perhitungan SMART sudah dilakukan.');
        }

        $request->validate([
            'nama_kegiatan'  => 'required|string|max:150',
            'bulan'          => 'required|integer|min:1|max:12',
            'tahun_kegiatan' => 'required|integer|min:2020|max:2099',
            'tim_ids'        => 'nullable|array',
            'tim_ids.*'      => 'exists:tim,id',
        ]);

        $kegiatan->update($request->only(['nama_kegiatan', 'bulan', 'tahun_kegiatan']));

        // Sync tim yang di-assign
        $kegiatan->tim()->sync($request->input('tim_ids', []));

        return redirect()->route('admin.kegiatan.index')
                        ->with('success', 'Kegiatan berhasil diperbarui.');
    }

    public function destroy(Kegiatan $kegiatan)
    {
        $periode = Periode::latest()->first();
        if ($periode && HasilSmart::where('id_periode', $periode->id)->exists()) {
            return redirect()->route('admin.kegiatan.index')
                ->with('error', 'Jadwal tidak dapat diubah karena perhitungan SMART sudah dilakukan.');
        }

        if ($kegiatan->kegiatanMitra()->count() > 0) {
            return redirect()->route('admin.kegiatan.index')
                             ->with('error', 'Kegiatan tidak bisa dihapus karena sudah ada mitra yang ditandai.');
        }

        $kegiatan->delete();
        return redirect()->route('admin.kegiatan.index')
                         ->with('success', 'Kegiatan berhasil dihapus.');
    }
}