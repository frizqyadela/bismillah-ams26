@extends('layouts.app')
@section('title', 'Proses Perhitungan SMART')
@section('page-title', 'Proses Perhitungan SMART')

@section('content')
<div class="space-y-8">

    {{-- ── Header ── --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Proses Perhitungan SMART</h1>
            <p class="text-gray-500 text-sm mt-1">
                AMS {{ $periode->tahun }} — Langkah demi langkah
            </p>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            
            {{-- TOMBOL CETAK PDF --}}
            <button onclick="cetakPDF(event)" class="inline-flex items-center gap-2 px-4 py-2 bg-gray-600 text-white rounded-lg font-semibold hover:bg-gray-700 transition shadow-sm text-sm">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 8H5c-1.66 0-3 1.34-3 3v6h4v4h12v-4h4v-6c0-1.66-1.34-3-3-3zm-3 11H8v-5h8v5zm3-7c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm-1-9H6v4h12V3z"/></svg>
                <span id="text-btn-pdf">Cetak PDF Proses</span>
            </button>

            {{-- Tombol Download Excel --}}
            <a href="{{ route('admin.smart.download', ['periode_id' => $periode->id_periode]) }}" 
               class="inline-flex items-center gap-2 px-4 py-2 bg-green-600 text-white text-sm font-semibold rounded-lg hover:bg-green-700 transition shadow-sm border border-transparent">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                Download Excel
            </a>

            {{-- Tombol Lihat Ranking Akhir --}}
            <a href="{{ route('admin.ranking.index') }}"
               class="px-4 py-2 bg-[#002b6a] text-white rounded-lg text-sm font-semibold hover:bg-blue-800 transition shadow-sm">
                Lihat Ranking Akhir →
            </a>

            @if($sudahKonfirmasi)
                {{-- Sudah konfirmasi: tombol hitung ulang dinonaktifkan permanen --}}
                <button disabled
                    class="px-4 py-2 border border-gray-200 text-gray-400 rounded-lg text-sm cursor-not-allowed bg-gray-50"
                    title="Tidak dapat menghitung ulang — supervisor telah mengkonfirmasi Top 5 (final)">
                    🔒 Hitung Ulang (Final)
                </button>
            @else
                {{-- Belum konfirmasi: hitung ulang diperbolehkan --}}
                <form action="{{ route('admin.smart.hitung') }}" method="POST" class="m-0 p-0"
                onsubmit="event.preventDefault();amsConfirm({
                    title:'Hitung Ulang SMART?',
                    message:'Data ranking lama akan ditimpa dengan hasil perhitungan baru.<br><br><strong style=\'color:#dc2626\'>PERINGATAN: Jika Supervisor sedang membuat draf Override, draf tersebut akan HILANG dan tereset ke perhitungan awal!</strong>',
                    type:'warning',
                    confirmText:'Ya, Tetap Hitung Ulang',
                    cancelText:'Batal',
                    onConfirm:()=>this.submit()
                })">
                @csrf
                <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 text-gray-700 rounded-lg text-sm font-bold hover:bg-red-50 hover:text-red-600 hover:border-red-300 transition shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                    Hitung Ulang
                </button>
                </form>
            @endif
        </div>
    </div>

    @if($sudahKonfirmasi)
    {{-- Banner final --}}
    <div class="flex items-center gap-3 p-4 bg-purple-50 border border-purple-300 rounded-xl">
        <svg class="w-6 h-6 text-purple-600 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/></svg>
        <p class="text-purple-800 font-medium text-sm">
            <strong>Perhitungan bersifat final.</strong>
            Supervisor telah mengkonfirmasi Top 5 Mitra Teladan. Halaman ini hanya dapat dilihat — hitung ulang tidak diperbolehkan.
        </p>
    </div>
    @endif

    @if(session('success'))
    <div class="flex items-center gap-3 p-4 bg-green-50 border border-green-200 rounded-lg text-green-800 text-sm">
        <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
        {{ session('success') }}
    </div>
    @endif

    {{-- BUNGKUSAN AREA CETAK PDF --}}
    <div id="area-cetak-smart" class="space-y-8 bg-white/50 p-2 rounded-xl">
        
        {{-- ── Panduan Alur ── --}}
