@extends('layouts.app')
@section('title', 'Edit Tim')
@section('page-title', 'Edit Tim Kerja')

@section('content')
<div class="max-w-xl mx-auto space-y-6">

    <div class="flex items-center gap-2 text-sm text-gray-500">
        <a href="{{ route('admin.tim.index') }}" class="hover:text-blue-600">Data Tim</a>
        <span>/</span>
        <span class="text-gray-900 font-medium">Edit: {{ $tim->nama_tim }}</span>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-bold text-gray-900">Edit Tim Kerja</h2>
        </div>

        <form action="{{ route('admin.tim.update', $tim) }}" method="POST" class="p-6 space-y-5">
            @csrf @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Nama Tim <span class="text-red-500">*</span>
                </label>
                <input type="text" name="nama_tim" value="{{ old('nama_tim', $tim->nama_tim) }}"
                    class="w-full px-3 py-2 border {{ $errors->has('nama_tim') ? 'border-red-400' : 'border-gray-300' }} rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('nama_tim')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Ketua Tim @if($periodeAktif) (Periode: {{ $periodeAktif->nama_periode }}) @endif</label>
                <select name="id_ketua"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Tidak ada ketua --</option>
                    @foreach($ketuaList as $ketua)
                    <option value="{{ $ketua->id_user }}"
                        {{ old('id_ketua', $pimpinanSekarang ? $pimpinanSekarang->id_user : '') == $ketua->id_user ? 'selected' : '' }}>
                        {{ $ketua->nama }} ({{ $ketua->username }})
                    </option>
                    @endforeach
                </select>
                @if($periodeAktif)
                <p class="text-[10px] text-blue-600 mt-1 font-medium italic">
                    * Penugasan ketua ini untuk periode {{ $periodeAktif->nama_periode }} ({{ ucfirst($periodeAktif->status) }}).
                </p>
                @else
                <p class="text-xs text-red-500 mt-1 italic font-bold">
                    ⚠️ Peringatan: Tidak ada data Periode ditemukan. Data tidak dapat disimpan.
                </p>
                @endif
            </div>

            <div class="flex gap-3 pt-2">
                <a href="{{ route('admin.tim.index') }}"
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