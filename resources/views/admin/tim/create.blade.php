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

    @if(session('error'))
    <div class="flex items-center gap-3 p-4 bg-red-50 border border-red-200 rounded-lg text-red-800 text-sm">
        <svg class="w-5 h-5 text-red-600 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
        {!! session('error') !!}
    </div>
    @endif
 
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
                    Ketua Tim @if($periodeAktif) (Periode: {{ $periodeAktif->tahun }}) @endif
                </label>
                <select name="id_ketua"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Pilih Ketua Tim (opsional) --</option>
                    @foreach($ketuaList as $ketua)
                    <option value="{{ $ketua->id_user }}" {{ old('id_ketua') == $ketua->id_user ? 'selected' : '' }}>
                        {{ $ketua->nama }} ({{ $ketua->username }})
                    </option>
                    @endforeach
                </select>
                @if($periodeAktif)
                <p class="text-[10px] text-blue-600 mt-1 font-medium italic">
                    * Penugasan ini akan berlaku untuk periode {{ $periodeAktif->nama_periode }}.
                </p>
                @else
                <p class="text-xs text-red-500 mt-1 italic">
                    Peringatan: Tidak ada periode aktif. Anda hanya bisa membuat nama tim saja.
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
                    Simpan Tim
                </button>
            </div>
        </form>
    </div>
 
</div>
@endsection