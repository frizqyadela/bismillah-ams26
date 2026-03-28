@extends('layouts.keuangan')
@section('title', 'Dashboard Tim Keuangan')

@section('content')
<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-900">Dashboard Tim Keuangan</h1>
        <p class="text-gray-500 text-sm mt-1">
            Selamat datang, <span class="font-semibold">{{ Auth::user()->nama }}</span>
            @if($periode) — <span class="text-blue-700 font-semibold">AMS {{ $periode->tahun }}</span> @endif
        </p>
    </div>

    @if(!$periode)
    <div class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg text-yellow-800 text-sm">
        Belum ada periode aktif. Tunggu Admin membuka periode.
    </div>
    @else

    {{-- Stat cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
            <p class="text-sm text-gray-500 mb-1">Total Kandidat</p>
            <p class="text-3xl font-bold text-gray-900">{{ $totalKandidat }}</p>
            <p class="text-xs text-gray-400 mt-1">mitra yang diusulkan</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
            <p class="text-sm text-gray-500 mb-1">Sudah Dinilai C5</p>
            <p class="text-3xl font-bold {{ $totalSudahC5 == $totalKandidat && $totalKandidat > 0 ? 'text-green-600' : 'text-orange-500' }}">
                {{ $totalSudahC5 }}/{{ $totalKandidat }}
            </p>
            <p class="text-xs mt-1 {{ $totalSudahC5 == $totalKandidat && $totalKandidat > 0 ? 'text-green-500' : 'text-orange-400' }}">
                {{ $totalSudahC5 == $totalKandidat && $totalKandidat > 0 ? 'Selesai ✓' : 'Belum lengkap' }}
            </p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
            <p class="text-sm text-gray-500 mb-1">Sisa Belum Dinilai</p>
            <p class="text-3xl font-bold text-gray-900">{{ max(0, $totalKandidat - $totalSudahC5) }}</p>
            <p class="text-xs text-gray-400 mt-1">kandidat</p>
        </div>
    </div>

    {{-- Status fase --}}
    @if($faseAktif)
    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 flex items-center gap-3">
        <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold flex-shrink-0">
            {{ $faseAktif->fase }}
        </div>
        <div>
            <p class="font-semibold text-blue-900">
                Fase {{ $faseAktif->fase }} sedang berlangsung
                @if($faseAktif->fase == '4') — Input Nilai @endif
            </p>
            <p class="text-sm text-blue-700">
                Ditutup: {{ \Carbon\Carbon::parse($faseAktif->tanggal_tutup)->format('d M Y') }}
            </p>
        </div>
    </div>
    @endif

    {{-- Panduan --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
        <h2 class="text-base font-bold text-gray-900 mb-4">Tugas Tim Keuangan</h2>
        <div class="flex items-center gap-4 p-3 rounded-lg {{ $totalSudahC5 == $totalKandidat && $totalKandidat > 0 ? 'bg-green-50' : 'bg-gray-50' }}">
            <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm
                {{ $totalSudahC5 == $totalKandidat && $totalKandidat > 0 ? 'bg-green-500 text-white' : 'bg-gray-300 text-gray-600' }}">
                {{ $totalSudahC5 == $totalKandidat && $totalKandidat > 0 ? '✓' : '1' }}
            </div>
            <div class="flex-1">
                <p class="text-sm font-medium text-gray-800">Input Nilai Administrasi (C5)</p>
                <p class="text-xs text-gray-500">Berikan nilai C5 untuk semua {{ $totalKandidat }} kandidat dari semua tim</p>
            </div>
            <a href="{{ route('tim-keuangan.penilaian') }}"
               class="px-3 py-1.5 text-xs rounded-lg font-medium transition
               {{ $totalSudahC5 == $totalKandidat && $totalKandidat > 0 ? 'border border-green-300 text-green-700 hover:bg-green-100' : 'bg-[#1F4E79] text-white hover:bg-[#17375a]' }}">
                {{ $totalSudahC5 == $totalKandidat && $totalKandidat > 0 ? 'Lihat' : 'Mulai' }}
            </a>
        </div>
    </div>

    @endif
</div>
@endsection