@extends('layouts.app')
@section('title', 'Tambah Akun')
@section('page-title', 'Tambah Akun Pengguna')
 
@section('content')
<div class="max-w-xl mx-auto space-y-6">
 
    <div class="flex items-center gap-2 text-sm text-gray-500">
        <a href="{{ route('admin.akun.index') }}" class="hover:text-blue-600">Kelola Akun</a>
        <span>/</span>
        <span class="text-gray-900 font-medium">Tambah Akun</span>
    </div>
 
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-bold text-gray-900">Form Tambah Akun</h2>
            <p class="text-sm text-gray-500 mt-1">Buat akun untuk ketua tim, tim keuangan, atau supervisor</p>
        </div>
 
        <form action="{{ route('admin.akun.store') }}" method="POST" class="p-6 space-y-5">
            @csrf
 
            {{-- Nama Lengkap --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Nama Lengkap <span class="text-red-500">*</span>
                </label>
                <input type="text" name="nama" value="{{ old('nama') }}"
                    placeholder="Contoh: Budi Santoso"
                    class="w-full px-3 py-2 border {{ $errors->has('nama') ? 'border-red-400' : 'border-gray-300' }} rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('nama') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
 
            {{-- Username - autocomplete="off" untuk cegah autofill --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Username <span class="text-red-500">*</span>
                </label>
                <input type="text" name="username" value="{{ old('username') }}"
                    placeholder="Contoh: budi.santoso" autocomplete="off"
                    class="w-full px-3 py-2 border {{ $errors->has('username') ? 'border-red-400' : 'border-gray-300' }} rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <p class="text-xs text-gray-400 mt-1">Digunakan untuk login. Tidak bisa duplikat.</p>
                @error('username') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
 
            {{-- Role --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Role <span class="text-red-500">*</span>
                </label>
                <select name="role"
                    class="w-full px-3 py-2 border {{ $errors->has('role') ? 'border-red-400' : 'border-gray-300' }} rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Pilih Role --</option>
                    <option value="ketua_tim"    {{ old('role') === 'ketua_tim'    ? 'selected' : '' }}>Ketua Tim</option>
                    <option value="tim_keuangan" {{ old('role') === 'tim_keuangan' ? 'selected' : '' }}>Tim Keuangan</option>
                    <option value="supervisor"   {{ old('role') === 'supervisor'   ? 'selected' : '' }}>Supervisor / Kepala BPS</option>
                    <option value="admin"        {{ old('role') === 'admin'        ? 'selected' : '' }}>Admin</option>
                </select>
                @error('role') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
 
            {{-- Password --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Password <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input type="password" name="password" id="password"
                        placeholder="Minimal 8 karakter" autocomplete="new-password"
                        class="w-full px-3 py-2 pr-10 border {{ $errors->has('password') ? 'border-red-400' : 'border-gray-300' }} rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <button type="button" onclick="togglePassword('password', 'icon-password')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none">
                        <span id="icon-password">
                            {{-- SVG Mata Tertutup --}}
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                            </svg>
                        </span>
                    </button>
                </div>
                @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
 
            {{-- Konfirmasi Password --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Konfirmasi Password <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input type="password" name="password_confirmation" id="password_confirmation"
                        placeholder="Ulangi password" autocomplete="new-password"
                        class="w-full px-3 py-2 pr-10 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <button type="button" onclick="togglePassword('password_confirmation', 'icon-konfirmasi')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none">
                        <span id="icon-konfirmasi">
                            {{-- SVG Mata Tertutup --}}
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                            </svg>
                        </span>
                    </button>
                </div>
            </div>
 
            {{-- Info --}}
            <div class="p-3 bg-blue-50 border border-blue-200 rounded-lg text-xs text-blue-700">
                Setelah akun dibuat, beritahu pengguna username dan password-nya. Sarankan untuk ganti password setelah login pertama.
            </div>
 
            <div class="flex gap-3 pt-2">
                <a href="{{ route('admin.akun.index') }}"
                   class="flex-1 py-2 text-center border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50 transition">
                    Batal
                </a>
                <button type="submit"
                    class="flex-1 py-2 bg-[#002b6a] text-white rounded-lg text-sm font-medium hover:bg-[#001f4f] transition">
                    Buat Akun
                </button>
            </div>
        </form>
    </div>
 
    <script>
        const eyeOpen = `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /></svg>`;
        const eyeClosed = `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" /></svg>`;

        function togglePassword(inputId, spanId) {
            const input = document.getElementById(inputId);
            const iconSpan = document.getElementById(spanId);
            
            if (input.type === "password") {
                input.type = "text";
                iconSpan.innerHTML = eyeOpen;
            } else {
                input.type = "password";
                iconSpan.innerHTML = eyeClosed;
            }
        }
    </script>
</div>
@endsection