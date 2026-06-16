@extends('layouts.ketua')
@section('title', 'Input Nilai Teknis')
 
@section('content')
<div class="space-y-6">
 
@php
    $smartDihitung = $periode ? \App\Models\HasilSmart::where('id_periode', $periode->id_periode)->exists() : false;
    // Deteksi mode Read Only: Aktif jika fase 4 sudah lewat atau SMART sudah dihitung
    $isReadOnly = ($faseStatus === 'selesai' || $smartDihitung);
    
    // Ambil angka pengurang skor kriteria semi-otomatis untuk rincian rumus
    // Tambahkan pengecekan isset/count agar tidak error jika $kriteria kosong
    $kriteriaSemi = (isset($kriteria) && $kriteria->count() > 0) ? $kriteria->where('tipe_input', 'semi_otomatis')->first() : null;
    $pengurangSkor = $kriteriaSemi->pengurang_skor ?? 10;
@endphp
 
@if(!$tim || !$periode)
<div class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg text-yellow-800 text-sm">
    {{ !$tim ? 'Anda belum di-assign ke tim.' : 'Belum ada periode aktif.' }}
</div>
 
@elseif($faseStatus === 'belum')
<div class="flex flex-col items-center justify-center py-20 text-center">
    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
        <svg class="w-8 h-8 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/></svg>
    </div>
    <h2 class="text-xl font-bold text-gray-700">Fase Input Nilai Belum Dibuka</h2>
    <p class="text-gray-500 text-sm mt-2">
        @if($fase4)
        Fase input nilai akan dibuka pada
        <span class="font-semibold text-blue-700">{{ \Carbon\Carbon::parse($fase4->tanggal_buka)->format('d M Y') }}</span>
        @else
        Admin belum mengatur jadwal fase input nilai.
        @endif
    </p>
    <a href="{{ route('ketua-tim.usulan') }}"
       class="mt-4 px-5 py-2 bg-[#002b6a] text-white rounded-lg text-sm font-medium hover:bg-[#001f4f] transition">
        ← Kembali ke Usulan
    </a>
</div>
 
@elseif($kandidat->isEmpty())
<div class="bg-yellow-50 border-2 border-yellow-300 rounded-xl p-8 text-center">
    <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
        <svg class="w-8 h-8 text-yellow-600" fill="currentColor" viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2z"/></svg>
    </div>
    <h2 class="text-2xl font-bold text-gray-900 mb-2">Lengkapi Nominasi Terlebih Dahulu</h2>
    <p class="text-gray-700 mb-2">Anda harus menominasikan <strong>5 kandidat terbaik</strong> sebelum dapat melakukan penilaian C1-C3</p>
    <p class="text-sm text-gray-500">Saat ini: <strong>{{ $kandidat->count() }}/5 kandidat</strong> telah dinominasikan</p>
    <a href="{{ route('ketua-tim.usulan') }}"
       class="inline-flex items-center gap-2 mt-6 px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium">
        Lanjutkan Nominasi →
    </a>
</div>
 
@else
 
@if(session('success'))
<div class="flex items-center gap-3 p-4 bg-green-50 border border-green-200 rounded-lg text-green-800 text-sm">
    <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
    {{ session('success') }}
</div>
@endif
 
{{-- BANNER READ ONLY --}}
@if($isReadOnly)
<div class="bg-[#FFFDF0] border border-[#FDE08B] rounded-lg px-4 py-3 flex items-center gap-3 mb-6 shadow-sm">
    <svg class="w-5 h-5 text-[#A15C17] flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
        <path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/>
    </svg>
    <span class="text-[#A15C17] text-sm font-medium">
        @if($smartDihitung)
            Halaman dikunci karena perhitungan AHP dan SMART sudah dilakukan.
        @else
            Halaman dikunci karena fase penilaian telah ditutup.
        @endif
    </span>
</div>
@endif
 
