<?php
 
namespace App\Http\Controllers;
 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
 
class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('profile.index', compact('user'));
    }
 
    public function update(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
 
        $request->validate([
            'nama'     => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id_user . ',id_user',
        ]);
 
        $data = [
            'nama'     => $request->nama,
            'username' => $request->username,
        ];
 
        // Penanganan Foto dari Cropper (Base64)
        if ($request->filled('foto_cropped')) {
            $imageData = $request->foto_cropped;
            
            // Format: data:image/jpeg;base64,...
            if (preg_match('/^data:image\/(\w+);base64,/', $imageData, $type)) {
                $imageData = substr($imageData, strpos($imageData, ',') + 1);
                $type = strtolower($type[1]); // jpeg, png, etc.
 
                if (in_array($type, ['jpg', 'jpeg', 'png', 'gif'])) {
                    $imageData = base64_decode($imageData);
 
                    if ($imageData !== false) {
                        // Hapus foto lama jika ada
                        if ($user->foto && Storage::disk('public')->exists($user->foto)) {
                            Storage::disk('public')->delete($user->foto);
                        }
 
                        $fileName = 'avatars/' . $user->id_user . '_' . time() . '.' . $type;
                        Storage::disk('public')->put($fileName, $imageData);
                        $data['foto'] = $fileName;
                    }
                }
            }
        }
 
        $user->update($data);
 
        return back()->with('success', 'Profil berhasil diperbarui.');
    }
 
    public function destroyFoto()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
 
        if ($user->foto && Storage::disk('public')->exists($user->foto)) {
            Storage::disk('public')->delete($user->foto);
        }
 
        $user->update(['foto' => null]);
 
        return back()->with('success', 'Foto profil berhasil dihapus.');
    }
 
    public function gantiPassword(Request $request)
    {
        $request->validate([
            'password_sekarang' => 'required|current_password',
            'password_baru' => 'required|min:8|confirmed',
        ]);
 
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->update([
            'password' => Hash::make($request->password_baru),
        ]);
 
        return back()->with('success', 'Password berhasil diperbarui.');
    }
}