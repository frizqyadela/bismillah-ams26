@extends('layouts.app')
@section('title', 'Edit Akun')
@section('page-title', 'Edit Akun Pengguna')

@section('content')
<div class="max-w-xl mx-auto space-y-6">

    <div class="flex items-center gap-2 text-sm text-gray-500">
        <a href="{{ route('admin.akun.index') }}" class="hover:text-blue-600">Kelola Akun</a>
        <span>/</span>
        <span class="text-gray-900 font-medium">Edit: {{ $akun->nama }}</span>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-bold text-gray-900">Edit Akun</h2>
            <p class="text-sm text-gray-500 mt-1">Ubah data akun pengguna</p>
        </div>

        <form action="{{ route('admin.akun.update', $akun) }}" method="POST" class="p-6 space-y-5">
            @csrf @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Nama Lengkap <span class="text-red-500">*</span>
                </label>
                <input type="text" name="nama" value="{{ old('nama', $akun->nama) }}"
                    class="w-full px-3 py-2 border {{ $errors->has('nama') ? 'border-red-400' : 'border-gray-300' }} rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('nama') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Username <span class="text-red-500">*</span>
                </label>
                <input type="text" name="username" value="{{ old('username', $akun->username) }}"
                    class="w-full px-3 py-2 border {{ $errors->has('username') ? 'border-red-400' : 'border-gray-300' }} rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('username') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Role <span class="text-red-500">*</span>
                </label>
                <select name="role"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    {{ $akun->id_user === auth()->id() ? 'disabled' : '' }}>
                    <option value="ketua_tim"    {{ old('role', $akun->role) === 'ketua_tim'    ? 'selected' : '' }}>Ketua Tim</option>
                    <option value="tim_keuangan" {{ old('role', $akun->role) === 'tim_keuangan' ? 'selected' : '' }}>Tim Keuangan</option>
                    <option value="supervisor"   {{ old('role', $akun->role) === 'supervisor'   ? 'selected' : '' }}>Supervisor / Kepala BPS</option>
                    <option value="admin"        {{ old('role', $akun->role) === 'admin'        ? 'selected' : '' }}>Admin</option>
                </select>
                @if($akun->id_user === auth()->id())
                    <input type="hidden" name="role" value="{{ $akun->role }}">
                    <p class="text-xs text-orange-500 mt-1">Tidak bisa mengubah role akun sendiri.</p>
                @endif
            </div>

            <div class="flex gap-3 pt-2">
                <a href="{{ route('admin.akun.index') }}"
                   class="flex-1 py-2 text-center border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50 transition">
                    Batal
                </a>
                <button type="submit"
                    class="flex-1 py-2 bg-[#002b6a] text-white rounded-lg text-sm font-medium hover:bg-[#001f4f] transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

</div>
@endsection