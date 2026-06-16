@extends('layouts.keuangan')
@section('title', 'Dashboard Tim Keuangan')

@section('content')
<div class="space-y-6">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Dashboard Tim Keuangan</h1>
            <p class="text-gray-500 text-sm mt-1">
                Selamat datang, <span class="font-semibold">{{ Auth::user()->nama }}</span>
                @if($periode) — <span class="text-blue-700 font-semibold">{{ $periode->nama_periode }}</span> @endif
            </p>
        </div>
        <div class="inline-flex items-center gap-2 px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm font-bold text-gray-700">
            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span id="live-clock">Memuat waktu...</span>
        </div>
    </div>

    @if(!$periode)
    <div class="flex items-center gap-3 p-4 bg-yellow-50 border border-yellow-200 rounded-lg text-yellow-800 text-sm shadow-sm">
        <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/></svg>
        Belum ada periode aktif. Tunggu Admin membuka periode.
    </div>
    @else

    {{-- Stat cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        {{-- Card 1: Total Kandidat --}}
        <div class="bg-gradient-to-br from-indigo-50 to-white rounded-2xl border border-indigo-100 shadow-sm hover:shadow-md transition duration-300 p-6 flex flex-col justify-between">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">Total Penugasan Kandidat</p>
                    <p class="text-3xl font-bold text-indigo-950">{{ $totalKandidat }}</p>
                </div>
                <div class="w-10 h-10 bg-white shadow-sm rounded-full flex items-center justify-center border border-indigo-100">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
            </div>
            <p class="text-xs text-gray-400 mt-3 font-medium">Semua penugasan yang diusulkan</p>
        </div>

        {{-- Card 2: Sudah Dinilai --}}
        <div class="bg-gradient-to-br {{ $totalSudahC5 == $totalKandidat && $totalKandidat > 0 ? 'from-emerald-50 border-emerald-100' : 'from-amber-50 border-amber-100' }} to-white rounded-2xl border shadow-sm hover:shadow-md transition duration-300 p-6 flex flex-col justify-between">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">Kandidat Dinilai</p>
                    <p class="text-3xl font-bold {{ $totalSudahC5 == $totalKandidat && $totalKandidat > 0 ? 'text-emerald-700' : 'text-amber-600' }}">
                        {{ $totalSudahC5 }}/{{ $totalKandidat }}
                    </p>
                </div>
                <div class="w-10 h-10 bg-white shadow-sm rounded-full flex items-center justify-center border {{ $totalSudahC5 == $totalKandidat && $totalKandidat > 0 ? 'border-emerald-100' : 'border-amber-100' }}">
                    <svg class="w-5 h-5 {{ $totalSudahC5 == $totalKandidat && $totalKandidat > 0 ? 'text-emerald-500' : 'text-amber-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>
            <span class="inline-block mt-3 px-3 py-1 text-[10px] font-bold tracking-wider uppercase rounded-full shadow-sm w-fit
                {{ $totalSudahC5 == $totalKandidat && $totalKandidat > 0 ? 'bg-emerald-100 text-emerald-700 border border-emerald-200' : 'bg-amber-100 text-amber-700 border border-amber-200' }}">
                {{ $totalSudahC5 == $totalKandidat && $totalKandidat > 0 ? 'Selesai ✓' : 'Belum Lengkap' }}
            </span>
        </div>

        {{-- Card 3: Sisa Belum Dinilai --}}
        <div class="bg-gradient-to-br from-slate-50 to-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition duration-300 p-6 flex flex-col justify-between">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">Sisa Belum Dinilai</p>
                    <p class="text-3xl font-bold text-slate-700">{{ max(0, $totalKandidat - $totalSudahC5) }}</p>
                </div>
                <div class="w-10 h-10 bg-white shadow-sm rounded-full flex items-center justify-center border border-slate-200">
                    <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>
            <p class="text-xs text-gray-400 mt-3 font-medium">Kandidat menunggu nilai</p>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════ --}}
    {{-- STATUS FASE AKTIF                                        --}}
    {{-- ═══════════════════════════════════════════════════════ --}}
    @php
        // Deteksi otomatis apakah SMART sudah dihitung
        $smartDihitung = $periode ? \App\Models\HasilSmart::where('id_periode', $periode->id_periode)->exists() : false;
        
        // Cek status panduan
        $panduanSelesai = ($totalSudahC5 == $totalKandidat && $totalKandidat > 0) || $smartDihitung;
    @endphp

    @if($smartDihitung)
    <div class="bg-[#FFFDF0] border border-[#FDE08B] rounded-2xl p-4 flex items-center gap-4 shadow-sm mb-2 mt-2">
        <div class="w-12 h-12 bg-amber-100 rounded-full flex items-center justify-center flex-shrink-0 shadow-sm border border-amber-200">
            <svg class="w-6 h-6 text-[#A15C17]" fill="currentColor" viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/></svg>
        </div>
        <div>
            <p class="font-bold text-[#A15C17] text-lg">Perhitungan Sistem Selesai (Terkunci)</p>
            <p class="text-sm text-amber-700 font-medium mt-0.5">Fase penilaian telah ditutup karena perhitungan akhir SMART telah dilakukan oleh Admin.</p>
        </div>
    </div>
    @elseif($faseAktif)
    <div class="bg-blue-50 border border-blue-200 rounded-2xl p-4 flex items-center gap-4 shadow-sm mb-2 mt-2">
        <div class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold flex-shrink-0 shadow-sm">
            {{ $faseAktif->fase }}
        </div>
        <div>
            <p class="font-bold text-blue-950 text-lg">
                Fase {{ $faseAktif->fase }} Sedang Berlangsung
                @if($faseAktif->fase == '4') — Input Nilai @endif
            </p>
            <p class="text-sm text-blue-700 font-medium mt-0.5">
                Batas Waktu Ditutup: {{ \Carbon\Carbon::parse($faseAktif->tanggal_tutup)->format('d M Y') }}
            </p>
        </div>
    </div>
    @else
    <div class="bg-gray-50 border border-gray-200 rounded-2xl p-4 flex items-center gap-4 shadow-sm mb-2 mt-2">
        <div class="w-12 h-12 bg-gray-200 rounded-full flex items-center justify-center text-gray-500 font-bold flex-shrink-0 shadow-sm">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg>
        </div>
        <div>
            <p class="font-bold text-gray-700 text-lg">Masa Tunggu</p>
            <p class="text-sm text-gray-500 font-medium mt-0.5">Saat ini tidak ada fase yang sedang berlangsung.</p>
        </div>
    </div>
    @endif

    {{-- Panduan --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-md shadow-gray-200/50 p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-5">Panduan Penggunaan</h2>
        <div class="flex items-center gap-4 p-4 rounded-xl transition border {{ $panduanSelesai ? 'bg-green-50/50 border-green-100' : 'bg-gray-50/50 border-gray-100 hover:bg-gray-50' }}">
            <div class="w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0 font-bold text-sm shadow-sm
                {{ $panduanSelesai ? 'bg-gradient-to-br from-green-400 to-green-600 text-white' : 'bg-gray-200 text-gray-500' }}">
                {{ $panduanSelesai ? '✓' : '1' }}
            </div>
            <div class="flex-1">
                <p class="text-sm font-bold {{ $panduanSelesai ? 'text-green-800' : 'text-gray-800' }}">Input Nilai Keuangan</p>
                <p class="text-xs text-gray-500 mt-0.5">Berikan nilai untuk semua {{ $totalKandidat }} penugasan dari semua tim</p>
            </div>
            <a href="{{ route('tim-keuangan.penilaian') }}"
               class="px-4 py-2 text-xs rounded-lg font-bold transition shadow-sm
               {{ $panduanSelesai ? 'bg-white border border-green-200 text-green-700 hover:bg-green-50' : 'bg-[#002b6a] text-white hover:bg-[#001f4f]' }}">
                {{ $panduanSelesai ? 'Lihat Data' : 'Mulai' }}
            </a>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════ --}}
    {{-- GRAFIK & ANALISIS DATA KEUANGAN                        --}}
    {{-- ═══════════════════════════════════════════════════════ --}}
    <div class="mt-8">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-1.5 h-8 bg-emerald-600 rounded-full"></div>
            <div>
                <h2 class="text-xl font-bold text-gray-900">Grafik &amp; Analisis Penilaian</h2>
                <p class="text-sm text-gray-500">Pemantauan kinerja administrasi kandidat periode {{ $periode->nama_periode }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6">

            {{-- Rata-rata Nilai Evaluasi per Tim --}}
            @if(isset($rataNilaiTim) && count($rataNilaiTim) > 0)
            <div class="bg-white rounded-2xl border border-gray-100 shadow-md shadow-gray-200/50 p-6 flex flex-col">
                <div class="flex items-center justify-between mb-6 flex-shrink-0">
                    <div>
                        <h3 class="font-bold text-gray-900">Rata-rata Skor per Tim</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Perbandingan performa administratif antar tim</p>
                    </div>
                    <span class="px-3 py-1 bg-blue-50 border border-blue-200 text-blue-700 text-xs font-bold uppercase tracking-wider rounded-full shadow-sm">Bar Chart</span>
                </div>
                <div class="relative flex-1 min-h-[350px] w-full">
                    <canvas id="chartKeuanganTim"></canvas>
                </div>
            </div>
            @else
            <div class="bg-white rounded-2xl border border-gray-100 shadow-md shadow-gray-200/50 p-6 flex flex-col items-center justify-center text-center text-gray-400 min-h-[300px]">
                 <svg class="w-12 h-12 mb-3 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                 <p class="font-bold text-gray-500">Grafik Kosong</p>
                 <p class="text-xs mt-1">Grafik perbandingan tim akan muncul<br>setelah nilai keuangan diisi.</p>
            </div>
            @endif

        </div>
    </div>

    @endif
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
@if($periode && isset($rataNilaiTim) && count($rataNilaiTim) > 0)
    // ── Chart Rata-rata Nilai Keuangan per Tim ──────────────
    const timKeuanganLabels = {!! json_encode($rataNilaiTim->pluck('nama_tim')->toArray()) !!};
    
    const chartColors = ['rgba(16, 185, 129, 0.8)', 'rgba(59, 130, 246, 0.8)', 'rgba(245, 158, 11, 0.8)', 'rgba(139, 92, 246, 0.8)'];
    const borderColors = ['#059669', '#2563eb', '#d97706', '#7c3aed'];

    const datasets = [];
    @foreach($kriteriaKeuangan as $idx => $k)
    datasets.push({
        label: '{{ $k->kode }} - {{ explode(" ", $k->nama)[0] }}',
        data: {!! json_encode($rataNilaiTim->pluck($k->kode)->toArray()) !!},
        backgroundColor: chartColors[{{ $idx }} % chartColors.length],
        borderColor: borderColors[{{ $idx }} % borderColors.length],
        borderWidth: 1,
        borderRadius: 6,
        barPercentage: 0.5
    });
    @endforeach

    new Chart(document.getElementById('chartKeuanganTim'), {
        type: 'bar',
        data: {
            labels: timKeuanganLabels.map(n => n.length > 20 ? n.substring(0, 20) + '…' : n),
            datasets: datasets
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { 
                legend: { position: 'top', labels: { font: { family: 'Inter', weight: 'bold' } } },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': ' + context.raw;
                        }
                    }
                }
            },
            scales: {
                y: { 
                    beginAtZero: true, 
                    max: 100, 
                    grid: { color: '#f1f5f9' },
                    ticks: { font: { size: 11 } }
                },
                x: { 
                    grid: { display: false },
                    ticks: { font: { size: 10, weight: 'bold' } }
                }
            }
        }
    });
@endif
</script>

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
@endpush

@endsection