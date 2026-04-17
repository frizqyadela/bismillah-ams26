<?php
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Tim;
use App\Models\PenilaianAdministrasi; // Tambahkan ini
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
 
class AkunController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();
 
        if ($request->search) {
            $query->where('nama', 'like', '%'.$request->search.'%')
                  ->orWhere('username', 'like', '%'.$request->search.'%');
        }
 
        if ($request->role) {
            $query->where('role', $request->role);
        }
 
        $akun = $query->orderBy('role')->orderBy('nama')->paginate(15)->withQueryString();
 
        return view('admin.akun.index', compact('akun'));
    }
 
    public function create()
    {
        return view('admin.akun.create');
    }
 
    public function store(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:users,username',
            'password' => 'required|string|min:8|confirmed',
            'role'     => 'required|in:admin,ketua_tim,tim_keuangan',
        ]);
 
        User::create([
            'nama'     => $request->nama,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
            'status_aktif' => true, // Default aktif saat dibuat
        ]);
 
        return redirect()->route('admin.akun.index')
                         ->with('success', 'Akun berhasil dibuat.');
    }
 
    public function edit(User $akun)
    {
        return view('admin.akun.edit', compact('akun'));
    }
 
    public function update(Request $request, User $akun)
    {
        $request->validate([
            'nama'     => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:users,username,'.$akun->id,
            'role'     => 'required|in:admin,ketua_tim,tim_keuangan',
        ]);
 
        $akun->update([
            'nama'     => $request->nama,
            'username' => $request->username,
            'role'     => $request->role,
        ]);
 
        return redirect()->route('admin.akun.index')
                         ->with('success', 'Akun berhasil diperbarui.');
    }

    public function toggleStatus(User $akun)
    {
        // 1. Mencegah bunuh diri (Nonaktifkan diri sendiri)
        if ($akun->id === Auth::id()) {
            return back()->with('error', 'Anda tidak bisa menonaktifkan akun sendiri.');
        }

        // 2. GEMBOK SAAT AKAN DINONAKTIFKAN
        if ($akun->status_aktif == 1) {
            
            // Aturan A: Jika dia Ketua Tim, cegah dinonaktifkan SEBELUM timnya dialihkan ke orang lain
            if (\App\Models\Tim::where('id_ketua', $akun->id)->exists()) {
                return back()->with('error', 'Peringatan: Akun ini masih memegang jabatan sebagai Ketua Tim aktif! Silakan ganti Ketua Tim tersebut di menu Kelola Tim terlebih dahulu sebelum menonaktifkan akunnya.');
            }

        }

        // 3. Eksekusi Perubahan Status
        $akun->update([
            'status_aktif' => !$akun->status_aktif
        ]);

        $status = $akun->status_aktif ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Akun {$akun->nama} berhasil {$status}.");
    }
 
    public function destroy(User $akun)
    {
        // 1. Jangan hapus akun sendiri
        if ($akun->id === Auth::id()) {
            return back()->with('error', 'Tidak bisa menghapus akun sendiri.');
        }
 
        // 2. Cek apakah akun adalah ketua tim aktif di tabel Tim
        if (Tim::where('id_ketua', $akun->id)->exists()) {
            return back()->with('error', 'Gagal Hapus: Akun masih terdaftar sebagai Ketua Tim aktif. Silakan ganti ketua tim terlebih dahulu atau nonaktifkan saja akunnya.');
        }

        // 3. Cek riwayat penilaian (Integritas Data)
        if (PenilaianAdministrasi::where('id_penilai', $akun->id)->exists()) {
            return back()->with('error', 'Gagal Hapus: Akun ini memiliki riwayat penilaian (C5). Disarankan untuk MENONAKTIFKAN akun saja agar data penilaian tidak rusak.');
        }
 
        $akun->delete();
        return redirect()->route('admin.akun.index')
                         ->with('success', 'Akun berhasil dihapus permanen karena tidak memiliki riwayat data.');
    }

    public function resetPassword(Request $request, User $akun)
    {
        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);
 
        $akun->update(['password' => Hash::make($request->password)]);
 
        return redirect()->route('admin.akun.index')
                         ->with('success', 'Password berhasil direset.');
    }
}