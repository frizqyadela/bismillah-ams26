@extends('layouts.ketua')
@section('title', 'Dashboard Ketua Tim')

@section('content')
<div class="space-y-6">
    {{-- 1. HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Dashboard Ketua Tim</h1>
            <p class="text-gray-500 text-sm mt-1">
                Selamat datang, <span class="font-semibold">{{ Auth::user()->nama }}</span>
                @if($tim) — <span class="text-blue-700 font-semibold">{{ $tim->nama_tim }}</span> @endif
            </p>
        </div>
        <div class="inline-flex items-center gap-2 px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm font-bold text-gray-700">
            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span id="live-clock">Memuat waktu...</span>
        </div>
    </div>

    {{-- 2. ALERT STATUS --}}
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

        {{-- 3. STAT CARDS --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 xl:grid-cols-5 gap-6">
            {{-- Card 1: Mitra --}}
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
                <p class="text-xs text-gray-400 mt-3 font-medium">Periode {{ $periode->nama_periode }}</p>
            </div>

            {{-- Card 2: Kegiatan --}}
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

            {{-- Card 3: Pengumpulan Dokumen --}}
            <div class="bg-gradient-to-br {{ $dokumenTerkumpul == $dokumenTarget && $dokumenTarget > 0 ? 'from-teal-50 border-teal-100' : 'from-cyan-50 border-cyan-100' }} to-white rounded-2xl border shadow-sm hover:shadow-md transition duration-300 p-6 flex flex-col justify-between">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-sm font-medium text-gray-500 mb-1">Tgl Pengumpulan Terisi</p>
                        <p class="text-3xl font-bold {{ $dokumenTerkumpul == $dokumenTarget && $dokumenTarget > 0 ? 'text-teal-700' : 'text-cyan-800' }}">{{ $dokumenTerkumpul }}/{{ $dokumenTarget }}</p>
                    </div>
                    <div class="w-10 h-10 bg-white shadow-sm rounded-full flex items-center justify-center border {{ $dokumenTerkumpul == $dokumenTarget && $dokumenTarget > 0 ? 'border-teal-100' : 'border-cyan-100' }}">
                        <svg class="w-5 h-5 {{ $dokumenTerkumpul == $dokumenTarget && $dokumenTarget > 0 ? 'text-teal-500' : 'text-cyan-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                </div>
                <span class="inline-block mt-3 px-3 py-1 text-[10px] font-bold tracking-wider uppercase rounded-full shadow-sm w-fit
                    {{ $dokumenTerkumpul == $dokumenTarget && $dokumenTarget > 0 ? 'bg-teal-100 text-teal-700 border border-teal-200' : 'bg-cyan-100 text-cyan-700 border border-cyan-200' }}">
                    {{ $dokumenTarget == 0 ? 'Belum Ada' : ($dokumenTerkumpul == $dokumenTarget ? 'Selesai ✓' : 'Proses') }}
                </span>
            </div>

            {{-- Card 4: Usulan --}}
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

            {{-- Card 5: Nilai --}}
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

        {{-- 4. FASE AKTIF & STATUS SISTEM --}}
        @php
            // Deteksi otomatis apakah SMART sudah dihitung
            $smartDihitung = $periode ? \App\Models\HasilSmart::where('id_periode', $periode->id_periode)->exists() : false;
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
                    @if($faseAktif->fase == '2') — Pencatatan Kegiatan Mitra @endif
                    @if($faseAktif->fase == '3') — Pengusulan Kandidat @endif
                    @if($faseAktif->fase == '4') — Input Nilai @endif
                </p>
                <p class="text-sm text-blue-700 font-medium mt-0.5">Batas Waktu Ditutup: {{ \Carbon\Carbon::parse($faseAktif->tanggal_tutup)->format('d M Y') }}</p>
            </div>
        </div>
        @endif

        {{-- 5. PANDUAN LANGKAH --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-md shadow-gray-200/50 p-6 mt-4">
            <h2 class="text-xl font-bold text-gray-900 mb-5">Panduan Penggunaan</h2>
            <div class="space-y-3">
                @php
                    $langkah = [
                        ['no'=>1, 'judul'=>'Tandai Keikutsertaan Mitra', 'desc'=>'Pilih kegiatan survei dan centang mitra yang ikut.', 'route'=>'ketua-tim.kegiatan', 'done'=> $totalMitra > 0],
                        
                        ['no'=>2, 'judul'=>'Catat Tanggal Pengumpulan', 'desc'=>'Pilih tanggal pengumpulan dokumen untuk merekam rekam jejak waktu.', 'route'=>'ketua-tim.pengumpulan', 'done'=> ($dokumenTarget > 0 && $dokumenTerkumpul == $dokumenTarget)],

                        ['no'=>3, 'judul'=>'Usulkan 5 Kandidat Terbaik', 'desc'=>'Pilih 5 mitra terbaik dari daftar mitra timmu.', 'route'=>'ketua-tim.usulan', 'done'=> $usulanDikunci],
                        
                        ['no'=>4, 'judul'=>'Input Nilai Kriteria Manual', 'desc'=>'Berikan nilai untuk 5 kandidat yang diusulkan.', 'route'=>'ketua-tim.nilai', 'done'=> $totalNilai == 5],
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

        {{-- 6. GRAFIK & DAFTAR MITRA (Hanya muncul jika ada data) --}}
        @if($totalMitra > 0)
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
                {{-- Radar Chart --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-md p-6 flex flex-col">
                    <div class="mb-5">
                        <h2 class="text-lg font-bold text-gray-900">Profil Kompetensi Kandidat (Radar)</h2>
                        <p class="text-xs text-gray-500 mt-1">Perbandingan nilai C1-C4 nominasi tim anda</p>
                    </div>
                    @if($radarData->isNotEmpty())
                    <div class="relative h-[350px] w-full flex items-center justify-center">
                        <canvas id="chartRadar"></canvas>
                    </div>
                    @else
                    <div class="h-[350px] flex items-center justify-center text-gray-400 text-sm italic">Belum ada kandidat diusulkan</div>
                    @endif
                </div>

                {{-- Bar Chart --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-md p-6 flex flex-col">
                    <div class="mb-5">
                        <h2 class="text-lg font-bold text-gray-900">Keikutsertaan Mitra per Bulan</h2>
                        <p class="text-xs text-gray-500 mt-1">Tren beban kerja tim sepanjang periode {{ $periode->nama_periode }}</p>
                    </div>
                    @if($statPerBulan->isNotEmpty())
                    <div class="relative h-[350px] w-full">
                        <canvas id="chartBulan"></canvas>
                    </div>
                    @else
                    <div class="h-[350px] flex items-center justify-center text-gray-400 text-sm italic">Belum ada data kegiatan</div>
                    @endif
                </div>
            </div>

            {{-- Tabel Mitra --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-md overflow-hidden mt-6">
                <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
                    <h2 class="text-lg font-bold text-gray-900">Daftar Mitra Tim Ini</h2>
                    <span class="px-3 py-1 bg-blue-50 text-blue-700 text-xs font-bold rounded-full">{{ $mitraTerlibat->count() }} Orang</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="text-left px-6 py-3 text-xs font-bold text-gray-500 uppercase">No</th>
                                <th class="text-left px-6 py-3 text-xs font-bold text-gray-500 uppercase">Nama Mitra</th>
                                <th class="text-left px-6 py-3 text-xs font-bold text-gray-500 uppercase">Posisi</th>
                                <th class="text-center px-6 py-3 text-xs font-bold text-gray-500 uppercase">Kegiatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($mitraTerlibat as $i => $item)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $i + 1 }}</td>
                                <td class="px-6 py-4 font-bold text-gray-900">{{ $item['mitra']->nama ?? '-' }}</td>
                                <td class="px-6 py-4 text-xs text-gray-600">{{ $item['mitra']->posisi ?? '-' }}</td>
                                <td class="px-6 py-4 text-center font-bold text-blue-700">{{ $item['jumlah'] }}x</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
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
@endsection

{{-- SEMUA SCRIPT DIPINDAHKAN KE LUAR SECTION CONTENT --}}
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="{{ asset('js/dashboard-alive.js') }}"></script>
<script>
    function updateClock() {
        const now = new Date();
        const hariArr = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const bulanArr = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        const formatWaktu = `${hariArr[now.getDay()]}, ${now.getDate()} ${bulanArr[now.getMonth()]} ${now.getFullYear()} • ${String(now.getHours()).padStart(2, '0')}:${String(now.getMinutes()).padStart(2, '0')}:${String(now.getSeconds()).padStart(2, '0')} WIB`;
        const clockEl = document.getElementById('live-clock');
        if (clockEl) clockEl.textContent = formatWaktu;
    }

    document.addEventListener('DOMContentLoaded', function() {
        updateClock();
        setInterval(updateClock, 1000);

        // 1. Radar Chart
        @if(isset($radarData) && $radarData->isNotEmpty() && isset($kriteriaAktif) && $kriteriaAktif->isNotEmpty())
        const radarCtx = document.getElementById('chartRadar');
        if(radarCtx) {
            const radarBorders = ['#3b82f6', '#10b981', '#f59e0b', '#8b5cf6', '#ef4444'];
            
            const radarLabels = {!! json_encode($kriteriaAktif->map(fn($k) => $k->kode . ' (' . explode(' ', $k->nama)[0] . ')')) !!};
            
            const radarDatasets = {!! json_encode($radarData->map(function($d) use ($kriteriaAktif) {
                $dataPoint = [];
                foreach($kriteriaAktif as $k) {
                    $val = $d[$k->kode] ?? 0;
                    if ($k->tipe_input === 'otomatis' && $val <= 10) $val = $val * 10;
                    $dataPoint[] = $val;
                }
                return ['label' => $d['nama'], 'data' => $dataPoint];
            })) !!}.map((ds, i) => ({
                ...ds,
                borderColor: radarBorders[i % radarBorders.length],
                backgroundColor: 'rgba(0,0,0,0)',
                borderWidth: 2
            }));

            new Chart(radarCtx, {
                type: 'radar',
                data: {
                    labels: radarLabels,
                    datasets: radarDatasets
                },
                options: { responsive: true, maintainAspectRatio: false, scales: { r: { min: 0, max: 100 } } }
            });
        }
        @endif

        // 2. Bar Chart Keikutsertaan
        @if(isset($statPerBulan) && $statPerBulan->isNotEmpty())
        const ctxBulan = document.getElementById('chartBulan');
        if(ctxBulan) {
            new Chart(ctxBulan, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($statPerBulan->keys()->map(fn($k) => ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'][$k-1])) !!},
                    datasets: [{
                        label: 'Jumlah Penugasan',
                        data: {!! json_encode($statPerBulan->values()) !!},
                        backgroundColor: '#3b82f6',
                        borderRadius: 5
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
            });
        }
        @endif
    });
</script>
@endpush