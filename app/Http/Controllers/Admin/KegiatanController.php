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
        // PERBAIKAN: Mengambil periode yang benar-benar aktif, bukan sekadar yang paling baru dibuat
        $periode = Periode::where('status', 'aktif')->first();

        $query = Kegiatan::with('tim')->newQuery();

        if ($periode) {
            $query->where('id_periode', $periode->id);
        }

        // 1. Filter Pencarian Nama
        if ($request->filled('search')) {
            $query->where('nama_kegiatan', 'like', '%'.$request->search.'%');
        }

        // 2. Filter Bulan
        if ($request->filled('bulan')) {
            $query->where('bulan', $request->bulan);
        }

        // 3. Filter Tim Kerja (Menggunakan whereHas untuk Many-to-Many)
        if ($request->filled('tim_id')) {
            $query->whereHas('tim', function ($q) use ($request) {
                $q->where('tim.id', $request->tim_id);
            });
        }

        $kegiatan = $query->orderBy('bulan', 'asc')->paginate(15)->withQueryString();

        $smartDihitung = $periode
            ? HasilSmart::where('id_periode', $periode->id)->exists()
            : false;

        // Ambil data semua tim untuk ditampilkan di dropdown filter
        $timList = Tim::orderBy('nama_tim')->get();

        return view('admin.kegiatan.index', compact('kegiatan', 'periode', 'smartDihitung', 'timList'));
    }

    public function create()
    {
        $periode = Periode::where('status', 'aktif')->first();

        if (!$periode) {
            $cekDraf = Periode::latest()->first();
            if ($cekDraf && $cekDraf->status === 'draft') {
                return redirect()->route('admin.kegiatan.index')
                                ->with('error', 'Periode masih berbentuk Draf. Harap aktifkan periode terlebih dahulu sebelum menambah kegiatan.');
            }

            return redirect()->route('admin.kegiatan.index')
                            ->with('error', 'Belum ada periode aktif. Buat periode terlebih dahulu.');
        }

        if ($periode->status === 'selesai') {
            return redirect()->route('admin.kegiatan.index')
                            ->with('error', 'Periode sudah ditutup! Tidak dapat menambah kegiatan baru.');
        }

        $timList = Tim::all();
        return view('admin.kegiatan.create', compact('timList', 'periode'));
    }

    public function store(Request $request)
    {
        // 1. Tentukan periode terlebih dahulu agar bisa digunakan di bawah
        $periode = Periode::where('status', 'aktif')->first();

        // 2. Pertahankan semua validasi asli kamu
        if (!$periode) {
            return redirect()->route('admin.kegiatan.index')
                            ->with('error', 'Belum ada periode aktif. Buat periode terlebih dahulu.');
        }

        if ($periode->status === 'draft') {
            return redirect()->route('admin.kegiatan.index')
                            ->with('error', 'Periode masih berbentuk Draf. Harap aktifkan periode terlebih dahulu sebelum menyimpan kegiatan.');
        }
        if ($periode->status === 'selesai') {
            return redirect()->route('admin.kegiatan.index')
                            ->with('error', 'Periode sudah ditutup! Tidak dapat menyimpan kegiatan baru.');
        }

        // 3. Tambahkan "Gembok" Fase 3 (Proteksi tambahan)
        // Logika ini ditaruh di sini agar aman dan sudah pasti ada $periode->id
        $fase3 = \App\Models\FasePeriode::where('id_periode', $periode->id)->where('fase', '3')->first();
        if ($fase3 && now()->gt(\Carbon\Carbon::parse($fase3->tanggal_tutup)->endOfDay())) {
            return redirect()->route('admin.kegiatan.index')->with('error', 'Gagal! Masa pengusulan dan pencatatan kegiatan (Fase 3) sudah ditutup.');
        }

        // 4. Lanjutkan proses validasi dan penyimpanan asli milikmu
        $request->validate([
            'nama_kegiatan'  => [
                'required',
                'string',
                'max:150',
                \Illuminate\Validation\Rule::unique('kegiatan')->where(function ($query) use ($request, $periode) {
                    return $query->where('bulan', $request->bulan)
                                 ->where('tahun_kegiatan', $request->tahun_kegiatan)
                                 ->where('id_periode', $periode->id);
                })
            ],
            'bulan'          => 'required|integer|min:1|max:12',
            'tahun_kegiatan' => 'required|integer|min:2020|max:2099',
            'tim_ids'        => 'nullable|array',
            'tim_ids.*'      => 'exists:tim,id',
        ], [
            'nama_kegiatan.unique' => 'Gagal! Kegiatan dengan nama, bulan, dan tahun yang sama sudah ada di sistem.'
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
        $periode = $kegiatan->periode; 
        
        if (!$periode) {
            return redirect()->route('admin.kegiatan.index')->with('error', 'Periode tidak ditemukan.');
        }
        if ($periode->status === 'draft') {
            return redirect()->route('admin.kegiatan.index')->with('error', 'Periode masih draf.');
        }
        if ($periode->status === 'selesai') {
            return redirect()->route('admin.kegiatan.index')->with('error', 'Periode sudah selesai.');
        }

        if (\App\Models\HasilSmart::where('id_periode', $periode->id)->exists()) {
            return redirect()->route('admin.kegiatan.index')->with('error', 'Sudah ada hasil SMART.');
        }

        $timList = \App\Models\Tim::all();
        $assignedTimIds = $kegiatan->tim->pluck('id')->toArray();

        return view('admin.kegiatan.edit', compact('kegiatan', 'timList', 'assignedTimIds', 'periode'));
    }

    public function update(Request $request, Kegiatan $kegiatan)
    {
        // 1. Tentukan periode DI PALING ATAS agar bisa digunakan untuk validasi di bawahnya
        $periode = Periode::where('status', 'aktif')->first();

        // 2. Sekarang pengecekan Fase 3 aman karena $periode sudah ada
        if ($periode) {
            $fase3 = \App\Models\FasePeriode::where('id_periode', $periode->id)->where('fase', '3')->first();
            if ($fase3 && now()->gt(\Carbon\Carbon::parse($fase3->tanggal_tutup)->endOfDay())) {
                return redirect()->route('admin.kegiatan.index')
                                ->with('error', 'Gagal! Fase pencatatan kegiatan sudah ditutup. Kegiatan tidak dapat diperbarui.');
            }
        }

        // 3. Lanjutkan semua validasi asli kamu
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
            'nama_kegiatan'  => [
                'required',
                'string',
                'max:150',
                \Illuminate\Validation\Rule::unique('kegiatan')->where(function ($query) use ($request, $periode) {
                    return $query->where('bulan', $request->bulan)
                                 ->where('tahun_kegiatan', $request->tahun_kegiatan)
                                 ->where('id_periode', $periode->id);
                })->ignore($kegiatan->id)
            ],
            'bulan'          => 'required|integer|min:1|max:12',
            'tahun_kegiatan' => 'required|integer|min:2020|max:2099',
            'tim_ids'        => 'nullable|array',
            'tim_ids.*'      => 'exists:tim,id',
        ], [
            'nama_kegiatan.unique' => 'Gagal! Kegiatan dengan nama, bulan, dan tahun yang sama sudah ada di sistem.'
        ]);

        $kegiatan->update($request->only(['nama_kegiatan', 'bulan', 'tahun_kegiatan']));
        $kegiatan->tim()->sync($request->input('tim_ids', []));

        return redirect()->route('admin.kegiatan.index')
                        ->with('success', 'Kegiatan berhasil diperbarui.');
    }

    public function destroy(Kegiatan $kegiatan)
    {
        // 1. Tentukan periode DI PALING ATAS agar sistem mengenali variabelnya
        $periode = Periode::where('status', 'aktif')->first();

        // 2. Sekarang cek Fase 3 (Gembok tambahan)
        if ($periode) {
            $fase3 = \App\Models\FasePeriode::where('id_periode', $periode->id)->where('fase', '3')->first();
            if ($fase3 && now()->gt(\Carbon\Carbon::parse($fase3->tanggal_tutup)->endOfDay())) {
                return redirect()->route('admin.kegiatan.index')
                                ->with('error', 'Gagal! Fase pencatatan kegiatan sudah ditutup. Kegiatan tidak dapat dihapus.');
            }
        }

        // 3. Lanjutkan semua logika asli kamu (Draft, Selesai, HasilSmart)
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

        // 4. Validasi Relasi asli milikmu
        if ($kegiatan->detailMitra()->count() > 0) {
            return redirect()->route('admin.kegiatan.index')
                            ->with('error', 'Kegiatan tidak dapat dihapus karena sudah memiliki realisasi oleh mitra.');
        }

        // 5. Eksekusi Hapus
        $kegiatan->tim()->detach();
        $kegiatan->delete();

        return redirect()->route('admin.kegiatan.index')
                        ->with('success', 'Kegiatan berhasil dihapus.');
    }
}