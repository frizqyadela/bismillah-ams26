<?php
namespace App\Http\Controllers\Admin;
  
use App\Http\Controllers\Controller;
use App\Models\Tim;
use App\Models\User;
use App\Models\Periode;
use App\Models\PimpinanTim;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
  
class TimController extends Controller
{
    public function index(Request $request)
    {
        $periodeAktif = Periode::whereIn('status', ['aktif', 'draft'])->orderBy('id_periode', 'desc')->first();
 
        // 1. Buat query dasar
        $query = Tim::with(['pimpinan' => function($q) use ($periodeAktif) {
            if ($periodeAktif) {
                $q->where('id_periode', $periodeAktif->id_periode);
            }
        }, 'pimpinan.user'])->orderBy('id_tim', 'asc');
  
        // 2. Fitur Pencarian (Search) berdasarkan nama tim
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama_tim', 'like', "%{$search}%");
        }
  
        // 3. Fitur Penyaringan (Filter) berdasarkan status ketua tim di periode yang dipilih
        if ($request->filled('filter') && $periodeAktif) {
            if ($request->filter === 'sudah') {
                $query->whereHas('pimpinan', function($q) use ($periodeAktif) {
                    $q->where('id_periode', $periodeAktif->id_periode);
                });
            } elseif ($request->filter === 'belum') {
                $query->whereDoesntHave('pimpinan', function($q) use ($periodeAktif) {
                    $q->where('id_periode', $periodeAktif->id_periode);
                });
            }
        }
  
        $tim = $query->get();
  
        // Hitung total tim yang belum punya ketua (di periode yang dipilih)
        $totalBelumKetua = 0;
        if ($periodeAktif) {
            $totalBelumKetua = Tim::whereDoesntHave('pimpinan', function($q) use ($periodeAktif) {
                $q->where('id_periode', $periodeAktif->id_periode);
            })->count();
        }
  
        return view('admin.tim.index', compact('tim', 'totalBelumKetua', 'periodeAktif'));
    }
   
    public function create()
    {
        $periodeAktif = Periode::whereIn('status', ['aktif', 'draft'])->orderBy('id_periode', 'desc')->first();
        
        // Cari ketua tim yang BELUM punya tim di periode yang dipilih
        $ketuaList = User::where('role', 'ketua_tim')
                         ->whereDoesntHave('pimpinanTim', function($q) use ($periodeAktif) {
                             if ($periodeAktif) $q->where('id_periode', $periodeAktif->id_periode);
                         })
                         ->orderBy('id_user', 'asc')
                         ->get();
 
        return view('admin.tim.create', compact('ketuaList', 'periodeAktif'));
    }
   
    public function store(Request $request)
    {
        // Cek apakah nama tim ada di tempat sampah DULU sebelum validasi unique
        $inTrash = Tim::onlyTrashed()->where('nama_tim', $request->nama_tim)->first();
        if ($inTrash) {
            return redirect()->back()->withInput()->with('trash_duplicate', [
                'id' => $inTrash->id_tim,
                'nama' => $inTrash->nama_tim,
                'type' => 'tim',
                'field' => 'Nama Tim'
            ]);
        }
 
        $request->validate([
            'nama_tim' => 'required|string|max:100|unique:tim,nama_tim',
            'id_ketua' => 'nullable|exists:users,id_user',
        ]);
 
        $tim = Tim::create(['nama_tim' => $request->nama_tim]);
 
        // Jika ada ketua yang dipilih, simpan ke pimpinan_tim untuk periode aktif/terbaru
        if ($request->id_ketua) {
            $periodeAktif = Periode::whereIn('status', ['aktif', 'draft'])->orderBy('id_periode', 'desc')->first();
            if ($periodeAktif) {
                PimpinanTim::create([
                    'id_user'    => $request->id_ketua,
                    'id_tim'     => $tim->id_tim,
                    'id_periode' => $periodeAktif->id_periode
                ]);
            } else {
                return redirect()->route('admin.tim.index')->with('error', 'Tim dibuat, tapi Ketua gagal disimpan karena tidak ada data Periode.');
            }
        }
  
        ActivityLog::catat('tambah', 'Tim', 'Menambahkan tim baru: ' . $tim->nama_tim);
  
        return redirect()->route('admin.tim.index')
                         ->with('success', 'Tim berhasil ditambahkan.');
    }
   
    public function edit(Tim $tim)
    {
        $periodeAktif = Periode::whereIn('status', ['aktif', 'draft'])->orderBy('id_periode', 'desc')->first();
        
        // Cari pimpinan saat ini di periode yang dipilih
        $pimpinanSekarang = null;
        if ($periodeAktif) {
            $pimpinanSekarang = $tim->pimpinan()->where('id_periode', $periodeAktif->id_periode)->first();
        }
 
        // List calon ketua: yang belum punya tim di periode aktif, ATAU ketua tim ini sekarang
        $ketuaList = User::where('role', 'ketua_tim')
                         ->where(function($q) use ($periodeAktif, $pimpinanSekarang) {
                             $q->whereDoesntHave('pimpinanTim', function($q2) use ($periodeAktif) {
                                 if ($periodeAktif) $q2->where('id_periode', $periodeAktif->id_periode);
                             });
                             if ($pimpinanSekarang) {
                                 $q->orWhere('id_user', $pimpinanSekarang->id_user);
                             }
                         })
                         ->orderBy('id_user', 'asc')
                         ->get();
   
        return view('admin.tim.edit', compact('tim', 'ketuaList', 'periodeAktif', 'pimpinanSekarang'));
    }
   
    public function update(Request $request, Tim $tim)
    {
        $inTrash = Tim::onlyTrashed()->where('nama_tim', $request->nama_tim)->where('id_tim', '!=', $tim->id_tim)->first();
        if ($inTrash) {
            return redirect()->back()->withInput()->with('trash_duplicate', [
                'id' => $inTrash->id_tim,
                'nama' => $inTrash->nama_tim,
                'type' => 'tim',
                'field' => 'Nama Tim'
            ]);
        }
 
        $request->validate([
            'nama_tim' => 'required|string|max:100|unique:tim,nama_tim,'.$tim->id_tim.',id_tim',
            'id_ketua' => 'nullable|exists:users,id_user',
        ]);
  
        $tim->update(['nama_tim' => $request->nama_tim]);
 
        $periodeAktif = Periode::whereIn('status', ['aktif', 'draft'])->orderBy('id_periode', 'desc')->first();
        
        if ($periodeAktif) {
            if ($request->id_ketua) {
                // Update atau Create pimpinan di periode yang dipilih
                PimpinanTim::updateOrCreate(
                    ['id_tim' => $tim->id_tim, 'id_periode' => $periodeAktif->id_periode],
                    ['id_user' => $request->id_ketua]
                );
            } else {
                // Jika dikosongkan, hapus pimpinan di periode yang dipilih
                PimpinanTim::where('id_tim', $tim->id_tim)->where('id_periode', $periodeAktif->id_periode)->delete();
            }
        } else {
            if ($request->id_ketua) {
                return redirect()->route('admin.tim.index')->with('error', 'Gagal menyimpan Ketua Tim karena tidak ada data Periode.');
            }
        }
  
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
  
        ActivityLog::catat('hapus', 'Tim', 'Menghapus tim: ' . $namaTim);
  
        return redirect()->route('admin.tim.index')
                         ->with('success', 'Tim berhasil dihapus.');
    }
}