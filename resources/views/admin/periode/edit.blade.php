@extends('layouts.app')
@section('title', 'Edit Jadwal Periode')
@section('page-title', 'Edit Jadwal Periode')
 
@section('content')
<div class="max-w-2xl mx-auto space-y-6">
 
    <div class="flex items-center gap-2 text-sm text-gray-500">
        <a href="{{ route('admin.periode.index') }}" class="hover:text-blue-600">Periode Penilaian</a>
        <span>/</span>
        <span class="text-gray-900 font-medium">Edit Jadwal AMS {{ $periode->tahun }}</span>
    </div>
 
    @if(session('error'))
    <div class="flex items-center gap-3 p-4 bg-red-50 border border-red-200 rounded-lg text-red-800 text-sm">
        <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
        {{ session('error') }}
    </div>
    @endif

     <div class="p-4 bg-orange-50 border border-orange-200 rounded-lg text-orange-800 text-sm mb-4">
            <p class="font-semibold">⚠️ Perhatian!</p>
            <p class="mt-1">Mengubah jadwal akan mereset status dikunci semua usulan. Data usulan dan nilai yang sudah diinput <strong>tidak akan terhapus</strong>, namun status fase akan dihitung ulang dari tanggal baru.</p>
        </div>
 
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-bold text-gray-900">Edit Jadwal Sub-Periode</h2>
            <p class="text-sm text-gray-500 mt-1">
                Ubah jadwal untuk periode
                <span class="font-semibold text-blue-700">AMS {{ $periode->tahun }}</span>
                (Status: <span class="font-semibold">{{ ucfirst($periode->status) }}</span>)
            </p>
        </div>

 
        <form action="{{ route('admin.periode.update', $periode->id) }}" method="POST" class="p-6 space-y-5">
            @csrf @method('PUT')
 
            {{-- Fase 2 --}}
            <div class="border border-blue-200 rounded-xl p-4 bg-blue-50">
                <div class="flex items-center gap-2 mb-3">
                    <div class="w-7 h-7 bg-blue-600 rounded-full flex items-center justify-center text-white text-xs font-bold">2</div>
                    <div>
                        <p class="text-sm font-semibold text-gray-900">Fase 2 — Pencatatan Kegiatan</p>
                        <p class="text-xs text-gray-500">Ketua tim menandai mitra yang ikut kegiatan survei</p>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Dibuka <span class="text-red-500">*</span></label>
                        <input type="date" name="fase2_buka"
                            value="{{ old('fase2_buka', isset($fase['2']) ? \Carbon\Carbon::parse($fase['2']->tanggal_buka)->format('Y-m-d') : date('Y-01-01')) }}"
                            class="w-full px-3 py-2 border border-blue-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('fase2_buka') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Ditutup</label>
                        <p class="px-3 py-2 bg-gray-100 rounded-lg text-sm text-gray-500">Otomatis saat Fase 3 dibuka</p>
                    </div>
                </div>
            </div>
 
            {{-- Fase 3 --}}
            <div class="border border-orange-200 rounded-xl p-4 bg-orange-50">
                <div class="flex items-center gap-2 mb-3">
                    <div class="w-7 h-7 bg-orange-500 rounded-full flex items-center justify-center text-white text-xs font-bold">3</div>
                    <div>
                        <p class="text-sm font-semibold text-gray-900">Fase 3 — Pengusulan Kandidat</p>
                        <p class="text-xs text-gray-500">Ketua tim mengusulkan 5 kandidat terbaik dari timnya</p>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Dibuka <span class="text-red-500">*</span></label>
                        <input type="date" name="fase3_buka"
                            value="{{ old('fase3_buka', isset($fase['3']) ? \Carbon\Carbon::parse($fase['3']->tanggal_buka)->format('Y-m-d') : date('Y-09-01')) }}"
                            class="w-full px-3 py-2 border border-orange-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
                        @error('fase3_buka') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Ditutup <span class="text-red-500">*</span></label>
                        <input type="date" name="fase3_tutup"
                            value="{{ old('fase3_tutup', isset($fase['3']) ? \Carbon\Carbon::parse($fase['3']->tanggal_tutup)->format('Y-m-d') : date('Y-09-07')) }}"
                            class="w-full px-3 py-2 border border-orange-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
                        @error('fase3_tutup') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>
 
            {{-- Fase 4 --}}
            <div class="border border-green-200 rounded-xl p-4 bg-green-50">
                <div class="flex items-center gap-2 mb-3">
                    <div class="w-7 h-7 bg-green-600 rounded-full flex items-center justify-center text-white text-xs font-bold">4</div>
                    <div>
                        <p class="text-sm font-semibold text-gray-900">Fase 4 — Input Nilai C1–C5</p>
                        <p class="text-xs text-gray-500">Ketua tim input C1/C2/C3, Tim Keuangan input C5</p>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Dibuka</label>
                        <p class="px-3 py-2 bg-gray-100 rounded-lg text-sm text-gray-500">Otomatis setelah Fase 3 tutup</p>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Ditutup <span class="text-red-500">*</span></label>
                        <input type="date" name="fase4_tutup"
                            value="{{ old('fase4_tutup', isset($fase['4']) ? \Carbon\Carbon::parse($fase['4']->tanggal_tutup)->format('Y-m-d') : date('Y-09-12')) }}"
                            class="w-full px-3 py-2 border border-green-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                        @error('fase4_tutup') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>
 
            <div class="flex gap-3 pt-2">
                <a href="{{ route('admin.periode.index') }}"
                   class="flex-1 py-2 text-center border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50 transition">
                    Batal
                </a>
                <button type="submit"
                    class="flex-1 py-2 bg-[#1F4E79] text-white rounded-lg text-sm font-medium hover:bg-[#17375a] transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
 
</div>
@endsection