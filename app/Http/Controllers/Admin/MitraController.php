<?php
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\Mitra;
use App\Models\ActivityLog;
use App\Imports\MitraImport;
use App\Exports\MitraTemplateExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
 
class MitraController extends Controller
{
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
 
    public function create()
    {
        $kodeMitra = Mitra::generateKodeMitra();
        return view('admin.mitra.create', compact('kodeMitra'));
    }
 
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
            'no_telp'         => 'nullable|string|max:20',
            'email'           => 'nullable|email|max:100',
            'alamat'          => 'nullable|string',
            'status_aktif'    => 'required|boolean',
            'tahun_bergabung' => 'nullable|integer|min:2000|max:' . (date('Y') + 1),
        ]);

        $data = $request->except('kode_mitra');
        $data['kode_mitra'] = Mitra::generateKodeMitra();

        $mitra = Mitra::create($data);

        // ── Log ─────────────────────────────────────────────────
        ActivityLog::catat('tambah', 'Mitra', 'Menambahkan mitra baru: ' . $mitra->nama . ' (' . $mitra->kode_mitra . ')');

        return redirect()->route('admin.mitra.index')
                         ->with('success', 'Mitra berhasil ditambahkan.');
    }
 
    public function show(Mitra $mitra)
    {
        return view('admin.mitra.show', compact('mitra'));
    }
 
    public function edit(Mitra $mitra)
    {
        return view('admin.mitra.edit', compact('mitra'));
    }
 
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
            'no_telp'         => 'nullable|string|max:20',
            'email'           => 'nullable|email|max:100',
            'alamat'          => 'nullable|string',
            'status_aktif'    => 'required|boolean',
            'tahun_bergabung' => 'nullable|integer|min:2000|max:' . (date('Y') + 1),
        ]);

        // Cek: jika status diubah menjadi tidak aktif, pastikan mitra belum dinilai
        if ((int) $request->status_aktif === 0 && $mitra->status_aktif) {
            $sudahDinilai = \App\Models\PenilaianTeknis::where('id_mitra', $mitra->id)->exists()
                         || \App\Models\PenilaianAdministrasi::where('id_mitra', $mitra->id)->exists();

            if ($sudahDinilai) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Mitra tidak dapat dinonaktifkan karena sudah memiliki data penilaian pada suatu kegiatan.');
            }
        }

        $mitra->update($request->except('kode_mitra'));

        // ── Log ─────────────────────────────────────────────────
        ActivityLog::catat('ubah', 'Mitra', 'Memperbarui data mitra: ' . $mitra->nama . ' (' . $mitra->kode_mitra . ')');
 
        return redirect()->route('admin.mitra.index')
                         ->with('success', 'Data mitra berhasil diperbarui.');
    }
 
    public function destroy(Mitra $mitra)
    {
        // Cek: mitra yang sudah di-assign ke kegiatan DAN sudah dinilai tidak bisa dihapus
        $sudahDiAssign = \App\Models\KegiatanMitra::where('id_mitra', $mitra->id)->exists();
        $sudahDinilai  = \App\Models\PenilaianTeknis::where('id_mitra', $mitra->id)->exists()
                      || \App\Models\PenilaianAdministrasi::where('id_mitra', $mitra->id)->exists();

        if ($sudahDiAssign && $sudahDinilai) {
            return redirect()->route('admin.mitra.index')
                ->with('error', 'Mitra "' . $mitra->nama . '" tidak dapat dihapus karena sudah di-assign ke kegiatan dan memiliki data penilaian.');
        }

        $namaMitra = $mitra->nama;
        $kodeMitra = $mitra->kode_mitra;
        $mitra->delete();

        // ── Log ─────────────────────────────────────────────────
        ActivityLog::catat('hapus', 'Mitra', 'Menghapus mitra: ' . $namaMitra . ' (' . $kodeMitra . ')');

        return redirect()->route('admin.mitra.index')
                         ->with('success', 'Mitra berhasil dihapus.');
    }
 
    public function downloadTemplate()
    {
        return Excel::download(new MitraTemplateExport, 'template_import_mitra.xlsx');
    }
 
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
        ]);

        $importer = new MitraImport;
        Excel::import($importer, $request->file('file'));

        $pesan = "Import selesai: {$importer->berhasil} mitra berhasil ditambahkan";

        if ($importer->duplikat > 0) {
            $pesan .= ", {$importer->duplikat} dilewati (nama sudah ada)";
        }
        if ($importer->dilewati > 0) {
            $pesan .= ", {$importer->dilewati} baris kosong dilewati";
        }
        $pesan .= ".";

        if (!empty($importer->gagal)) {
            session()->flash('import_warnings', $importer->gagal);
        }

        // ── Log ─────────────────────────────────────────────────
        ActivityLog::catat('import', 'Mitra', 'Import data mitra: ' . $importer->berhasil . ' berhasil ditambahkan');

        $type = $importer->berhasil > 0 ? 'success' : 'error';

        return redirect()->route('admin.mitra.index')
                         ->with($type, $pesan);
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

        $tahunList = Mitra::whereNotNull('tahun_bergabung')
                          ->distinct()
                          ->orderBy('tahun_bergabung')
                          ->pluck('tahun_bergabung');

        $filterStatus = $request->status;
        $filterTahun  = $request->tahun;

        return view('admin.mitra.cetak', compact('mitra', 'tahunList', 'filterStatus', 'filterTahun'));
    }

    public function destroyBulk(Request $request)
    {
        $request->validate(['ids' => 'required|array']);

        // Filter: jangan hapus mitra yang sudah di-assign DAN sudah dinilai
        $mitraProtected = \App\Models\Mitra::whereIn('id', $request->ids)
            ->whereHas('kegiatanMitra')
            ->where(function ($q) {
                $q->whereHas('penilaianTeknis')
                  ->orWhereHas('penilaianAdministrasi');
            })->pluck('nama')->toArray();

        $idsToDelete = array_filter($request->ids, function ($id) use ($mitraProtected) {
            $mitra = \App\Models\Mitra::find($id);
            return !in_array($mitra?->nama, $mitraProtected);
        });

        $jumlah = count($idsToDelete);

        if ($jumlah > 0) {
            Mitra::whereIn('id', array_values($idsToDelete))->delete();
            ActivityLog::catat('hapus', 'Mitra', 'Menghapus ' . $jumlah . ' mitra sekaligus');
        }

        $pesan = $jumlah . ' mitra berhasil dihapus.';
        if (!empty($mitraProtected)) {
            $pesan .= ' ' . count($mitraProtected) . ' mitra tidak dapat dihapus karena sudah memiliki penilaian: ' . implode(', ', $mitraProtected) . '.';
        }

        return redirect()->route('admin.mitra.index')->with($jumlah > 0 ? 'success' : 'error', $pesan);
    }

    public function destroyAll()
    {
        $jumlah = Mitra::count();
        
        \App\Models\KegiatanMitra::whereIn('id_mitra', Mitra::pluck('id'))->delete();
        \App\Models\Usulan::whereIn('id_mitra', Mitra::pluck('id'))->delete();
        \App\Models\PenilaianTeknis::whereIn('id_mitra', Mitra::pluck('id'))->delete();
        \App\Models\PenilaianAdministrasi::whereIn('id_mitra', Mitra::pluck('id'))->delete();
        \App\Models\HasilSmart::whereIn('id_mitra', Mitra::pluck('id'))->delete();
        \App\Models\KonfirmasiTeladan::whereIn('id_mitra', Mitra::pluck('id'))->delete();
        
        Mitra::query()->delete();

        // ── Log ─────────────────────────────────────────────────
        ActivityLog::catat('hapus', 'Mitra', 'Menghapus semua data mitra (' . $jumlah . ' mitra)');

        return redirect()->route('admin.mitra.index')
                        ->with('success', 'Semua ' . $jumlah . ' mitra berhasil dihapus.');
    }
}