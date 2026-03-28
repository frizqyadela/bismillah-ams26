<?php
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Tim;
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
            'role'     => 'required|in:ketua_tim,tim_keuangan,supervisor,admin',
        ], [
            'nama.required'      => 'Nama wajib diisi.',
            'username.required'  => 'Username wajib diisi.',
            'username.unique'    => 'Username sudah digunakan.',
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'role.required'      => 'Role wajib dipilih.',
        ]);
 
        User::create([
            'nama'     => $request->nama,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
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
            'role'     => 'required|in:ketua_tim,tim_keuangan,supervisor,admin',
        ]);
 
        $akun->update([
            'nama'     => $request->nama,
            'username' => $request->username,
            'role'     => $request->role,
        ]);
 
        return redirect()->route('admin.akun.index')
                         ->with('success', 'Akun berhasil diperbarui.');
    }
 
    public function resetPassword(Request $request, User $akun)
    {
        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ], [
            'password.required'  => 'Password baru wajib diisi.',
            'password.min'       => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);
 
        $akun->update(['password' => Hash::make($request->password)]);
 
        return redirect()->route('admin.akun.index')
                         ->with('success', 'Password akun '.$akun->nama.' berhasil direset.');
    }
 
    public function destroy(User $akun)
    {
        // Jangan hapus akun sendiri
        if ($akun->id === Auth::id()) {
            return redirect()->route('admin.akun.index')
                             ->with('error', 'Tidak bisa menghapus akun sendiri.');
        }
 
        // Cek apakah akun adalah ketua tim
        if (Tim::where('id_ketua', $akun->id)->exists()) {
            return redirect()->route('admin.akun.index')
                             ->with('error', 'Akun tidak bisa dihapus karena masih menjadi ketua tim. Lepas dari tim terlebih dahulu.');
        }
 
        $akun->delete();
        return redirect()->route('admin.akun.index')
                         ->with('success', 'Akun berhasil dihapus.');
    }
}