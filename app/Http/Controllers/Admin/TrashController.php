<?php
 
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\Mitra;
use App\Models\Periode;
use App\Models\Tim;
use App\Models\Kegiatan;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
 
class TrashController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'mitra');
 
        $mitra = Mitra::onlyTrashed()->latest('deleted_at')->get();
        $tim = Tim::onlyTrashed()->latest('deleted_at')->get();
        $kegiatan = Kegiatan::onlyTrashed()->latest('deleted_at')->get();
 
        return view('admin.trash.index', compact('tab', 'mitra', 'tim', 'kegiatan'));
    }
 
    public function restore($type, $id)
    {
        $model = $this->getModel($type, $id, true);
        
        if (!$model) {
            return redirect()->back()->with('error', 'Data tidak ditemukan di tempat sampah.');
        }
 
        $name = $model->nama ?? $model->nama_periode ?? $model->nama_tim ?? $model->nama_kegiatan ?? 'Data';
        $model->restore();
 
        ActivityLog::catat('tambah', 'Trash', 'Memulihkan data ' . $type . ': ' . $name);
 
        return redirect()->back()
                         ->with('success', "Data $type '$name' berhasil dikembalikan.");
    }
 
    public function forceDelete($type, $id)
    {
        $model = $this->getModel($type, $id, true);
 
        if (!$model) {
            return redirect()->back()->with('error', 'Data tidak ditemukan.');
        }
 
        $name = $model->nama ?? $model->nama_periode ?? $model->nama_tim ?? $model->nama_kegiatan ?? 'Data';
        
        // Hapus permanen
        $model->forceDelete();
 
        ActivityLog::catat('hapus', 'Trash', 'Menghapus permanen data ' . $type . ': ' . $name);
 
        return redirect()->route('admin.trash.index', ['tab' => $type])
                         ->with('success', "Data $type '$name' telah dihapus secara permanen.");
    }
 
    public function restoreAll($type)
    {
        $query = $this->getQuery($type);
        if (!$query) return redirect()->back()->with('error', 'Tipe data tidak valid.');
 
        $count = $query->onlyTrashed()->count();
        if ($count === 0) return redirect()->back()->with('error', 'Tidak ada data untuk dipulihkan.');
 
        $query->onlyTrashed()->restore();
 
        ActivityLog::catat('tambah', 'Trash', "Memulihkan semua data $type ($count data)");
 
        return redirect()->back()
                         ->with('success', "Semua data $type ($count data) berhasil dipulihkan.");
    }
 
    public function restoreSelected(Request $request, $type)
    {
        $request->validate(['ids' => 'required|array']);
        $query = $this->getQuery($type);
        
        if (!$query) return redirect()->back()->with('error', 'Tipe data tidak valid.');
 
        $pkName = match($type) {
            'mitra'    => 'kode_mitra',
            'tim'      => 'id_tim',
            'kegiatan' => 'id_kegiatan',
            default    => 'id'
        };
 
        $count = $query->onlyTrashed()->whereIn($pkName, $request->ids)->count();
        $query->onlyTrashed()->whereIn($pkName, $request->ids)->restore();
 
        ActivityLog::catat('tambah', 'Trash', "Memulihkan $count data $type via bulk restore");
 
        return redirect()->back()
                         ->with('success', "$count data $type berhasil dipulihkan.");
    }
 
    public function emptyTrash($type)
    {
        $query = $this->getQuery($type);
        if (!$query) return redirect()->back()->with('error', 'Tipe data tidak valid.');
 
        $count = $query->onlyTrashed()->count();
        if ($count === 0) return redirect()->back()->with('error', 'Tempat sampah sudah kosong.');
 
        $query->onlyTrashed()->forceDelete();
 
        ActivityLog::catat('hapus', 'Trash', "Mengosongkan tempat sampah $type ($count data)");
 
        return redirect()->route('admin.trash.index', ['tab' => $type])
                         ->with('success', "Semua data $type ($count data) telah dihapus permanen.");
    }
 
    private function getModel($type, $id, $onlyTrashed = false)
    {
        $query = $this->getQuery($type);
        if (!$query) return null;
 
        if ($onlyTrashed) {
            $query->onlyTrashed();
        }
 
        return $query->find($id);
    }
 
    private function getQuery($type)
    {
        return match($type) {
            'mitra'    => Mitra::query(),
            'tim'      => Tim::query(),
            'kegiatan' => Kegiatan::query(),
            default    => null
        };
    }
}
