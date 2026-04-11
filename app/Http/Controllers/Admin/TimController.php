<?php
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\Tim;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
 
class TimController extends Controller
{
    public function index()
    {
        $tim = Tim::with('ketua')->orderBy('nama_tim')->get();
        return view('admin.tim.index', compact('tim'));
    }
 
    public function create()
    {
        $ketuaList = User::where('role', 'ketua_tim')
                         ->whereNotIn('id', Tim::whereNotNull('id_ketua')->pluck('id_ketua'))
                         ->orderBy('nama')
                         ->get();
        return view('admin.tim.create', compact('ketuaList'));
    }
 
    public function store(Request $request)
    {
        $request->validate([
            'nama_tim' => 'required|string|max:100|unique:tim,nama_tim',
            'id_ketua' => 'nullable|exists:users,id',
        ], [
            'nama_tim.required' => 'Nama tim wajib diisi.',
            'nama_tim.unique'   => 'Nama tim sudah digunakan.',
            'id_ketua.exists'   => 'Ketua tim tidak valid.',
        ]);
 
        $tim = Tim::create($request->only(['nama_tim', 'id_ketua']));

        // ── Log ─────────────────────────────────────────────────
        ActivityLog::catat('tambah', 'Tim', 'Menambahkan tim baru: ' . $tim->nama_tim);
 
        return redirect()->route('admin.tim.index')
                         ->with('success', 'Tim berhasil ditambahkan.');
    }
 
    public function edit(Tim $tim)
    {
        $ketuaList = User::where('role', 'ketua_tim')
                         ->where(function($q) use ($tim) {
                             $q->whereNotIn('id', Tim::whereNotNull('id_ketua')
                                                      ->where('id', '!=', $tim->id)
                                                      ->pluck('id_ketua'))
                               ->orWhere('id', $tim->id_ketua);
                         })
                         ->orderBy('nama')
                         ->get();
 
        return view('admin.tim.edit', compact('tim', 'ketuaList'));
    }
 
    public function update(Request $request, Tim $tim)
    {
        $request->validate([
            'nama_tim' => 'required|string|max:100|unique:tim,nama_tim,'.$tim->id,
            'id_ketua' => 'nullable|exists:users,id',
        ]);
 
        $tim->update($request->only(['nama_tim', 'id_ketua']));

        // ── Log ─────────────────────────────────────────────────
        ActivityLog::catat('ubah', 'Tim', 'Memperbarui data tim: ' . $tim->nama_tim);
 
        return redirect()->route('admin.tim.index')
                         ->with('success', 'Data tim berhasil diperbarui.');
    }
 
    public function destroy(Tim $tim)
    {
        if ($tim->usulan()->count() > 0 || $tim->kegiatanMitra()->count() > 0) {
            return redirect()->route('admin.tim.index')
                             ->with('error', 'Tim tidak bisa dihapus karena sudah memiliki data kegiatan atau usulan.');
        }
 
        $namaTim = $tim->nama_tim;
        $tim->delete();

        // ── Log ─────────────────────────────────────────────────
        ActivityLog::catat('hapus', 'Tim', 'Menghapus tim: ' . $namaTim);

        return redirect()->route('admin.tim.index')
                         ->with('success', 'Tim berhasil dihapus.');
    }
}