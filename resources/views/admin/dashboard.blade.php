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
                    <div class="flex items-center gap-2 mt-2">
                        @if($mitraBaru30 > 0)
                        <span class="inline-flex items-center gap-1 text-xs font-semibold text-green-700 bg-green-50 px-2 py-0.5 rounded-full">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M7 14l5-5 5 5z"/></svg>
                            +{{ $mitraBaru30 }} bulan ini
                        </span>
                        @else
                        <span class="text-xs text-gray-400">Tidak ada rekrutmen baru bulan ini</span>
                        @endif
                    </div>
                    @if($mitraBaru7 > 0)
                    <p class="text-xs text-blue-500 mt-1 font-medium">+{{ $mitraBaru7 }} mitra dalam 7 hari terakhir</p>
                    @endif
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
                    <p class="text-sm text-gray-500 mb-1">Total Tim Penilai Teknis</p>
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
            Timeline Fase AMS {{ $periode ? $periode->tahun : '(Belum Ada Periode)' }}
        </h2>
        <div class="flex items-center justify-between overflow-x-auto pb-2">
            @php
                $faseLabels = ['Konfigurasi', 'Setup', 'Kegiatan', 'Pengusulan', 'Penilaian', 'Perhitungan', 'Konfirmasi'];
                $faseAktif  = $faseAktif ?? 0;

                // Fase Perhitungan (idx=5) dan Konfirmasi (idx=6) diceklis berdasarkan event DB,
                // bukan hanya dari $faseAktif — supaya otomatis ceklis saat selesai.
                $sudahHitung_tl     = $periode ? \App\Models\HasilSmart::where('id_periode', $periode->id)->exists() : false;
                $sudahKonfirmasi_tl = $periode ? \App\Models\KonfirmasiTeladan::where('id_periode', $periode->id)->where('status_teladan', true)->exists() : false;

                // Bangun array fase yang sudah selesai (ceklis hijau)
                // Semua fase sebelum $faseAktif dianggap selesai seperti sebelumnya,
                // ditambah fase 5 jika sudah hitung, dan fase 5+6 jika sudah konfirmasi.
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
                        <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold
                            {{ $isSelesai ? 'bg-green-500 text-white' :
                               ($isAktif   ? 'bg-[#002b6a] text-white ring-4 ring-blue-200' :
                               'bg-gray-200 text-gray-500') }}">
                            {{ $isSelesai ? '✓' : $idx }}
                        </div>
                        <p class="text-xs mt-2 text-center w-16
                            {{ $isAktif ? 'text-[#002b6a] font-bold' : 'text-gray-500' }}">
                            {{ $label }}
                        </p>
                    </div>
                    @if(!$loop->last)
                        <div class="w-8 h-0.5 mx-1 mb-4 {{ $isSelesai ? 'bg-green-500' : 'bg-gray-200' }}"></div>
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

    {{-- Log Aktivitas --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-bold text-gray-900">Log Aktivitas</h2>
        </div>

        @php
            $aksiColor = [
                'login'  => 'bg-green-500',
                'logout' => 'bg-gray-400',
                'tambah' => 'bg-blue-500',
                'ubah'   => 'bg-yellow-500',
                'hapus'  => 'bg-red-500',
                'import' => 'bg-purple-500',
                'kunci'  => 'bg-orange-500',
            ];
            $aksiLabel = [
                'login'  => 'Login',
                'logout' => 'Logout',
                'tambah' => 'Tambah',
                'ubah'   => 'Update',
                'hapus'  => 'Hapus',
                'import' => 'Import',
                'kunci'  => 'Kunci',
            ];
        @endphp

        <div class="space-y-0 max-h-96 overflow-y-auto divide-y divide-gray-50">
            @forelse($logAktivitas as $log)
            <div class="flex items-start gap-3 py-3">
                {{-- Badge aksi --}}
                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold text-white flex-shrink-0 mt-0.5
                    {{ $aksiColor[$log->aksi] ?? 'bg-gray-500' }}">
                    {{ $aksiLabel[$log->aksi] ?? ucfirst($log->aksi) }}
                </span>

                <div class="flex-1 min-w-0">
                    <p class="text-sm text-gray-800">{{ $log->keterangan }}</p>
                    <div class="flex items-center gap-2 mt-1">
                        @if($log->modul)
                        <span class="text-xs px-1.5 py-0.5 bg-gray-100 text-gray-500 rounded">{{ $log->modul }}</span>
                        @endif
                        <span class="text-xs text-gray-400">{{ $log->created_at->format('d M Y, H:i') }}</span>
                        @if($log->ip_address)
                        <span class="text-xs text-gray-300">{{ $log->ip_address }}</span>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="py-8 text-center text-gray-400">
                <svg class="w-10 h-10 mx-auto mb-2 text-gray-300" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M13 3c-4.97 0-9 4.03-9 9H1l3.89 3.89.07.14L9 12H6c0-3.87 3.13-7 7-7s7 3.13 7 7-3.13 7-7 7c-1.93 0-3.68-.79-4.94-2.06l-1.42 1.42C8.27 19.99 10.51 21 13 21c4.97 0 9-4.03 9-9s-4.03-9-9-9zm-1 5v5l4.28 2.54.72-1.21-3.5-2.08V8H12z"/>
                </svg>
                <p class="text-sm">Belum ada aktivitas tercatat</p>
                <p class="text-xs mt-1">Aktivitas akan muncul setelah ada pengguna yang login atau melakukan perubahan data</p>
            </div>
            @endforelse
        </div>
    </div>

{{-- ═══════════════════════════════════════════════════════ --}}
    {{-- GRAFIK & ANALISIS DATA SECTION                         --}}
    {{-- ═══════════════════════════════════════════════════════ --}}
    @if($periode)
    <div class="mt-2">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-1 h-8 bg-[#002b6a] rounded-full"></div>
            <div>
                <h2 class="text-xl font-bold text-gray-900">Grafik &amp; Analisis Data</h2>
                <p class="text-sm text-gray-500">Visualisasi data penilaian AMS {{ $periode->tahun }}</p>
            </div>
        </div>

        {{-- Wrapper Grid: 1 Kolom di HP, 2 Kolom di Layar Besar --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            {{-- Baris 1: Top 10 Ranking Mitra --}}
            @if($biTopMitra->isNotEmpty())
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h3 class="font-bold text-gray-900">Top 10 Ranking Mitra</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Berdasarkan hasil perhitungan SMART</p>
                    </div>
                    <span class="px-3 py-1 bg-amber-50 text-amber-700 text-xs font-semibold rounded-full">SMART</span>
                </div>
                
                {{-- UBAH DI SINI: Cukup pakai grid-cols-1 dan sesuaikan jarak bawahnya --}}
                <div class="grid grid-cols-1 gap-y-3 mt-2">
                    @foreach($biTopMitra as $mitra)
                    <div class="flex items-center gap-3 py-2 border-b border-gray-50">
                        <div class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold flex-shrink-0
                            {{ $mitra['ranking'] == 1 ? 'bg-amber-400 text-white' :
                               ($mitra['ranking'] == 2 ? 'bg-gray-300 text-gray-700' :
                               ($mitra['ranking'] == 3 ? 'bg-[#ad6231] text-white' : 'bg-gray-100 text-gray-600')) }}">
                            {{ $mitra['ranking'] }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900 truncate">{{ $mitra['nama'] }}</p>
                            <p class="text-xs text-gray-400">{{ $mitra['kode'] }}</p>
                        </div>
                        <div class="text-right flex-shrink-0 flex items-center gap-3">
                            <div class="w-32 bg-gray-100 rounded-full h-2 hidden sm:block">
                                <div class="bg-amber-400 h-2 rounded-full" style="width: {{ min($mitra['nilai'], 100) }}%"></div>
                            </div>
                            <span class="text-sm font-bold text-gray-700 w-12 text-right">{{ $mitra['nilai'] }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Baris 2: Profil Nilai Top 5 Kandidat --}}
            @if($biRadarTop5->isNotEmpty())
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h3 class="font-bold text-gray-900">Profil Nilai Top 5 Kandidat</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Perbandingan C1–C5 tiap kandidat teratas</p>
                    </div>
                    <span class="px-3 py-1 bg-purple-50 text-purple-700 text-xs font-semibold rounded-full">Radar</span>
                </div>
                <canvas id="chartRadar" height="100"></canvas>
                <div class="flex flex-wrap gap-2 mt-3">
                    @foreach($biRadarTop5 as $k)
                    <span class="text-xs px-2 py-0.5 bg-gray-100 text-gray-600 rounded-full">#{{ $k['ranking'] }} {{ Str::limit($k['nama'], 20) }}</span>
                    @endforeach
                </div>
            </div>
            @endif

           {{-- Baris 3: Progress Pengisian Nilai --}}
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h3 class="font-bold text-gray-900">Progress Pengisian Nilai</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Total {{ $biProgress['total'] }} kandidat terdaftar</p>
                    </div>
                    <span class="px-3 py-1 bg-blue-50 text-blue-700 text-xs font-semibold rounded-full">C1–C5</span>
                </div>
                @php
                    $kriteria = [
                        'C1' => ['label' => 'C1 — Ketepatan Waktu', 'persen' => $biProgress['c1'], 'color' => 'bg-blue-500'],
                        'C2' => ['label' => 'C2 — Kualitas Data', 'persen' => $biProgress['c2'], 'color' => 'bg-indigo-500'],
                        'C3' => ['label' => 'C3 — Sikap', 'persen' => $biProgress['c3'], 'color' => 'bg-violet-500'],
                        'C5' => ['label' => 'C5 — Administrasi', 'persen' => $biProgress['c5'], 'color' => 'bg-emerald-500'],
                    ];
                @endphp
                
                {{-- UBAH DI SINI: Menjadi grid-cols-1 agar memanjang ke bawah --}}
                <div class="grid grid-cols-1 gap-y-6">
                    @foreach($kriteria as $key => $k)
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm font-medium text-gray-700">{{ $k['label'] }}</span>
                            <span class="text-sm font-bold {{ $k['persen'] == 100 ? 'text-green-600' : 'text-gray-600' }}">{{ $k['persen'] }}%</span>
                        </div>
                        <div class="w-full bg-gray-100 rounded-full h-3">
                            <div class="{{ $k['color'] }} h-3 rounded-full transition-all duration-500 shadow-sm"
                                 style="width: {{ $k['persen'] }}%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Baris 4: Tren Nilai Rata-rata per Periode --}}
            @if($biTren->count() > 0)
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h3 class="font-bold text-gray-900">Tren Nilai Rata-rata per Periode</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Perkembangan kualitas mitra lintas tahun</p>
                    </div>
                    <span class="px-3 py-1 bg-teal-50 text-teal-700 text-xs font-semibold rounded-full">Tren</span>
                </div>
                <canvas id="chartTren" height="250"></canvas>
            </div>
            @endif

            {{-- Baris 5: Nilai Rata-rata per Tim (Full width - lg:col-span-2) --}}
            @if($biNilaiPerTim->isNotEmpty())
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 lg:col-span-2">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h3 class="font-bold text-gray-900">Nilai Rata-rata per Tim</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Perbandingan rata-rata C1, C2, C3, C5 antar tim</p>
                    </div>
                    <span class="px-3 py-1 bg-purple-50 text-purple-700 text-xs font-semibold rounded-full">Bar Chart</span>
                </div>
                <canvas id="chartNilaiTim" height="80"></canvas>
            </div>
            @endif

        </div>
    </div>
    @else
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-10 text-center text-gray-400 mt-4">
        <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 14l-5-5 1.41-1.41L12 14.17l7.59-7.59L19 8l-9 9z"/></svg>
        <p class="font-medium">Grafik &amp; Analisis Data belum tersedia</p>
        <p class="text-sm mt-1">Buat periode penilaian aktif terlebih dahulu</p>
    </div>
    @endif

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
@if($periode)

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