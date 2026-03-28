<?php
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\Periode;
use Illuminate\Http\Request;
 
class KegiatanController extends Controller
{
    public function index(Request $request)
    {
        $periode = Periode::latest()->first();
 
        $query = Kegiatan::query();
 
        if ($periode) {
            $query->where('id_periode', $periode->id);
        }
 
        if ($request->search) {
            $query->where('nama_kegiatan', 'like', '%'.$request->search.'%');
        }
 
        $kegiatan = $query->orderBy('bulan', 'asc')->paginate(15)->withQueryString();
 
        return view('admin.kegiatan.index', compact('kegiatan', 'periode'));
    }
 
    public function create()
    {
        $periode = Periode::latest()->first();
 
        if (!$periode) {
            return redirect()->route('admin.kegiatan.index')
                             ->with('error', 'Belum ada periode aktif. Buat periode terlebih dahulu.');
        }
 
        return view('admin.kegiatan.create', compact('periode'));
    }
 
    public function store(Request $request)
    {
        $request->validate([
            'nama_kegiatan'  => 'required|string|max:150',
            'bulan'          => 'required|integer|min:1|max:12',
            'tahun_kegiatan' => 'required|integer|min:2020|max:2099',
            'id_periode'     => 'required|exists:periode,id',
        ]);

        Kegiatan::create($request->only(['nama_kegiatan', 'bulan', 'tahun_kegiatan', 'id_periode']));

        return redirect()->route('admin.kegiatan.index')
                        ->with('success', 'Kegiatan berhasil ditambahkan.');
    }
 
    public function edit(Kegiatan $kegiatan)
    {
        $periode = Periode::latest()->first();
        return view('admin.kegiatan.edit', compact('kegiatan', 'periode'));
    }
 
    public function update(Request $request, Kegiatan $kegiatan)
    {
        $request->validate([
            'nama_kegiatan'  => 'required|string|max:150',
            'bulan'          => 'required|integer|min:1|max:12',
            'tahun_kegiatan' => 'required|integer|min:2020|max:2099',
        ]);

        $kegiatan->update($request->only(['nama_kegiatan', 'bulan', 'tahun_kegiatan']));

        return redirect()->route('admin.kegiatan.index')
                        ->with('success', 'Kegiatan berhasil diperbarui.');
    }
 
    public function destroy(Kegiatan $kegiatan)
    {
        // Cek apakah kegiatan sudah ada mitra yang terkait
        if ($kegiatan->kegiatanMitra()->count() > 0) {
            return redirect()->route('admin.kegiatan.index')
                             ->with('error', 'Kegiatan tidak bisa dihapus karena sudah ada mitra yang ditandai.');
        }
 
        $kegiatan->delete();
        return redirect()->route('admin.kegiatan.index')
                         ->with('success', 'Kegiatan berhasil dihapus.');
    }
}