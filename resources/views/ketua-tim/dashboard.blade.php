@extends('layouts.ketua')
@section('title', 'Dashboard Ketua Tim')

@section('content')
<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-900">Dashboard Ketua Tim</h1>
        <p class="text-gray-500 text-sm mt-1">
            Selamat datang, <span class="font-semibold">{{ Auth::user()->nama }}</span>
            @if($tim) — <span class="text-blue-700 font-semibold">{{ $tim->nama_tim }}</span> @endif
        </p>
    </div>

    {{-- Warning jika tidak ada tim --}}
    @if(!$tim)
    <div class="flex items-center gap-3 p-4 bg-red-50 border border-red-200 rounded-lg text-red-800 text-sm">
        <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
        Akun kamu belum di-assign ke tim manapun. Hubungi Admin.
    </div>
    @elseif(!$periode)
    <div class="flex items-center gap-3 p-4 bg-yellow-50 border border-yellow-200 rounded-lg text-yellow-800 text-sm">
        <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/></svg>
        Belum ada periode penilaian aktif. Tunggu Admin membuka periode.
    </div>
    @else

    {{-- Stat cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Mitra Digunakan</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $totalMitra }}</p>
                    <p class="text-xs text-gray-400 mt-1">di periode {{ $periode->tahun }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Kandidat Diusulkan</p>
                    <p class="text-3xl font-bold {{ $usulanDikunci ? 'text-green-600' : 'text-orange-500' }}">
                        {{ $totalUsulan }}/5
                    </p>
                    <p class="text-xs mt-1 {{ $usulanDikunci ? 'text-green-500' : 'text-orange-400' }}">
                        {{ $usulanDikunci ? 'Dikunci ✓' : ($totalUsulan == 5 ? 'Belum disubmit' : 'Belum lengkap') }}
                    </p>
                </div>
                <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-orange-500" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Nilai Terisi</p>
                    <p class="text-3xl font-bold {{ $totalNilai == 5 ? 'text-green-600' : 'text-gray-700' }}">
                        {{ $totalNilai }}/5
                    </p>
                    <p class="text-xs mt-1 {{ $totalNilai == 5 ? 'text-green-500' : 'text-gray-400' }}">
                        {{ $totalNilai == 5 ? 'Selesai ✓' : 'Belum semua' }}
                    </p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 24 24"><path d="M9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z"/></svg>
                </div>
            </div>
        </div>
    </div>

    {{-- Status fase aktif --}}
    @if($faseAktif)
    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 flex items-center gap-3">
        <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold flex-shrink-0">
            {{ $faseAktif->fase }}
        </div>
        <div>
            <p class="font-semibold text-blue-900">
                Fase {{ $faseAktif->fase }} sedang berlangsung
                @if($faseAktif->fase == '2') — Pencatatan Kegiatan Mitra @endif
                @if($faseAktif->fase == '3') — Pengusulan Kandidat @endif
                @if($faseAktif->fase == '4') — Input Nilai @endif
            </p>
            <p class="text-sm text-blue-700">
                Ditutup: {{ \Carbon\Carbon::parse($faseAktif->tanggal_tutup)->format('d M Y') }}
            </p>
        </div>
    </div>
    @endif

    {{-- Panduan langkah --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
        <h2 class="text-base font-bold text-gray-900 mb-4">Panduan Penggunaan</h2>
        <div class="space-y-3">
            @php
                $langkah = [
                    ['no'=>1, 'judul'=>'Tandai Keikutsertaan Mitra', 'desc'=>'Pilih kegiatan survei dan centang mitra yang ikut.', 'route'=>'ketua-tim.kegiatan', 'done'=> $totalMitra > 0],
                    ['no'=>2, 'judul'=>'Usulkan 5 Kandidat Terbaik', 'desc'=>'Pilih 5 mitra terbaik dari daftar mitra timmu.', 'route'=>'ketua-tim.usulan', 'done'=> $usulanDikunci || $totalUsulan == 5],
                    ['no'=>3, 'judul'=>'Input Nilai C1, C2, C3', 'desc'=>'Berikan nilai untuk 5 kandidat yang diusulkan.', 'route'=>'ketua-tim.nilai', 'done'=> $totalNilai == 5],
                ];
            @endphp
            @foreach($langkah as $l)
            <div class="flex items-center gap-4 p-3 rounded-lg {{ $l['done'] ? 'bg-green-50' : 'bg-gray-50' }}">
                <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 font-bold text-sm
                    {{ $l['done'] ? 'bg-green-500 text-white' : 'bg-gray-300 text-gray-600' }}">
                    {{ $l['done'] ? '✓' : $l['no'] }}
                </div>
                <div class="flex-1">
                    <p class="text-sm font-medium {{ $l['done'] ? 'text-green-800' : 'text-gray-800' }}">{{ $l['judul'] }}</p>
                    <p class="text-xs text-gray-500">{{ $l['desc'] }}</p>
                </div>
                <a href="{{ route($l['route']) }}"
                   class="px-3 py-1.5 text-xs rounded-lg font-medium transition
                   {{ $l['done'] ? 'border border-green-300 text-green-700 hover:bg-green-100' : 'bg-[#1F4E79] text-white hover:bg-[#17375a]' }}">
                    {{ $l['done'] ? 'Lihat' : 'Mulai' }}
                </a>
            </div>
            @endforeach
        </div>
    </div>

    @endif
</div>
@endsection