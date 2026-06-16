@extends('layouts.app')
@section('title', 'Ranking & Laporan')
 
@section('content')
<div class="space-y-6">
 
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Ranking & Laporan</h1>
        <p class="text-gray-500 text-sm mt-1">
            {{-- Sembunyikan tulisan AMS 2027 jika masih Draf --}}
            @if($periode && $periode->status !== 'draft')
                Hasil perhitungan SMART dan ekspor laporan — AMS {{ $periode->tahun }}
            @else
                Hasil perhitungan SMART dan ekspor laporan
            @endif
        </p>
    </div>
 
    @if(session('success'))
    <div class="flex items-center gap-3 p-4 bg-green-50 border border-green-200 rounded-lg text-green-800 text-sm">
        <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
        {{ session('success') }}
    </div>
    @endif
 
    {{-- KONDISI 1: JIKA BELUM ADA PERIODE ATAU MASIH DRAFT --}}
    @if(!$periode || $periode->status === 'draft')
        <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded-lg text-sm flex items-center gap-3">
            <svg class="w-5 h-5 text-yellow-600 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 15v-2h2v2h-2zm0-4V7h2v6h-2z"/></svg>
            <span>Belum ada hasil perhitungan. Periode saat ini masih berstatus <strong>Draf</strong> atau belum dibuat.</span>
        </div>
 
    {{-- KONDISI 2: PERIODE SUDAH AKTIF TAPI BELUM HITUNG SMART --}}
    @elseif($hasil->isEmpty())
        <div class="bg-white rounded-xl border border-gray-200 p-12 text-center text-gray-400">
            <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2z"/></svg>
            <p class="font-medium text-gray-600 text-lg">Belum ada hasil perhitungan</p>
            <p class="text-sm mt-2">Pergi ke halaman Monitoring Nilai dan klik "Hitung SMART"</p>
            <a href="{{ route('admin.monitoring.nilai') }}"
               class="inline-block mt-4 px-5 py-2 bg-[#002b6a] text-white rounded-lg text-sm">
                Ke Monitoring Nilai →
            </a>
        </div>
 
    {{-- KONDISI 3: HASIL SUDAH ADA (TAMPILKAN TOMBOL EKSPOR & TABEL) --}}
    @else
 
    {{-- Tombol ekspor --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
        <h2 class="font-bold text-gray-900 mb-4">📥 Ekspor Laporan</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
 
            <a href="{{ route('admin.laporan.export-nilai', ['periode_id' => $periode->id_periode]) }}"
               class="flex items-center gap-3 p-4 border border-green-200 rounded-xl hover:bg-green-50 transition group">
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:bg-green-200 transition">
                    <svg class="w-5 h-5 text-green-700" fill="currentColor" viewBox="0 0 24 24"><path d="M19 9h-4V3H9v6H5l7 7 7-7zM5 18v2h14v-2H5z"/></svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-gray-900">Nilai Kriteria Kandidat</p>
                    <p class="text-xs text-gray-400">Excel — semua nilai per kandidat</p>
                </div>
            </a>
 
            <a href="{{ route('admin.laporan.export-ranking', ['periode_id' => $periode->id_periode]) }}"
               class="flex items-center gap-3 p-4 border border-blue-200 rounded-xl hover:bg-blue-50 transition group">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:bg-blue-200 transition">
                    <svg class="w-5 h-5 text-blue-700" fill="currentColor" viewBox="0 0 24 24"><path d="M19 9h-4V3H9v6H5l7 7 7-7zM5 18v2h14v-2H5z"/></svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-gray-900">Ranking SMART</p>
                    <p class="text-xs text-gray-400">Excel — ranking lengkap semua finalis</p>
                </div>
            </a>
 
            <a href="{{ route('admin.laporan.export-rekap-tim', ['periode_id' => $periode->id_periode]) }}"
               class="flex items-center gap-3 p-4 border border-purple-200 rounded-xl hover:bg-purple-50 transition group">
                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:bg-purple-200 transition">
                    <svg class="w-5 h-5 text-purple-700" fill="currentColor" viewBox="0 0 24 24"><path d="M19 9h-4V3H9v6H5l7 7 7-7zM5 18v2h14v-2H5z"/></svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-gray-900">Rekap Per Tim</p>
                    <p class="text-xs text-gray-400">Excel — progres tiap tim</p>
                </div>
            </a>
 
            <a href="{{ route('admin.laporan.export-kegiatan', ['periode_id' => $periode->id_periode]) }}"
               class="flex items-center gap-3 p-4 border border-orange-200 rounded-xl hover:bg-orange-50 transition group">
                <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:bg-orange-200 transition">
                    <svg class="w-5 h-5 text-orange-700" fill="currentColor" viewBox="0 0 24 24"><path d="M19 9h-4V3H9v6H5l7 7 7-7zM5 18v2h14v-2H5z"/></svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-gray-900">Kegiatan Mitra</p>
                    <p class="text-xs text-gray-400">Excel — daftar kegiatan tiap mitra</p>
                </div>
            </a>
 
            <a href="{{ route('admin.laporan.export-pdf', ['periode_id' => $periode->id_periode]) }}" target="_blank"
               class="flex items-center gap-3 p-4 border border-red-200 rounded-xl hover:bg-red-50 transition group">
                <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:bg-red-200 transition">
                    <svg class="w-5 h-5 text-red-700" fill="currentColor" viewBox="0 0 24 24"><path d="M19 8H5c-1.66 0-3 1.34-3 3v6h4v4h12v-4h4v-6c0-1.66-1.34-3-3-3zm-3 11H8v-5h8v5zm3-7c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm-1-9H6v4h12V3z"/></svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-gray-900">Laporan Resmi PDF</p>
                    <p class="text-xs text-gray-400">PDF — kop surat + tanda tangan</p>
                </div>
            </a>
 
        </div>
    </div>
 
    {{-- Top 5 Teladan + Tombol Cetak Sertifikat --}}
    @if($teladan->count() > 0)
    <div>
        <div class="flex items-center justify-between mb-3 flex-wrap gap-2">
            <h2 class="text-base font-bold text-gray-900">🏆 Mitra Teladan Terpilih</h2>
            <a href="{{ route('admin.sertifikat.cetak-semua', $periode->id_periode) }}"
               target="_blank"
               class="inline-flex items-center gap-2 px-4 py-2 bg-[#002b6a] text-white text-sm font-semibold rounded-lg hover:bg-blue-800 transition shadow-sm">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 8H5c-1.66 0-3 1.34-3 3v6h4v4h12v-4h4v-6c0-1.66-1.34-3-3-3zm-3 11H8v-5h8v5zm3-7c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm-1-9H6v4h12V3z"/></svg>
                Cetak Semua Sertifikat (5)
            </a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-5 gap-3">
            @foreach($teladan as $t)
            @php 
                $hs = \App\Models\HasilSmart::where('id_periode',$periode->id_periode)->where('kode_mitra',$t->kode_mitra)->first(); 
                $isOverrideCard = false;
                $rankAsliCard = 0;
                if($hs) {
                    $rankAsliCard = $hasil->sortByDesc('nilai_akhir')->values()->search(fn($item) => $item->kode_mitra == $t->kode_mitra) + 1;
                    $isOverrideCard = $rankAsliCard != $t->ranking_final;
                }
            @endphp
            <div class="bg-white rounded-xl border-2 p-4 text-center group/card relative
                {{ $t->ranking_final == 1 ? 'border-yellow-400 bg-yellow-50' :
                   ($t->ranking_final == 2 ? 'border-gray-300' :
                   ($t->ranking_final == 3 ? 'border-orange-300 bg-orange-50' : 'border-gray-200')) }}">
                
                {{-- BADGE OVERRIDE (DENGAN IKON MATA) DI TOP 5 CARD --}}
                @if($isOverrideCard)
                <div class="absolute -top-3 -right-2 flex items-center gap-1 group z-20 cursor-pointer">
                    <div class="bg-purple-100 border border-purple-300 text-purple-700 text-[9px] font-black uppercase px-2 py-0.5 rounded-full shadow-sm flex items-center gap-1">
                        🔄 OVERRIDE
                        <svg class="w-3 h-3 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </div>
                    <div class="absolute right-0 top-full mt-1 w-56 p-3 bg-gray-900/95 backdrop-blur text-white text-xs rounded-lg shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 pointer-events-none text-left font-normal normal-case border border-gray-700">
                        <div class="font-bold text-purple-300 mb-1 text-[10px] uppercase tracking-wide">Alasan Supervisor:</div>
                        {{-- Ambil langsung dari hasil_smart --}}
                        <p class="leading-relaxed whitespace-normal">{{ $hs->catatan_override ?? 'Posisinya disesuaikan secara manual oleh supervisor.' }}</p>
                    </div>
                </div>
                @endif
 
                <div class="text-2xl mb-1">
                    {{ $t->ranking_final == 1 ? '🥇' : ($t->ranking_final == 2 ? '🥈' : ($t->ranking_final == 3 ? '🥉' : '#'.$t->ranking_final)) }}
                </div>
                <p class="text-sm font-bold text-gray-900">{{ $t->mitra->nama }}</p>
                <p class="text-xs text-gray-400 font-mono mt-0.5">{{ $t->mitra->kode_mitra }}</p>
                @if($hs)
                <p class="text-base font-bold text-blue-700 mt-2">{{ round($hs->nilai_akhir, 4) }}</p>
                @endif
                <a href="{{ route('admin.sertifikat.cetak', [$periode->id_periode, $t->kode_mitra]) }}"
                   target="_blank"
                   class="mt-3 flex items-center justify-center gap-1.5 w-full px-2 py-1.5 bg-white border border-gray-200 text-gray-600 text-xs font-medium rounded-lg hover:bg-[#002b6a] hover:text-white hover:border-[#002b6a] transition group-hover/card:shadow-sm">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 8H5c-1.66 0-3 1.34-3 3v6h4v4h12v-4h4v-6c0-1.66-1.34-3-3-3zm-3 11H8v-5h8v5zm3-7c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm-1-9H6v4h12V3z"/></svg>
                    Cetak Sertifikat
                </a>
            </div>
            @endforeach
        </div>
    </div>
    @endif
 
    {{-- Tabel ranking lengkap --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden mt-6">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
            <h2 class="font-bold text-gray-900">Ranking Lengkap</h2>
            <span class="text-sm text-gray-400">{{ $hasil->count() }} kandidat</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-16">Rank</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Nama Mitra</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Tim</th>
                        @foreach($kriteria as $k)
                        <th class="text-center px-3 py-3 text-xs font-semibold text-gray-500 uppercase w-16">{{ $k->kode }}</th>
                        @endforeach
                        <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Nilai Akhir</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($hasil as $h)
                    @php
                        $detail = json_decode($h->detail_raw, true) ?? [];
                        
                        $daftarTim = \App\Models\Usulan::with('tim')
                            ->where('id_periode', $periode->id_periode)
                            ->where('kode_mitra', $h->kode_mitra)
                            ->get()
                            ->pluck('tim.nama_tim')
                            ->filter()
                            ->unique();
                            
                        $isTeladan = $teladan->where('kode_mitra', $h->kode_mitra)->isNotEmpty();
 
                        $rankAsli = $hasil->sortByDesc('nilai_akhir')->values()->search(fn($item) => $item->kode_mitra == $h->kode_mitra) + 1;
                        $isOverride = $rankAsli != $h->ranking;
                        
                        // LANGSUNG AMBIL DARI KOLOM catatan_override DI DATABASE hasil_smart
                        $catatanTabel = $h->catatan_override;
                    @endphp
                    <tr class="hover:bg-gray-50 transition {{ $isTeladan ? 'bg-yellow-50/30' : '' }}">
                        <td class="px-4 py-3 text-center relative">
                            <div class="w-8 h-8 rounded-full mx-auto flex items-center justify-center font-bold text-sm
                                {{ $h->ranking == 1 ? 'bg-yellow-400 text-yellow-900' :
                                   ($h->ranking == 2 ? 'bg-gray-300 text-gray-700' :
                                   ($h->ranking == 3 ? 'bg-orange-300 text-orange-800' :
                                   ($h->ranking <= 5 ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-500'))) }}">
                                {{ $h->ranking }}
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <p class="text-sm font-medium text-gray-900">{{ $h->mitra->nama }}</p>
                                @if($isTeladan)
                                <span class="text-xs bg-yellow-100 text-yellow-700 px-1.5 py-0.5 rounded font-semibold">Teladan</span>
                                @endif
                                
                                {{-- BADGE OVERRIDE (DENGAN IKON MATA & TOOLTIP) --}}
                                @if($isOverride)
                                <div class="relative group cursor-pointer flex items-center ml-1">
                                    <span class="text-[10px] bg-purple-100 border border-purple-200 text-purple-700 px-1.5 py-0.5 rounded font-bold tracking-wide flex items-center gap-1 hover:bg-purple-200 transition">
                                        🔄 Override
                                        <svg class="w-3.5 h-3.5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </span>
                                    
                                    {{-- Tooltip Box yang melayang --}}
                                    <div class="absolute left-1/2 bottom-full mb-2 -translate-x-1/2 w-64 p-3 bg-gray-900/95 backdrop-blur text-white text-xs rounded-lg shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 pointer-events-none text-left border border-gray-700">
                                        <div class="font-bold text-purple-300 mb-1 text-[10px] uppercase tracking-wide">Alasan Supervisor:</div>
                                        {{-- Tampilkan catatan override yang menempel langsung pada user ini --}}
                                        <p class="leading-relaxed whitespace-normal">{{ $catatanTabel ?? 'Posisinya disesuaikan secara manual oleh supervisor.' }}</p>
                                        {{-- Segitiga panah ke bawah --}}
                                        <div class="absolute top-full left-1/2 -translate-x-1/2 border-4 border-transparent border-t-gray-700"></div>
                                    </div>
                                </div>
                                @endif
                            </div>
                            <p class="text-xs text-gray-400 font-mono">{{ $h->mitra->kode_mitra }}</p>
                        </td>
                        
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap gap-1">
                                @forelse($daftarTim as $namaTim)
                                    <span class="inline-block px-2.5 py-1 bg-blue-50 border border-blue-100 text-blue-700 rounded-md text-[10px] font-bold uppercase tracking-wider whitespace-nowrap">
                                        {{ $namaTim }}
                                    </span>
                                @empty
                                    <span class="text-gray-400 italic text-xs">-</span>
                                @endforelse
                            </div>
                        </td>
 
                        @foreach($kriteria as $k)
                        <td class="px-3 py-3 text-center text-sm text-gray-700">{{ $detail[$k->kode] ?? '—' }}</td>
                        @endforeach
                        <td class="px-4 py-3 text-center">
                            <span class="text-base font-bold text-blue-700">{{ round($h->nilai_akhir, 4) }}</span>
                            @if($isOverride)
                                <br><span class="text-[9px] text-gray-400">Rank Asli: #{{ $rankAsli }}</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
 
    @endif
</div>
@endsection