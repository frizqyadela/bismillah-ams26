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
 
            {{-- Nama --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Nama Lengkap <span class="text-red-500">*</span>
                </label>
                <input type="text" name="nama" value="{{ old('nama') }}"
                    placeholder="Contoh: Budi Santoso"
                    class="w-full px-3 py-2 border {{ $errors->has('nama') ? 'border-red-400' : 'border-gray-300' }} rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('nama') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
 
            {{-- Username --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Username <span class="text-red-500">*</span>
                </label>
                <input type="text" name="username" value="{{ old('username') }}"
                    placeholder="Contoh: budi.santoso"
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
                <input type="password" name="password"
                    placeholder="Minimal 8 karakter"
                    class="w-full px-3 py-2 border {{ $errors->has('password') ? 'border-red-400' : 'border-gray-300' }} rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
 
            {{-- Konfirmasi Password --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Konfirmasi Password <span class="text-red-500">*</span>
                </label>
                <input type="password" name="password_confirmation"
                    placeholder="Ulangi password"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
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
 
</div>
@endsection