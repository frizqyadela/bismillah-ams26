<?php
 
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\Mitra;
use App\Models\ActivityLog;
use App\Models\DetailKegiatanMitra;
use App\Models\Usulan;
use App\Models\Periode; // Import model Periode untuk pengecekan status
use App\Imports\MitraImport;
use App\Exports\MitraTemplateExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
 
class MitraController extends Controller
{
    /**
     * Menampilkan daftar mitra dengan filter pencarian dan status.
     */
    public function index(Request $request)
    {
        $query = Mitra::query();
 
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('nama', 'like', '%'.$request->search.'%')
                  ->orWhere('kode_mitra', 'like', '%'.$request->search.'%');
            });
        }
 
        if ($request->status !== null && $request->status !== '') {
            $query->where('status_aktif', $request->status);
        }
 
        $mitra = $query->orderBy('nama')->paginate(15)->withQueryString();
 
        return view('admin.mitra.index', compact('mitra'));
    }
 
    /**
     * Form tambah mitra.
     */
    public function create()
    {
        $kodeMitra = Mitra::generateKodeMitra();
        return view('admin.mitra.create', compact('kodeMitra'));
    }
 
    /**
     * Menyimpan data mitra baru.
     */
    public function store(Request $request)
    {
        // 1. Cek duplikat di Tempat Sampah DULU sebelum validasi Laravel
        $inTrash = Mitra::onlyTrashed()
            ->where(function($q) use ($request) {
                if ($request->email) $q->orWhere('email', $request->email);
                if ($request->no_telp) $q->orWhere('no_telp', $request->no_telp);
            })->first();
 
        if ($inTrash) {
            return redirect()->back()->withInput()->with('trash_duplicate', [
                'id' => $inTrash->kode_mitra,
                'nama' => $inTrash->nama,
                'type' => 'mitra',
                'field' => ($inTrash->email == $request->email) ? 'Email' : 'Nomor Telepon'
            ]);
        }
 
        // 2. Baru jalankan validasi standar
        $request->validate([
            'nama'            => 'required|string|max:100',
            'posisi'          => 'nullable|string|max:100',
            'tempat_lahir'    => 'nullable|string|max:100',
            'tanggal_lahir'   => 'nullable|date',
            'jenis_kelamin'   => 'nullable|in:L,P',
            'pendidikan'      => 'nullable|string|max:50',
            'pekerjaan_lain'  => 'nullable|string|max:100',
            'no_telp'         => 'nullable|string|max:20|unique:mitra,no_telp',
            'email'           => 'nullable|email|max:100|unique:mitra,email',
            'alamat'          => 'nullable|string',
            'status_aktif'    => 'required|boolean',
            'tahun_bergabung' => 'nullable|integer|min:2000|max:' . (date('Y') + 1),
        ], [
            'no_telp.unique' => 'Gagal! Nomor telepon ini sudah terdaftar pada mitra lain.',
            'email.unique'   => 'Gagal! Alamat email ini sudah digunakan oleh mitra lain.',
            'nama.required'  => 'Nama mitra wajib diisi.',
        ]);
 
        $data = $request->except('kode_mitra');
        $data['kode_mitra'] = Mitra::generateKodeMitra();
 
        $mitra = Mitra::create($data);
 
        ActivityLog::catat('tambah', 'Mitra', 'Menambahkan mitra baru: ' . $mitra->nama . ' (' . $mitra->kode_mitra . ')');
 
        return redirect()->route('admin.mitra.index')
                          ->with('success', 'Mitra berhasil ditambahkan.');
    }
 
    /**
     * Detail mitra.
     */
    public function show(Mitra $mitra)
    {
        return view('admin.mitra.show', compact('mitra'));
    }
 
    /**
     * Form edit mitra.
     */
    public function edit(Mitra $mitra)
    {
        return view('admin.mitra.edit', compact('mitra'));
    }
 
    /**
     * Update data mitra dengan proteksi status periode terbaru.
     */
    public function update(Request $request, Mitra $mitra)
    {
        $request->validate([
            'nama'            => 'required|string|max:100',
            'posisi'          => 'nullable|string|max:100',
            'tempat_lahir'    => 'nullable|string|max:100',
            'tanggal_lahir'   => 'nullable|date',
            'jenis_kelamin'   => 'nullable|in:L,P',
            'pendidikan'      => 'nullable|string|max:50',
            'pekerjaan_lain'  => 'nullable|string|max:100',
            'no_telp'         => 'nullable|string|max:20|unique:mitra,no_telp,' . $mitra->kode_mitra . ',kode_mitra',
            'email'           => 'nullable|email|max:100|unique:mitra,email,' . $mitra->kode_mitra . ',kode_mitra',
            'alamat'          => 'nullable|string',
            'status_aktif'    => 'required|boolean',
            'tahun_bergabung' => 'nullable|integer|min:2000|max:' . (date('Y') + 1),
        ], [
            'no_telp.unique' => 'Gagal disimpan! Nomor telepon ini sudah dipakai mitra lain.',
            'email.unique'   => 'Gagal disimpan! Email ini sudah dipakai oleh mitra lain.',
            'nama.required'  => 'Nama mitra tidak boleh dikosongkan.',
        ]);
 
        // LOGIKA PROTEKSI PERIODE: Hanya cek jika Admin mencoba menonaktifkan mitra (Aktif -> Nonaktif)
        if ((int) $request->status_aktif === 0 && $mitra->status_aktif == 1) {
            
            // Ambil periode terbaru yang berstatus 'aktif' atau 'draft'
            $periodeTerbaru = Periode::whereIn('status', ['aktif', 'draft'])->latest()->first();
 
            if ($periodeTerbaru) {
                // Cek apakah mitra diusulkan di periode terbaru tersebut
                $sudahDiusulkan = Usulan::where('kode_mitra', $mitra->kode_mitra)
                                        ->where('id_periode', $periodeTerbaru->id_periode)
                                        ->exists();
 
                // Cek apakah mitra terdaftar dalam kegiatan di periode terbaru tersebut
                $sedangDitugaskan = DetailKegiatanMitra::where('kode_mitra', $mitra->kode_mitra)
                                        ->whereHas('kegiatan', fn($q) => $q->where('id_periode', $periodeTerbaru->id_periode))
                                        ->exists();
 
                if ($sedangDitugaskan || $sudahDiusulkan) {
                    return redirect()->back()
                        ->withInput()
                        ->with('error', 'Gagal dinonaktifkan! Mitra "' . $mitra->nama . '" sedang terlibat dalam kegiatan atau usulan pada periode ' . $periodeTerbaru->nama_periode . '. Selesaikan penilaian atau hapus penugasan mitra terlebih dahulu.');
                }
            }
        }
 
        $mitra->update($request->except('kode_mitra'));
 
        ActivityLog::catat('ubah', 'Mitra', 'Memperbarui data mitra: ' . $mitra->nama . ' (' . $mitra->kode_mitra . ')');
 
        return redirect()->route('admin.mitra.index')
                          ->with('success', 'Data mitra berhasil diperbarui.');
    }
 
    /**
     * Hapus satu data mitra dengan proteksi periode terbaru.
     */
    public function destroy(Mitra $mitra)
    {
        $periodeTerbaru = Periode::whereIn('status', ['aktif', 'draft'])->latest()->first();
 
        if ($periodeTerbaru) {
            $sedangDitugaskan = DetailKegiatanMitra::where('kode_mitra', $mitra->kode_mitra)
                                    ->whereHas('kegiatan', fn($q) => $q->where('id_periode', $periodeTerbaru->id_periode))
                                    ->exists();
            $sudahDiusulkan   = Usulan::where('kode_mitra', $mitra->kode_mitra)
                                    ->where('id_periode', $periodeTerbaru->id_periode)
                                    ->exists();
 
            if ($sedangDitugaskan || $sudahDiusulkan) {
                return redirect()->route('admin.mitra.index')
                    ->with('error', 'Gagal dihapus! Mitra "' . $mitra->nama . '" sedang aktif digunakan pada periode ' . $periodeTerbaru->nama_periode . '.');
            }
        }
 
        $namaMitra = $mitra->nama;
        $kodeMitra = $mitra->kode_mitra;
        $mitra->delete();
 
        ActivityLog::catat('hapus', 'Mitra', 'Menghapus mitra: ' . $namaMitra . ' (' . $kodeMitra . ')');
 
        return redirect()->route('admin.mitra.index')
                         ->with('success', 'Mitra berhasil dihapus.');
    }
 
    /**
     * Hapus beberapa mitra (Bulk Delete) dengan proteksi.
     */
    public function destroyBulk(Request $request)
    {
        $request->validate(['ids' => 'required|array']);
        $periodeTerbaru = Periode::whereIn('status', ['aktif', 'draft'])->latest()->first();
 
        $idsToDelete = [];
        $mitraProtectedCount = 0;
 
        foreach ($request->ids as $id) {
            $isUsed = false;
            if ($periodeTerbaru) {
                $sedangDitugaskan = DetailKegiatanMitra::where('kode_mitra', $id)
                                        ->whereHas('kegiatan', fn($q) => $q->where('id_periode', $periodeTerbaru->id_periode))
                                        ->exists();
                $sudahDiusulkan   = Usulan::where('kode_mitra', $id)
                                        ->where('id_periode', $periodeTerbaru->id_periode)
                                        ->exists();
                $isUsed = $sedangDitugaskan || $sudahDiusulkan;
            }
 
            if ($isUsed) {
                $mitraProtectedCount++;
            } else {
                $idsToDelete[] = $id;
            }
        }
 
        if (count($idsToDelete) > 0) {
            Mitra::whereIn('kode_mitra', $idsToDelete)->delete();
            ActivityLog::catat('hapus', 'Mitra', 'Menghapus ' . count($idsToDelete) . ' mitra via bulk delete');
        }
 
        $pesan = count($idsToDelete) . ' mitra berhasil dihapus.';
        if ($mitraProtectedCount > 0) {
            $pesan .= " $mitraProtectedCount mitra lainnya gagal dihapus karena sedang aktif di periode berjalan.";
        }
 
        return redirect()->route('admin.mitra.index')->with('success', $pesan);
    }
 
    /**
     * Bersihkan semua mitra yang tidak aktif di periode terbaru.
     */
    public function destroyAll()
    {
        $periodeTerbaru = Periode::whereIn('status', ['aktif', 'draft'])->latest()->first();
        
        $allUsedIds = [];
        if ($periodeTerbaru) {
            $usedMitraIds = DetailKegiatanMitra::whereHas('kegiatan', fn($q) => $q->where('id_periode', $periodeTerbaru->id_periode))
                                        ->pluck('kode_mitra')->toArray();
            $usedUsulanIds = Usulan::where('id_periode', $periodeTerbaru->id_periode)
                                        ->pluck('kode_mitra')->toArray();
            $allUsedIds = array_unique(array_merge($usedMitraIds, $usedUsulanIds));
        }
 
        // Hapus yang TIDAK dipakai di periode terbaru
        $mitraToDelete = Mitra::whereNotIn('kode_mitra', $allUsedIds);
        $jumlahDihapus = $mitraToDelete->count();
 
        if ($jumlahDihapus > 0) {
            $mitraToDelete->delete();
            ActivityLog::catat('hapus', 'Mitra', 'Membersihkan data mitra tidak aktif (' . $jumlahDihapus . ' data)');
            
            return redirect()->route('admin.mitra.index')
                             ->with('success', "$jumlahDihapus data mitra berhasil dibersihkan. Mitra yang sedang aktif di periode " . ($periodeTerbaru->nama_periode ?? '') . " tetap dipertahankan.");
        }
 
        // Cek apakah tabel mitra memang kosong sama sekali
        if (Mitra::count() === 0) {
            return redirect()->route('admin.mitra.index')
                             ->with('error', 'Tidak ada data mitra di sistem untuk dihapus.');
        }
 
        return redirect()->route('admin.mitra.index')
                         ->with('error', 'Tidak ada data mitra yang bisa dihapus karena semuanya sedang aktif di periode berjalan.');
    }
 
    /**
     * Import data dari Excel.
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
        ]);
 
        $importer = new MitraImport;
        Excel::import($importer, $request->file('file'));
 
        $pesan = "Import selesai: {$importer->berhasil} mitra berhasil ditambahkan";
        if ($importer->duplikat > 0) {
            $pesan .= ", {$importer->duplikat} dilewati (data sudah ada)";
        }
        if ($importer->sampah > 0) {
            $pesan .= ", {$importer->sampah} data ada di Tempat Sampah (tidak di-import)";
            session()->flash('trash_import', [
                'count' => $importer->sampah,
                'ids' => $importer->sampahIds,
                'type' => 'mitra'
            ]);
        }
        
        ActivityLog::catat('import', 'Mitra', 'Import data mitra: ' . $importer->berhasil . ' ditambahkan');
 
        $type = ($importer->berhasil == 0 && ($importer->duplikat > 0 || $importer->sampah > 0)) ? 'error' : 
               (($importer->berhasil > 0 && ($importer->duplikat > 0 || $importer->sampah > 0)) ? 'warning' : 'success');
 
        return redirect()->route('admin.mitra.index')->with($type, $pesan);
    }
 
    public function downloadTemplate()
    {
        return Excel::download(new MitraTemplateExport, 'template_import_mitra.xlsx');
    }
 
    public function cetak(Request $request)
    {
        $query = Mitra::query();
        if ($request->status !== null && $request->status !== '') {
            $query->where('status_aktif', $request->status);
        }
        if ($request->tahun) {
            $query->where('tahun_bergabung', $request->tahun);
        }
 
        $mitra = $query->orderBy('nama')->get();
        $tahunList = Mitra::whereNotNull('tahun_bergabung')->distinct()->orderBy('tahun_bergabung')->pluck('tahun_bergabung');
 
        return view('admin.mitra.cetak', compact('mitra', 'tahunList'));
    }
}