{{-- Header --}}
<div class="bg-gradient-to-r from-[#002b6a] to-[#2E75B6] rounded-xl p-6 text-white shadow-lg">
    <h1 class="text-2xl font-bold mb-1">📝 Input Nilai Teknis </h1>
    <p class="text-blue-100 text-sm">Input nilai untuk 5 kandidat terbaik yang telah dinominasikan</p>
    <div class="flex flex-wrap items-center justify-between gap-4 mt-3">
        <div class="flex flex-wrap items-center gap-4 text-blue-100 text-sm">
            <span>📊 {{ $kandidat->count() }} kandidat finalis</span>
            <span>•</span>
            <span>✅ Sudah diisi: {{ $nilaiAda->count() }}/{{ $kandidat->count() }}</span>
            @if($fase4)
            <span>•</span>
            <span>⏰ Deadline: {{ \Carbon\Carbon::parse($fase4->tanggal_tutup)->format('d M Y') }}</span>
            @endif
        </div>
        <a href="{{ route('ketua-tim.nilai.export') }}" 
           class="inline-flex items-center gap-2 px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg text-sm font-bold transition shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            Download Rekap Excel
        </a>
    </div>
    @if($nilaiAda->count() < $kandidat->count())
    <div class="mt-3">
        <span class="inline-flex items-center gap-2 px-3 py-1 bg-yellow-500 text-yellow-900 rounded-full text-xs font-medium">
            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/></svg>
            Belum Disimpan Semua
        </span>
    </div>
    @else
    <div class="mt-3">
        <span class="inline-flex items-center gap-2 px-3 py-1 bg-green-500 text-green-900 rounded-full text-xs font-medium">
            ✓ Semua Nilai Sudah Diisi
        </span>
    </div>
    @endif
</div>
 
{{-- Info --}}
<div class="bg-blue-50 rounded-lg p-4 border border-blue-200 mt-6">
    <div class="flex items-start gap-3">
        <svg class="w-5 h-5 text-blue-600 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>
        @php
            $semiK = $kriteria->firstWhere('tipe_input', 'semi_otomatis');
            $otoK = $kriteria->firstWhere('tipe_input', 'otomatis');
        @endphp
        <p class="text-sm text-blue-900">
            <strong>Catatan:</strong> Anda hanya perlu menilai <strong>5 kandidat finalis</strong> yang telah dinominasikan.
            @if($semiK)
            Nilai <strong>{{ $semiK->kode }} ({{ $semiK->nama }})</strong> dihitung <strong>otomatis</strong> dari data deadline dan pengumpulan — isi terlebih dahulu di
            <a href="{{ route('ketua-tim.pengumpulan') }}" class="underline font-semibold text-blue-700 hover:text-blue-900">halaman Ketepatan Waktu</a>.
            @endif
            @if($otoK)
            Nilai <strong>{{ $otoK->kode }} ({{ $otoK->nama }})</strong> juga dihitung otomatis dari sistem.
            @endif
        </p>
    </div>
</div>
{{-- Panduan Rubrik --}}
<div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden mt-6">
    <button type="button" onclick="togglePanduan()"
        class="w-full flex items-center justify-between p-5 hover:bg-gray-50 transition text-left">
        <h2 class="text-base font-bold text-gray-900">📖 Panduan Pengisian Nilai</h2>
        <svg id="icon-panduan" class="w-5 h-5 text-gray-400 transition-transform rotate-[-90deg]" fill="currentColor" viewBox="0 0 24 24"><path d="M7.41 8.59L12 13.17l4.59-4.58L18 10l-6 6-6-6 1.41-1.41z"/></svg>
    </button>
    <div id="panduan-content" class="hidden border-t border-gray-200 p-5 space-y-4">
        @foreach($kriteria->whereIn('tipe_input', ['manual_ketua', 'semi_otomatis'])->sortBy('urutan') as $k)
        <div class="bg-gray-50 rounded-lg p-4 border border-gray-100">
            <h3 class="font-bold text-[#002b6a] mb-2">{{ $k->kode }} — {{ $k->nama }}:</h3>
            <div class="text-sm text-gray-700 whitespace-pre-line">
                {!! $k->rubrik ?? 'Belum ada panduan khusus untuk kriteria ini.' !!}
            </div>
        </div>
        @endforeach
    </div>
