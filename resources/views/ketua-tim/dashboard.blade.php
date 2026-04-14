@extends('layouts.ketua')
@section('title', 'Dashboard Ketua Tim')

@section('content')
<div class="space-y-6">

   <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Dashboard Ketua Tim</h1>
            <p class="text-gray-500 text-sm mt-1">
                Selamat datang, <span class="font-semibold">{{ Auth::user()->nama }}</span>
                @if($tim) — <span class="text-blue-700 font-semibold">{{ $tim->nama_tim }}</span> @endif
            </p>
        </div>
        <div class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 rounded-xl shadow-sm text-sm font-bold text-gray-700">
            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span id="live-clock">Memuat waktu...</span>
        </div>
    </div>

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

    {{-- ═══ STAT CARDS (Soft Gradient & Shadow) ══════════════════════════════════════════ --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        
        {{-- Card 1: Mitra Digunakan --}}
        <div class="bg-gradient-to-br from-blue-50 to-white rounded-2xl border border-blue-100 shadow-sm hover:shadow-md transition duration-300 p-6 flex flex-col justify-between">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">Mitra Digunakan</p>
                    <p class="text-3xl font-bold text-blue-950">{{ $totalMitra }}</p>
                </div>
                <div class="w-10 h-10 bg-white shadow-sm rounded-full flex items-center justify-center border border-blue-100">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
            </div>
            <p class="text-xs text-gray-400 mt-3 font-medium">Periode AMS {{ $periode->tahun }}</p>
        </div>

        {{-- Card 2: Kegiatan Survei --}}
        <div class="bg-gradient-to-br from-indigo-50 to-white rounded-2xl border border-indigo-100 shadow-sm hover:shadow-md transition duration-300 p-6 flex flex-col justify-between">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">Kegiatan Survei</p>
                    <p class="text-3xl font-bold text-indigo-950">{{ $totalKegiatan }}</p>
                </div>
                <div class="w-10 h-10 bg-white shadow-sm rounded-full flex items-center justify-center border border-indigo-100">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                </div>
            </div>
            <p class="text-xs text-gray-400 mt-3 font-medium">Di-assign ke tim ini</p>
        </div>

        {{-- Card 3: Kandidat Diusulkan --}}
        <div class="bg-gradient-to-br {{ $usulanDikunci ? 'from-emerald-50 border-emerald-100' : 'from-amber-50 border-amber-100' }} to-white rounded-2xl border shadow-sm hover:shadow-md transition duration-300 p-6 flex flex-col justify-between">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">Kandidat Diusulkan</p>
                    <p class="text-3xl font-bold {{ $usulanDikunci ? 'text-emerald-700' : 'text-amber-600' }}">{{ $totalUsulan }}/5</p>
                </div>
                <div class="w-10 h-10 bg-white shadow-sm rounded-full flex items-center justify-center border {{ $usulanDikunci ? 'border-emerald-100' : 'border-amber-100' }}">
                    <svg class="w-5 h-5 {{ $usulanDikunci ? 'text-emerald-500' : 'text-amber-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                </div>
            </div>
            <span class="inline-block mt-3 px-3 py-1 text-[10px] font-bold tracking-wider uppercase rounded-full shadow-sm w-fit
                {{ $usulanDikunci ? 'bg-emerald-100 text-emerald-700 border border-emerald-200' : 'bg-amber-100 text-amber-700 border border-amber-200' }}">
                {{ $usulanDikunci ? 'Dikunci ✓' : ($totalUsulan == 5 ? 'Belum Disubmit' : 'Belum Lengkap') }}
            </span>
        </div>

        {{-- Card 4: Nilai Terisi --}}
        <div class="bg-gradient-to-br {{ $totalNilai == 5 ? 'from-green-50 border-green-100' : 'from-slate-50 border-slate-200' }} to-white rounded-2xl border shadow-sm hover:shadow-md transition duration-300 p-6 flex flex-col justify-between">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">Nilai Terisi</p>
                    <p class="text-3xl font-bold {{ $totalNilai == 5 ? 'text-green-700' : 'text-slate-700' }}">{{ $totalNilai }}/5</p>
                </div>
                <div class="w-10 h-10 bg-white shadow-sm rounded-full flex items-center justify-center border {{ $totalNilai == 5 ? 'border-green-100' : 'border-slate-200' }}">
                    <svg class="w-5 h-5 {{ $totalNilai == 5 ? 'text-green-500' : 'text-slate-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                </div>
            </div>
            <span class="inline-block mt-3 px-3 py-1 text-[10px] font-bold tracking-wider uppercase rounded-full shadow-sm w-fit
                {{ $totalNilai == 5 ? 'bg-green-100 text-green-700 border border-green-200' : 'bg-slate-200 text-slate-600 border border-slate-300' }}">
                {{ $totalNilai == 5 ? 'Selesai ✓' : 'Belum Semua' }}
            </span>
        </div>
    </div>

    {{-- ═══ FASE AKTIF ═══════════════════════════════════════════ --}}
    @if($faseAktif)
    <div class="bg-blue-50 border border-blue-200 rounded-2xl p-4 flex items-center gap-4 shadow-sm">
        <div class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold flex-shrink-0 shadow-sm">
            {{ $faseAktif->fase }}
        </div>
        <div>
            <p class="font-bold text-blue-950 text-lg">
                Fase {{ $faseAktif->fase }} Sedang Berlangsung
                @if($faseAktif->fase == '2') — Pencatatan Kegiatan Mitra @endif
                @if($faseAktif->fase == '3') — Pengusulan Kandidat @endif
                @if($faseAktif->fase == '4') — Input Nilai @endif
            </p>
            <p class="text-sm text-blue-700 font-medium mt-0.5">Batas Waktu Ditutup: {{ \Carbon\Carbon::parse($faseAktif->tanggal_tutup)->format('d M Y') }}</p>
        </div>
    </div>
    @endif

    {{-- ═══ PANDUAN LANGKAH ════════════════════ --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-md shadow-gray-200/50 p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-5">Panduan Penggunaan</h2>
        <div class="space-y-3">
            @php
                $langkah = [
                    ['no'=>1, 'judul'=>'Tandai Keikutsertaan Mitra', 'desc'=>'Pilih kegiatan survei dan centang mitra yang ikut.', 'route'=>'ketua-tim.kegiatan', 'done'=> $totalMitra > 0],
                    ['no'=>2, 'judul'=>'Usulkan 5 Kandidat Terbaik', 'desc'=>'Pilih 5 mitra terbaik dari daftar mitra timmu.', 'route'=>'ketua-tim.usulan', 'done'=> $usulanDikunci || $totalUsulan == 5],
                    ['no'=>3, 'judul'=>'Input Nilai C1, C2, C3', 'desc'=>'Berikan nilai untuk 5 kandidat yang diusulkan.', 'route'=>'ketua-tim.nilai', 'done'=> $totalNilai == 5],
                ];
            @endphp
            @foreach($langkah as $l)
            <div class="flex items-center gap-4 p-4 rounded-xl transition border {{ $l['done'] ? 'bg-green-50/50 border-green-100' : 'bg-gray-50/50 border-gray-100 hover:bg-gray-50' }}">
                <div class="w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0 font-bold text-sm shadow-sm
                    {{ $l['done'] ? 'bg-gradient-to-br from-green-400 to-green-600 text-white' : 'bg-gray-200 text-gray-500' }}">
                    {{ $l['done'] ? '✓' : $l['no'] }}
                </div>
                <div class="flex-1">
                    <p class="text-sm font-bold {{ $l['done'] ? 'text-green-800' : 'text-gray-800' }}">{{ $l['judul'] }}</p>
                    <p class="text-xs text-gray-500 mt-0.5">{{ $l['desc'] }}</p>
                </div>
                <a href="{{ route($l['route']) }}"
                   class="px-4 py-2 text-xs rounded-lg font-bold transition shadow-sm
                   {{ $l['done'] ? 'bg-white border border-green-200 text-green-700 hover:bg-green-50' : 'bg-[#002b6a] text-white hover:bg-[#001f4f]' }}">
                    {{ $l['done'] ? 'Lihat Data' : 'Mulai' }}
                </a>
            </div>
            @endforeach
        </div>
    </div>

    @if($totalMitra > 0)
    {{-- ═══ GRAFIK ROW 1: Kegiatan per bulan + Top Mitra ════════ --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Grafik 1: Keikutsertaan Mitra per Bulan --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-md shadow-gray-200/50 p-6 flex flex-col">
            <div class="mb-5 flex-shrink-0">
                <h2 class="text-base font-bold text-gray-900">Keikutsertaan Mitra per Bulan</h2>
                <p class="text-xs text-gray-500 mt-1">Total penugasan mitra tiap bulan di periode {{ $periode->tahun }}</p>
            </div>
            
            @php
            $namaBulan = ['','Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
            $maxVal = $statPerBulan->max() ?: 1;
            @endphp
            
            @if($statPerBulan->isEmpty())
                <div class="flex-1 flex items-center justify-center">
                    <p class="text-sm text-gray-400">Belum ada data</p>
                </div>
            @else
            <div class="space-y-4 flex-1 justify-center flex flex-col">
                @foreach($statPerBulan as $bulan => $jumlah)
                <div class="flex items-center gap-3 group">
                    <span class="text-xs font-bold text-gray-500 w-8 text-right flex-shrink-0 group-hover:text-blue-600 transition">{{ $namaBulan[$bulan] }}</span>
                    <div class="flex-1 bg-gray-100 rounded-full h-5 relative overflow-hidden border border-gray-200/50">
                        <div class="h-full bg-gradient-to-r from-blue-400 to-blue-600 rounded-full flex items-center justify-end pr-2 transition-all duration-700 shadow-sm"
                             style="width: {{ round(($jumlah / $maxVal) * 100) }}%">
                        </div>
                    </div>
                    <span class="text-xs font-bold text-gray-700 w-6 flex-shrink-0">{{ $jumlah }}</span>
                </div>
                @endforeach
            </div>
            @endif
        </div>

        {{-- Grafik 2: Top 10 Mitra Paling Aktif --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-md shadow-gray-200/50 p-6 flex flex-col">
            <div class="mb-5 flex-shrink-0">
                <h2 class="text-base font-bold text-gray-900">Top Mitra Paling Aktif</h2>
                <p class="text-xs text-gray-500 mt-1">Mitra dengan keikutsertaan terbanyak di tim ini</p>
            </div>
            
            @php $maxTop = $topMitra->max('jumlah') ?: 1; @endphp
            
            @if($topMitra->isEmpty())
                <div class="flex-1 flex items-center justify-center">
                    <p class="text-sm text-gray-400">Belum ada data</p>
                </div>
            @else
            <div class="space-y-3 flex-1">
                @foreach($topMitra as $i => $item)
                <div class="flex items-center gap-3 hover:bg-gray-50 p-1.5 rounded-lg transition -mx-1.5">
                    <div class="w-6 h-6 rounded-full flex items-center justify-center text-[10px] font-bold flex-shrink-0 shadow-sm
                        {{ $i == 0 ? 'bg-gradient-to-br from-yellow-300 to-amber-500 text-white' : 
                          ($i == 1 ? 'bg-gradient-to-br from-gray-200 to-gray-400 text-gray-800' : 
                          ($i == 2 ? 'bg-gradient-to-br from-orange-300 to-orange-600 text-white' : 'bg-gray-100 text-gray-500 border border-gray-200')) }}">
                        {{ $i+1 }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-gray-800 truncate">{{ $item['nama'] }}</p>
                        <div class="mt-1 bg-gray-100 rounded-full h-1.5 border border-gray-200/50">
                            <div class="h-full rounded-full transition-all duration-700 {{ $i == 0 ? 'bg-amber-400' : 'bg-indigo-400' }}"
                                 style="width: {{ round(($item['jumlah'] / $maxTop) * 100) }}%"></div>
                        </div>
                    </div>
                    <span class="text-sm font-bold text-gray-700 flex-shrink-0 w-8 text-right">{{ $item['jumlah'] }}x</span>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>

    {{-- ═══ TABEL MITRA TERLIBAT ══════════════════════════════════ --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-md shadow-gray-200/50 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between bg-white">
            <div>
                <h2 class="text-lg font-bold text-gray-900">Daftar Mitra Tim Ini</h2>
                <p class="text-xs text-gray-500 mt-1">Diurutkan dari yang paling sering ditugaskan</p>
            </div>
            <span class="px-3 py-1 bg-blue-50 border border-blue-200 text-blue-700 text-xs font-bold uppercase tracking-wider rounded-full shadow-sm">{{ $mitraTerlibat->count() }} Mitra</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50/50 border-b border-gray-100">
                        <th class="text-left px-6 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider">No</th>
                        <th class="text-left px-6 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Mitra</th>
                        <th class="text-left px-6 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider">Posisi</th>
                        <th class="text-left px-6 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="text-center px-6 py-3.5 text-xs font-bold text-gray-500 uppercase tracking-wider">Kegiatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($mitraTerlibat as $i => $item)
                    <tr class="hover:bg-blue-50/30 transition">
                        <td class="px-6 py-4 text-xs font-medium text-gray-400">{{ $i + 1 }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                @if($i < 3)
                                <span class="text-xl filter drop-shadow-sm">{{ $i == 0 ? '🥇' : ($i == 1 ? '🥈' : '🥉') }}</span>
                                @else
                                <div class="w-8 h-8 bg-gray-100 border border-gray-200 rounded-full flex items-center justify-center text-gray-500 text-xs font-bold shadow-sm">
                                    {{ strtoupper(substr($item['mitra']->nama ?? '-', 0, 1)) }}
                                </div>
                                @endif
                                <span class="text-sm font-bold text-gray-900">{{ $item['mitra']->nama ?? '-' }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-xs text-gray-600 font-medium">{{ $item['mitra']->posisi ?? '-' }}</td>
                        <td class="px-6 py-4">
                            @if($item['mitra']->status_aktif)
                            <span class="px-2 py-1 bg-green-100 border border-green-200 text-green-700 text-[10px] uppercase tracking-wider font-bold rounded-full shadow-sm">Aktif</span>
                            @else
                            <span class="px-2 py-1 bg-gray-100 border border-gray-200 text-gray-500 text-[10px] uppercase tracking-wider font-bold rounded-full shadow-sm">Tidak Aktif</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full text-xs font-bold shadow-sm
                                {{ $item['jumlah'] >= 5 ? 'bg-gradient-to-br from-green-400 to-green-600 text-white' : 
                                  ($item['jumlah'] >= 3 ? 'bg-gradient-to-br from-blue-400 to-blue-600 text-white' : 'bg-gray-100 text-gray-600 border border-gray-200') }}">
                                {{ $item['jumlah'] }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @else
    {{-- Belum ada data mitra --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-md shadow-gray-200/50 p-10 text-center text-gray-400">
        <svg class="w-16 h-16 mx-auto mb-4 text-gray-200" fill="currentColor" viewBox="0 0 24 24"><path d="M9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z"/></svg>
        <p class="font-bold text-gray-600 text-lg">Belum ada data mitra</p>
        <p class="text-sm mt-2">Tandai keikutsertaan mitra di halaman kegiatan untuk melihat statistik dan grafik.</p>
        <a href="{{ route('ketua-tim.kegiatan') }}" class="inline-flex items-center gap-2 mt-6 px-6 py-2.5 bg-[#002b6a] text-white rounded-lg text-sm font-bold hover:bg-[#001f4f] transition shadow-sm">
            Tandai Mitra Sekarang
        </a>
    </div>
    @endif

    @endif
</div>

@push('scripts')
<script src="{{ asset('js/dashboard-alive.js') }}"></script>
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