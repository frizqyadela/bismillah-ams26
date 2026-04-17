<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mitra;
use App\Models\ActivityLog;
use App\Models\KegiatanMitra;
use App\Models\Usulan;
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
     * Menyimpan data mitra baru (Manual).
     */
    public function store(Request $request)
    {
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
            // INI ADALAH PESAN CUSTOM-NYA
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
     * Update data mitra.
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
            'no_telp'         => 'nullable|string|max:20|unique:mitra,no_telp,' . $mitra->id,
            'email'           => 'nullable|email|max:100|unique:mitra,email,' . $mitra->id,
            'alamat'          => 'nullable|string',
            'status_aktif'    => 'required|boolean',
            'tahun_bergabung' => 'nullable|integer|min:2000|max:' . (date('Y') + 1),
            ], [
            // INI ADALAH PESAN CUSTOM-NYA
            'no_telp.unique' => 'Gagal disimpan! Nomor telepon ini sudah dipakai mitra lain.',
            'email.unique'   => 'Gagal disimpan! Email ini sudah dipakai oleh mitra lain.',
            'nama.required'  => 'Nama mitra tidak boleh dikosongkan.',
        ]);

        // PROTEKSI: Jika status diubah dari Aktif ke Tidak Aktif
        if ((int) $request->status_aktif === 0 && $mitra->status_aktif == 1) {
            $sedangDitugaskan = KegiatanMitra::where('id_mitra', $mitra->id)->exists();
            $sudahDiusulkan   = Usulan::where('id_mitra', $mitra->id)->exists();

            if ($sedangDitugaskan || $sudahDiusulkan) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Gagal dinonaktifkan! Mitra "' . $mitra->nama . '" sedang terlibat dalam kegiatan atau usulan aktif.');
            }
        }

        $mitra->update($request->except('kode_mitra'));

        ActivityLog::catat('ubah', 'Mitra', 'Memperbarui data mitra: ' . $mitra->nama . ' (' . $mitra->kode_mitra . ')');

        return redirect()->route('admin.mitra.index')
                         ->with('success', 'Data mitra berhasil diperbarui.');
    }

    /**
     * Hapus satu data mitra.
     */
    public function destroy(Mitra $mitra)
    {
        // PROTEKSI: Cek apakah mitra sedang digunakan
        $sedangDitugaskan = KegiatanMitra::where('id_mitra', $mitra->id)->exists();
        $sudahDiusulkan   = Usulan::where('id_mitra', $mitra->id)->exists();

        if ($sedangDitugaskan || $sudahDiusulkan) {
            return redirect()->route('admin.mitra.index')
                ->with('error', 'Gagal dihapus! Mitra "' . $mitra->nama . '" tidak dapat dihapus karena data sedang digunakan dalam kegiatan survei.');
        }

        $namaMitra = $mitra->nama;
        $kodeMitra = $mitra->kode_mitra;
        $mitra->delete();

        ActivityLog::catat('hapus', 'Mitra', 'Menghapus mitra: ' . $namaMitra . ' (' . $kodeMitra . ')');

        return redirect()->route('admin.mitra.index')
                         ->with('success', 'Mitra berhasil dihapus.');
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
        
        ActivityLog::catat('import', 'Mitra', 'Import data mitra: ' . $importer->berhasil . ' ditambahkan');

        // LOGIKA PENENTUAN WARNA NOTIFIKASI
        if ($importer->berhasil == 0 && $importer->duplikat > 0) {
            $type = 'error'; // Akan memunculkan toast Merah
        } elseif ($importer->berhasil > 0 && $importer->duplikat > 0) {
            $type = 'warning'; // Akan memunculkan toast Kuning
        } else {
            $type = 'success'; // Akan memunculkan toast Hijau
        }

        return redirect()->route('admin.mitra.index')->with($type, $pesan);
    }

    /**
     * Hapus beberapa mitra yang dipilih (Bulk Delete).
     */
    public function destroyBulk(Request $request)
    {
        $request->validate(['ids' => 'required|array']);

        $idsToDelete = [];
        $mitraProtectedCount = 0;

        foreach ($request->ids as $id) {
            $sedangDitugaskan = KegiatanMitra::where('id_mitra', $id)->exists();
            $sudahDiusulkan   = Usulan::where('id_mitra', $id)->exists();

            if ($sedangDitugaskan || $sudahDiusulkan) {
                $mitraProtectedCount++;
            } else {
                $idsToDelete[] = $id;
            }
        }

        if (count($idsToDelete) > 0) {
            Mitra::whereIn('id', $idsToDelete)->delete();
            ActivityLog::catat('hapus', 'Mitra', 'Menghapus ' . count($idsToDelete) . ' mitra via bulk delete');
        }

        $pesan = count($idsToDelete) . ' mitra berhasil dihapus.';
        if ($mitraProtectedCount > 0) {
            $pesan .= " $mitraProtectedCount mitra lainnya gagal dihapus karena sedang terlibat kegiatan.";
        }

        return redirect()->route('admin.mitra.index')->with('success', $pesan);
    }

    /**
     * Hapus semua mitra (yang tidak sedang ditugaskan).
     */
    public function destroyAll()
    {
        // Cari ID mitra yang sedang dipakai
        $usedMitraIds = KegiatanMitra::pluck('id_mitra')->toArray();
        $usedUsulanIds = Usulan::pluck('id_mitra')->toArray();
        $allUsedIds = array_unique(array_merge($usedMitraIds, $usedUsulanIds));

        // Hapus yang TIDAK dipakai
        $mitraToDelete = Mitra::whereNotIn('id', $allUsedIds);
        $jumlahDihapus = $mitraToDelete->count();

        if ($jumlahDihapus > 0) {
            $mitraToDelete->delete();
            ActivityLog::catat('hapus', 'Mitra', 'Menghapus semua mitra yang tidak terpakai (' . $jumlahDihapus . ' data)');
            
            return redirect()->route('admin.mitra.index')
                             ->with('success', "$jumlahDihapus data mitra berhasil dibersihkan. Data yang sedang aktif tetap dipertahankan.");
        }

        return redirect()->route('admin.mitra.index')
                         ->with('error', 'Tidak ada data mitra yang bisa dihapus karena semuanya sedang terlibat kegiatan aktif.');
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