<div id="panduan-alur" class="bg-blue-50 border border-blue-200 rounded-xl p-4 break-inside-avoid">
    <p class="text-sm font-semibold text-blue-800 mb-3">Alur Perhitungan SMART</p>
    <div class="flex flex-wrap gap-2 items-center text-xs text-blue-700">
        @foreach(['① Data Mentah', '② Bobot Kriteria', '③ Min & Max', '④ Nilai Evaluasi', '⑤ Nilai Akhir & Ranking'] as $i => $step)
            <span class="px-3 py-1 bg-white border border-blue-300 rounded-full font-medium">{{ $step }}</span>
            @if($i < 4)<span class="text-blue-400">→</span>@endif
        @endforeach
    </div>
</div>

        {{-- ════════════════════════════════════════════════════════ --}}
        {{-- TAHAP 1: DATA MENTAH                                     --}}
        {{-- ════════════════════════════════════════════════════════ --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden break-inside-avoid">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex items-center gap-3">
                <span class="w-7 h-7 rounded-full bg-[#002b6a] text-white text-xs font-bold flex items-center justify-center flex-shrink-0">1</span>
                <div>
                    <h2 class="font-bold text-gray-900">Data Mentah (Raw Values)</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Nilai asli tiap kandidat pada masing-masing kriteria sebelum dinormalisasi</p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">No</th>
                            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase cursor-pointer hover:bg-gray-100 transition group select-none" onclick="toggleSortNama('table-tahap-1', 'icon-sort-1')">
                                <div class="flex items-center gap-1">
                                    NAMA MITRA
                                    <span id="icon-sort-1" class="text-gray-300 group-hover:text-blue-500">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path></svg>
                                    </span>
                                </div>
                            </th>
                            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Kode Mitra</th>
                            @foreach($kriteria as $k)
                            <th class="text-center px-3 py-3 text-xs font-semibold text-gray-500 uppercase">
                                {{ $k->kode }}<br>
                                <span class="text-gray-400 normal-case font-normal">{{ $k->nama }}</span>
                            </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100" id="table-tahap-1">
                        @php $no = 1; @endphp
                        @foreach($rawNilai as $idMitra => $row)
                        <tr class="hover:bg-gray-50 transition sortable-row" data-nama="{{ strtolower($row['nama']) }}">
                            <td class="px-4 py-3 text-gray-400">{{ $no++ }}</td>
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $row['nama'] }}</td>
                            <td class="px-4 py-3 text-gray-500 font-mono text-xs">{{ $row['kode_mitra'] ?? '-' }}</td>
                            @foreach($kriteria as $k)
                            <td class="px-3 py-3 text-center text-gray-700 font-mono">
                                {{ is_float($row[$k->kode] ?? 0) ? number_format($row[$k->kode], 2) : ($row[$k->kode] ?? 0) }}
                            </td>
                            @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ════════════════════════════════════════════════════════ --}}
        {{-- TAHAP 2: BOBOT KRITERIA                                  --}}
        {{-- ════════════════════════════════════════════════════════ --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden break-inside-avoid">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex items-center gap-3">
                <span class="w-7 h-7 rounded-full bg-[#002b6a] text-white text-xs font-bold flex items-center justify-center flex-shrink-0">2</span>
                <div>
                    <h2 class="font-bold text-gray-900">Bobot Kriteria (w)</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Bobot masing-masing kriteria — diperoleh dari AHP atau nilai tetap</p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Kode</th>
                            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Nama Kriteria</th>
                            <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Tipe Kriteria</th>
                            <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Sumber Bobot</th>
                            <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Bobot (w)</th>
                            <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Bobot (%)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @php $totalBobot = array_sum($bobotMap); @endphp
                        @foreach($kriteria as $k)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3 font-bold text-[#002b6a]">{{ $k->kode }}</td>
                            <td class="px-4 py-3 text-gray-900">{{ $k->nama }}</td>
                            <td class="px-4 py-3 text-center">
                                @if(($k->tipe_kriteria ?? 'benefit') === 'benefit')
                                    <span class="px-2 py-0.5 bg-green-100 text-green-700 rounded-full text-xs font-medium">Benefit ↑</span>
                                @else
                                    <span class="px-2 py-0.5 bg-red-100 text-red-700 rounded-full text-xs font-medium">Cost ↓</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2 py-0.5 bg-blue-100 text-blue-700 rounded-full text-xs">{{ $sumberBobot[$k->kode] ?? '-' }}</span>
                            </td>
                            <td class="px-4 py-3 text-center font-mono font-bold text-gray-800">
                                {{ number_format($bobotMap[$k->kode] ?? 0, 6) }}
                            </td>
                            <td class="px-4 py-3 text-center font-mono text-gray-600">
                                {{ number_format(($bobotMap[$k->kode] ?? 0) * 100, 4) }}%
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="bg-blue-50 border-t-2 border-blue-200">
                            <td colspan="4" class="px-4 py-3 font-bold text-blue-800 text-right">Total Bobot:</td>
                            <td class="px-4 py-3 text-center font-mono font-bold text-blue-800">
                                {{ number_format($totalBobot, 6) }}
                            </td>
                            <td class="px-4 py-3 text-center font-mono text-blue-700">
                                {{ number_format($totalBobot * 100, 2) }}%
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            @if(abs($totalBobot - 1) > 0.001)
            <div class="px-4 py-2 bg-yellow-50 border-t border-yellow-200 text-xs text-yellow-800">
                ⚠️ Total bobot = {{ number_format($totalBobot, 6) }} (seharusnya mendekati 1.000000)
            </div>
            @endif
        </div>

        {{-- ════════════════════════════════════════════════════════ --}}
        {{-- TAHAP 3: MIN & MAX TIAP KRITERIA                         --}}
        {{-- ════════════════════════════════════════════════════════ --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden break-inside-avoid">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex items-center gap-3">
                <span class="w-7 h-7 rounded-full bg-[#002b6a] text-white text-xs font-bold flex items-center justify-center flex-shrink-0">3</span>
                <div>
                    <h2 class="font-bold text-gray-900">Nilai Min & Max Tiap Kriteria</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Digunakan sebagai batas normalisasi dalam rumus fungsi nilai (value function)</p>
                </div>
            </div>
            <div class="p-6">
                {{-- Rumus --}}
                <div class="mb-4 p-3 bg-gray-50 rounded-lg border border-gray-200 text-xs text-gray-600 font-mono">
                    <p class="font-semibold text-gray-700 mb-1 font-sans">Fungsi Nilai (Value Function):</p>
                    <p>Benefit: v(xᵢ) = (xᵢ − x<sub>min</sub>) / (x<sub>max</sub> − x<sub>min</sub>)</p>
                    <p>Cost:    v(xᵢ) = (x<sub>max</sub> − xᵢ) / (x<sub>max</sub> − x<sub>min</sub>)</p>
                    <p class="mt-1 text-gray-500">Jika x<sub>max</sub> = x<sub>min</sub>, maka v(xᵢ) = 1</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200">
                                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Kriteria</th>
                                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Nama</th>
                                <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Tipe</th>
                                <th class="text-center px-4 py-3 text-xs font-semibold text-red-500 uppercase">x<sub>min</sub></th>
                                <th class="text-center px-4 py-3 text-xs font-semibold text-green-600 uppercase">x<sub>max</sub></th>
                                <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Selisih (max−min)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($kriteria as $k)
                            @php
                                $xmin = $minMax[$k->kode]['min'];
                                $xmax = $minMax[$k->kode]['max'];
                            @endphp
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 py-3 font-bold text-[#002b6a]">{{ $k->kode }}</td>
                                <td class="px-4 py-3 text-gray-700">{{ $k->nama }}</td>
                                <td class="px-4 py-3 text-center">
                                    @if(($k->tipe_kriteria ?? 'benefit') === 'benefit')
                                        <span class="text-xs text-green-600 font-medium">Benefit</span>
                                    @else
                                        <span class="text-xs text-red-600 font-medium">Cost</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center font-mono text-red-600 font-semibold">
                                    {{ is_float($xmin) ? number_format($xmin, 2) : $xmin }}
                                </td>
                                <td class="px-4 py-3 text-center font-mono text-green-600 font-semibold">
                                    {{ is_float($xmax) ? number_format($xmax, 2) : $xmax }}
                                </td>
                                <td class="px-4 py-3 text-center font-mono text-gray-500">
                                    @if($xmax == $xmin)
                                        <span class="text-yellow-600">0 → u = 1</span>
                                    @else
                                        {{ number_format($xmax - $xmin, 4) }}
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- ════════════════════════════════════════════════════════ --}}
        {{-- TAHAP 4: NILAI EVALUASI                                  --}}
        {{-- ════════════════════════════════════════════════════════ --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden break-inside-avoid">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex items-center gap-3">
                <span class="w-7 h-7 rounded-full bg-[#002b6a] text-white text-xs font-bold flex items-center justify-center flex-shrink-0">4</span>
                <div>
                    <h2 class="font-bold text-gray-900">Nilai Evaluasi v(xᵢ)</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Hasil normalisasi setiap nilai mentah ke skala 0–1</p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">No</th>
                            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase cursor-pointer hover:bg-gray-100 transition group select-none" onclick="toggleSortNama('table-tahap-4', 'icon-sort-4')">
                                <div class="flex items-center gap-1">
                                    NAMA MITRA
                                    <span id="icon-sort-4" class="text-gray-300 group-hover:text-blue-500">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path></svg>
                                    </span>
                                </div>
                            </th>
                            @foreach($kriteria as $k)
                            <th class="text-center px-3 py-3 text-xs font-semibold text-gray-500 uppercase">
                                v({{ $k->kode }})
                            </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100" id="table-tahap-4">
                        @php $no = 1; @endphp
                        @foreach($hasil as $idMitra => $h)
                        <tr class="hover:bg-gray-50 transition sortable-row" data-nama="{{ strtolower($h['nama']) }}">
                            <td class="px-4 py-3 text-gray-400">{{ $no++ }}</td>
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $h['nama'] }}</td>
                            @foreach($kriteria as $k)
                            @php $u = $h['utility'][$k->kode] ?? 0; @endphp
                            <td class="px-3 py-3 text-center font-mono">
                                @if($u >= 0.8)
                                    <span class="text-green-600 font-semibold">{{ number_format($u, 4) }}</span>
                                @elseif($u >= 0.5)
                                    <span class="text-blue-600">{{ number_format($u, 4) }}</span>
                                @elseif($u > 0)
                                    <span class="text-orange-500">{{ number_format($u, 4) }}</span>
                                @else
                                    <span class="text-red-500">{{ number_format($u, 4) }}</span>
                                @endif
                            </td>
                            @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-2 bg-gray-50 border-t border-gray-100 text-xs text-gray-400 flex gap-4">
                <span><span class="text-green-600 font-semibold">■</span> ≥ 0.8</span>
                <span><span class="text-blue-600">■</span> 0.5–0.79</span>
                <span><span class="text-orange-500">■</span> 0.01–0.49</span>
                <span><span class="text-red-500">■</span> = 0</span>
            </div>
        </div>

        {{-- ════════════════════════════════════════════════════════ --}}
        {{-- TAHAP 5: KONTRIBUSI w × v TIAP KRITERIA                  --}}
        {{-- ════════════════════════════════════════════════════════ --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden break-inside-avoid">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex items-center gap-3">
                <span class="w-7 h-7 rounded-full bg-[#002b6a] text-white text-xs font-bold flex items-center justify-center flex-shrink-0">5</span>
                <div>
                    <h2 class="font-bold text-gray-900">Kontribusi Tiap Kriteria (w × v)</h2>
                    <p class="text-xs text-gray-500 mt-0.5">
                        Hasil perkalian bobot × nilai evaluasi. Nilai Akhir = Σ(w × v) untuk semua kriteria
                    </p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">No</th>
                            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase cursor-pointer hover:bg-gray-100 transition group select-none" onclick="toggleSortNama('table-tahap-5', 'icon-sort-5')">
                                <div class="flex items-center gap-1">
                                    NAMA MITRA
                                    <span id="icon-sort-5" class="text-gray-300 group-hover:text-blue-500">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path></svg>
                                    </span>
                                </div>
                            </th>
                            @foreach($kriteria as $k)
                            <th class="text-center px-3 py-3 text-xs font-semibold text-gray-500 uppercase">
                                w×v({{ $k->kode }})<br>
                                <span class="text-gray-400 normal-case font-normal text-xs">
                                    w={{ number_format($bobotMap[$k->kode] ?? 0, 4) }}
                                </span>
                            </th>
                            @endforeach
                            <th class="text-center px-4 py-3 text-xs font-semibold text-[#002b6a] uppercase">
                                Nilai Akhir<br><span class="font-normal normal-case">Σ(w×v)</span>
                            </th>
                            <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Ranking</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100" id="table-tahap-5">
                        @php $no = 1; @endphp
                        @foreach($hasil as $idMitra => $h)
                        <tr class="hover:bg-gray-50 transition {{ $h['ranking'] == 1 ? 'bg-yellow-50' : '' }} sortable-row" data-nama="{{ strtolower($h['nama']) }}">
                            <td class="px-4 py-3 text-gray-400">{{ $no++ }}</td>
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $h['nama'] }}</td>
                            @foreach($kriteria as $k)
                            <td class="px-3 py-3 text-center font-mono text-gray-600 text-xs">
                                {{ number_format($h['kontribusi'][$k->kode] ?? 0, 6) }}
                            </td>
                            @endforeach
                            <td class="px-4 py-3 text-center">
                                <span class="font-bold font-mono text-lg text-blue-700">
                                    {{ number_format($h['nilai_akhir'], 4) }}
                                </span>
                                <br><span class="text-xs text-gray-400 font-mono">{{ number_format($h['nilai_akhir'], 6) }}</span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="w-8 h-8 rounded-full mx-auto flex items-center justify-center font-bold text-sm
                                    {{ $h['ranking'] == 1 ? 'bg-yellow-400 text-yellow-900' :
                                       ($h['ranking'] == 2 ? 'bg-gray-300 text-gray-700' :
                                       ($h['ranking'] == 3 ? 'bg-orange-300 text-orange-800' :
                                       ($h['ranking'] <= 5 ? 'bg-blue-100 text-blue-700' :
                                       'bg-gray-100 text-gray-500'))) }}">
                                    {{ $h['ranking'] }}
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-3 bg-blue-50 border-t border-blue-100 text-xs text-blue-700">
                <strong>📌 Catatan Presisi:</strong>
                Nilai akhir dihitung dengan presisi floating-point penuh (tidak ada pembulatan di tengah proses).
                Angka 4 desimal di atas adalah tampilan — angka 6 desimal di bawahnya adalah nilai sebenarnya yang tersimpan di database.
                Perbedaan kecil antara hasil sistem dan Excel (contoh: 0.9386 vs 0.9387) bisa terjadi karena Excel
                melakukan pembulatan bertahap pada setiap langkah, sedangkan sistem ini mengakumulasi tanpa pembulatan
                hingga langkah terakhir sehingga lebih akurat.
            </div>
        </div>

        {{-- ════════════════════════════════════════════════════════ --}}
        {{-- RINGKASAN RANKING AKHIR                                  --}}
        {{-- ════════════════════════════════════════════════════════ --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden break-inside-avoid">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex items-center gap-3">
                <span class="w-7 h-7 rounded-full bg-green-600 text-white text-xs font-bold flex items-center justify-center flex-shrink-0">✓</span>
                <div>
                    <h2 class="font-bold text-gray-900">Hasil Akhir — Ranking SMART</h2>
                    <p class="text-xs text-gray-500 mt-0.5">{{ count($hasil) }} kandidat telah diranking berdasarkan nilai akhir</p>
                </div>
            </div>

            {{-- Top 5 cards --}}
            <div class="p-6">
                <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 mb-6">
                    @foreach(array_slice($hasil, 0, 5, true) as $h)
                    <div class="rounded-xl border-2 p-4 text-center
                        {{ $h['ranking'] == 1 ? 'border-yellow-400 bg-yellow-50' :
                           ($h['ranking'] == 2 ? 'border-gray-300 bg-gray-50' :
                           ($h['ranking'] == 3 ? 'border-orange-300 bg-orange-50' :
                           'border-gray-200')) }}">
                        <div class="text-2xl mb-1">
                            {{ $h['ranking'] == 1 ? '🥇' : ($h['ranking'] == 2 ? '🥈' : ($h['ranking'] == 3 ? '🥉' : '#'.$h['ranking'])) }}
                        </div>
                        <p class="text-xs font-bold text-gray-900 leading-tight">{{ $h['nama'] }}</p>
                        <p class="text-xs text-gray-400 font-mono mt-0.5">{{ $h['kode_mitra'] ?? '-' }}</p>
                        <p class="text-base font-bold text-blue-700 mt-2">{{ number_format($h['nilai_akhir'], 4) }}</p>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Tombol ini disembunyikan saat di-print PDF menggunakan data-html2canvas-ignore --}}
            <div class="px-6 pb-6 flex gap-3 flex-wrap" data-html2canvas-ignore="true">
                <a href="{{ route('admin.ranking.index') }}"
                   class="px-5 py-2.5 bg-[#002b6a] text-white rounded-lg text-sm font-semibold hover:bg-blue-800 transition">
                    Lihat Halaman Ranking Lengkap →
                </a>
            </div>
        </div>

    </div> {{-- End area-cetak-smart --}}

</div>

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<style>
/* CSS ini hanya aktif saat PDF dibuat */
.pdf-center-fix {
    width: 100% !important;
    margin: 0 auto !important;
    background: white !important;
}

/* MEMPERBAIKI TABEL: Memaksa tabel melebar dan tidak terpotong */
.pdf-center-fix .overflow-x-auto {
    overflow: visible !important; /* Mematikan scroll agar tabel keluar dari kotak */
    width: 100% !important;
}

.pdf-center-fix table {
    width: 100% !important; /* Memaksa tabel selebar kertas */
    table-layout: fixed !important; /* Menjaga lebar kolom konsisten */
}

/* Mengatur agar teks tidak terlalu rapat di PDF */
.pdf-center-fix td, .pdf-center-fix th {
    word-wrap: break-word !important;
    padding: 0.5rem !important;
}
</style>

<script>
function cetakPDF(event) {
    const btn = event.currentTarget;
    btn.disabled = true;

    const element = document.getElementById('area-cetak-smart');
    const alur = document.getElementById('panduan-alur');

    // Sembunyikan elemen panduan alur agar layout menutup celah
    alur.style.display = 'none';
    
    // Terapkan styling untuk posisi tengah
    element.classList.add('pdf-center-fix');

    const opt = {
        margin:       [0.3, 0.3, 0.3, 0.3],
        filename:     'Laporan_SMART_AMS.pdf',
        image:        { type: 'jpeg', quality: 0.98 },
        html2canvas:  { 
            scale: 2, 
            useCORS: true,
            scrollX: 0,
            scrollY: 0
        },
        jsPDF:        { unit: 'in', format: 'a4', orientation: 'landscape' },
        pagebreak:    { mode: ['avoid-all', 'css', 'legacy'] }
    };

    html2pdf().set(opt).from(element).save().then(() => {
        // Kembalikan ke normal & munculkan kembali alur
        element.classList.remove('pdf-center-fix');
        alur.style.display = 'block'; 
        btn.disabled = false;
    }).catch(err => {
        element.classList.remove('pdf-center-fix');
        alur.style.display = 'block';
        btn.disabled = false;
        alert('Gagal cetak.');
    });
}

let sortDirection = {
    'table-tahap-1': -1,
    'table-tahap-4': -1,
    'table-tahap-5': -1
};

function toggleSortNama(tbodyId, iconId) {
    const tbody = document.getElementById(tbodyId);
    const rows = Array.from(tbody.querySelectorAll('.sortable-row'));
    const icon = document.getElementById(iconId);

    // Ubah arah
    sortDirection[tbodyId] *= -1;
    const dir = sortDirection[tbodyId];

    rows.sort((a, b) => {
        let valA = a.getAttribute('data-nama');
        let valB = b.getAttribute('data-nama');
        
        return valA.localeCompare(valB, undefined, { numeric: true, sensitivity: 'base' }) * dir;
    });

    // Kosongkan tbody dan masukkan kembali row yang sudah di-sort
    rows.forEach(row => tbody.appendChild(row));

    // Perbarui penomoran urut (kolom pertama) agar tetap 1, 2, 3...
    rows.forEach((row, index) => {
        row.querySelector('td:first-child').textContent = index + 1;
    });

    // Update icon
    if (dir === 1) {
        icon.innerHTML = '<svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12"></path></svg>';
    } else {
        icon.innerHTML = '<svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h9m5-4v12m0 0l-4-4m4 4l4-4"></path></svg>';
    }
}
</script>
@endpush

@endsection