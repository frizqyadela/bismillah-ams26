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
                @if($periode) — <span class="text-blue-700 font-semibold">AMS {{ $periode->tahun }}</span> @endif
            </p>
        </div>
        <div class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 rounded-xl shadow-sm text-sm font-bold text-gray-700">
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

    {{-- Stat cards (Soft Gradient & Shadow) --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        
        {{-- Card 1: Total Kandidat (Biru/Indigo) --}}
        <div class="bg-gradient-to-br from-indigo-50 to-white rounded-2xl border border-indigo-100 shadow-sm hover:shadow-md transition duration-300 p-6 flex flex-col justify-between">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">Total Kandidat</p>
                    <p class="text-3xl font-bold text-indigo-950">{{ $totalKandidat }}</p>
                </div>
                <div class="w-10 h-10 bg-white shadow-sm rounded-full flex items-center justify-center border border-indigo-100">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
            </div>
            <p class="text-xs text-gray-400 mt-3 font-medium">Mitra yang diusulkan</p>
        </div>

        {{-- Card 2: Sudah Dinilai C5 (Hijau/Emerald atau Oranye) --}}
        <div class="bg-gradient-to-br {{ $totalSudahC5 == $totalKandidat && $totalKandidat > 0 ? 'from-emerald-50 border-emerald-100' : 'from-amber-50 border-amber-100' }} to-white rounded-2xl border shadow-sm hover:shadow-md transition duration-300 p-6 flex flex-col justify-between">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">Sudah Dinilai C5</p>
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

        {{-- Card 3: Sisa Belum Dinilai (Abu-abu/Slate) --}}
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

    {{-- Status fase --}}
    @if($faseAktif)
    <div class="bg-blue-50 border border-blue-200 rounded-2xl p-4 flex items-center gap-4 shadow-sm">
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
    @endif

    {{-- Panduan --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-md shadow-gray-200/50 p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-5">Panduan Penggunaan</h2>
        <div class="flex items-center gap-4 p-4 rounded-xl transition border {{ $totalSudahC5 == $totalKandidat && $totalKandidat > 0 ? 'bg-green-50/50 border-green-100' : 'bg-gray-50/50 border-gray-100 hover:bg-gray-50' }}">
            <div class="w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0 font-bold text-sm shadow-sm
                {{ $totalSudahC5 == $totalKandidat && $totalKandidat > 0 ? 'bg-gradient-to-br from-green-400 to-green-600 text-white' : 'bg-gray-200 text-gray-500' }}">
                {{ $totalSudahC5 == $totalKandidat && $totalKandidat > 0 ? '✓' : '1' }}
            </div>
            <div class="flex-1">
                <p class="text-sm font-bold {{ $totalSudahC5 == $totalKandidat && $totalKandidat > 0 ? 'text-green-800' : 'text-gray-800' }}">Input Nilai Administrasi (C5)</p>
                <p class="text-xs text-gray-500 mt-0.5">Berikan nilai C5 untuk semua {{ $totalKandidat }} kandidat dari semua tim</p>
            </div>
            <a href="{{ route('tim-keuangan.penilaian') }}"
               class="px-4 py-2 text-xs rounded-lg font-bold transition shadow-sm
               {{ $totalSudahC5 == $totalKandidat && $totalKandidat > 0 ? 'bg-white border border-green-200 text-green-700 hover:bg-green-50' : 'bg-[#002b6a] text-white hover:bg-[#001f4f]' }}">
                {{ $totalSudahC5 == $totalKandidat && $totalKandidat > 0 ? 'Lihat Data' : 'Mulai' }}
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
                <p class="text-sm text-gray-500">Pemantauan evaluasi kandidat seluruh tim periode {{ $periode->tahun }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            {{-- Baris 1: Progress Penilaian Keuangan --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-md shadow-gray-200/50 p-6 flex flex-col">
                <div class="flex items-center justify-between mb-6 flex-shrink-0">
                    <div>
                        <h3 class="font-bold text-gray-900">Progres Evaluasi</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Total {{ $progressKeuangan['total_kandidat'] ?? 0 }} kandidat diusulkan</p>
                    </div>
                    <span class="px-3 py-1 bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold uppercase tracking-wider rounded-full shadow-sm">Status</span>
                </div>
                
                @php
                    $total = $progressKeuangan['total_kandidat'] ?? 1; // Hindari division by zero
                    $dinilai = $progressKeuangan['sudah_dinilai'] ?? 0;
                    $persen = round(($dinilai / $total) * 100);
                @endphp
                
                <div class="flex flex-col justify-center flex-1 pb-4">
                    <div class="flex justify-between items-end mb-3">
                        <span class="text-sm font-bold text-gray-700">Kandidat Telah Dinilai</span>
                        <div class="text-right">
                            <span class="text-3xl font-black text-emerald-600">{{ $dinilai }}</span>
                            <span class="text-sm font-medium text-gray-500">/ {{ $total }}</span>
                        </div>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-4 shadow-inner overflow-hidden border border-gray-200/50">
                        <div class="bg-gradient-to-r from-emerald-400 to-emerald-600 h-4 rounded-full transition-all duration-1000 relative shadow-sm"
                             style="width: {{ $persen }}%">
                             @if($persen > 10)
                                <span class="absolute right-2 top-0 text-[10px] text-white font-bold leading-4 drop-shadow-sm">{{ $persen }}%</span>
                             @endif
                        </div>
                    </div>
                    <p class="text-xs font-medium text-gray-400 mt-4 text-center">
                        {{ $total - $dinilai == 0 ? '🎉 Semua kandidat telah selesai dievaluasi!' : 'Masih ada '.($total - $dinilai).' kandidat yang menunggu penilaian.' }}
                    </p>
                </div>
            </div>

            {{-- Baris 2: Top 5 Kandidat Versi Keuangan --}}
            @if(isset($topKandidatKeuangan) && count($topKandidatKeuangan) > 0)
            <div class="bg-white rounded-2xl border border-gray-100 shadow-md shadow-gray-200/50 p-6">
                <div class="flex items-center justify-between mb-5 flex-shrink-0">
                    <div>
                        <h3 class="font-bold text-gray-900">Top 5 Skor Tertinggi</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Berdasarkan evaluasi tim keuangan</p>
                    </div>
                    <span class="px-3 py-1 bg-amber-50 border border-amber-200 text-amber-700 text-xs font-bold uppercase tracking-wider rounded-full shadow-sm">Top List</span>
                </div>
                
                <div class="grid grid-cols-1 gap-y-3 mt-2">
                    @foreach($topKandidatKeuangan as $i => $mitra)
                    <div class="flex items-center gap-3 py-2 border-b border-gray-50 hover:bg-gray-50 rounded-lg px-2 transition -mx-2">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold flex-shrink-0 shadow-sm
                            {{ $i == 0 ? 'bg-gradient-to-br from-yellow-300 to-amber-500 text-white' :
                               ($i == 1 ? 'bg-gradient-to-br from-gray-200 to-gray-400 text-gray-800' :
                               ($i == 2 ? 'bg-gradient-to-br from-orange-300 to-orange-600 text-white' : 'bg-gray-100 text-gray-500 border border-gray-200')) }}">
                            {{ $i + 1 }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-bold text-gray-900 truncate">{{ $mitra['nama'] }}</p>
                            <p class="text-[10px] font-bold text-emerald-600 uppercase tracking-wider bg-emerald-50 border border-emerald-100 inline-block px-2 py-0.5 rounded-md mt-0.5">{{ $mitra['tim'] }}</p>
                        </div>
                        <div class="text-right flex-shrink-0 flex items-center gap-3">
                            <span class="text-sm font-black text-gray-700 w-10 text-right">{{ $mitra['nilai'] }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Baris 3: Rata-rata Nilai Evaluasi per Tim (Full Width) --}}
            @if(isset($rataNilaiTim) && count($rataNilaiTim) > 0)
            <div class="bg-white rounded-2xl border border-gray-100 shadow-md shadow-gray-200/50 p-6 lg:col-span-2">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="font-bold text-gray-900">Rata-rata Skor per Tim</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Perbandingan kualitas administratif/keuangan antar tim</p>
                    </div>
                    <span class="px-3 py-1 bg-blue-50 border border-blue-200 text-blue-700 text-xs font-bold uppercase tracking-wider rounded-full shadow-sm">Bar Chart</span>
                </div>
                <div class="min-h-[250px]">
                    <canvas id="chartKeuanganTim" class="w-full h-full"></canvas>
                </div>
            </div>
            @endif

        </div>
    </div>

    @endif
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="{{ asset('js/dashboard-alive.js') }}"></script>
<script>
@if($periode && isset($rataNilaiTim) && count($rataNilaiTim) > 0)
    // ── Chart Rata-rata Nilai Keuangan per Tim ──────────────
    const timKeuanganLabels = {!! json_encode(array_column($rataNilaiTim, 'nama_tim')) !!};
    const timKeuanganData = {!! json_encode(array_column($rataNilaiTim, 'rata_rata')) !!};

    new Chart(document.getElementById('chartKeuanganTim'), {
        type: 'bar',
        data: {
            labels: timKeuanganLabels.map(n => n.length > 25 ? n.substring(0, 25) + '…' : n),
            datasets: [{
                label: 'Rata-rata Skor C5',
                data: timKeuanganData,
                backgroundColor: 'rgba(16, 185, 129, 0.8)', // Warna Emerald Tailwind
                borderColor: '#059669',
                borderWidth: 1,
                borderRadius: 6,
                barPercentage: 0.6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { 
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return 'Rata-rata: ' + context.raw;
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
                    ticks: { font: { size: 11, weight: 'bold' } }
                }
            }
        }
    });
@endif
</script>
@endpush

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
        
        // Pad dengan 0 di depan jika angka < 10 (contoh: 8 jadi 08)
        const jam = String(now.getHours()).padStart(2, '0');
        const menit = String(now.getMinutes()).padStart(2, '0');
        const detik = String(now.getSeconds()).padStart(2, '0');
        
        const formatWaktu = `${hari}, ${tanggal} ${bulan} ${tahun} • ${jam}:${menit}:${detik} WIB`;
        
        const clockEl = document.getElementById('live-clock');
        if (clockEl) {
            clockEl.textContent = formatWaktu;
        }
    }

    // Jalankan pertama kali saat halaman dimuat
    document.addEventListener('DOMContentLoaded', function() {
        updateClock();
        // Update setiap 1000 milidetik (1 detik)
        setInterval(updateClock, 1000);
    });
</script>
@endpush

@endsection