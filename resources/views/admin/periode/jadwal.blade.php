@extends('layouts.app')
@section('title', 'Atur Jadwal')
@section('page-title', 'Atur Jadwal Sub-Periode')
 
@section('content')
<div class="max-w-2xl mx-auto space-y-6">
 
    {{-- Wizard stepper --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
        <div class="flex items-center justify-between">
            @foreach(['Buat Periode', 'Kelola Kriteria', 'Isi AHP', 'Atur Jadwal'] as $idx => $step)
            <div class="flex items-center">
                <div class="flex flex-col items-center">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold
                        {{ $idx < 3 ? 'bg-green-500 text-white' : 'bg-[#002b6a] text-white' }}">
                        {{ $idx < 3 ? '✓' : $idx + 1 }}
                    </div>
                    <p class="text-xs mt-1 {{ $idx === 3 ? 'text-[#002b6a] font-semibold' : 'text-gray-400' }}">{{ $step }}</p>
                </div>
                @if($idx < 3)<div class="w-12 h-0.5 mx-1 mb-4 bg-green-500"></div>@endif
            </div>
            @endforeach
        </div>
    </div>
 
    @if(session('error'))
    <div class="flex items-center gap-3 p-4 bg-red-50 border border-red-200 rounded-lg text-red-800 text-sm">
        <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
        {{ session('error') }}
    </div>
    @endif
 
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-bold text-gray-900">Langkah 4 — Atur Jadwal Sub-Periode</h2>
            <p class="text-sm text-gray-500 mt-1">
                Atur jadwal untuk periode <span class="font-semibold text-blue-700">{{ $periode->nama_periode }}</span>.
                Sistem akan buka/tutup fase otomatis sesuai tanggal.
            </p>
        </div>
 
        @if($smartDihitung ?? false)
        <div class="mx-6 mt-4 flex items-center gap-3 p-4 bg-amber-50 border border-amber-200 rounded-lg text-amber-800 text-sm">
            <svg class="w-5 h-5 text-amber-600 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/></svg>
            <span>🔒 Perhitungan SMART sudah dilakukan. Jadwal <strong>tidak dapat diubah</strong>.</span>
        </div>
        @endif
        <form action="{{ route('admin.periode.simpan-jadwal', $periode->id_periode) }}" method="POST" class="p-6 space-y-5">
            @csrf
 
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
                        <div class="relative">
                            <input type="date" name="fase2_buka"
                                value="{{ old('fase2_buka', $fase['2']->tanggal_buka ?? ($periode->tahun - 1) . '-09-27') }}"
                                class="w-full pl-3 pr-10 py-2 border border-blue-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-gray-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Ditutup</label>
                        <p class="px-3 py-2 bg-gray-100 rounded-lg text-sm text-gray-500">Otomatis saat Fase 3 dibuka</p>
                    </div>
                </div>
                @error('fase2_buka') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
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
                        <div class="relative">
                            <input type="date" name="fase3_buka"
                                value="{{ old('fase3_buka', $fase['3']->tanggal_buka ?? $periode->tahun . '-09-01') }}"
                                class="w-full pl-3 pr-10 py-2 border border-orange-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-400 bg-white">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-gray-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                        </div>
                        @error('fase3_buka') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Ditutup <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <input type="date" name="fase3_tutup"
                                value="{{ old('fase3_tutup', $fase['3']->tanggal_tutup ?? $periode->tahun . '-09-07') }}"
                                class="w-full pl-3 pr-10 py-2 border border-orange-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-400 bg-white">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-gray-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                        </div>
                        @error('fase3_tutup') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>
 
            {{-- Fase 4 --}}
            <div class="border border-green-200 rounded-xl p-4 bg-green-50">
                <div class="flex items-center gap-2 mb-3">
                    <div class="w-7 h-7 bg-green-600 rounded-full flex items-center justify-center text-white text-xs font-bold">4</div>
                    <div>
                        <p class="text-sm font-semibold text-gray-900">Fase 4 — Input Nilai Manual</p>
                        <p class="text-xs text-gray-500">Ketua tim & Tim Keuangan mengisi nilai kriteria</p>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Dibuka</label>
                        <p class="px-3 py-2 bg-gray-100 rounded-lg text-sm text-gray-500">Otomatis setelah Fase 3 tutup</p>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Ditutup <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <input type="date" name="fase4_tutup"
                                value="{{ old('fase4_tutup', $fase['4']->tanggal_tutup ?? $periode->tahun . '-09-12') }}"
                                class="w-full pl-3 pr-10 py-2 border border-green-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-green-500 bg-white">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-gray-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                        </div>
                        @error('fase4_tutup') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>
 
            {{-- Info --}}
            <div class="p-3 bg-yellow-50 border border-yellow-200 rounded-lg text-xs text-yellow-700">
                ⚠️ Setelah disimpan, periode akan langsung <strong>AKTIF</strong> dan periode sebelumnya (jika ada) akan ditandai selesai.
            </div>
 
            <div class="flex gap-3 pt-2">
                <a href="{{ route('admin.periode.ahp', $periode->id_periode) }}"
                   class="flex-1 py-2 text-center border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50 transition">
                    ← Kembali
                </a>
                <button type="submit" @if($smartDihitung ?? false) disabled @endif
                    class="flex-1 py-2 bg-[#002b6a] text-white rounded-lg text-sm font-medium hover:bg-[#001f4f] transition">
                    Aktifkan Periode {{ $periode->nama_periode }} 🎉
                </button>
            </div>
        </form>
    </div>
 
</div>
@endsection
 
@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<style>
    .flatpickr-input { background: white !important; cursor: pointer; }
    .flatpickr-day.selected, .flatpickr-day.selected:hover { background: #002b6a; border-color: #002b6a; }
    .flatpickr-day:hover { background: #e8f0fe; }
</style>
@endpush
 
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
<script>
document.querySelectorAll('input[type="date"]').forEach(function(el) {
    var savedVal = el.value; // format Y-m-d dari server
    flatpickr(el, {
        dateFormat: 'Y-m-d',       // nilai yang dikirim ke server tetap Y-m-d
        altInput: true,             // tampilkan input kedua ke user
        altFormat: 'd/m/Y',        // tampilan user: dd/mm/yyyy
        defaultDate: savedVal || null,
        locale: 'id',
        allowInput: true,
        minDate: '{{ $periode->tahun - 1 }}-09-27',
        maxDate: '{{ $periode->tahun }}-09-26',
    });
});
</script>
@endpush