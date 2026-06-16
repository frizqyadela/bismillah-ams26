@extends('layouts.supervisor')
@section('title', 'Dashboard Kepala BPS')

@section('content')
<div class="space-y-6">
    
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Dashboard Kepala BPS</h1>
            <p class="text-gray-500 text-sm mt-1">
                Selamat datang, <span class="font-semibold">{{ Auth::user()->nama }}</span>
                @if($periode) — <span class="text-blue-700 font-bold">{{ $periode->nama_periode }}</span> @endif
            </p>
        </div>
        <div class="inline-flex items-center gap-2 px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm font-bold text-gray-700">
            <svg class="w-4 h-4 text-[#002b6a]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span id="live-clock">Memuat waktu...</span>
        </div>
    </div>

    {{-- Section Podium --}}
    @if($hasil->isNotEmpty())
        {{-- Banner Podium --}}
        <div class="rounded-2xl p-8 text-white shadow-lg relative overflow-hidden"
             style="background: linear-gradient(135deg, #002b6a 0%, #1e40af 100%)">
            <div class="absolute top-0 right-0 -mt-10 -mr-10 w-40 h-40 bg-white opacity-5 rounded-full blur-2xl"></div>
            <div class="absolute bottom-0 right-20 w-24 h-24 bg-blue-400 opacity-20 rounded-full blur-xl"></div>
            
            <div class="relative z-10">
                <h1 class="text-3xl font-black mb-2 flex items-center gap-3">
                    <span class="text-4xl drop-shadow-md">🏆</span> Top 5 Mitra Teladan {{ $periode->nama_periode }}
                </h1>
                <p class="text-blue-100 text-sm font-medium mb-4">
                    Berdasarkan metode SMART | Ranking 1–5 dari {{ $hasil->count() }} finalis
                </p>
                @if($ahpValid)
                <span class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-500/20 border border-emerald-400/50 text-emerald-50 rounded-full text-xs font-bold tracking-wider uppercase shadow-sm backdrop-blur-sm">
                    ✅ CR AHP = {{ $cr }} — Bobot Valid
                </span>
                @endif
            </div>
        </div>

        {{-- Podium Top 3 --}}
        @php $top5 = $hasil->take(5); @endphp
        <div class="bg-white rounded-2xl border border-gray-100 shadow-md shadow-gray-200/50 p-8 pt-10">
            <h2 class="text-2xl font-black text-gray-900 mb-1 text-center">Top 3 Mitra Terbaik</h2>
            <p class="text-center text-sm text-gray-500 mb-12">Podium 3 teratas dari 5 Mitra Teladan terpilih</p>

            <div class="flex items-end justify-center gap-4 sm:gap-8 mb-4">
                {{-- Rank 2 (Perak) --}}
                @if($top5->count() >= 2)
                @php 
                    $r2 = $top5->get(1); 
                    $t2 = \App\Models\Usulan::with('tim')->where('id_periode',$periode->id_periode)->where('kode_mitra',$r2->kode_mitra)->get()->pluck('tim.nama_tim')->filter()->unique()->toArray();
                @endphp
                <div class="flex flex-col items-center w-1/3 max-w-[160px]">
                    <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full flex items-center justify-center mb-4 shadow-lg border-4 border-white z-10"
                         style="background: linear-gradient(135deg, #f3f4f6, #9ca3af)">
                        <span class="text-3xl sm:text-4xl drop-shadow-sm">🥈</span>
                    </div>
                    <div class="text-center mb-4 px-2">
                        <p class="font-bold text-gray-900 leading-tight text-sm sm:text-base">{{ $r2->mitra->nama ?? 'Mitra Tidak Ditemukan' }}</p>
                        <p class="text-[10px] sm:text-xs text-gray-500 mt-1 leading-tight">{{ !empty($t2) ? implode(' & ', $t2) : '-' }}</p>
                        <div class="mt-2 px-2 py-1 bg-gray-50 border border-gray-200 rounded-lg shadow-sm inline-block">
                            <p class="text-sm font-black text-gray-700">{{ round($r2->nilai_akhir, 4) }}</p>
                        </div>
                    </div>
                    <div class="w-full h-24 rounded-t-xl flex items-start justify-center pt-4 shadow-inner border border-gray-200 border-b-0"
                         style="background: linear-gradient(to top, #e5e7eb, #f9fafb)">
                        <span class="text-4xl font-black text-gray-300 drop-shadow-sm">2</span>
                    </div>
                </div>
                @endif

                {{-- Rank 1 (Emas) --}}
                @if($top5->count() >= 1)
                @php 
                    $r1 = $top5->get(0); 
                    $t1 = \App\Models\Usulan::with('tim')->where('id_periode',$periode->id_periode)->where('kode_mitra',$r1->kode_mitra)->get()->pluck('tim.nama_tim')->filter()->unique()->toArray();
                @endphp
                <div class="flex flex-col items-center w-1/3 max-w-[180px] -mt-10">
                    <div class="w-24 h-24 sm:w-32 sm:h-32 rounded-full flex items-center justify-center mb-4 shadow-xl border-4 border-white ring-4 ring-yellow-100 z-10"
                         style="background: linear-gradient(135deg, #fde047, #f59e0b, #d97706)">
                        <span class="text-4xl sm:text-5xl drop-shadow-md">🥇</span>
                    </div>
                    <div class="text-center mb-4 px-2">
                        <p class="font-black text-base sm:text-lg text-gray-900 leading-tight">{{ $r1->mitra->nama ?? 'Mitra Tidak Ditemukan' }}</p>
                        <p class="text-[10px] sm:text-xs text-gray-500 mt-1 font-medium leading-tight">{{ !empty($t1) ? implode(' & ', $t1) : '-' }}</p>
                        <div class="mt-2 px-3 py-1.5 rounded-lg border border-yellow-300 shadow-sm inline-block"
                             style="background: linear-gradient(135deg, #fefce8, #fef9c3)">
                            <p class="text-lg sm:text-2xl font-black text-yellow-700">{{ round($r1->nilai_akhir, 4) }}</p>
                        </div>
                    </div>
                    <div class="w-full h-32 sm:h-44 rounded-t-xl flex items-start justify-center pt-4 shadow-inner border border-yellow-200 border-b-0"
                         style="background: linear-gradient(to top, #fde68a, #fef08a)">
                        <span class="text-5xl font-black text-yellow-100 drop-shadow-sm">1</span>
                    </div>
                </div>
                @endif

                {{-- Rank 3 (Perunggu) --}}
                @if($top5->count() >= 3)
                @php 
                    $r3 = $top5->get(2); 
                    $t3 = \App\Models\Usulan::with('tim')->where('id_periode',$periode->id_periode)->where('kode_mitra',$r3->kode_mitra)->get()->pluck('tim.nama_tim')->filter()->unique()->toArray();
                @endphp
                <div class="flex flex-col items-center w-1/3 max-w-[160px]">
                    <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full flex items-center justify-center mb-4 shadow-lg border-4 border-white z-10"
                         style="background: linear-gradient(135deg, #fdba74, #ea580c)">
                        <span class="text-3xl sm:text-4xl drop-shadow-sm">🥉</span>
                    </div>
                    <div class="text-center mb-4 px-2">
                        <p class="font-bold text-gray-900 leading-tight text-sm sm:text-base">{{ $r3->mitra->nama ?? 'Mitra Tidak Ditemukan' }}</p>
                        <p class="text-[10px] sm:text-xs text-gray-500 mt-1 leading-tight">{{ !empty($t3) ? implode(' & ', $t3) : '-' }}</p>
                        <div class="mt-2 px-2 py-1 bg-orange-50 border border-orange-200 rounded-lg shadow-sm inline-block">
                            <p class="text-sm font-black text-orange-700">{{ round($r3->nilai_akhir, 4) }}</p>
                        </div>
                    </div>
                    <div class="w-full h-20 rounded-t-xl flex items-start justify-center pt-4 shadow-inner border border-orange-200 border-b-0"
                         style="background: linear-gradient(to top, #ffedd5, #fff7ed)">
                        <span class="text-4xl font-black text-orange-200 drop-shadow-sm">3</span>
                    </div>
                </div>
                @endif
            </div>
            
            {{-- Rank 4 & 5 --}}
            @if($top5->count() > 3)
            <div class="mt-4 border-t border-gray-100 pt-8 max-w-3xl mx-auto flex flex-col gap-3">
                @foreach($top5->skip(3) as $r)
                @php 
                    $t = \App\Models\Usulan::with('tim')->where('id_periode',$periode->id_periode)->where('kode_mitra',$r->kode_mitra)->get()->pluck('tim.nama_tim')->filter()->unique()->toArray();
                @endphp
                <div class="flex items-center gap-4 bg-gray-50/80 border border-gray-200 p-4 rounded-2xl shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-full bg-white border-2 border-gray-200 flex items-center justify-center font-black text-gray-500 shadow-inner flex-shrink-0 text-lg">
                        {{ $loop->iteration + 3 }}
                    </div>
                    <div class="flex-1">
                        <p class="font-bold text-gray-900 text-base leading-tight">{{ $r->mitra->nama ?? 'Mitra Tidak Ditemukan' }}</p>
                        <p class="text-xs text-gray-500 mt-1 font-medium">{{ !empty($t) ? implode(' & ', $t) : '-' }}</p>
                    </div>
                    <div class="px-4 py-2 bg-white border border-gray-200 rounded-xl shadow-sm text-right">
                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider mb-0.5">Nilai Akhir</p>
                        <p class="text-base font-black text-blue-700 leading-none">{{ round($r->nilai_akhir, 4) }}</p>
                    </div>
                </div>
                @endforeach
            </div>
            @endif

            <div class="flex justify-center mt-10">
                @if($sudahKonfirmasi)
                    <a href="{{ route('supervisor.ranking') }}" class="px-8 py-3.5 bg-emerald-600 text-white rounded-xl font-bold hover:bg-emerald-700 transition shadow-lg shadow-emerald-200 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Hasil Telah Dikonfirmasi (Lihat Detail)
                    </a>
                @else
                    <a href="{{ route('supervisor.ranking') }}" class="px-8 py-3.5 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-200 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        Lihat Hasil Lengkap & Konfirmasi Final
                    </a>
                @endif
            </div>
        </div>

        {{-- Divider --}}
        <div class="flex items-center my-10">
            <div class="flex-grow h-px bg-gray-200"></div>
            <span class="px-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Statistik Periode Berjalan</span>
            <div class="flex-grow h-px bg-gray-200"></div>
        </div>
    @endif

    {{-- Stat Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-6">

        {{-- Stat 1: Mitra Aktif --}}
        <div class="bg-gradient-to-br from-blue-50 to-white rounded-2xl border border-blue-100 shadow-sm hover:shadow-md transition duration-300 p-6 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">Mitra Terlibat</p>
                    <p class="text-3xl font-bold text-blue-950">{{ $totalMitra }}</p>
                </div>
                <div class="w-12 h-12 bg-white shadow-sm rounded-full flex items-center justify-center border border-blue-100">
                    <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-3">
                <span class="text-xs font-medium text-gray-400">Total mitra terlibat</span>
            </div>
        </div> 

        {{-- Stat 2: Total Kegiatan --}}
        <div class="bg-gradient-to-br from-rose-50 to-white rounded-2xl border border-rose-100 shadow-sm hover:shadow-md transition duration-300 p-6 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">Total Kegiatan</p>
                    <p class="text-3xl font-bold text-rose-950">{{ $totalKegiatan }}</p>
                </div>
                <div class="w-12 h-12 bg-white shadow-sm rounded-full flex items-center justify-center border border-rose-100">
                    <svg class="w-6 h-6 text-rose-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm2 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-3">
                <span class="text-xs font-medium text-gray-400">Pencatatan survei</span>
            </div>
        </div>

        {{-- Stat 3: Tim Kerja --}}
        <div class="bg-gradient-to-br from-emerald-50 to-white rounded-2xl border border-emerald-100 shadow-sm hover:shadow-md transition duration-300 p-6 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">Tim Kerja</p>
                    <p class="text-3xl font-bold text-emerald-950">{{ $totalTim }}</p>
                </div>
                <div class="w-12 h-12 bg-white shadow-sm rounded-full flex items-center justify-center border border-emerald-100">
                    <svg class="w-6 h-6 text-emerald-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M20 7H4c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V9c0-1.1-.9-2-2-2zm-9 3h2v2h-2v-2zm0 4h2v2h-2v-2zM7 10h2v2H7v-2zm0 4h2v2H7v-2zm10 4H7v-2h10v2zm0-4h-2v-2h2v2zm0-4h-2v-2h2v2z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-3">
                <span class="text-xs font-medium text-gray-400">Seluruh tim penilai</span>
            </div>
        </div>

        {{-- Stat 4: Status AHP --}}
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
                <span class="text-xs font-medium text-gray-400">Konsistensi kriteria</span>
            </div>
        </div>

        {{-- Stat 5: Status SMART --}}
        <div class="bg-gradient-to-br from-indigo-50 to-white rounded-2xl border border-indigo-100 shadow-sm hover:shadow-md transition duration-300 p-6 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">Hasil SMART</p>
                    @if($hasil->isNotEmpty())
                        <p class="text-lg font-bold text-indigo-700">Tersedia ✓</p>
                    @else
                        <p class="text-lg font-bold text-gray-400">Belum Ada</p>
                    @endif
                </div>
                <div class="w-12 h-12 bg-white shadow-sm rounded-full flex items-center justify-center border border-indigo-100">
                    <svg class="w-6 h-6 text-indigo-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M9 21h6v-2H9v2zM12 2C8.14 2 5 5.14 5 9c0 2.38 1.19 4.47 3 5.74V17c0 .55.45 1 1 1h6c.55 0 1-.45 1-1v-2.26c1.81-1.27 3-3.36 3-5.74 0-3.86-3.14-7-7-7zm2.85 11.1l-.85.6V16h-4v-2.3l-.85-.6C7.8 12.16 7 10.63 7 9c0-2.76 2.24-5 5-5s5 2.24 5 5c0 1.63-.8 3.16-2.15 4.1z"/>
                    </svg>
                </div>
            </div>
            <div class="mt-3">
                <span class="text-xs font-medium text-gray-400">Finalisasi ranking</span>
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
                $faseAktif  = $faseAktifIdx ?? 0;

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

    {{-- Main Monitoring Section --}}
    @if($hasil->isEmpty())
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-8">
            
            {{-- Progres Tim Penilai --}}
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
                            <tr><td colspan="4" class="py-12 text-center text-gray-400 text-sm italic font-medium">Belum ada periode aktif</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
            {{-- Log Aktivitas --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-md shadow-gray-200/50 p-6 flex flex-col h-full">
                <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-2 flex-shrink-0">
                    <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Log Aktivitas
                </h2>
                <div class="flex-1 overflow-y-auto pr-1 custom-scrollbar min-h-[300px]">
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
                                <p class="text-[9px] font-black text-blue-600 uppercase mt-1 opacity-70">{{ $log->nama_user ?? 'Sistem' }}</p>
                            </div>
                        @empty
                            <div class="py-12 text-center text-gray-400 text-sm italic font-medium">Belum ada aktivitas baru</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- Pesan Menunggu Perhitungan --}}
        <div class="bg-blue-50 border border-blue-200 rounded-2xl p-6 text-center text-blue-800 shadow-sm mt-8">
            <p class="font-bold">Menunggu Hasil Perhitungan SMART</p>
            <p class="text-sm mt-1">Dashboard akan beralih menampilkan Papan Ranking & Podium di urutan teratas setelah Admin melakukan perhitungan.</p>
        </div>
    @endif
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 5px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: #f8FAFC; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94A3B8; }
</style>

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
        if (clockEl) { clockEl.textContent = formatWaktu; }
    }
    document.addEventListener('DOMContentLoaded', function() {
        updateClock();
        setInterval(updateClock, 1000);
    });
</script>
@endpush
@endsection