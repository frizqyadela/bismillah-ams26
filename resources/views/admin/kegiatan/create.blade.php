@extends('layouts.app')
@section('title', 'Tambah Kegiatan')
@section('page-title', 'Tambah Kegiatan Survei')

@section('content')
<div class="max-w-xl mx-auto space-y-6">

    <div class="flex items-center gap-2 text-sm text-gray-500">
        <a href="{{ route('admin.kegiatan.index') }}" class="hover:text-blue-600">Data Kegiatan</a>
        <span>/</span>
        <span class="text-gray-900 font-medium">Tambah Kegiatan</span>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-bold text-gray-900">Form Tambah Kegiatan Survei</h2>
            <p class="text-sm text-gray-500 mt-1">Periode: <span class="font-semibold text-blue-700">{{ $periode->tahun }}</span></p>
        </div>

        <form action="{{ route('admin.kegiatan.store') }}" method="POST" class="p-6 space-y-5">
            @csrf
            <input type="hidden" name="id_periode" value="{{ $periode->id_periode }}">

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Nama Kegiatan <span class="text-red-500">*</span>
                </label>
                <input type="text" name="nama_kegiatan" value="{{ old('nama_kegiatan') }}"
                    placeholder="Contoh: Survei Angkatan Kerja Q1 2026"
                    class="w-full px-3 py-2 border {{ $errors->has('nama_kegiatan') ? 'border-red-400' : 'border-gray-300' }} rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('nama_kegiatan') <p class="text-red-500 text-xs mt-1">{!! $message !!}</p> @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Bulan <span class="text-red-500">*</span>
                    </label>
                    <select name="bulan"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Pilih Bulan --</option>
                        @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $idx => $bln)
                        <option value="{{ $idx+1 }}" {{ old('bulan') == $idx+1 ? 'selected' : '' }}>
                            {{ $bln }}
                        </option>
                        @endforeach
                    </select>
                    @error('bulan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Tahun <span class="text-red-500">*</span>
                    </label>
                    <select name="tahun_kegiatan"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="{{ $periode->tahun - 1 }}" {{ old('tahun_kegiatan') == ($periode->tahun - 1) ? 'selected' : '' }}>
                            {{ $periode->tahun - 1 }}
                        </option>
                        <option value="{{ $periode->tahun }}" {{ old('tahun_kegiatan', $periode->tahun) == $periode->tahun ? 'selected' : '' }}>
                            {{ $periode->tahun }}
                        </option>
                    </select>
                    @error('tahun_kegiatan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Assign Tim --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Assign ke Tim
                    <span class="ml-1 text-xs text-gray-400 font-normal">(bisa pilih lebih dari satu)</span>
                </label>
                @if($timList->isEmpty())
                    <p class="text-sm text-yellow-600 bg-yellow-50 border border-yellow-200 rounded-lg px-3 py-2">
                        Belum ada tim terdaftar. Tambah tim terlebih dahulu.
                    </p>
                @else
                    <div class="border border-gray-200 rounded-lg divide-y divide-gray-100 max-h-48 overflow-y-auto">
                        @foreach($timList as $tim)
                        <label class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 cursor-pointer">
                            <input type="checkbox" name="tim_ids[]" value="{{ $tim->id_tim }}"
                                {{ in_array($tim->id_tim, old('tim_ids', [])) ? 'checked' : '' }}
                                class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $tim->nama_tim }}</p>
                                @if($tim->ketua)
                                <p class="text-xs text-gray-400">Ketua: {{ $tim->ketua->nama ?? $tim->ketua->name }}</p>
                                @endif
                            </div>
                        </label>
                        @endforeach
                    </div>
                    <p class="text-xs text-gray-400 mt-1">Kegiatan yang tidak di-assign ke tim manapun tidak akan muncul di halaman ketua tim.</p>
                @endif
                @error('tim_ids') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex gap-3 pt-2">
                <a href="{{ route('admin.kegiatan.index') }}"
                   class="flex-1 py-2 text-center border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50 transition">
                    Batal
                </a>
                <button type="submit"
                    class="flex-1 py-2 bg-[#002b6a] text-white rounded-lg text-sm font-medium hover:bg-[#001f4f] transition">
                    Simpan Kegiatan
                </button>
            </div>
        </form>
    </div>

</div>
@endsection