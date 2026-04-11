@extends('layouts.ketua')
@section('title', 'Dashboard Ketua Tim')

@section('content')
<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-900">Dashboard Ketua Tim</h1>
        <p class="text-gray-500 text-sm mt-1">
            Selamat datang, <span class="font-semibold">{{ Auth::user()->nama }}</span>
            @if($tim) — <span class="text-blue-700 font-semibold">{{ $tim->nama_tim }}</span> @endif
        </p>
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

    {{-- ═══ STAT CARDS ══════════════════════════════════════════ --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
            <p class="text-xs text-gray-500 mb-1">Mitra Digunakan</p>
            <p class="text-3xl font-bold text-gray-900">{{ $totalMitra }}</p>
            <p class="text-xs text-gray-400 mt-1">periode {{ $periode->tahun }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
            <p class="text-xs text-gray-500 mb-1">Kegiatan Survei</p>
            <p class="text-3xl font-bold text-blue-700">{{ $totalKegiatan }}</p>
            <p class="text-xs text-gray-400 mt-1">di-assign ke tim ini</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
            <p class="text-xs text-gray-500 mb-1">Kandidat Diusulkan</p>
            <p class="text-3xl font-bold {{ $usulanDikunci ? 'text-green-600' : 'text-orange-500' }}">{{ $totalUsulan }}/5</p>
            <p class="text-xs mt-1 {{ $usulanDikunci ? 'text-green-500' : 'text-orange-400' }}">
                {{ $usulanDikunci ? 'Dikunci ✓' : ($totalUsulan == 5 ? 'Belum disubmit' : 'Belum lengkap') }}
            </p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
            <p class="text-xs text-gray-500 mb-1">Nilai Terisi</p>
            <p class="text-3xl font-bold {{ $totalNilai == 5 ? 'text-green-600' : 'text-gray-700' }}">{{ $totalNilai }}/5</p>
            <p class="text-xs mt-1 {{ $totalNilai == 5 ? 'text-green-500' : 'text-gray-400' }}">
                {{ $totalNilai == 5 ? 'Selesai ✓' : 'Belum semua' }}
            </p>
        </div>
    </div>

    {{-- ═══ FASE AKTIF ═══════════════════════════════════════════ --}}
    @if($faseAktif)
    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 flex items-center gap-3">
        <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold flex-shrink-0">
            {{ $faseAktif->fase }}
        </div>
        <div>
            <p class="font-semibold text-blue-900">
                Fase {{ $faseAktif->fase }} sedang berlangsung
                @if($faseAktif->fase == '2') — Pencatatan Kegiatan Mitra @endif
                @if($faseAktif->fase == '3') — Pengusulan Kandidat @endif
                @if($faseAktif->fase == '4') — Input Nilai @endif
            </p>
            <p class="text-sm text-blue-700">Ditutup: {{ \Carbon\Carbon::parse($faseAktif->tanggal_tutup)->format('d M Y') }}</p>
        </div>
    </div>
    @endif

    {{-- ═══ PANDUAN LANGKAH (DIPINDAH KE SINI) ════════════════════ --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
        <h2 class="text-base font-bold text-gray-900 mb-4">Panduan Penggunaan</h2>
        <div class="space-y-3">
            @php
                $langkah = [
                    ['no'=>1, 'judul'=>'Tandai Keikutsertaan Mitra', 'desc'=>'Pilih kegiatan survei dan centang mitra yang ikut.', 'route'=>'ketua-tim.kegiatan', 'done'=> $totalMitra > 0],
                    ['no'=>2, 'judul'=>'Usulkan 5 Kandidat Terbaik', 'desc'=>'Pilih 5 mitra terbaik dari daftar mitra timmu.', 'route'=>'ketua-tim.usulan', 'done'=> $usulanDikunci || $totalUsulan == 5],
                    ['no'=>3, 'judul'=>'Input Nilai C1, C2, C3', 'desc'=>'Berikan nilai untuk 5 kandidat yang diusulkan.', 'route'=>'ketua-tim.nilai', 'done'=> $totalNilai == 5],
                ];
            @endphp
            @foreach($langkah as $l)
            <div class="flex items-center gap-4 p-3 rounded-lg {{ $l['done'] ? 'bg-green-50' : 'bg-gray-50' }}">
                <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 font-bold text-sm
                    {{ $l['done'] ? 'bg-green-500 text-white' : 'bg-gray-300 text-gray-600' }}">
                    {{ $l['done'] ? '✓' : $l['no'] }}
                </div>
                <div class="flex-1">
                    <p class="text-sm font-medium {{ $l['done'] ? 'text-green-800' : 'text-gray-800' }}">{{ $l['judul'] }}</p>
                    <p class="text-xs text-gray-500">{{ $l['desc'] }}</p>
                </div>
                <a href="{{ route($l['route']) }}"
                   class="px-3 py-1.5 text-xs rounded-lg font-medium transition
                   {{ $l['done'] ? 'border border-green-300 text-green-700 hover:bg-green-100' : 'bg-[#002b6a] text-white hover:bg-[#001f4f]' }}">
                    {{ $l['done'] ? 'Lihat' : 'Mulai' }}
                </a>
            </div>
            @endforeach
        </div>
    </div>

    @if($totalMitra > 0)
    {{-- ═══ GRAFIK ROW 1: Kegiatan per bulan + Top Mitra ════════ --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

        {{-- Grafik 1: Keikutsertaan Mitra per Bulan --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
            <h2 class="text-sm font-bold text-gray-700 mb-1">Keikutsertaan Mitra per Bulan</h2>
            <p class="text-xs text-gray-400 mb-4">Total penugasan mitra tiap bulan di periode {{ $periode->tahun }}</p>
            @php
            $namaBulan = ['','Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
            $maxVal = $statPerBulan->max() ?: 1;
            @endphp
            @if($statPerBulan->isEmpty())
                <p class="text-sm text-gray-400 text-center py-8">Belum ada data</p>
            @else
            <div class="space-y-2">
                @foreach($statPerBulan as $bulan => $jumlah)
                <div class="flex items-center gap-3">
                    <span class="text-xs text-gray-500 w-8 text-right flex-shrink-0">{{ $namaBulan[$bulan] }}</span>
                    <div class="flex-1 bg-gray-100 rounded-full h-6 relative overflow-hidden">
                        <div class="h-full bg-blue-500 rounded-full flex items-center justify-end pr-2 transition-all"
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
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
            <h2 class="text-sm font-bold text-gray-700 mb-1">Top Mitra Paling Aktif</h2>
            <p class="text-xs text-gray-400 mb-4">Mitra dengan keikutsertaan terbanyak di tim ini</p>
            @php $maxTop = $topMitra->max('jumlah') ?: 1; @endphp
            @if($topMitra->isEmpty())
                <p class="text-sm text-gray-400 text-center py-8">Belum ada data</p>
            @else
            <div class="space-y-2">
                @foreach($topMitra as $i => $item)
                <div class="flex items-center gap-3">
                    <span class="text-xs font-bold w-5 flex-shrink-0
                        {{ $i == 0 ? 'text-yellow-500' : ($i == 1 ? 'text-gray-400' : ($i == 2 ? 'text-orange-400' : 'text-gray-300')) }}">
                        #{{ $i+1 }}
                    </span>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-medium text-gray-800 truncate">{{ $item['nama'] }}</p>
                        <div class="mt-0.5 bg-gray-100 rounded-full h-2">
                            <div class="h-full rounded-full {{ $i == 0 ? 'bg-yellow-400' : 'bg-indigo-400' }}"
                                 style="width: {{ round(($item['jumlah'] / $maxTop) * 100) }}%"></div>
                        </div>
                    </div>
                    <span class="text-xs font-bold text-gray-600 flex-shrink-0">{{ $item['jumlah'] }}x</span>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>

    {{-- ═══ TABEL MITRA TERLIBAT ══════════════════════════════════ --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <div>
                <h2 class="text-sm font-bold text-gray-700">Daftar Mitra Tim Ini</h2>
                <p class="text-xs text-gray-400 mt-0.5">Diurutkan dari yang paling sering ditugaskan</p>
            </div>
            <span class="px-3 py-1 bg-blue-50 text-blue-700 text-xs font-semibold rounded-full">{{ $mitraTerlibat->count() }} mitra</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100">
                        <th class="text-left px-4 py-2.5 text-xs font-semibold text-gray-500 uppercase">No</th>
                        <th class="text-left px-4 py-2.5 text-xs font-semibold text-gray-500 uppercase">Nama Mitra</th>
                        <th class="text-left px-4 py-2.5 text-xs font-semibold text-gray-500 uppercase">Posisi</th>
                        <th class="text-left px-4 py-2.5 text-xs font-semibold text-gray-500 uppercase">Status</th>
                        <th class="text-center px-4 py-2.5 text-xs font-semibold text-gray-500 uppercase">Kegiatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($mitraTerlibat as $i => $item)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-xs text-gray-400">{{ $i + 1 }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                @if($i < 3)
                                <span class="text-base">{{ $i == 0 ? '🥇' : ($i == 1 ? '🥈' : '🥉') }}</span>
                                @else
                                <div class="w-6 h-6 bg-gray-100 rounded-full flex items-center justify-center text-gray-500 text-xs font-bold">
                                    {{ strtoupper(substr($item['mitra']->nama ?? '-', 0, 1)) }}
                                </div>
                                @endif
                                <span class="text-sm font-medium text-gray-900">{{ $item['mitra']->nama ?? '-' }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-xs text-gray-500">{{ $item['mitra']->posisi ?? '-' }}</td>
                        <td class="px-4 py-3">
                            @if($item['mitra']->status_aktif)
                            <span class="px-2 py-0.5 bg-green-100 text-green-700 text-xs font-semibold rounded-full">Aktif</span>
                            @else
                            <span class="px-2 py-0.5 bg-gray-100 text-gray-500 text-xs font-semibold rounded-full">Tidak Aktif</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full text-xs font-bold
                                {{ $item['jumlah'] >= 5 ? 'bg-green-100 text-green-700' : ($item['jumlah'] >= 3 ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-600') }}">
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
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-8 text-center text-gray-400">
        <svg class="w-12 h-12 mx-auto mb-3 text-gray-200" fill="currentColor" viewBox="0 0 24 24"><path d="M9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z"/></svg>
        <p class="font-medium text-gray-500">Belum ada data mitra</p>
        <p class="text-sm mt-1">Tandai keikutsertaan mitra di halaman kegiatan untuk melihat statistik.</p>
        <a href="{{ route('ketua-tim.kegiatan') }}" class="inline-flex items-center gap-2 mt-4 px-4 py-2 bg-[#002b6a] text-white rounded-lg text-sm font-medium hover:bg-[#001f4f] transition">
            Tandai Mitra Sekarang
        </a>
    </div>
    @endif

    @endif
</div>
@endsection