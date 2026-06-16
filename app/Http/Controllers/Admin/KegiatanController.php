<?php
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\Periode;
use App\Models\Tim;
use App\Models\HasilSmart;
use App\Models\ActivityLog;
use App\Imports\KegiatanImport;
use App\Exports\KegiatanTemplateExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
 
class KegiatanController extends Controller
{
    public function index(Request $request)
    {
        // PERBAIKAN: Mengambil periode yang benar-benar aktif, bukan sekadar yang paling baru dibuat
        $periode = Periode::where('status', 'aktif')->first();
 
        $query = Kegiatan::with('tim')->newQuery();
 
        if ($periode) {
            $query->where('id_periode', $periode->id_periode);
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
                $q->where('tim.id_tim', $request->tim_id);
            });
        }
 
        $kegiatan = $query->orderBy('tahun_kegiatan', 'asc')->orderBy('bulan', 'asc')->paginate(15)->withQueryString();
 
        $smartDihitung = $periode
            ? HasilSmart::where('id_periode', $periode->id_periode)->exists()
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
        // Logika ini ditaruh di sini agar aman dan sudah pasti ada $periode->id_periode
        $fase3 = \App\Models\FasePeriode::where('id_periode', $periode->id_periode)->where('fase', '3')->first();
        if ($fase3 && now()->gt(\Carbon\Carbon::parse($fase3->tanggal_tutup)->endOfDay())) {
            return redirect()->route('admin.kegiatan.index')->with('error', 'Gagal! Masa pengusulan dan pencatatan kegiatan (Fase 3) sudah ditutup.');
        }
 
        // 4. Lanjutkan proses validasi dan penyimpanan asli milikmu
        // Cek dulu apakah ada di tempat sampah
        $trashedKegiatan = \App\Models\Kegiatan::onlyTrashed()
            ->where('nama_kegiatan', $request->nama_kegiatan)
            ->where('bulan', $request->bulan)
            ->where('tahun_kegiatan', $request->tahun_kegiatan)
            ->where('id_periode', $periode->id_periode)
            ->first();
 
        if ($trashedKegiatan) {
            return redirect()->back()->withInput()->with('trash_duplicate', [
                'id' => $trashedKegiatan->id_kegiatan,
                'nama' => $trashedKegiatan->nama_kegiatan,
                'type' => 'kegiatan',
                'field' => 'Kegiatan dengan nama, bulan, dan tahun'
            ]);
        }
 
        $request->validate([
            'nama_kegiatan'  => [
                'required',
                'string',
                'max:150',
                \Illuminate\Validation\Rule::unique('kegiatan')->where(function ($query) use ($request, $periode) {
                    return $query->where('bulan', $request->bulan)
                                 ->where('tahun_kegiatan', $request->tahun_kegiatan)
                                 ->where('id_periode', $periode->id_periode);
                })
            ],
            'bulan'          => 'required|integer|min:1|max:12',
            'tahun_kegiatan' => 'required|integer|in:' . ($periode->tahun - 1) . ',' . $periode->tahun,
            'tim_ids'        => 'nullable|array',
            'tim_ids.*'      => 'exists:tim,id_tim',
        ], [
            'nama_kegiatan.unique' => 'Gagal! Kegiatan dengan nama, bulan, dan tahun yang sama sudah ada di sistem.'
        ]);
 
        // Validasi Custom Cut-off Bulan (berdasarkan siklus September AMS)
        if ($request->tahun_kegiatan == ($periode->tahun - 1) && $request->bulan < 9) {
            return back()->withInput()->withErrors(['bulan' => 'Kegiatan tahun sebelumnya ('.$request->tahun_kegiatan.') hanya bisa dicatat untuk bulan September - Desember.']);
        }
        if ($request->tahun_kegiatan == $periode->tahun && $request->bulan > 9) {
            return back()->withInput()->withErrors(['bulan' => 'Batas akhir kegiatan untuk periode tahun ini ('.$request->tahun_kegiatan.') adalah bulan September.']);
        }
 
        $kegiatan = Kegiatan::create([
            'id_periode'     => $periode->id_periode,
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
 
        if (\App\Models\HasilSmart::where('id_periode', $periode->id_periode)->exists()) {
            return redirect()->route('admin.kegiatan.index')->with('error', 'Sudah ada hasil SMART.');
        }
 
        $timList = \App\Models\Tim::all();
        $assignedTimIds = $kegiatan->tim->pluck('id_tim')->toArray();
 
        return view('admin.kegiatan.edit', compact('kegiatan', 'timList', 'assignedTimIds', 'periode'));
    }
 
    public function update(Request $request, Kegiatan $kegiatan)
    {
        // 1. Tentukan periode DI PALING ATAS agar bisa digunakan untuk validasi di bawahnya
        $periode = Periode::where('status', 'aktif')->first();
 
        // 2. Sekarang pengecekan Fase 3 aman karena $periode sudah ada
        if ($periode) {
            $fase3 = \App\Models\FasePeriode::where('id_periode', $periode->id_periode)->where('fase', '3')->first();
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
 
        if ($periode && HasilSmart::where('id_periode', $periode->id_periode)->exists()) {
            return redirect()->route('admin.kegiatan.index')
                ->with('error', 'Jadwal tidak dapat diubah karena perhitungan SMART sudah dilakukan.');
        }
 
        $periodeId = $periode ? $periode->id_periode : $kegiatan->id_periode;
        $trashedKegiatan = \App\Models\Kegiatan::onlyTrashed()
            ->where('nama_kegiatan', $request->nama_kegiatan)
            ->where('bulan', $request->bulan)
            ->where('tahun_kegiatan', $request->tahun_kegiatan)
            ->where('id_periode', $periodeId)
            ->where('id_kegiatan', '!=', $kegiatan->id_kegiatan)
            ->first();
 
        if ($trashedKegiatan) {
            return redirect()->back()->withInput()->with('trash_duplicate', [
                'id' => $trashedKegiatan->id_kegiatan,
                'nama' => $trashedKegiatan->nama_kegiatan,
                'type' => 'kegiatan',
                'field' => 'Kegiatan dengan nama, bulan, dan tahun'
            ]);
        }
 
        $request->validate([
            'nama_kegiatan'  => [
                'required',
                'string',
                'max:150',
                \Illuminate\Validation\Rule::unique('kegiatan')->where(function ($query) use ($request, $periode) {
                    return $query->where('bulan', $request->bulan)
                                 ->where('tahun_kegiatan', $request->tahun_kegiatan)
                                 ->where('id_periode', $periode->id_periode);
                })->ignore($kegiatan->id_kegiatan, 'id_kegiatan')
            ],
            'bulan'          => 'required|integer|min:1|max:12',
            'tahun_kegiatan' => 'required|integer|in:' . ($periode ? ($periode->tahun - 1) . ',' . $periode->tahun : date('Y') - 1 . ',' . date('Y')),
            'tim_ids'        => 'nullable|array',
            'tim_ids.*'      => 'exists:tim,id_tim',
        ], [
            'nama_kegiatan.unique' => 'Gagal! Kegiatan dengan nama, bulan, dan tahun yang sama sudah ada di sistem.'
        ]);
 
        // Validasi Custom Cut-off Bulan (berdasarkan siklus September AMS)
        $periodeTahun = $periode ? $periode->tahun : $kegiatan->tahun_kegiatan;
        if ($request->tahun_kegiatan == ($periodeTahun - 1) && $request->bulan < 9) {
            return back()->withInput()->withErrors(['bulan' => 'Kegiatan tahun sebelumnya ('.$request->tahun_kegiatan.') hanya bisa dicatat untuk bulan September - Desember.']);
        }
        if ($request->tahun_kegiatan == $periodeTahun && $request->bulan > 9) {
            return back()->withInput()->withErrors(['bulan' => 'Batas akhir kegiatan untuk periode tahun ini ('.$request->tahun_kegiatan.') adalah bulan September.']);
        }
 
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
            $fase3 = \App\Models\FasePeriode::where('id_periode', $periode->id_periode)->where('fase', '3')->first();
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
 
        if ($periode && HasilSmart::where('id_periode', $periode->id_periode)->exists()) {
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

    public function destroyAll()
    {
        $periode = Periode::where('status', 'aktif')->first();

        if (!$periode) {
            return redirect()->route('admin.kegiatan.index')
                             ->with('error', 'Belum ada periode aktif. Tidak ada kegiatan yang bisa dihapus.');
        }

        if ($periode->status === 'draft') {
            return redirect()->route('admin.kegiatan.index')
                             ->with('error', 'Periode masih berbentuk Draf. Kegiatan tidak dapat dihapus.');
        }

        if ($periode->status === 'selesai') {
            return redirect()->route('admin.kegiatan.index')
                             ->with('error', 'Periode sudah ditutup. Kegiatan tidak dapat dihapus.');
        }

        if (HasilSmart::where('id_periode', $periode->id_periode)->exists()) {
            return redirect()->route('admin.kegiatan.index')
                             ->with('error', 'Jadwal tidak dapat diubah karena perhitungan SMART sudah dilakukan.');
        }

        $fase3 = \App\Models\FasePeriode::where('id_periode', $periode->id_periode)
                    ->where('fase', '3')
                    ->first();

        if ($fase3 && now()->gt(\Carbon\Carbon::parse($fase3->tanggal_tutup)->endOfDay())) {
            return redirect()->route('admin.kegiatan.index')
                             ->with('error', 'Gagal! Fase pencatatan kegiatan sudah ditutup. Kegiatan tidak dapat dihapus.');
        }

        $kegiatanToDelete = Kegiatan::where('id_periode', $periode->id_periode)
            ->whereDoesntHave('detailMitra')
            ->get();

        $jumlahDihapus = $kegiatanToDelete->count();
        $jumlahTerkunci = Kegiatan::where('id_periode', $periode->id_periode)
            ->whereHas('detailMitra')
            ->count();

        if ($jumlahDihapus === 0) {
            if ($jumlahTerkunci > 0) {
                return redirect()->route('admin.kegiatan.index')
                                 ->with('error', 'Tidak ada kegiatan yang bisa dihapus karena semua kegiatan sudah memiliki realisasi mitra.');
            }

            return redirect()->route('admin.kegiatan.index')
                             ->with('error', 'Tidak ada kegiatan yang dapat dihapus.');
        }

        foreach ($kegiatanToDelete as $item) {
            $item->tim()->detach();
        }

        Kegiatan::whereIn('id_kegiatan', $kegiatanToDelete->pluck('id_kegiatan')->toArray())->delete();
        ActivityLog::catat('hapus', 'Kegiatan', 'Menghapus ' . $jumlahDihapus . ' kegiatan via Hapus Semua');

        $pesan = "$jumlahDihapus kegiatan berhasil dipindahkan ke Tempat Sampah.";
        if ($jumlahTerkunci > 0) {
            $pesan .= " $jumlahTerkunci kegiatan lainnya tidak dapat dihapus karena sudah memiliki realisasi mitra.";
        }

        return redirect()->route('admin.kegiatan.index')->with('success', $pesan);
    }
 
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
        ]);
 
        $importer = new KegiatanImport;
        Excel::import($importer, $request->file('file'));
 
        $pesan = "Import selesai: {$importer->berhasil} kegiatan berhasil ditambahkan";
        if ($importer->duplikat > 0) {
            $pesan .= ", {$importer->duplikat} dilewati (data sudah ada)";
        }
        if ($importer->sampah > 0) {
            $pesan .= ", {$importer->sampah} data ada di Tempat Sampah (tidak di-import)";
            session()->flash('trash_import', [
                'count' => $importer->sampah,
                'ids' => $importer->sampahIds,
                'type' => 'kegiatan'
            ]);
        }
 
        ActivityLog::catat('import', 'Kegiatan', 'Import data kegiatan: ' . $importer->berhasil . ' ditambahkan');
 
        $type = ($importer->berhasil == 0 && ($importer->duplikat > 0 || $importer->sampah > 0)) ? 'error' : 
               (($importer->berhasil > 0 && ($importer->duplikat > 0 || $importer->sampah > 0)) ? 'warning' : 'success');
 
        return redirect()->route('admin.kegiatan.index')->with($type, $pesan);
    }
 
    public function downloadTemplate()
    {
        return Excel::download(new KegiatanTemplateExport, 'template_import_kegiatan.xlsx');
    }
}