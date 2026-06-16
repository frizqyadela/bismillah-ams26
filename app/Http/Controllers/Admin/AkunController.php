<?php
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Tim;
 
use App\Models\KonfirmasiTeladan; // Tambahkan ini untuk cek riwayat Supervisor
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
            // PERBAIKAN: Tambahkan 'supervisor' di sini
            'role'     => 'required|in:admin,ketua_tim,tim_keuangan,supervisor',
        ]);
 
         // --- GEMBOK ROLE TUNGGAL (Supervisor & Tim Keuangan) ---
        $roleTunggal = ['supervisor', 'tim_keuangan'];
 
        if (in_array($request->role, $roleTunggal)) {
            if (User::where('role', $request->role)->exists()) {
                $namaRole = $request->role === 'supervisor' ? 'Supervisor' : 'Tim Keuangan';
                return back()->withInput()->with('error', "Gagal! Akun {$namaRole} sudah ada. Sistem hanya mengizinkan satu akun untuk peran ini.");
            }
        }
 
        User::create([
            'nama'     => $request->nama,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
            'status_aktif' => true,
        ]);
 
        return redirect()->route('admin.akun.index')->with('success', 'Akun berhasil dibuat.');
    }
 
    public function edit(User $akun)
    {
        return view('admin.akun.edit', compact('akun'));
    }
 
    public function update(Request $request, User $akun)
    {
        $request->validate([
            'nama'     => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:users,username,'.$akun->id_user.',id_user',
            // PERBAIKAN: Tambahkan 'supervisor' di sini
            'role'     => 'required|in:admin,ketua_tim,tim_keuangan,supervisor',
        ]);
 
        // --- GEMBOK ROLE TUNGGAL SAAT UPDATE ---
        $roleTunggal = ['supervisor', 'tim_keuangan'];
 
        if (in_array($request->role, $roleTunggal) && $akun->role !== $request->role) {
            if (User::where('role', $request->role)->exists()) {
                $namaRole = $request->role === 'supervisor' ? 'Supervisor' : 'Tim Keuangan';
                return back()->withInput()->with('error', "Gagal! Sudah ada akun lain yang menjabat sebagai {$namaRole}.");
            }
        }
        // ----------------------------------------
 
        $akun->update([
            'nama'     => $request->nama,
            'username' => $request->username,
            'role'     => $request->role,
        ]);
 
        return redirect()->route('admin.akun.index')->with('success', 'Akun berhasil diperbarui.');
    }
 
    public function toggleStatus(User $akun)
    {
        if ($akun->id_user === Auth::id()) {
            return back()->with('error', 'Anda tidak bisa menonaktifkan akun sendiri.');
        }
 
        if ($akun->status_aktif == 1) {
            $periodeAktif = \App\Models\Periode::where('status', 'aktif')->first();
            if ($periodeAktif && \App\Models\PimpinanTim::where('id_user', $akun->id_user)->where('id_periode', $periodeAktif->id_periode)->exists()) {
                return back()->with('error', 'Peringatan: Akun ini masih menjabat sebagai Ketua Tim di periode aktif! Ganti Ketua Tim tersebut terlebih dahulu.');
            }
        }
 
        $statusBaru = !$akun->status_aktif;
 
        $akun->update([
            'status_aktif' => $statusBaru
        ]);
 
        $status = $statusBaru ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Akun {$akun->nama} berhasil {$status}.");
    }
 
    public function destroy(User $akun)
    {
        if ($akun->id_user === Auth::id()) {
            return back()->with('error', 'Tidak bisa menghapus akun sendiri.');
        }
 
        // Proteksi: Jangan hapus jika user pernah menjadi pimpinan tim di periode manapun
        if (\App\Models\PimpinanTim::where('id_user', $akun->id_user)->exists()) {
            return back()->with('error', 'Gagal: Akun ini memiliki riwayat sebagai Ketua Tim. Silakan nonaktifkan saja untuk menjaga integritas laporan.');
        }
 
        // PERBAIKAN: Cek riwayat konfirmasi Supervisor agar laporan tidak rusak
        if (KonfirmasiTeladan::where('id_konfirmator', $akun->id_user)->exists()) {
            return back()->with('error', 'Gagal: Akun ini adalah Supervisor yang sudah mengkonfirmasi periode. Silakan nonaktifkan saja.');
        }
 
        $akun->delete();
        return redirect()->route('admin.akun.index')
                         ->with('success', 'Akun berhasil dihapus.');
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