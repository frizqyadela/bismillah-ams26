@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="space-y-6">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-1">Dashboard Admin</h1>
            <p class="text-gray-600 text-sm">Ringkasan Sistem AMS — Anugrah Mitra Statistik</p>
        </div>
        <div class="inline-flex items-center gap-2 px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm font-bold text-gray-700">
            <svg class="w-4 h-4 text-[#002b6a]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span id="live-clock">Memuat waktu...</span>
        </div>
    </div>

    {{-- Stat Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-6">

        {{-- Stat 1: Mitra Aktif (Gabungan Info Non-Aktif & Rekrutmen) --}}
        <div class="bg-gradient-to-br from-blue-50 to-white rounded-2xl border border-blue-100 shadow-sm hover:shadow-md transition duration-300 p-6 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">Total Mitra Aktif</p>
                    <p class="text-3xl font-bold text-blue-950">{{ $totalMitra }}</p>
                </div>
                <div class="w-12 h-12 bg-white shadow-sm rounded-full flex items-center justify-center border border-blue-100">
                    <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-3 flex flex-col gap-1.5">
                {{-- Baris Info Rekrutmen Baru (Bulan ini & 7 Hari) --}}
                <div class="flex items-center gap-1.5 flex-wrap">
                    @if($mitraBaru30 > 0)
                    <span class="inline-flex items-center gap-1 text-[10px] font-bold text-green-700 bg-green-100 px-1.5 py-0.5 rounded shadow-sm">
                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M7 14l5-5 5 5z"/></svg>
                        +{{ $mitraBaru30 }} bulan ini
                    </span>
                        @if($mitraBaru7 > 0)
                        <span class="inline-flex items-center text-[10px] font-bold text-blue-700 bg-blue-100 px-1.5 py-0.5 rounded shadow-sm">
                            +{{ $mitraBaru7 }} minggu ini
                        </span>
                        @endif
                    @else
                    <span class="text-[11px] font-medium text-gray-400">Tak ada rekrutmen</span>
                    @endif
                </div>
                {{-- Baris Info Mitra Non-Aktif --}}
                <span class="text-[11px] font-medium text-rose-500 flex items-center gap-1">
                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm5 11H7v-2h10v2z"/></svg>
                    {{ $totalMitraNonAktif ?? 0 }} dinonaktifkan
                </span>
            </div>
        </div> 

        {{-- Stat 2: Total Kegiatan --}}
        <div class="bg-gradient-to-br from-rose-50 to-white rounded-2xl border border-rose-100 shadow-sm hover:shadow-md transition duration-300 p-6 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">Total Kegiatan</p>
                    <p class="text-3xl font-bold text-rose-950">{{ $totalKegiatan ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-white shadow-sm rounded-full flex items-center justify-center border border-rose-100">
                    <svg class="w-6 h-6 text-rose-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm2 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-3">
                <span class="text-xs font-medium text-gray-400">Survei berjalan periode ini</span>
            </div>
        </div>

        {{-- Stat 3: Tim Penilai --}}
        <div class="bg-gradient-to-br from-emerald-50 to-white rounded-2xl border border-emerald-100 shadow-sm hover:shadow-md transition duration-300 p-6 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">Total Tim Penilai</p>
                    <p class="text-3xl font-bold text-emerald-950">{{ $totalTim }}</p>
                </div>
                <div class="w-12 h-12 bg-white shadow-sm rounded-full flex items-center justify-center border border-emerald-100">
                    <svg class="w-6 h-6 text-emerald-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M20 7H4c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V9c0-1.1-.9-2-2-2zm-9 3h2v2h-2v-2zm0 4h2v2h-2v-2zM7 10h2v2H7v-2zm0 4h2v2H7v-2zm10 4H7v-2h10v2zm0-4h-2v-2h2v2zm0-4h-2v-2h2v2z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-3 flex flex-col gap-1.5">
                <div class="flex items-center gap-1.5 flex-wrap">
                    @if($timSudahAssign > 0)
                    <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-700 bg-emerald-100 px-1.5 py-0.5 rounded shadow-sm">
                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                        {{ $timSudahAssign }} sudah assign
                    </span>
                    @endif
                </div>
                @if($timBelumAssign > 0)
                <span class="text-[11px] font-medium text-amber-600 flex items-center gap-1">
                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                    {{ $timBelumAssign }} belum assign
                </span>
                @else
                <span class="text-[11px] font-medium text-gray-400">Semua tim siap sedia</span>
                @endif
            </div>
        </div>

        {{-- Stat 4: Status Bobot AHP --}}
        <div class="bg-gradient-to-br from-orange-50 to-white rounded-2xl border border-orange-100 shadow-sm hover:shadow-md transition duration-300 p-6 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">Bobot AHP</p>
                    @if($ahpValid)
                        <p class="text-lg font-bold text-green-700">Valid ✓ CR={{ $cr }}</p>
                    @else
                        <p class="text-lg font-bold text-orange-600">Belum Diset</p>
                    @endif
                </div>
                <div class="w-12 h-12 bg-white shadow-sm rounded-full flex items-center justify-center border {{ $ahpValid ? 'border-green-100' : 'border-orange-100' }}">
                    <svg class="w-6 h-6 {{ $ahpValid ? 'text-green-500' : 'text-orange-500' }}" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 14l-5-5 1.41-1.41L12 14.17l7.59-7.59L21 8l-9 9z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-3">
                <span class="text-xs font-medium text-gray-400">Konsistensi rasio kriteria</span>
            </div>
        </div>

        {{-- Stat 5: Status Periode --}}
        <div class="bg-gradient-to-br from-indigo-50 to-white rounded-2xl border border-indigo-100 shadow-sm hover:shadow-md transition duration-300 p-6 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">Periode Aktif</p>
                    @if($periode)
                        <p class="text-3xl font-bold text-indigo-950">{{ $periode->nama_periode }}</p>
                    @else
                        <p class="text-lg font-bold text-gray-400">Belum Ada</p>
                    @endif
                </div>
                <div class="w-12 h-12 bg-white shadow-sm rounded-full flex items-center justify-center border border-indigo-100">
                    <svg class="w-6 h-6 text-indigo-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17 12h-5v5h5v-5zM16 1v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2h-1V1h-2zm3 18H5V8h14v11z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-3">
                @if($periode)
                <span class="inline-block px-3 py-1 text-[10px] font-bold tracking-wider uppercase rounded-full shadow-sm
                    {{ $periode->status === 'aktif' ? 'bg-green-100 text-green-700 border border-green-200' :
                       ($periode->status === 'draft' ? 'bg-yellow-100 text-yellow-700 border border-yellow-200' :
                       'bg-gray-100 text-gray-600 border border-gray-200') }}">
                    {{ $periode->status }}
                </span>
                @endif
            </div>
        </div>

    </div>

    {{-- Timeline Fase --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-md shadow-gray-200/50 p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-6">
            Timeline Fase {{ $periode ? $periode->nama_periode : '(Belum Ada Periode)' }}
        </h2>
        <div class="flex items-center justify-between overflow-x-auto pb-2">
            @php
                $faseLabels = ['Konfigurasi', 'Setup', 'Kegiatan', 'Pengusulan', 'Penilaian', 'Perhitungan', 'Konfirmasi'];
                $faseAktif  = $faseAktif ?? 0;

                $sudahHitung_tl     = $periode ? \App\Models\HasilSmart::where('id_periode', $periode->id_periode)->exists() : false;
                $sudahKonfirmasi_tl = $periode ? \App\Models\KonfirmasiTeladan::where('id_periode', $periode->id_periode)->where('status_teladan', true)->exists() : false;

                $faseSelesai = [];
                for ($fi = 0; $fi < $faseAktif; $fi++) { $faseSelesai[] = $fi; }
                if ($sudahHitung_tl)     { $faseSelesai[] = 5; }
                if ($sudahKonfirmasi_tl) { $faseSelesai[] = 5; $faseSelesai[] = 6; }
                $faseSelesai = array_unique($faseSelesai);
            @endphp
            @foreach($faseLabels as $idx => $label)
                @php
                    $isSelesai = in_array($idx, $faseSelesai);
                    $isAktif   = ($idx == $faseAktif) && !$isSelesai;
                @endphp
                <div class="flex items-center">
                    <div class="flex flex-col items-center">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold shadow-sm
                            {{ $isSelesai ? 'bg-green-500 text-white' :
                               ($isAktif   ? 'bg-[#002b6a] text-white ring-4 ring-blue-100' :
                               'bg-gray-100 text-gray-400 border border-gray-200') }}">
                            {{ $isSelesai ? '✓' : $idx }}
                        </div>
                        <p class="text-xs mt-2 text-center w-16
                            {{ $isAktif ? 'text-[#002b6a] font-bold' : 'text-gray-500' }}">
                            {{ $label }}
                        </p>
                    </div>
                    @if(!$loop->last)
                        <div class="w-8 h-1 mx-1 mb-4 rounded-full {{ $isSelesai ? 'bg-green-500' : 'bg-gray-100' }}"></div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    {{-- Section: Status Pengisian & Log Aktivitas (Side-by-Side - Equal Height) --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        {{-- Status Pengisian Nilai (2/3 width) --}}
        <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-md shadow-gray-200/50 p-6 flex flex-col">
            <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                Progres Tim Penilai
            </h2>
            <div class="overflow-x-auto flex-1">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-gray-100 bg-gray-50/50">
                            <th class="text-left py-3 px-4 font-bold text-gray-500 text-[10px] uppercase tracking-wider rounded-tl-xl">Tim</th>
                            <th class="text-center py-3 px-4 font-bold text-gray-500 text-[10px] uppercase tracking-wider">Usulan</th>
                            <th class="text-center py-3 px-4 font-bold text-gray-500 text-[10px] uppercase tracking-wider">Progres</th>
                            <th class="text-center py-3 px-4 font-bold text-gray-500 text-[10px] uppercase tracking-wider rounded-tr-xl">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($statusTim as $item)
                        <tr class="hover:bg-blue-50/20 transition">
                            <td class="py-3 px-4">
                                <p class="font-bold text-gray-900 text-sm leading-tight">{{ $item['nama_tim'] }}</p>
                                <p class="text-[10px] text-gray-400 font-medium mt-0.5">{{ $item['ketua'] ?? 'Belum ada ketua' }}</p>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="font-black text-xs {{ $item['usulan'] == 5 ? 'text-emerald-600' : 'text-gray-400' }}">
                                    {{ $item['usulan'] }}/5
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-2 justify-center">
                                    <div class="w-16 bg-gray-100 rounded-full h-1.5 border border-gray-200/50 overflow-hidden">
                                        <div class="bg-blue-500 h-full rounded-full" style="width: {{ $item['persen_nilai'] }}%"></div>
                                    </div>
                                    <span class="text-[9px] font-black text-gray-700">{{ $item['persen_nilai'] }}%</span>
                                </div>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-2 py-0.5 text-[9px] font-black uppercase tracking-tighter rounded-full
                                    {{ $item['status'] === 'selesai' ? 'bg-emerald-100 text-emerald-700' :
                                       ($item['status'] === 'sebagian' ? 'bg-amber-100 text-amber-700' :
                                       'bg-gray-100 text-gray-500') }}">
                                    {{ $item['status'] }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="py-12 text-center text-gray-400 text-sm italic">Belum ada periode aktif</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        {{-- Log Aktivitas (Sama Tinggi & Scroll Pas) --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-md shadow-gray-200/50 p-6 flex flex-col h-full">
            <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-2 flex-shrink-0">
                <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Log Aktivitas
            </h2>

            {{-- Container Relative agar Absolute di dalamnya bekerja --}}
            <div class="flex-1 relative min-h-[300px]">
                <div class="absolute inset-0 overflow-y-auto pr-1 custom-scrollbar">
                    <div class="divide-y divide-gray-50">
                        @forelse($logAktivitas as $log)
                            @php
                                $color = match($log->aksi) {
                                    'login' => 'emerald', 'tambah' => 'blue',
                                    'ubah' => 'amber', 'hapus' => 'rose',
                                    'import' => 'purple', default => 'gray'
                                };
                            @endphp
                            <div class="py-3 px-1">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="px-1.5 py-0.5 bg-{{ $color }}-100 text-{{ $color }}-700 text-[8px] font-black uppercase rounded">
                                        {{ $log->aksi }}
                                    </span>
                                    <span class="text-[9px] font-bold text-gray-400">{{ $log->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-xs font-bold text-gray-800 leading-snug">{{ $log->keterangan }}</p>
                                <p class="text-[9px] font-black text-blue-600 uppercase mt-1 opacity-70">{{ $log->nama_user }}</p>
                            </div>
                        @empty
                            <div class="py-12 text-center text-gray-400 text-sm italic font-medium">Belum ada aktivitas baru</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- ═══════════════════════════════════════════════════════ --}}
    {{-- GRAFIK & ANALISIS DATA SECTION                          --}}
    {{-- ═══════════════════════════════════════════════════════ --}}
    @if($periode)
    <div class="mt-8">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-1.5 h-8 bg-[#002b6a] rounded-full"></div>
            <div>
                <h2 class="text-xl font-bold text-gray-900">Grafik &amp; Analisis Data</h2>
                <p class="text-sm text-gray-500">Visualisasi data penilaian {{ $periode->nama_periode }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-stretch">
            {{-- Top 10 Ranking Mitra (Baris 1 - Kiri) --}}
            @if($biTopMitra->isNotEmpty())
            <div class="bg-white rounded-2xl border border-gray-100 shadow-md shadow-gray-200/50 p-6 flex flex-col h-full">
                <div class="flex items-center justify-between mb-5 flex-shrink-0">
                    <div>
                        <h3 class="font-bold text-gray-900">Top 10 Ranking Mitra</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Berdasarkan hasil perhitungan SMART</p>
                    </div>
                    <span class="px-3 py-1 bg-amber-50 border border-amber-200 text-amber-700 text-[10px] font-black uppercase tracking-wider rounded-full">Ranking</span>
                </div>
                <div class="flex-1 overflow-y-auto overflow-x-hidden pr-1 custom-scrollbar max-h-[400px]">
                    <div class="grid grid-cols-1 gap-y-3">
                        @foreach($biTopMitra as $mitra)
                        <div class="flex items-center gap-3 py-2 border-b border-gray-50 hover:bg-gray-50 rounded-lg px-2 transition">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold flex-shrink-0 shadow-sm
                                {{ $mitra['ranking'] == 1 ? 'bg-gradient-to-br from-yellow-300 to-amber-500 text-white' :
                                   ($mitra['ranking'] == 2 ? 'bg-gradient-to-br from-gray-200 to-gray-400 text-gray-800' :
                                   ($mitra['ranking'] == 3 ? 'bg-gradient-to-br from-orange-300 to-orange-600 text-white' : 'bg-gray-100 text-gray-500 border border-gray-200')) }}">
                                {{ $mitra['ranking'] }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-bold text-gray-900 truncate">{{ $mitra['nama'] }}</p>
                                <p class="text-[10px] font-mono text-gray-400">{{ $mitra['kode'] }}</p>
                            </div>
                            <span class="text-sm font-black text-gray-700">{{ $mitra['nilai'] }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            {{-- Profil Nilai Radar Chart (Baris 1 - Kanan) --}}
            @if($biRadarTop5->isNotEmpty())
            <div class="bg-white rounded-2xl border border-gray-100 shadow-md shadow-gray-200/50 p-6 flex flex-col h-full">
                <div class="flex items-center justify-between mb-5 flex-shrink-0">
                    <div>
                        <h3 class="font-bold text-gray-900">Profil Nilai Top 5 Kandidat</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Radar perbandingan kriteria utama</p>
                    </div>
                    <span class="px-3 py-1 bg-purple-50 border border-purple-200 text-purple-700 text-[10px] font-black uppercase tracking-wider rounded-full">Radar</span>
                </div>
                <div class="flex-1 relative min-h-[300px]">
                    <div class="absolute inset-0 flex items-center justify-center">
                        <canvas id="chartRadar" class="w-full h-full"></canvas>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-stretch mt-6">
            {{-- Progress Pengisian Nilai (Baris 2 - Kiri) --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-md shadow-gray-200/50 p-6 flex flex-col h-full">
                <div class="flex items-center justify-between mb-6 flex-shrink-0">
                    <div>
                        <h3 class="font-bold text-gray-900">Progress Pengisian Nilai</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Capaian penginputan kriteria {{ $periode->nama_periode }}</p>
                    </div>
                    <span class="px-3 py-1 bg-blue-50 border border-blue-200 text-blue-700 text-[10px] font-black uppercase tracking-wider rounded-full">Monitoring</span>
                </div>
                
                <div class="grid grid-cols-1 gap-4 flex-1">
                    @php
                        // Mapping statis agar Tailwind JIT bisa mendeteksi class-nya
                        $colorClasses = [
                            ['bg' => 'bg-blue-500', 'bgLight' => 'bg-blue-100', 'text' => 'text-blue-600', 'textDark' => 'text-blue-700', 'border' => 'border-blue-200/50', 'borderLight' => 'border-blue-100'],
                            ['bg' => 'bg-indigo-500', 'bgLight' => 'bg-indigo-100', 'text' => 'text-indigo-600', 'textDark' => 'text-indigo-700', 'border' => 'border-indigo-200/50', 'borderLight' => 'border-indigo-100'],
                            ['bg' => 'bg-violet-500', 'bgLight' => 'bg-violet-100', 'text' => 'text-violet-600', 'textDark' => 'text-violet-700', 'border' => 'border-violet-200/50', 'borderLight' => 'border-violet-100'],
                            ['bg' => 'bg-emerald-500', 'bgLight' => 'bg-emerald-100', 'text' => 'text-emerald-600', 'textDark' => 'text-emerald-700', 'border' => 'border-emerald-200/50', 'borderLight' => 'border-emerald-100'],
                            ['bg' => 'bg-amber-500', 'bgLight' => 'bg-amber-100', 'text' => 'text-amber-600', 'textDark' => 'text-amber-700', 'border' => 'border-amber-200/50', 'borderLight' => 'border-amber-100'],
                            ['bg' => 'bg-rose-500', 'bgLight' => 'bg-rose-100', 'text' => 'text-rose-600', 'textDark' => 'text-rose-700', 'border' => 'border-rose-200/50', 'borderLight' => 'border-rose-100'],
                            ['bg' => 'bg-teal-500', 'bgLight' => 'bg-teal-100', 'text' => 'text-teal-600', 'textDark' => 'text-teal-700', 'border' => 'border-teal-200/50', 'borderLight' => 'border-teal-100'],
                            ['bg' => 'bg-cyan-500', 'bgLight' => 'bg-cyan-100', 'text' => 'text-cyan-600', 'textDark' => 'text-cyan-700', 'border' => 'border-cyan-200/50', 'borderLight' => 'border-cyan-100'],
                        ];
                    @endphp
                    
                    @if(isset($kriteriaAktif) && $kriteriaAktif->isNotEmpty())
                        @foreach($kriteriaAktif as $index => $k)
                            @php
                                $c = $colorClasses[$index % count($colorClasses)];
                                $persen = $biProgress[$k->kode] ?? 0;
                            @endphp
                            <div class="p-4 bg-gray-50 border border-gray-100 rounded-xl flex flex-col justify-center transition-all hover:shadow-sm">
                                <div class="flex justify-between items-center mb-3">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-xl {{ $c['bgLight'] }} flex items-center justify-center {{ $c['text'] }} shadow-sm border {{ $c['border'] }} font-black text-sm">
                                            {{ $k->kode }}
                                        </div>
                                        <span class="text-sm font-bold text-gray-800 leading-tight">{{ $k->nama }}</span>
                                    </div>
                                    <span class="text-xs font-black {{ $c['textDark'] }} bg-white px-2.5 py-1 rounded-lg border {{ $c['borderLight'] }} shadow-sm">{{ $persen }}%</span>
                                </div>
                                <div class="w-full bg-white rounded-full h-2.5 border border-gray-100 overflow-hidden shadow-inner">
                                    <div class="{{ $c['bg'] }} h-full rounded-full transition-all duration-1000 shadow-[0_0_8px_rgba(0,0,0,0.05)]" 
                                         style="width: {{ $persen }}%;"></div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center text-gray-400 py-4 text-sm italic">Belum ada kriteria yang dikonfigurasi.</div>
                    @endif
                </div>
            </div>

            {{-- Tren Nilai Rata-rata SMART (Baris 2 - Kanan) --}}
            @if($biTren->count() > 0)
            <div class="bg-white rounded-2xl border border-gray-100 shadow-md shadow-gray-200/50 p-6 flex flex-col h-full min-h-[400px]">
                <div class="flex items-center justify-between mb-5 flex-shrink-0">
                    <div>
                        <h3 class="font-bold text-gray-900">Tren Nilai Rata-rata SMART</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Perkembangan kualitas mitra antar periode</p>
                    </div>
                    <span class="px-3 py-1 bg-teal-50 border border-teal-200 text-teal-700 text-[10px] font-black uppercase tracking-wider rounded-full">Tren</span>
                </div>
                <div class="flex-1 relative">
                    <canvas id="chartTren" class="w-full h-full"></canvas>
                </div>
            </div>
            @endif
        </div>

        {{-- Baris 3: Nilai Rata-rata per Tim (Full width) --}}
        @if($biNilaiPerTim->isNotEmpty())
        <div class="bg-white rounded-2xl border border-gray-100 shadow-md shadow-gray-200/50 p-6 mt-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="font-bold text-gray-900">Nilai Rata-rata per Tim</h3>
                    <p class="text-xs text-gray-400 mt-0.5">Perbandingan rata-rata nilai kriteria antar tim</p>
                </div>
                <span class="px-3 py-1 bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold uppercase tracking-wider rounded-full">Bar Chart</span>
            </div>
            
            <div class="relative h-[300px] w-full">
                <canvas id="chartNilaiTim"></canvas>
            </div>
            
        </div>
        @endif

        </div>
    </div>
    @else
    <div class="bg-white rounded-2xl border border-gray-100 shadow-md shadow-gray-200/50 p-10 text-center text-gray-400 mt-4">
        <svg class="w-12 h-12 mx-auto mb-3 text-gray-200" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 14l-5-5 1.41-1.41L12 14.17l7.59-7.59L19 8l-9 9z"/></svg>
        <p class="font-bold text-gray-500">Grafik &amp; Analisis Data belum tersedia</p>
        <p class="text-sm mt-1">Buat periode penilaian aktif terlebih dahulu</p>
    </div>
    @endif
</div>

{{-- Custom Scrollbar Style for the Log Panel --}}
<style>
    .custom-scrollbar::-webkit-scrollbar { width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: #f8FAFC; border-radius: 8px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 8px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94A3B8; }
</style>

@endsection

@push('scripts')
<script>
    function updateClock() {
        const now = new Date();
        const hariArr = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const bulanArr = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        
        const hari = hariArr[now.getDay()];
        const tanggal = now.getDate();
        const bulan = bulanArr[now.getMonth()];
        const tahun = now.getFullYear();
        
        const jam = String(now.getHours()).padStart(2, '0');
        const menit = String(now.getMinutes()).padStart(2, '0');
        const detik = String(now.getSeconds()).padStart(2, '0');
        
        const formatWaktu = `${hari}, ${tanggal} ${bulan} ${tahun} • ${jam}:${menit}:${detik} WIB`;
        
        const clockEl = document.getElementById('live-clock');
        if (clockEl) {
            clockEl.textContent = formatWaktu;
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        updateClock();
        setInterval(updateClock, 1000);
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="{{ asset('js/dashboard-alive.js') }}"></script>
<script>
@if($periode)

@if($biNilaiPerTim->isNotEmpty() && isset($kriteriaAktif) && $kriteriaAktif->isNotEmpty())
// ── Chart Nilai Rata-rata per Tim (Bar grouped) ──────────────
const timLabels = {!! json_encode($biNilaiPerTim->pluck('nama_tim')->map(fn($n) => strlen($n) > 25 ? substr($n,0,25).'…' : $n)) !!};
const chartColors = ['#007BC5', '#79C142', '#F37A20']; // Biru, Hijau, Oranye BPS

const timDatasets = [];
let colorIndex = 0;
@foreach($kriteriaAktif as $idx => $k)
    // Hanya tampilkan kriteria manual di chart bar tim (opsional, bisa semua jika mau)
    @if(str_starts_with($k->tipe_input, 'manual'))
    timDatasets.push({
        label: '{{ $k->kode }}',
        data: {!! json_encode($biNilaiPerTim->pluck($k->kode)) !!},
        backgroundColor: chartColors[colorIndex % chartColors.length],
        borderRadius: 4
    });
    colorIndex++;
    @endif
@endforeach

new Chart(document.getElementById('chartNilaiTim'), {
    type: 'bar',
    data: {
        labels: timLabels,
        datasets: timDatasets
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'top', labels: { font: { family: 'Inter', weight: 'bold' } } } },
        scales: {
            y: { beginAtZero: true, max: 100, grid: { color: '#f1f5f9' } },
            x: { grid: { display: false } }
        }
    }
});
@endif

@if($biRadarTop5->isNotEmpty() && isset($kriteriaAktif) && $kriteriaAktif->isNotEmpty())
// ── Radar Chart Top 5 Kandidat ───────────────────────────────
const radarColors = [
    'rgba(59,130,246,0.2)', 'rgba(99,102,241,0.2)', 'rgba(168,85,247,0.2)',
    'rgba(236,72,153,0.2)', 'rgba(16,185,129,0.2)'
];
const radarBorders = ['#3b82f6','#6366f1','#a855f7','#ec4899','#10b981'];

const radarLabels = {!! json_encode($kriteriaAktif->map(fn($k) => $k->kode . ' ' . explode(' ', $k->nama)[0])) !!};

const radarDatasets = {!! json_encode($biRadarTop5->map(function($k) use ($kriteriaAktif) { 
    $dataPoint = [];
    foreach($kriteriaAktif as $kriteria) {
        $val = $k[$kriteria->kode] ?? 0;
        $dataPoint[] = $val;
    }
    return [
        'label' => '#'.$k['ranking'].' '.Str::limit($k['nama'], 18),
        'data'  => $dataPoint,
    ]; 
})->values()) !!}.map((ds, i) => ({
    ...ds,
    backgroundColor: radarColors[i % radarColors.length],
    borderColor: radarBorders[i % radarBorders.length],
    borderWidth: 2,
    pointRadius: 3,
    pointBackgroundColor: radarBorders[i % radarBorders.length],
}));

new Chart(document.getElementById('chartRadar'), {
    type: 'radar',
    data: {
        labels: radarLabels,
        datasets: radarDatasets
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom', labels: { font: { size: 11, family: 'Inter' }, boxWidth: 12, padding: 15 } } },
        scales: {
            r: {
                min: 0, max: 100,
                ticks: { stepSize: 25, font: { size: 10 }, backdropColor: 'transparent' },
                pointLabels: { font: { size: 11, weight: 'bold', family: 'Inter' } },
                grid: { color: '#e2e8f0' },
                angleLines: { color: '#e2e8f0' }
            }
        }
    }
});
@endif

@if($biTren->count() > 0)
// ── Tren Nilai Lintas Periode (Line Chart) ───────────────────
new Chart(document.getElementById('chartTren'), {
    type: 'line',
    data: {
        labels: {!! json_encode($biTren->pluck('nama')) !!},
        datasets: [
            {
                label: 'Rata-rata Nilai SMART',
                data: {!! json_encode($biTren->pluck('smart_avg')) !!},
                borderColor: '#3b82f6', 
                backgroundColor: 'rgba(59,130,246,0.1)',
                borderWidth: 4, 
                tension: 0.3, 
                pointRadius: 6, 
                pointBackgroundColor: '#3b82f6',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                fill: true,
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom', labels: { font: { size: 11, family: 'Inter' }, boxWidth: 12, padding: 15 } } },
        scales: {
            y: { beginAtZero: true, max: 100, grid: { color: '#f1f5f9' }, ticks: { font: { size: 11 } } },
            x: { grid: { display: false }, ticks: { font: { size: 11, weight: 'bold' } } }
        }
    }
});
@endif

@endif
</script>
@endpush