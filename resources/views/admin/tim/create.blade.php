@extends('layouts.app')
@section('title', 'Tambah Tim')
@section('page-title', 'Tambah Tim Kerja')
 
@section('content')
<div class="max-w-xl mx-auto space-y-6">
 
    <div class="flex items-center gap-2 text-sm text-gray-500">
        <a href="{{ route('admin.tim.index') }}" class="hover:text-blue-600">Data Tim</a>
        <span>/</span>
        <span class="text-gray-900 font-medium">Tambah Tim</span>
    </div>
 
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-bold text-gray-900">Form Tambah Tim Kerja</h2>
            <p class="text-sm text-gray-500 mt-1">Tambah tim kerja yang menggunakan mitra statistik</p>
        </div>
 
        <form action="{{ route('admin.tim.store') }}" method="POST" class="p-6 space-y-5">
            @csrf
 
            {{-- Nama Tim --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Nama Tim <span class="text-red-500">*</span>
                </label>
                <input type="text" name="nama_tim" value="{{ old('nama_tim') }}"
                    placeholder="Contoh: Statistik Ketenagakerjaan"
                    class="w-full px-3 py-2 border {{ $errors->has('nama_tim') ? 'border-red-400' : 'border-gray-300' }} rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('nama_tim')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
 
            {{-- Ketua Tim --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Ketua Tim
                </label>
                <select name="id_ketua"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Pilih Ketua Tim (opsional) --</option>
                    @foreach($ketuaList as $ketua)
                    <option value="{{ $ketua->id }}" {{ old('id_ketua') == $ketua->id ? 'selected' : '' }}>
                        {{ $ketua->nama }} ({{ $ketua->username }})
                    </option>
                    @endforeach
                </select>
                <p class="text-xs text-gray-400 mt-1">
                    Hanya akun dengan role "Ketua Tim" yang belum assign ke tim lain yang ditampilkan.
                    Bisa diisi nanti setelah akun ketua tim dibuat.
                </p>
                @error('id_ketua')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
 
            <div class="flex gap-3 pt-2">
                <a href="{{ route('admin.tim.index') }}"
                   class="flex-1 py-2 text-center border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50 transition">
                    Batal
                </a>
                <button type="submit"
                    class="flex-1 py-2 bg-[#002b6a] text-white rounded-lg text-sm font-medium hover:bg-[#001f4f] transition">
                    Simpan Tim
                </button>
            </div>
        </form>
    </div>
 
</div>
@endsection