</div>
 
 
{{-- Tabel Input Nilai --}}
<form action="{{ route('ketua-tim.simpan-nilai') }}" method="POST" id="form-nilai" class="mt-6">
    @csrf
    <div class="bg-white rounded-xl border border-gray-200 shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left py-4 px-4 font-semibold text-gray-700 border-r border-gray-100 w-10">No</th>
                        <th class="text-left py-4 px-4 font-semibold text-gray-700 border-r border-gray-100 cursor-pointer hover:bg-gray-100 transition group select-none" onclick="toggleSortNama()">
                            <div class="flex items-center gap-1">
                                NAMA MITRA
                                <span id="sort-icon" class="text-gray-300 group-hover:text-blue-500">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path></svg>
                                </span>
                            </div>
                        </th>
 
                        @php $kriteriaList = $kriteria->sortBy('urutan'); @endphp
                        @foreach($kriteriaList as $k)
                            @if($k->tipe_input === 'semi_otomatis')
                                {{-- Semi-otomatis --}}
                                <th class="text-center py-4 px-4 font-semibold text-gray-700 border-r border-gray-100 w-36">
                                    <div class="flex items-center justify-center gap-1">
                                        {{ $k->kode }} — {{ substr($k->nama, 0, 10) }}{{ strlen($k->nama) > 10 ? '.' : '' }}
                                        <button type="button" onclick="toggleTooltip('tt-{{ strtolower($k->kode) }}')"
                                            class="text-gray-400 hover:text-gray-600">
                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>
                                        </button>
                                    </div>
                                    <div class="text-xs text-green-600 font-normal">(otomatis)</div>
                                    <div id="tt-{{ strtolower($k->kode) }}" class="hidden text-xs text-left bg-gray-800 text-white p-2 rounded mt-1 font-normal whitespace-pre-line">
                                        {!! $k->rubrik ?? 'Dihitung otomatis.' !!}
                                    </div>
                                </th>
                            @elseif($k->tipe_input === 'otomatis')
                                {{-- Otomatis penuh --}}
                                <th class="text-center py-4 px-4 font-semibold text-gray-700 border-r border-gray-100 w-32">
                                    <div class="flex items-center justify-center gap-1">
                                        {{ $k->kode }} — {{ substr($k->nama, 0, 10) }}{{ strlen($k->nama) > 10 ? '.' : '' }}
                                        <button type="button" onclick="toggleTooltip('tt-{{ strtolower($k->kode) }}')"
                                            class="text-gray-400 hover:text-gray-600">
                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>
                                        </button>
                                    </div>
                                    <div class="text-xs text-gray-400 font-normal">(otomatis)</div>
                                    <div id="tt-{{ strtolower($k->kode) }}" class="hidden text-xs text-left bg-gray-800 text-white p-2 rounded mt-1 font-normal">
                                        Dihitung otomatis dari jumlah kegiatan survei yang diikuti mitra
                                    </div>
                                </th>
                            @elseif($k->tipe_input === 'manual_ketua')
                                {{-- Generic Manual Criteria --}}
                                <th class="text-center py-4 px-4 font-semibold text-gray-700 border-r border-gray-100 w-36">
                                    <div class="flex items-center justify-center gap-1">
                                        {{ $k->kode }} — {{ substr($k->nama, 0, 10) }}{{ strlen($k->nama) > 10 ? '.' : '' }}
                                        <button type="button" onclick="toggleTooltip('tt-{{ strtolower($k->kode) }}')"
                                            class="text-gray-400 hover:text-gray-600">
                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>
                                        </button>
                                    </div>
                                    <div class="text-xs text-gray-400 font-normal">(1–100)</div>
                                    <div id="tt-{{ strtolower($k->kode) }}" class="hidden text-xs text-left bg-gray-800 text-white p-2 rounded mt-1 font-normal whitespace-pre-line">
                                        {!! $k->rubrik ?? 'Input nilai 1-100' !!}
                                    </div>
                                </th>
                            @endif
                        @endforeach
                    </tr>
                </thead>
                <tbody id="table-body">
                    @foreach($kandidat as $idx => $u)
                    @php
                        $nm_list = $nilaiAda[$u->kode_mitra] ?? collect();
                        $c4 = \App\Models\DetailKegiatanMitra::where('kode_mitra', $u->kode_mitra)
                                ->where('id_tim', $tim->id_tim)
                                ->whereHas('kegiatan', fn($q) => $q->where('id_periode', $periode->id_periode))
                                ->count();
                        
                        $manualKriterias = $kriteria->where('tipe_input', 'manual_ketua');
                        $semuaDiisi = true;
                        foreach($manualKriterias as $k) {
                            if(!$nm_list->where('id_kriteria', $k->id_kriteria)->first()) {
                                $semuaDiisi = false;
                                break;
                            }
                        }
                        $sudahDiisi = $semuaDiisi && $manualKriterias->count() > 0;
                    @endphp
                    <input type="hidden" name="nilai[{{ $idx }}][id_mitra]" value="{{ $u->kode_mitra }}">
                    <tr class="bg-white even:bg-gray-50 border-b border-gray-100 hover:bg-blue-50/30 transition sortable-row" data-nama="{{ strtolower($u->mitra->nama) }}">
                        <td class="py-4 px-4 text-gray-500 text-sm border-r border-gray-100">{{ $idx+1 }}</td>
                        <td class="py-4 px-4 border-r border-gray-100">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 bg-[#002b6a] rounded-full flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                                    {{ strtoupper(substr($u->mitra->nama, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $u->mitra->nama }}</p>
                                    <p class="text-xs text-gray-400 font-mono">{{ $u->mitra->kode_mitra ?? '-' }}</p>
                                </div>
                                @if($sudahDiisi)
                                <span class="ml-2 text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full">✓ Dinilai</span>
                                @endif
                            </div>
                        </td>
 
                        @foreach($kriteriaList as $k)
                            @if($k->tipe_input === 'semi_otomatis')
                                <td class="py-4 px-4 text-center border-r border-gray-100">
                                    @php
                                        $kmsC1 = \App\Models\DetailKegiatanMitra::where('kode_mitra', $u->kode_mitra)
                                            ->where('id_tim', $tim->id_tim)
                                            ->whereHas('kegiatan', fn($q) => $q->where('id_periode', $periode->id_periode))
                                            ->get();
                                        $c1Values = $kmsC1->map(fn($km) => $km->hitungC1())->filter(fn($v) => $v !== null);
                                        $c1Auto = $c1Values->isNotEmpty() ? round($c1Values->avg(), 1) : null;
                                    @endphp
                                    
                                    @if($c1Auto !== null)
                                        <button type="button" onclick="openC1Detail('{{ $u->kode_mitra }}', '{{ addslashes($u->mitra->nama) }}')"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-sm font-bold transition
                                        {{ $c1Auto >= 80 ? 'bg-green-100 text-green-700 hover:bg-green-200' : ($c1Auto >= 50 ? 'bg-yellow-100 text-yellow-700 hover:bg-yellow-200' : 'bg-red-100 text-red-700 hover:bg-red-200') }}">
                                            {{ $c1Auto }}
                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/></svg>
                                        </button>
                                        <div class="text-xs text-gray-400 mt-1">Rata-rata {{ $c1Values->count() }} kegiatan</div>
                                    @else
                                        <a href="{{ route('ketua-tim.pengumpulan') }}"
                                            class="inline-flex items-center gap-1 text-xs text-orange-600 hover:text-orange-800 font-medium">
                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/></svg>
                                            Isi deadline dulu
                                        </a>
                                    @endif
                                </td>
                            @elseif($k->tipe_input === 'otomatis')
                                <td class="py-4 px-4 text-center border-r border-gray-100">
                                    <button type="button"
                                        onclick="openC4Detail('{{ $u->kode_mitra }}', '{{ addslashes($u->mitra->nama) }}')"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 bg-blue-100 text-blue-700 rounded-full text-sm font-semibold hover:bg-blue-200 transition">
                                        {{ $c4 }}
                                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/></svg>
                                    </button>
                                </td>
                            @elseif($k->tipe_input === 'manual_ketua')
                                @php
                                    $nItem = $nm_list->where('id_kriteria', $k->id_kriteria)->first();
                                    $val = $nItem ? $nItem->nilai : '';
                                @endphp
                                <td class="py-4 px-4 text-center border-r border-gray-100">
                                    <input type="number" name="nilai[{{ $idx }}][{{ $k->id_kriteria }}]" 
                                        value="{{ old("nilai.{$idx}.{$k->id_kriteria}", $val) }}"
                                        {{ $isReadOnly ? 'disabled' : '' }}
                                        min="1" max="100" step="0.01"
                                        placeholder="0"
                                        class="w-20 px-2 py-2 border rounded-lg text-sm text-center focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                                        {{ $isReadOnly ? 'bg-gray-100 text-gray-400 border-gray-200 cursor-not-allowed' : 'border-gray-300' }}">
                                </td>
                            @endif
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
 
        {{-- Actions --}}
        <div class="bg-gray-50 p-6 border-t border-gray-200">
            @if($isReadOnly)
                <button disabled type="button" 
                    class="w-full py-4 bg-gray-200 text-gray-500 rounded-lg font-bold cursor-not-allowed flex items-center justify-center gap-2 text-base shadow-sm">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/></svg>
                    @if($smartDihitung)
                        Terkunci — SMART Sudah Dihitung
                    @else
                        Terkunci — Fase Penilaian Ditutup
                    @endif
                </button>
            @else
                <button type="submit" 
                    class="w-full py-4 bg-[#002b6a] text-white rounded-lg hover:bg-[#001f4f] transition shadow-lg text-base font-semibold flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17 3H5c-1.11 0-2 .9-2 2v14c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V7l-4-4zm-5 16c-1.66 0-3-1.34-3-3s1.34-3 3-3 3 1.34 3 3-1.34 3-3 3zm3-10H5V5h10v4z"/></svg>
                    💾 Simpan Semua Nilai
                </button>
            @endif
            
            <div class="mt-4 p-4 bg-blue-50 border border-blue-200 rounded-lg text-sm text-blue-900">
                <strong>Catatan:</strong> Nilai yang disimpan akan digunakan untuk menghitung skor SMART.
                Hasil akhir akan tampil setelah perhitungan SMART selesai dilakukan.
            </div>
        </div>
    </div>
</form>
 
 
@endif
</div>
 
{{-- Data kegiatan per mitra untuk disuplai ke JS Modal --}}
@php
$kegiatanPerMitra = [];
if(isset($kandidat) && !$kandidat->isEmpty()) {
    foreach($kandidat as $u) {
        $kms = \App\Models\DetailKegiatanMitra::where('kode_mitra', $u->kode_mitra)
            ->where('id_tim', $tim->id_tim)
            ->whereHas('kegiatan', fn($q) => $q->where('id_periode', $periode->id_periode))
            ->with('kegiatan')
            ->get();
        $kegiatanPerMitra[$u->kode_mitra] = $kms;
    }
}
@endphp
 
{{-- ========================================================= --}}
{{-- MODAL DETAIL C1 (Ketepatan Waktu)                           --}}
{{-- ========================================================= --}}
<div id="modal-c1" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-2xl mx-4">
        <div class="flex items-center justify-between p-5 border-b border-gray-200">
            <div>
                <h3 class="text-lg font-bold text-gray-900">Rincian Perhitungan {{ $semiK?->kode ?? 'C1' }}</h3>
                <p class="text-sm text-gray-500" id="c1-mitra-nama"></p>
            </div>
            <button onclick="document.getElementById('modal-c1').classList.add('hidden')"
                class="p-1 rounded-lg hover:bg-gray-100 text-gray-500">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>
            </button>
        </div>
        <div class="p-4 bg-blue-50 border-b border-blue-100 text-xs text-blue-800">
            Rumus: <strong>100 - (Hari Terlambat × {{ $pengurangSkor }})</strong>. Batas minimal adalah 0. Nilai akhir {{ $semiK?->kode ?? 'C1' }} adalah rata-rata dari seluruh kegiatan di bawah ini.
        </div>
        <div id="c1-list" class="p-4 space-y-3 max-h-72 overflow-y-auto"></div>
        <div class="p-4 border-t border-gray-200">
            <button onclick="document.getElementById('modal-c1').classList.add('hidden')"
                class="w-full py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition font-medium text-sm">
                Tutup Rincian
            </button>
        </div>
    </div>
</div>
 
{{-- ========================================================= --}}
{{-- MODAL DETAIL C4 (Jumlah Kegiatan)                           --}}
{{-- ========================================================= --}}
<div id="modal-c4" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-lg mx-4">
        <div class="flex items-center justify-between p-5 border-b border-gray-200">
            <div>
                <h3 class="text-lg font-bold text-gray-900">Detail Kegiatan ({{ $otoK?->kode ?? 'C4' }})</h3>
                <p class="text-sm text-gray-500" id="c4-mitra-nama"></p>
            </div>
            <button onclick="document.getElementById('modal-c4').classList.add('hidden')"
                class="p-1 rounded-lg hover:bg-gray-100 text-gray-500">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>
            </button>
        </div>
        <div id="c4-list" class="p-4 space-y-2 max-h-80 overflow-y-auto"></div>
        <div class="p-4 border-t border-gray-200">
            <button onclick="document.getElementById('modal-c4').classList.add('hidden')"
                class="w-full py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition font-medium text-sm">
                Tutup
            </button>
        </div>
    </div>
</div>
 
@push('scripts')
<script>
const namaBulan = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
 
@if(isset($kandidat) && !$kandidat->isEmpty())
// --- Data untuk Modal C4 ---
const kegiatanData = {
    @foreach($kandidat as $u)
    "{{ $u->kode_mitra }}": [
        @foreach($kegiatanPerMitra[$u->kode_mitra] as $km)
        { nama: "{{ addslashes($km->kegiatan->nama_kegiatan) }}", bulan: {{ $km->kegiatan->bulan }}, tahun: {{ $km->kegiatan->tahun_kegiatan }} },
        @endforeach
    ],
    @endforeach
};
 
function openC4Detail(mitraId, namaM) {
    document.getElementById('c4-mitra-nama').textContent = namaM;
    const list = document.getElementById('c4-list');
    const data = kegiatanData[mitraId] || [];
 
    if (data.length === 0) {
        list.innerHTML = '<p class="text-center text-gray-400 py-4 text-sm">Belum ada kegiatan</p>';
    } else {
        list.innerHTML = data.map(k => `
            <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg border border-gray-100">
                <div class="w-2 h-2 bg-blue-600 rounded-full flex-shrink-0"></div>
                <div class="flex-1">
                    <p class="font-medium text-gray-900 text-sm">${k.nama}</p>
                    <p class="text-xs text-gray-500">${namaBulan[k.bulan]} ${k.tahun}</p>
                </div>
            </div>
        `).join('');
    }
    document.getElementById('modal-c4').classList.remove('hidden');
}
 
// --- Data untuk Modal C1 ---
const c1Data = {
    @foreach($kandidat as $u)
    "{{ $u->kode_mitra }}": [
        @foreach($kegiatanPerMitra[$u->kode_mitra] as $km)
        @php
            $c1_item = $km->hitungC1();
            $tgl_d = $km->tanggal_deadline ? $km->tanggal_deadline->format('d M Y') : '-';
            $tgl_p = $km->tanggal_pengumpulan ? $km->tanggal_pengumpulan->format('d M Y') : '-';
            $diff = ($km->tanggal_pengumpulan && $km->tanggal_deadline) ? $km->tanggal_pengumpulan->diffInDays($km->tanggal_deadline, false) * -1 : 0;
            
            $status_telat = '';
            if($c1_item === null) $status_telat = 'Belum diisi';
            elseif($diff <= 0) $status_telat = 'Tepat waktu';
            else $status_telat = 'Telat ' . abs($diff) . ' hari';
 
            $warnaBadge = $c1_item === null ? 'bg-gray-100 text-gray-500' : ($c1_item >= 80 ? 'bg-green-100 text-green-700' : ($c1_item >= 50 ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700'));
        @endphp
        { 
            nama: "{{ addslashes($km->kegiatan->nama_kegiatan) }}", 
            deadline: "{{ $tgl_d }}",
            pengumpulan: "{{ $tgl_p }}",
            status: "{{ $status_telat }}",
            nilai: "{{ $c1_item !== null ? $c1_item : 'N/A' }}",
            warna: "{{ $warnaBadge }}"
        },
        @endforeach
    ],
    @endforeach
};
 
function openC1Detail(mitraId, namaM) {
    document.getElementById('c1-mitra-nama').textContent = namaM;
    const list = document.getElementById('c1-list');
    const data = c1Data[mitraId] || [];
 
    if (data.length === 0) {
        list.innerHTML = '<p class="text-center text-gray-400 py-4 text-sm">Belum ada data pengumpulan.</p>';
    } else {
        let html = '';
        let totalSkor = 0;
        let countValid = 0;
        let detailSkor = [];
 
        data.forEach(k => {
            html += `
                <div class="border border-gray-200 rounded-lg p-3 bg-white shadow-sm">
                    <div class="flex justify-between items-start mb-2 border-b border-gray-100 pb-2">
                        <p class="font-bold text-gray-900 text-sm flex-1 pr-2">${k.nama}</p>
                        <span class="px-2 py-0.5 rounded text-xs font-bold ${k.warna}">Skor: ${k.nilai}</span>
                    </div>
                    <div class="grid grid-cols-3 gap-2 text-xs">
                        <div>
                            <p class="text-gray-400 mb-0.5">Deadline:</p>
                            <p class="font-medium text-gray-800">${k.deadline}</p>
                        </div>
                        <div>
                            <p class="text-gray-400 mb-0.5">Dikumpulkan:</p>
                            <p class="font-medium text-gray-800">${k.pengumpulan}</p>
                        </div>
                        <div>
                            <p class="text-gray-400 mb-0.5">Status:</p>
                            <p class="font-medium text-gray-800">${k.status}</p>
                        </div>
                    </div>
                </div>
            `;
 
            // Kumpulkan nilai yang bukan N/A untuk dihitung rata-ratanya
            if (k.nilai !== 'N/A') {
                totalSkor += parseFloat(k.nilai);
                countValid++;
                detailSkor.push(k.nilai);
            }
        });
 
        // Tambahkan Kotak Rumus Perhitungan di bagian bawah modal
        if (countValid > 0) {
            let rataRata = (totalSkor / countValid).toFixed(1);
            if (rataRata.endsWith('.0')) rataRata = parseInt(rataRata); // Hilangkan .0 jika bulat
 
            let rumusTeks = detailSkor.join(' + ');
            
            html += `
                <div class="mt-4 p-4 bg-[#e8f0fe] border border-[#002b6a]/20 rounded-lg">
                    <p class="text-xs text-[#002b6a] font-semibold mb-2">Simulasi Perhitungan Rata-rata {{ $semiK?->kode ?? 'C1' }}:</p>
                    <div class="flex items-center flex-wrap gap-2 text-sm text-[#002b6a] font-mono bg-white px-3 py-2 rounded border border-[#002b6a]/10 shadow-sm">
                        <span>( ${rumusTeks} )</span>
                        <span class="text-gray-400">÷</span>
                        <span>${countValid} kegiatan</span>
                        <span class="text-gray-400">=</span>
                        <span class="font-bold text-lg text-green-700">${rataRata}</span>
                    </div>
                </div>
            `;
        } else {
            html += `
                <div class="mt-4 p-3 bg-gray-50 border border-gray-200 rounded-lg text-center text-xs text-gray-500">
                    Belum ada nilai kegiatan yang bisa dihitung rata-ratanya.
                </div>
            `;
        }
 
        list.innerHTML = html;
    }
    document.getElementById('modal-c1').classList.remove('hidden');
}
@endif
 
// --- Fungsionalitas Tooltip & Panduan ---
function toggleTooltip(id) {
    const el = document.getElementById(id);
    el.classList.toggle('hidden');
}
 
function togglePanduan() {
    const content = document.getElementById('panduan-content');
    const icon    = document.getElementById('icon-panduan');
    content.classList.toggle('hidden');
    icon.style.transform = content.classList.contains('hidden') ? 'rotate(-90deg)' : 'rotate(0deg)';
}
 
let sortDirection = -1; // -1 default, first click makes it 1 (asc)
 
function toggleSortNama() {
    const tbody = document.getElementById('table-body');
    const rows = Array.from(tbody.getElementsByClassName('sortable-row'));
    const icon = document.getElementById('sort-icon');
 
    // Ubah arah
    sortDirection = sortDirection * -1;
 
    rows.sort((a, b) => {
        let valA = a.getAttribute('data-nama');
        let valB = b.getAttribute('data-nama');
        
        let compare = valA.localeCompare(valB, undefined, { numeric: true, sensitivity: 'base' });
        return compare * sortDirection;
    });
 
    // Kosongkan tbody dan masukkan kembali row yang sudah di-sort
    rows.forEach(row => tbody.appendChild(row));
 
    // Perbarui penomoran urut (kolom pertama) agar tetap 1, 2, 3...
    rows.forEach((row, index) => {
        row.querySelector('td:first-child').textContent = index + 1;
    });
 
    // Update icon
    if (sortDirection === 1) {
        icon.innerHTML = '<svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12"></path></svg>';
    } else {
        icon.innerHTML = '<svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h9m5-4v12m0 0l-4-4m4 4l4-4"></path></svg>';
    }
}
</script>
@endpush
 
@endsection