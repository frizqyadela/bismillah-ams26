@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="space-y-6">

    {{-- Page Header --}}
    <div>
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Dashboard Admin</h1>
        <p class="text-gray-600">Ringkasan Sistem AMS — Anugrah Mitra Statistik</p>
    </div>

    {{-- Stat Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Total Mitra Aktif</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $totalMitra }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/>
                    </svg>
                </div>
            </div>
        </div>  

        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Tim Menggunakan Mitra</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $totalTim }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M20 7H4c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V9c0-1.1-.9-2-2-2zm-9 3h2v2h-2v-2zm0 4h2v2h-2v-2zM7 10h2v2H7v-2zm0 4h2v2H7v-2zm10 4H7v-2h10v2zm0-4h-2v-2h2v2zm0-4h-2v-2h2v2z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Status Bobot AHP</p>
                    @if($ahpValid)
                        <p class="text-lg font-bold text-green-600">Valid ✓ CR={{ $cr }}</p>
                    @else
                        <p class="text-lg font-bold text-orange-500">Belum Dikonfigurasi</p>
                    @endif
                </div>
                <div class="w-12 h-12 {{ $ahpValid ? 'bg-green-100' : 'bg-orange-100' }} rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 {{ $ahpValid ? 'text-green-600' : 'text-orange-500' }}" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 14l-5-5 1.41-1.41L12 14.17l7.59-7.59L21 8l-9 9z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Status Periode</p>
                    @if($periode)
                        <p class="text-2xl font-bold text-gray-900">{{ $periode->tahun }}</p>
                        <span class="inline-block mt-1 px-2 py-1 text-xs font-semibold rounded-full
                            {{ $periode->status === 'aktif' ? 'bg-green-100 text-green-700' :
                               ($periode->status === 'draft' ? 'bg-yellow-100 text-yellow-700' :
                               'bg-gray-100 text-gray-600') }}">
                            {{ ucfirst($periode->status) }}
                        </span>
                    @else
                        <p class="text-lg font-bold text-gray-400">Belum Ada</p>
                    @endif
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17 12h-5v5h5v-5zM16 1v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2h-1V1h-2zm3 18H5V8h14v11z"/>
                    </svg>
                </div>
            </div>
        </div>

    </div>

    {{-- Timeline Fase --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-6">
            Timeline Fase AMS {{ $periode ? $periode->tahun : date('Y') }}
        </h2>
        <div class="flex items-center justify-between overflow-x-auto pb-2">
            @php
                $faseLabels = ['0 Konfigurasi', '1 Setup', '2 Kegiatan', '3 Pengusulan', '4 Penilaian', '5 Perhitungan', '6 Konfirmasi'];
                $faseAktif  = $faseAktif ?? 0;
            @endphp
            @foreach($faseLabels as $idx => $label)
                <div class="flex items-center">
                    <div class="flex flex-col items-center">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold
                            {{ $idx < $faseAktif ? 'bg-green-500 text-white' :
                               ($idx == $faseAktif ? 'bg-[#002b6a] text-white ring-4 ring-blue-200' :
                               'bg-gray-200 text-gray-500') }}">
                            {{ $idx < $faseAktif ? '✓' : $idx }}
                        </div>
                        <p class="text-xs mt-2 text-center w-16
                            {{ $idx == $faseAktif ? 'text-[#002b6a] font-bold' : 'text-gray-500' }}">
                            {{ $label }}
                        </p>
                    </div>
                    @if(!$loop->last)
                        <div class="w-8 h-0.5 mx-1 mb-4 {{ $idx < $faseAktif ? 'bg-green-500' : 'bg-gray-200' }}"></div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    {{-- Status Pengisian Nilai --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Status Pengusulan & Penilaian</h2>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-200">
                        <th class="text-left py-3 px-4 font-semibold text-gray-700">Tim</th>
                        <th class="text-left py-3 px-4 font-semibold text-gray-700">Ketua Tim</th>
                        <th class="text-left py-3 px-4 font-semibold text-gray-700">Usulan</th>
                        <th class="text-left py-3 px-4 font-semibold text-gray-700">Nilai Teknis</th>
                        <th class="text-left py-3 px-4 font-semibold text-gray-700">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($statusTim as $item)
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="py-4 px-4 font-medium text-gray-900">{{ $item['nama_tim'] }}</td>
                        <td class="py-4 px-4 text-gray-600">{{ $item['ketua'] ?? '-' }}</td>
                        <td class="py-4 px-4">
                            <span class="font-semibold {{ $item['usulan'] == 5 ? 'text-green-600' : 'text-gray-500' }}">
                                {{ $item['usulan'] }}/5
                            </span>
                        </td>
                        <td class="py-4 px-4">
                            <div class="flex items-center gap-3">
                                <div class="flex-1 bg-gray-200 rounded-full h-2.5 max-w-32">
                                    <div class="bg-blue-600 h-2.5 rounded-full"
                                         style="width: {{ $item['persen_nilai'] }}%"></div>
                                </div>
                                <span class="text-sm font-medium text-gray-700">{{ $item['persen_nilai'] }}%</span>
                            </div>
                        </td>
                        <td class="py-4 px-4">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full
                                {{ $item['status'] === 'selesai' ? 'bg-green-100 text-green-700' :
                                   ($item['status'] === 'sebagian' ? 'bg-yellow-100 text-yellow-700' :
                                   'bg-gray-100 text-gray-600') }}">
                                {{ ucfirst($item['status']) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-gray-400">
                            Belum ada data periode aktif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Aktivitas Terbaru --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Aktivitas Terbaru</h2>
        <div class="space-y-4">
            <div class="flex items-start gap-3 pb-4 border-b border-gray-100">
                <div class="w-2 h-2 bg-blue-600 rounded-full mt-2"></div>
                <div>
                    <p class="text-sm text-gray-900">Sistem berhasil diinisialisasi</p>
                    <p class="text-xs text-gray-500 mt-1">Baru saja</p>
                </div>
            </div>
            <div class="flex items-start gap-3 pb-4 border-b border-gray-100">
                <div class="w-2 h-2 bg-green-600 rounded-full mt-2"></div>
                <div>
                    <p class="text-sm text-gray-900">
                        <span class="font-semibold">{{ Auth::user()->nama }}</span> login sebagai Admin
                    </p>
                    <p class="text-xs text-gray-500 mt-1">{{ now()->format('d M Y, H:i') }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════ --}}
    {{-- BUSINESS INTELLIGENCE SECTION                          --}}
    {{-- ═══════════════════════════════════════════════════════ --}}
    @if($periode)
    <div class="mt-2">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-1 h-8 bg-[#002b6a] rounded-full"></div>
            <div>
                <h2 class="text-xl font-bold text-gray-900">Business Intelligence</h2>
                <p class="text-sm text-gray-500">Analisis data penilaian AMS {{ $periode->tahun }}</p>
            </div>
        </div>

        {{-- Row 1: Progress C1-C5 + Distribusi Nilai --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

            {{-- Progress Pengisian Nilai C1-C5 --}}
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h3 class="font-bold text-gray-900">Progress Pengisian Nilai</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Total {{ $biProgress['total'] }} kandidat</p>
                    </div>
                    <span class="px-3 py-1 bg-blue-50 text-blue-700 text-xs font-semibold rounded-full">C1–C5</span>
                </div>
                @php
                    $kriteria = [
                        'C1' => ['label' => 'C1 — Kehadiran', 'persen' => $biProgress['c1'], 'color' => 'bg-blue-500'],
                        'C2' => ['label' => 'C2 — Kualitas Data', 'persen' => $biProgress['c2'], 'color' => 'bg-indigo-500'],
                        'C3' => ['label' => 'C3 — Sikap', 'persen' => $biProgress['c3'], 'color' => 'bg-violet-500'],
                        'C5' => ['label' => 'C5 — Administrasi', 'persen' => $biProgress['c5'], 'color' => 'bg-emerald-500'],
                    ];
                @endphp
                <div class="space-y-4">
                    @foreach($kriteria as $key => $k)
                    <div>
                        <div class="flex justify-between items-center mb-1.5">
                            <span class="text-sm font-medium text-gray-700">{{ $k['label'] }}</span>
                            <span class="text-sm font-bold {{ $k['persen'] == 100 ? 'text-green-600' : 'text-gray-600' }}">{{ $k['persen'] }}%</span>
                        </div>
                        <div class="w-full bg-gray-100 rounded-full h-2.5">
                            <div class="{{ $k['color'] }} h-2.5 rounded-full transition-all duration-500"
                                 style="width: {{ $k['persen'] }}%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Distribusi Kategori Nilai C5 --}}
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h3 class="font-bold text-gray-900">Distribusi Nilai Administrasi</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Kategori nilai C5 semua kandidat</p>
                    </div>
                    <span class="px-3 py-1 bg-emerald-50 text-emerald-700 text-xs font-semibold rounded-full">C5</span>
                </div>
                <canvas id="chartDistribusi" height="200"></canvas>
                <div class="grid grid-cols-2 gap-2 mt-4">
                    @php
                        $distColors = ['Sangat Baik'=>'bg-green-500','Baik'=>'bg-blue-500','Cukup'=>'bg-yellow-500','Kurang'=>'bg-red-400','Belum'=>'bg-gray-300'];
                        $total = array_sum($biDistribusi);
                    @endphp
                    @foreach($biDistribusi as $label => $val)
                    <div class="flex items-center gap-2 text-xs">
                        <div class="w-3 h-3 rounded-full {{ $distColors[$label] }} flex-shrink-0"></div>
                        <span class="text-gray-600">{{ $label }}</span>
                        <span class="font-bold text-gray-900 ml-auto">{{ $val }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Row 2: Nilai Rata-rata per Tim --}}
        @if($biNilaiPerTim->isNotEmpty())
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 mb-6">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h3 class="font-bold text-gray-900">Nilai Rata-rata per Tim</h3>
                    <p class="text-xs text-gray-400 mt-0.5">Perbandingan rata-rata C1, C2, C3, C5 antar tim</p>
                </div>
                <span class="px-3 py-1 bg-purple-50 text-purple-700 text-xs font-semibold rounded-full">Bar Chart</span>
            </div>
            <canvas id="chartNilaiTim" height="120"></canvas>
        </div>
        @endif

        {{-- Row 3: Top Mitra Ranking + Partisipasi per Tim --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

            {{-- Top 10 Mitra Ranking --}}
            @if($biTopMitra->isNotEmpty())
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h3 class="font-bold text-gray-900">Top 10 Ranking Mitra</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Berdasarkan hasil perhitungan SMART</p>
                    </div>
                    <span class="px-3 py-1 bg-amber-50 text-amber-700 text-xs font-semibold rounded-full">SMART</span>
                </div>
                <div class="space-y-2">
                    @foreach($biTopMitra as $mitra)
                    <div class="flex items-center gap-3">
                        <div class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold flex-shrink-0
                            {{ $mitra['ranking'] == 1 ? 'bg-amber-400 text-white' :
                               ($mitra['ranking'] == 2 ? 'bg-gray-300 text-gray-700' :
                               ($mitra['ranking'] == 3 ? 'bg-orange-300 text-white' : 'bg-gray-100 text-gray-600')) }}">
                            {{ $mitra['ranking'] }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900 truncate">{{ $mitra['nama'] }}</p>
                            <p class="text-xs text-gray-400">{{ $mitra['kode'] }}</p>
                        </div>
                        <div class="text-right flex-shrink-0">
                            <div class="w-24 bg-gray-100 rounded-full h-2 mb-1">
                                <div class="bg-amber-400 h-2 rounded-full" style="width: {{ min($mitra['nilai'], 100) }}%"></div>
                            </div>
                            <span class="text-xs font-bold text-gray-700">{{ $mitra['nilai'] }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Jumlah Kandidat per Tim --}}
            @if($biPartisipasi->isNotEmpty())
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h3 class="font-bold text-gray-900">Kandidat Diusulkan per Tim</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Jumlah mitra kandidat per tim kerja</p>
                    </div>
                    <span class="px-3 py-1 bg-teal-50 text-teal-700 text-xs font-semibold rounded-full">Usulan</span>
                </div>
                <canvas id="chartPartisipasi" height="220"></canvas>
            </div>
            @endif
        </div>

        {{-- Row 4: Radar Top 5 + Tren Lintas Periode --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

            {{-- Radar Chart Top 5 Kandidat --}}
            @if($biRadarTop5->isNotEmpty())
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h3 class="font-bold text-gray-900">Profil Nilai Top 5 Kandidat</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Perbandingan C1–C5 tiap kandidat</p>
                    </div>
                    <span class="px-3 py-1 bg-purple-50 text-purple-700 text-xs font-semibold rounded-full">Radar</span>
                </div>
                <canvas id="chartRadar" height="280"></canvas>
                <div class="flex flex-wrap gap-2 mt-3">
                    @foreach($biRadarTop5 as $k)
                    <span class="text-xs px-2 py-0.5 bg-gray-100 text-gray-600 rounded-full">#{{ $k['ranking'] }} {{ Str::limit($k['nama'], 20) }}</span>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Tren Lintas Periode --}}
            @if($biTren->count() > 0)
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h3 class="font-bold text-gray-900">Tren Nilai Rata-rata per Periode</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Perkembangan kualitas mitra lintas tahun</p>
                    </div>
                    <span class="px-3 py-1 bg-teal-50 text-teal-700 text-xs font-semibold rounded-full">Tren</span>
                </div>
                <canvas id="chartTren" height="280"></canvas>
            </div>
            @endif

        </div>

    </div>
    @else
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-10 text-center text-gray-400 mt-4">
        <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 14l-5-5 1.41-1.41L12 14.17l7.59-7.59L19 8l-9 9z"/></svg>
        <p class="font-medium">Business Intelligence belum tersedia</p>
        <p class="text-sm mt-1">Buat periode penilaian aktif terlebih dahulu</p>
    </div>
    @endif

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
@if($periode)

// ── Chart Distribusi Nilai C5 (Donut) ───────────────────────
const distribusiData = {
    labels: {!! json_encode(array_keys($biDistribusi)) !!},
    datasets: [{
        data: {!! json_encode(array_values($biDistribusi)) !!},
        backgroundColor: ['#22c55e','#3b82f6','#eab308','#f87171','#d1d5db'],
        borderWidth: 2,
        borderColor: '#fff',
    }]
};
new Chart(document.getElementById('chartDistribusi'), {
    type: 'doughnut',
    data: distribusiData,
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        cutout: '65%',
    }
});

@if($biNilaiPerTim->isNotEmpty())
// ── Chart Nilai Rata-rata per Tim (Bar grouped) ──────────────
const timLabels = {!! json_encode($biNilaiPerTim->pluck('nama_tim')->map(fn($n) => strlen($n) > 25 ? substr($n,0,25).'…' : $n)) !!};
new Chart(document.getElementById('chartNilaiTim'), {
    type: 'bar',
    data: {
        labels: timLabels,
        datasets: [
            { label: 'C1', data: {!! json_encode($biNilaiPerTim->pluck('c1')) !!}, backgroundColor: '#3b82f6', borderRadius: 4 },
            { label: 'C2', data: {!! json_encode($biNilaiPerTim->pluck('c2')) !!}, backgroundColor: '#6366f1', borderRadius: 4 },
            { label: 'C3', data: {!! json_encode($biNilaiPerTim->pluck('c3')) !!}, backgroundColor: '#8b5cf6', borderRadius: 4 },
            { label: 'C5', data: {!! json_encode($biNilaiPerTim->pluck('c5')) !!}, backgroundColor: '#10b981', borderRadius: 4 },
        ]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'top' } },
        scales: {
            y: { beginAtZero: true, max: 100, grid: { color: '#f1f5f9' } },
            x: { grid: { display: false } }
        }
    }
});
@endif

@if($biPartisipasi->isNotEmpty())
// ── Chart Kandidat per Tim (Bar horizontal) ──────────────────
new Chart(document.getElementById('chartPartisipasi'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($biPartisipasi->pluck('nama_tim')->map(fn($n) => strlen($n) > 22 ? substr($n,0,22).'…' : $n)) !!},
        datasets: [{
            label: 'Jumlah Kandidat',
            data: {!! json_encode($biPartisipasi->pluck('kandidat')) !!},
            backgroundColor: '#0ea5e9',
            borderRadius: 6,
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            x: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: '#f1f5f9' } },
            y: { grid: { display: false } }
        }
    }
});
@endif

@if($biRadarTop5->isNotEmpty())
// ── Radar Chart Top 5 Kandidat ───────────────────────────────
const radarColors = [
    'rgba(59,130,246,0.3)', 'rgba(99,102,241,0.3)', 'rgba(168,85,247,0.3)',
    'rgba(236,72,153,0.3)', 'rgba(16,185,129,0.3)'
];
const radarBorders = ['#3b82f6','#6366f1','#a855f7','#ec4899','#10b981'];
const radarLabels = ['C1 Ketepatan', 'C2 Kualitas', 'C3 Sikap', 'C4 Kegiatan', 'C5 Administrasi'];
const radarMax = 100;

new Chart(document.getElementById('chartRadar'), {
    type: 'radar',
    data: {
        labels: radarLabels,
        datasets: {!! json_encode($biRadarTop5->map(function($k, $i) { return [
            'label' => '#'.$k['ranking'].' '.Str::limit($k['nama'], 18),
            'data'  => [$k['c1'], $k['c2'], $k['c3'], min($k['c4']*10, 100), $k['c5']],
        ]; })->values()) !!}.map((ds, i) => ({
            ...ds,
            backgroundColor: radarColors[i],
            borderColor: radarBorders[i],
            borderWidth: 2,
            pointRadius: 3,
        }))
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom', labels: { font: { size: 11 }, boxWidth: 12 } } },
        scales: {
            r: {
                min: 0, max: 100,
                ticks: { stepSize: 25, font: { size: 10 } },
                pointLabels: { font: { size: 11 } },
                grid: { color: '#f1f5f9' },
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
        labels: {!! json_encode($biTren->pluck('tahun')) !!},
        datasets: [
            {
                label: 'Rata-rata C1',
                data: {!! json_encode($biTren->pluck('c1_avg')) !!},
                borderColor: '#3b82f6', backgroundColor: 'rgba(59,130,246,0.08)',
                borderWidth: 2, tension: 0.4, pointRadius: 4, fill: false,
            },
            {
                label: 'Rata-rata C2',
                data: {!! json_encode($biTren->pluck('c2_avg')) !!},
                borderColor: '#6366f1', backgroundColor: 'rgba(99,102,241,0.08)',
                borderWidth: 2, tension: 0.4, pointRadius: 4, fill: false,
            },
            {
                label: 'Rata-rata C3',
                data: {!! json_encode($biTren->pluck('c3_avg')) !!},
                borderColor: '#a855f7', backgroundColor: 'rgba(168,85,247,0.08)',
                borderWidth: 2, tension: 0.4, pointRadius: 4, fill: false,
            },
            {
                label: 'Rata-rata C5',
                data: {!! json_encode($biTren->pluck('c5_avg')) !!},
                borderColor: '#10b981', backgroundColor: 'rgba(16,185,129,0.08)',
                borderWidth: 2, tension: 0.4, pointRadius: 4, fill: false,
            },
        ]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom', labels: { font: { size: 11 }, boxWidth: 12 } } },
        scales: {
            y: { beginAtZero: true, max: 100, grid: { color: '#f1f5f9' }, ticks: { font: { size: 11 } } },
            x: { grid: { display: false }, ticks: { font: { size: 11 } } }
        }
    }
});
@endif

@endif
</script>
@endpush

</div>
@endsection