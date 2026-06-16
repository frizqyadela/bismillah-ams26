@extends(auth()->user()->role === 'supervisor' ? 'layouts.supervisor' : 'layouts.app')
@section('title', 'Proses Perhitungan AHP')
@section('page-title', 'Proses Perhitungan AHP')

@section('content')
<div class="space-y-8">

    {{-- ── Header ── --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Proses Perhitungan AHP</h1>
            <p class="text-gray-500 text-sm mt-1">
                Periode {{ $periode->tahun }} — Analytical Hierarchy Process
            </p>
        </div>
        <div class="flex gap-2 flex-wrap">
            <a href="{{ auth()->user()->role === 'admin' ? route('admin.kriteria.index', $periode->id_periode) : route('supervisor.dashboard') }}" 
               class="px-4 py-2 border border-gray-300 text-gray-600 rounded-lg text-sm hover:bg-gray-50 transition">
                ← Kembali
            </a>
            {{-- TOMBOL CETAK PDF --}}
            <button onclick="cetakPDF(event)" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-900 text-white rounded-lg font-semibold hover:bg-blue-700 transition shadow-sm text-sm">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 8H5c-1.66 0-3 1.34-3 3v6h4v4h12v-4h4v-6c0-1.66-1.34-3-3-3zm-3 11H8v-5h8v5zm3-7c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm-1-9H6v4h12V3z"/></svg>
                <span id="text-btn-pdf">Cetak PDF Proses</span>
            </button>
        </div>
    </div>

    {{-- BUNGKUSAN AREA YANG AKAN DICETAK --}}
    <div id="area-cetak-ahp" class="space-y-8 bg-white/50 p-2 rounded-xl">
        {{-- ── Status Valid ── --}}
        <div class="break-inside-avoid">
            @if($hasilPeriode->status_valid)
            <div class="flex items-center gap-3 p-4 bg-green-50 border border-green-200 rounded-xl text-green-800 text-sm">
                <svg class="w-5 h-5 flex-shrink-0 text-green-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                <span>Bobot AHP <strong>Valid</strong> — CR = {{ number_format($hasilPeriode->cr, 4) }} ≤ 0.10 ✓</span>
            </div>
            @else
            <div class="flex items-center gap-3 p-4 bg-red-50 border border-red-200 rounded-xl text-red-800 text-sm">
                <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                <span>Bobot AHP <strong>Tidak Valid</strong> — CR = {{ number_format($hasilPeriode->cr, 4) }} > 0.10 ✗</span>
            </div>
            @endif
        </div>

        {{-- ── Alur ── --}}
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 break-inside-avoid">
            <p class="text-sm font-semibold text-blue-800 mb-3">Alur Perhitungan AHP</p>
            <div class="flex flex-wrap gap-2 items-center text-xs text-blue-700">
                @foreach(['① Matriks Perbandingan Berpasangan', '② Normalisasi & Bobot Prioritas', '③ Uji Konsistensi (CR)', '④ Konversi Bobot Final'] as $i => $step)
                    <span class="px-3 py-1 bg-white border border-blue-300 rounded-full font-medium">{{ $step }}</span>
                    @if($i < 3)<span class="text-blue-400">→</span>@endif
                @endforeach
            </div>
        </div>

        {{-- ════════════════════════════════════════════════════════ --}}
        {{-- TAHAP 1: MATRIKS PERBANDINGAN BERPASANGAN               --}}
        {{-- ════════════════════════════════════════════════════════ --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden break-inside-avoid">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex items-center gap-3">
                <span class="w-7 h-7 rounded-full bg-[#002b6a] text-white text-xs font-bold flex items-center justify-center flex-shrink-0">1</span>
                <div>
                    <h2 class="font-bold text-gray-900">Matriks Perbandingan Berpasangan (A)</h2>
                    <p class="text-xs text-gray-500 mt-0.5">
                        Nilai perbandingan antar kriteria berdasarkan skala Saaty (1–9).
                        Elemen diagonal = 1, elemen bawah = kebalikan elemen atas.
                    </p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-32">Kriteria</th>
                            @foreach($kriteria as $k)
                            <th class="text-center px-3 py-3 text-xs font-semibold text-[#002b6a] uppercase">{{ $k->kode }}</th>
                            @endforeach
                            <th class="text-center px-3 py-3 text-xs font-semibold text-gray-500 uppercase">Jumlah Kolom</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($kriteria as $i => $ki)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3 font-bold text-[#002b6a]">{{ $ki->kode }}<br><span class="text-xs font-normal text-gray-400">{{ $ki->nama }}</span></td>
                            @foreach($kriteria as $j => $kj)
                            @php $val = $matriks[$i][$j]; @endphp
                            <td class="px-3 py-3 text-center font-mono
                                {{ $i === $j ? 'bg-gray-100 text-gray-500' : ($i < $j ? 'text-blue-700 font-semibold' : 'text-gray-500') }}">
                                @if($i === $j)
                                    1
                                @elseif($val >= 1)
                                    {{ number_format($val, 0) }}
                                @else
                                    {{-- Tampilkan sebagai pecahan 1/n --}}
                                    @php $inv = round(1/$val); @endphp
                                    <span class="text-xs">1/{{ $inv }}</span><br>
                                    <span class="text-xs text-gray-400">({{ number_format($val, 4) }})</span>
                                @endif
                            </td>
                            @endforeach
                            <td class="px-3 py-3 text-center font-mono text-[#002b6a] font-semibold bg-blue-50/30">
                                {{ number_format($sumKolom[$i] ?? array_sum(array_column($matriks, $i)), 4) }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="bg-blue-50/60 border-t-2 border-blue-200">
                            <td class="px-4 py-2 text-xs font-semibold text-[#002b6a]">Σ Kolom</td>
                            @foreach($kriteria as $j => $kj)
                            <td class="px-3 py-2 text-center font-mono font-bold text-[#002b6a]">
                                {{ number_format($sumKolom[$j], 4) }}
                            </td>
                            @endforeach
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        {{-- ════════════════════════════════════════════════════════ --}}
        {{-- TAHAP 2: MATRIKS NORMALISASI & BOBOT PRIORITAS          --}}
        {{-- ════════════════════════════════════════════════════════ --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden break-inside-avoid">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex items-center gap-3">
                <span class="w-7 h-7 rounded-full bg-[#002b6a] text-white text-xs font-bold flex items-center justify-center flex-shrink-0">2</span>
                <div>
                    <h2 class="font-bold text-gray-900">Matriks Normalisasi & Bobot Prioritas</h2>
                    <p class="text-xs text-gray-500 mt-0.5">
                        Setiap elemen dibagi jumlah kolomnya. Bobot prioritas = rata-rata tiap baris.
                    </p>
                </div>
            </div>

            {{-- Rumus --}}
            <div class="px-6 pt-4">
                <div class="p-3 bg-gray-50 rounded-lg border border-gray-200 text-xs text-gray-600 font-mono inline-block">
                    <span class="font-sans font-semibold text-gray-700">Rumus: </span>
                    ā<sub>ij</sub> = a<sub>ij</sub> / Σ<sub>i</sub>a<sub>ij</sub> &nbsp;|&nbsp;
                    w<sub>i</sub> = (1/n) × Σ<sub>j</sub> ā<sub>ij</sub>
                </div>
            </div>

            <div class="overflow-x-auto p-6 pt-3">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-32">Kriteria</th>
                            @foreach($kriteria as $k)
                            <th class="text-center px-3 py-3 text-xs font-semibold text-[#002b6a] uppercase">{{ $k->kode }}</th>
                            @endforeach
                            <th class="text-center px-3 py-3 text-xs font-semibold text-purple-700 uppercase">Jumlah Baris</th>
                            <th class="text-center px-4 py-3 text-xs font-semibold text-green-700 uppercase">Bobot (w<sub>i</sub>)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($kriteria as $i => $ki)
                        @php $sumBaris = array_sum($matriksNorm[$i]); @endphp
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3 font-bold text-[#002b6a]">{{ $ki->kode }}</td>
                            @foreach($kriteria as $j => $kj)
                            <td class="px-3 py-3 text-center font-mono text-gray-600 {{ $i === $j ? 'bg-gray-50' : '' }}">
                                {{ number_format($matriksNorm[$i][$j], 4) }}
                            </td>
                            @endforeach
                            <td class="px-3 py-3 text-center font-mono font-semibold text-purple-700 bg-purple-50">
                                {{ number_format($sumBaris, 4) }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="font-bold font-mono text-green-700 text-base">
                                    {{ number_format($bobotAhp[$i], 6) }}
                                </span>
                                <br><span class="text-xs text-gray-400">{{ number_format($bobotAhp[$i]*100, 2) }}%</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="bg-green-50 border-t-2 border-green-200">
                            <td class="px-4 py-2 text-xs font-semibold text-green-700" colspan="{{ $n + 1 }}">Total Bobot:</td>
                            <td class="px-3 py-2 text-center font-mono font-bold text-purple-700">
                                {{ number_format(array_sum(array_map(fn($r) => array_sum($r), $matriksNorm)), 4) }}
                            </td>
                            <td class="px-4 py-2 text-center font-mono font-bold text-green-700">
                                {{ number_format(array_sum($bobotAhp), 6) }}
                                <span class="text-xs font-normal">(≈ 1.0)</span>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        {{-- ════════════════════════════════════════════════════════ --}}
        {{-- TAHAP 3: UJI KONSISTENSI                                --}}
        {{-- ════════════════════════════════════════════════════════ --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden break-inside-avoid">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex items-center gap-3">
                <span class="w-7 h-7 rounded-full bg-[#002b6a] text-white text-xs font-bold flex items-center justify-center flex-shrink-0">3</span>
                <div>
                    <h2 class="font-bold text-gray-900">Uji Konsistensi (Consistency Ratio)</h2>
                    <p class="text-xs text-gray-500 mt-0.5">
                        Menghitung λ<sub>max</sub>, CI, dan CR untuk menilai konsistensi penilaian.
                    </p>
                </div>
            </div>

            <div class="p-6 space-y-6">

                {{-- Sub-tabel 3a: Weighted Sum Vector --}}
                <div class="break-inside-avoid">
                    <h3 class="text-sm font-bold text-gray-700 mb-2">3a. Weighted Sum Vector (A × w)</h3>
                    <p class="text-xs text-gray-500 mb-3">Kalikan matriks A dengan vektor bobot w, lalu bagi dengan bobot untuk mendapat λ tiap baris.</p>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-200">
                                    <th class="text-left px-4 py-2 text-xs font-semibold text-gray-500 uppercase">Kriteria</th>
                                    <th class="text-center px-3 py-2 text-xs font-semibold text-gray-500 uppercase">Weighted Sum<br><span class="font-normal normal-case">(Σ a<sub>ij</sub> × w<sub>j</sub>)</span></th>
                                    <th class="text-center px-3 py-2 text-xs font-semibold text-gray-500 uppercase">Bobot (w<sub>i</sub>)</th>
                                    <th class="text-center px-3 py-2 text-xs font-semibold text-blue-700 uppercase">λ<sub>i</sub> = WS / w<sub>i</sub></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($kriteria as $i => $ki)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-2 font-bold text-[#002b6a]">{{ $ki->kode }}</td>
                                    <td class="px-3 py-2 text-center font-mono text-gray-700">{{ number_format($weightedSum[$i], 6) }}</td>
                                    <td class="px-3 py-2 text-center font-mono text-green-700">{{ number_format($bobotAhp[$i], 6) }}</td>
                                    <td class="px-3 py-2 text-center font-mono font-semibold text-blue-700">{{ number_format($lambdaPerBaris[$i], 6) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Sub-tabel 3b: Perhitungan CI & CR --}}
                <div class="break-inside-avoid">
                    <h3 class="text-sm font-bold text-gray-700 mb-3">3b. Perhitungan λ<sub>max</sub>, CI, RI, dan CR</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                        {{-- Kolom kiri: langkah perhitungan --}}
                        <div class="space-y-3">
                            {{-- Lambda max --}}
                            <div class="p-3 bg-blue-50 border border-blue-200 rounded-lg break-inside-avoid">
                                <p class="text-xs text-blue-600 font-semibold mb-1">λ<sub>max</sub> = rata-rata semua λ<sub>i</sub></p>
                                <p class="text-xs text-gray-500 font-mono mb-1">
                                    = ({{ implode(' + ', array_map(fn($v) => number_format($v, 4), $lambdaPerBaris)) }})<br>
                                    &nbsp;&nbsp;/ {{ $n }}
                                </p>
                                <p class="text-lg font-bold font-mono text-blue-700">
                                    = {{ number_format($hasilPeriode->lambda_max, 6) }}
                                </p>
                            </div>

                            {{-- CI --}}
                            <div class="p-3 bg-purple-50 border border-purple-200 rounded-lg break-inside-avoid">
                                <p class="text-xs text-purple-600 font-semibold mb-1">CI = (λ<sub>max</sub> − n) / (n − 1)</p>
                                <p class="text-xs text-gray-500 font-mono mb-1">
                                    = ({{ number_format($hasilPeriode->lambda_max, 6) }} − {{ $n }}) / ({{ $n }} − 1)<br>
                                    = {{ number_format($hasilPeriode->lambda_max - $n, 6) }} / {{ $n - 1 }}
                                </p>
                                <p class="text-lg font-bold font-mono text-purple-700">
                                    = {{ number_format($hasilPeriode->ci, 6) }}
                                </p>
                            </div>
                        </div>

                        {{-- Kolom kanan: RI table + CR --}}
                        <div class="space-y-3">
                            {{-- RI --}}
                            <div class="p-3 bg-slate-50 border border-slate-200 rounded-lg break-inside-avoid">
                                <p class="text-xs text-slate-600 font-semibold mb-2">Tabel RI (Random Index) — n = {{ $n }} → RI = {{ $ri }}</p>
                                <div class="overflow-x-auto">
                                    <table class="text-xs w-full text-center">
                                        <tr class="border-b border-slate-200">
                                            <td class="px-2 py-1 font-semibold text-slate-700">n</td>
                                            @foreach([1,2,3,4,5,6,7,8,9,10] as $ni)
                                            <td class="px-2 py-1 font-mono {{ $ni === $n ? 'bg-slate-200 text-slate-800 font-bold rounded' : '' }}">{{ $ni }}</td>
                                            @endforeach
                                        </tr>
                                        <tr>
                                            <td class="px-2 py-1 font-semibold text-slate-700">RI</td>
                                            @foreach([0, 0, 0.52, 0.89, 1.11, 1.25, 1.35, 1.40, 1.45, 1.49] as $ni => $riv)
                                            <td class="px-2 py-1 font-mono {{ ($ni + 1) === $n ? 'bg-slate-200 text-slate-800 font-bold rounded' : '' }}">{{ $riv }}</td>
                                            @endforeach
                                        </tr>
                                    </table>
                                </div>
                            </div>

                            {{-- CR --}}
                            <div class="p-3 border-2 rounded-lg break-inside-avoid {{ $hasilPeriode->status_valid ? 'bg-green-50 border-green-400' : 'bg-red-50 border-red-400' }}">
                                <p class="text-xs font-semibold mb-1 {{ $hasilPeriode->status_valid ? 'text-green-700' : 'text-red-700' }}">
                                    CR = CI / RI
                                </p>
                                <p class="text-xs font-mono text-gray-500 mb-1">
                                    = {{ number_format($hasilPeriode->ci, 6) }} / {{ $ri }}<br>
                                </p>
                                <p class="text-2xl font-bold font-mono {{ $hasilPeriode->status_valid ? 'text-green-700' : 'text-red-700' }}">
                                    CR = {{ number_format($hasilPeriode->cr, 6) }}
                                </p>
                                <p class="text-sm font-semibold mt-1 {{ $hasilPeriode->status_valid ? 'text-green-700' : 'text-red-700' }}">
                                    @if($hasilPeriode->status_valid)
                                        ✓ CR ≤ 0.10 → Konsisten, bobot dapat digunakan
                                    @else
                                        ✗ CR > 0.10 → Tidak konsisten, perlu isi ulang
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ════════════════════════════════════════════════════════ --}}
        {{-- TAHAP 4: KONVERSI BOBOT FINAL KE SISTEM                 --}}
        {{-- ════════════════════════════════════════════════════════ --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden break-inside-avoid">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex items-center gap-3">
                <span class="w-7 h-7 rounded-full bg-[#002b6a] text-white text-xs font-bold flex items-center justify-center flex-shrink-0">4</span>
                <div>
                    <h2 class="font-bold text-gray-900">Konversi Bobot Final ke Sistem</h2>
                    <p class="text-xs text-gray-500 mt-0.5">
                        Bobot AHP dikalikan sisa alokasi (1 − bobot tetap) agar total semua kriteria = 1.
                    </p>
                </div>
            </div>

            <div class="p-6 space-y-4">

                {{-- Penjelasan alokasi --}}
                <div class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg text-sm break-inside-avoid">
                    <p class="font-semibold text-yellow-800 mb-2">📐 Alokasi Bobot</p>
                    <div class="flex flex-wrap gap-6 font-mono text-yellow-900 text-sm">
                        <span>Total bobot tetap (non-AHP) = <strong>{{ number_format($bobotTetapTotal, 6) }}</strong></span>
                        <span>Sisa untuk kriteria AHP = 1 − {{ number_format($bobotTetapTotal, 6) }} = <strong>{{ number_format($sisaBobot, 6) }}</strong></span>
                    </div>
                    <p class="text-xs text-yellow-700 mt-2">
                        Rumus: w_final(i) = w_ahp(i) × {{ number_format($sisaBobot, 6) }}
                    </p>
                </div>

                {{-- Tabel konversi --}}
                <div class="overflow-x-auto break-inside-avoid">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200">
                                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Kriteria</th>
                                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Nama</th>
                                <th class="text-center px-4 py-3 text-xs font-semibold text-green-700 uppercase">Bobot AHP (w<sub>i</sub>)</th>
                                <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase">× Sisa Bobot</th>
                                <th class="text-center px-4 py-3 text-xs font-semibold text-[#002b6a] uppercase">Bobot Final</th>
                                <th class="text-center px-4 py-3 text-xs font-semibold text-[#002b6a] uppercase">Final (%)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($kriteria as $i => $ki)
                            @php $wFinal = $bobotFinal[$ki->id_kriteria] ?? ($bobotAhp[$i] * $sisaBobot); @endphp
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 py-3 font-bold text-[#002b6a]">{{ $ki->kode }}</td>
                                <td class="px-4 py-3 text-gray-700">{{ $ki->nama }}</td>
                                <td class="px-4 py-3 text-center font-mono text-green-700">{{ number_format($bobotAhp[$i], 6) }}</td>
                                <td class="px-4 py-3 text-center text-gray-400 text-xs">
                                    × {{ number_format($sisaBobot, 6) }}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="font-bold font-mono text-[#002b6a] text-base">{{ number_format($wFinal, 6) }}</span>
                                </td>
                                <td class="px-4 py-3 text-center font-mono text-blue-600">
                                    {{ number_format($wFinal * 100, 4) }}%
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="bg-blue-50 border-t-2 border-blue-200">
                                <td colspan="4" class="px-4 py-3 font-bold text-blue-800 text-right text-sm">Total Bobot Final (kriteria AHP):</td>
                                <td class="px-4 py-3 text-center font-mono font-bold text-blue-800">
                                    {{ number_format(array_sum($bobotFinal), 6) }}
                                </td>
                                <td class="px-4 py-3 text-center font-mono text-blue-700">
                                    {{ number_format(array_sum($bobotFinal) * 100, 4) }}%
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                {{-- Ringkasan semua kriteria --}}
                @php
                    $semuaKriteria = \App\Models\Kriteria::where('id_periode', $periode->id_periode)
                        ->where('status_aktif', true)->orderBy('urutan')->get();
                    $kriteriaAhpIds = $kriteria->pluck('id_kriteria')->toArray();
                @endphp
                <div class="break-inside-avoid mt-6">
                    <h3 class="text-sm font-bold text-gray-700 mb-2">Ringkasan Seluruh Bobot Kriteria dalam Sistem</h3>
                    <div class="grid grid-cols-2 sm:grid-cols-{{ min($semuaKriteria->count(), 5) }} gap-3">
                        @foreach($semuaKriteria as $k)
                        @php
                            if (in_array($k->id_kriteria, $kriteriaAhpIds)) {
                                $wTampil = $bobotFinal[$k->id_kriteria] ?? 0;
                                $sumber  = 'AHP';
                            } else {
                                $wTampil = (float) ($k->bobot_tetap ?? 0);
                                $sumber  = 'Tetap';
                            }
                        @endphp
                        <div class="bg-white rounded-xl border-2 {{ $sumber === 'AHP' ? 'border-blue-200 bg-blue-50/30' : 'border-gray-200' }} p-4 text-center">
                            <p class="text-xs text-gray-400">{{ $sumber }}</p>
                            <p class="text-sm font-bold text-[#002b6a]">{{ $k->kode }}</p>
                            <p class="text-xs text-gray-500 leading-tight">{{ $k->nama }}</p>
                            <p class="text-xl font-bold font-mono text-blue-700 mt-2">{{ number_format($wTampil * 100, 2) }}%</p>
                            <p class="text-xs text-gray-400 font-mono">{{ number_format($wTampil, 6) }}</p>
                        </div>
                        @endforeach
                    </div>
                    @php $totalAll = array_sum($bobotFinal) + $bobotTetapTotal; @endphp
                    <p class="text-xs text-gray-400 mt-2 text-right font-mono">
                        Total semua bobot: {{ number_format($totalAll, 6) }} (≈ 1.000000)
                    </p>
                </div>
            </div>
        </div>
    </div> {{-- End of area-cetak-ahp --}}

</div>

@push('scripts')
{{-- SCRIPT UNTUK FITUR CETAK PDF --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
function cetakPDF(event) {
    const btn = event.currentTarget;
    const textSpan = document.getElementById('text-btn-pdf');
    const originalText = textSpan.innerText;
    
    // Ubah status tombol jadi loading
    btn.disabled = true;
    btn.classList.add('opacity-75', 'cursor-not-allowed');
    textSpan.innerText = 'Menyimpan PDF...';

    // Ambil div yang mau dicetak
    const element = document.getElementById('area-cetak-ahp');

    // Pengaturan PDF DIUBAH KE PORTRAIT
    const opt = {
        margin:       [0.5, 0.3, 0.5, 0.3], // Atas, Kanan, Bawah, Kiri
        filename:     'Laporan_Perhitungan_AHP_AMS_{{ $periode->tahun }}.pdf',
        image:        { type: 'jpeg', quality: 0.98 },
        html2canvas:  { scale: 2, useCORS: true },
        jsPDF:        { unit: 'in', format: 'a4', orientation: 'portrait' }, // <--- INI YANG DIUBAH
        pagebreak:    { mode: ['avoid-all', 'css', 'legacy'] }
    };

    // Proses generate
    html2pdf().set(opt).from(element).save().then(() => {
        // Kembalikan tombol seperti semula setelah selesai download
        btn.disabled = false;
        btn.classList.remove('opacity-75', 'cursor-not-allowed');
        textSpan.innerText = originalText;
    }).catch(err => {
        alert("Gagal mencetak PDF. Silakan periksa koneksi internet Anda.");
        btn.disabled = false;
        btn.classList.remove('opacity-75', 'cursor-not-allowed');
        textSpan.innerText = originalText;
    });
}
</script>
@endpush

@endsection