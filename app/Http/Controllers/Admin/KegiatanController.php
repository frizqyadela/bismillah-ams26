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
        // PERBAIKAN: Gunakan status 'aktif' agar tidak salah kamar ke periode draf
        $periode = Periode::where('status', 'aktif')->first();

        // Logika pengecekan 
        if (!$periode) {
            $cekDraf = Periode::latest()->first();
            if ($cekDraf && $cekDraf->status === 'draft') {
                return redirect()->route('admin.kegiatan.index')
                                ->with('error', 'Periode masih berbentuk Draf. Harap aktifkan periode terlebih dahulu sebelum menambah kegiatan.');
            }

            return redirect()->route('admin.kegiatan.index')
                            ->with('error', 'Belum ada periode aktif. Buat periode terlebih dahulu.');
        }

        // Proteksi status tetap berjalan sebagaimana mestinya
        if ($periode->status === 'selesai') {
            return redirect()->route('admin.kegiatan.index')
                            ->with('error', 'Periode sudah ditutup! Tidak dapat menambah kegiatan baru.');
        }

        $timList = Tim::all();
        return view('admin.kegiatan.create', compact('timList', 'periode'));
    }

    public function store(Request $request)
    {
        $periode = Periode::where('status', 'aktif')->first();

        if (!$periode) {
            return redirect()->route('admin.kegiatan.index')
                             ->with('error', 'Belum ada periode aktif. Buat periode terlebih dahulu.');
        }

        // PROTEKSI STATUS PERIODE
        if ($periode->status === 'draft') {
            return redirect()->route('admin.kegiatan.index')
                             ->with('error', 'Periode masih berbentuk Draf. Harap aktifkan periode terlebih dahulu sebelum menyimpan kegiatan.');
        }
        if ($periode->status === 'selesai') {
            return redirect()->route('admin.kegiatan.index')
                             ->with('error', 'Periode sudah ditutup! Tidak dapat menyimpan kegiatan baru.');
        }

        $request->validate([
            'nama_kegiatan'  => 'required|string|max:150',
            'bulan'          => 'required|integer|min:1|max:12',
            'tahun_kegiatan' => 'required|integer|min:2020|max:2099',
            'tim_ids'        => 'nullable|array',
            'tim_ids.*'      => 'exists:tim,id',
        ]);

        $kegiatan = Kegiatan::create([
            'id_periode'     => $periode->id,
            'nama_kegiatan'  => $request->nama_kegiatan,
            'bulan'          => $request->bulan,
            'tahun_kegiatan' => $request->tahun_kegiatan,
        ]);

        if ($request->has('tim_ids')) {
            $kegiatan->tim()->attach($request->tim_ids);
        }

        return redirect()->route('admin.kegiatan.index')
                         ->with('success', 'Kegiatan berhasil ditambahkan.');
    }

    public function edit(Kegiatan $kegiatan)
    {
        $periode = Periode::where('status', 'aktif')->first();
        
        // PROTEKSI STATUS PERIODE
        if ($periode && $periode->status === 'draft') {
            return redirect()->route('admin.kegiatan.index')
                ->with('error', 'Periode masih berbentuk Draf. Kegiatan tidak dapat diubah.');
        }
        if ($periode && $periode->status === 'selesai') {
            return redirect()->route('admin.kegiatan.index')
                ->with('error', 'Periode sudah ditutup. Kegiatan tidak dapat diubah.');
        }

        // Proteksi jika perhitungan SMART sudah dilakukan
        if ($periode && HasilSmart::where('id_periode', $periode->id)->exists()) {
            return redirect()->route('admin.kegiatan.index')
                ->with('error', 'Jadwal tidak dapat diubah karena perhitungan SMART sudah dilakukan.');
        }

        $timList = Tim::all();
        $selectedTim = $kegiatan->tim->pluck('id')->toArray();

        return view('admin.kegiatan.edit', compact('kegiatan', 'timList', 'selectedTim'));
    }

    public function update(Request $request, Kegiatan $kegiatan)
    {
        $periode = Periode::where('status', 'aktif')->first();

        // PROTEKSI STATUS PERIODE
        if ($periode && $periode->status === 'draft') {
            return redirect()->route('admin.kegiatan.index')
                ->with('error', 'Periode masih berbentuk Draf. Kegiatan tidak dapat diperbarui.');
        }
        if ($periode && $periode->status === 'selesai') {
            return redirect()->route('admin.kegiatan.index')
                ->with('error', 'Periode sudah ditutup. Kegiatan tidak dapat diperbarui.');
        }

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
        $periode = Periode::where('status', 'aktif')->first();

        // PROTEKSI STATUS PERIODE
        if ($periode && $periode->status === 'draft') {
            return redirect()->route('admin.kegiatan.index')
                ->with('error', 'Periode masih berbentuk Draf. Kegiatan tidak dapat dihapus.');
        }
        if ($periode && $periode->status === 'selesai') {
            return redirect()->route('admin.kegiatan.index')
                ->with('error', 'Periode sudah ditutup. Kegiatan tidak dapat dihapus.');
        }

        if ($periode && HasilSmart::where('id_periode', $periode->id)->exists()) {
            return redirect()->route('admin.kegiatan.index')
                ->with('error', 'Jadwal tidak dapat diubah karena perhitungan SMART sudah dilakukan.');
        }

        if ($kegiatan->kegiatanMitra()->count() > 0) {
            return redirect()->route('admin.kegiatan.index')
                             ->with('error', 'Kegiatan tidak dapat dihapus karena sudah memiliki realisasi oleh mitra.');
        }

        $kegiatan->tim()->detach();
        $kegiatan->delete();

        return redirect()->route('admin.kegiatan.index')
                         ->with('success', 'Kegiatan berhasil dihapus.');
    }
}