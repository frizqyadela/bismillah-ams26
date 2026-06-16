@extends('layouts.app')
@section('title', 'Ranking SMART')
@section('page-title', 'Ranking SMART')
 
@section('content')
<div class="space-y-6">
 
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Ranking SMART</h1>
            <p class="text-gray-500 text-sm mt-1">
                @if($periode && $periode->status !== 'draft')
                    Hasil perhitungan SMART — AMS {{ $periode->tahun }}
                @else
                    Hasil perhitungan SMART
                @endif
            </p>
        </div>
        
        @if($periode && $periode->status !== 'draft' && $hasil->count() > 0)
        <div class="flex gap-2">
            <a href="{{ route('admin.smart.proses') }}"
               class="px-4 py-2 border border-gray-300 text-gray-600 rounded-lg text-sm hover:bg-gray-50 transition">
                📋 Lihat Proses Perhitungan
            </a>
            <form action="{{ route('admin.smart.hitung') }}" method="POST"
                onsubmit="event.preventDefault();amsConfirm({
                    title:'Hitung Ulang SMART?',
                    message:'Data ranking lama akan ditimpa dengan hasil perhitungan baru.<br><br><strong style=\'color:#dc2626\'>PERINGATAN: Jika Supervisor sedang membuat draf Override, draf tersebut akan HILANG dan tereset ke perhitungan awal!</strong>',
                    type:'warning',
                    confirmText:'Ya, Tetap Hitung Ulang',
                    cancelText:'Batal',
                    onConfirm:()=>this.submit()
                })">
                @csrf
                <button type="submit"
                    class="px-4 py-2 border border-blue-300 text-blue-600 rounded-lg text-sm font-bold hover:bg-red-50 hover:text-red-600 hover:border-red-300 transition">
                    🔄 Hitung Ulang
                </button>
            </form>
        </div>
        @endif
    </div>
 
    @if(!$periode || $periode->status === 'draft')
        <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded-lg text-sm flex items-center gap-3">
            <svg class="w-5 h-5 text-yellow-600 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 15v-2h2v2h-2zm0-4V7h2v6h-2z"/></svg>
            <span>Belum ada periode aktif. <a href="{{ route('admin.periode.index') }}" class="underline font-semibold hover:text-yellow-900">Buat atau aktifkan periode terlebih dahulu</a>.</span>
        </div>
 
    @elseif($hasil->isEmpty())
        <div class="bg-white rounded-xl border border-gray-200 p-12 text-center text-gray-400">
            <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
            <p class="font-medium text-gray-600 text-lg">Belum ada hasil perhitungan</p>
            <p class="text-sm mt-2">Pergi ke halaman Monitoring Nilai dan klik "Hitung SMART" setelah semua nilai terisi</p>
            <a href="{{ route('admin.monitoring.nilai') }}"
               class="inline-block mt-4 px-5 py-2 bg-[#002b6a] text-white rounded-lg text-sm font-medium">
                Ke Monitoring Nilai →
            </a>
        </div>
 
    @else
 
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 flex items-center gap-3">
            <svg class="w-5 h-5 text-blue-600 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>
            <p class="text-blue-800 text-sm">
                Perhitungan terakhir: <strong>{{ $hasil->first()?->updated_at?->format('d M Y, H:i') }}</strong>
                — {{ $hasil->count() }} kandidat diranking
            </p>
        </div>
 
        <div>
            <h2 class="text-base font-bold text-gray-900 mb-3">🏆 Top 5 Kandidat</h2>
            <div class="grid grid-cols-1 sm:grid-cols-5 gap-3">
                @foreach($hasil->take(5) as $h)
                <div class="bg-white rounded-xl border-2 p-4 text-center
                    {{ $h->ranking == 1 ? 'border-yellow-400 bg-yellow-50' :
                       ($h->ranking == 2 ? 'border-gray-300 bg-gray-50' :
                       ($h->ranking == 3 ? 'border-orange-300 bg-orange-50' :
                       'border-gray-200')) }}">
                    <div class="text-2xl mb-1">
                        {{ $h->ranking == 1 ? '🥇' : ($h->ranking == 2 ? '🥈' : ($h->ranking == 3 ? '🥉' : '#'.$h->ranking)) }}
                    </div>
                    <p class="text-sm font-bold text-gray-900">{{ $h->mitra->nama ?? 'Mitra Tidak Ditemukan' }}</p>
                    <p class="text-xs text-gray-400 font-mono mt-0.5">{{ $h->mitra->kode_mitra ?? '-' }}</p>
                    @if($pernahMenang->contains($h->kode_mitra))
                    <span class="inline-block mt-1 text-xs font-semibold bg-amber-100 text-amber-700 border border-amber-300 px-1.5 py-0.5 rounded-full">
                        ⭐ Pernah Menang
                    </span>
                    @endif
                    <p class="text-lg font-bold text-blue-700 mt-2">{{ round($h->nilai_akhir, 4) }}</p>
                </div>
                @endforeach
            </div>
        </div>
 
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
                            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Justifikasi</th> {{-- Tambahan: Header Justifikasi --}}
                            @foreach($kriteria as $k)
                            <th class="text-center px-3 py-3 text-xs font-semibold text-gray-500 uppercase w-16">
                                {{ $k->kode }}
                            </th>
                            @endforeach
                            <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Nilai Akhir</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($hasil as $h)
                        @php
                            $detail = json_decode($h->detail_raw, true) ?? [];
                        @endphp
                        <tr class="hover:bg-gray-50 transition {{ $h->ranking <= 5 ? 'bg-yellow-50/30' : '' }}">
                            <td class="px-4 py-3 text-center">
                                <div class="w-8 h-8 rounded-full mx-auto flex items-center justify-center font-bold text-sm
                                    {{ $h->ranking == 1 ? 'bg-yellow-400 text-yellow-900' :
                                       ($h->ranking == 2 ? 'bg-gray-300 text-gray-700' :
                                       ($h->ranking == 3 ? 'bg-orange-300 text-orange-800' :
                                       ($h->ranking <= 5 ? 'bg-blue-100 text-blue-700' :
                                       'bg-gray-100 text-gray-500'))) }}">
                                    {{ $h->ranking }}
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <p class="text-sm font-medium text-gray-900">{{ $h->mitra->nama ?? 'Mitra Tidak Ditemukan' }}</p>
                                <p class="text-xs text-gray-400 font-mono">{{ $h->mitra->kode_mitra ?? '-' }}</p>
                                @if($pernahMenang->contains($h->kode_mitra))
                                <span class="inline-block mt-0.5 text-xs font-semibold bg-amber-100 text-amber-700 border border-amber-300 px-1.5 py-0.5 rounded-full">
                                    ⭐ Pernah Menang
                                </span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap gap-1">
                                    @php
                                        $daftarTim = $timMap[$h->kode_mitra] ?? [];
                                    @endphp
                                    @forelse($daftarTim as $namaTim)
                                        <span class="inline-block px-2.5 py-1 bg-blue-50 border border-blue-100 text-blue-700 rounded-md text-[10px] font-bold uppercase tracking-wider whitespace-nowrap">
                                            {{ $namaTim }}
                                        </span>
                                    @empty
                                        <span class="text-gray-400 italic text-xs">-</span>
                                    @endforelse
                                </div>
                            </td>
                            {{-- Tambahan: Kolom Justifikasi --}}
                            <td class="px-4 py-3">
                                @php
                                    $alasanUsulan = \App\Models\Usulan::where('kode_mitra', $h->kode_mitra)
                                                    ->where('id_periode', $periode->id_periode)
                                                    ->whereNotNull('alasan_pengusulan')
                                                    ->first();
                                @endphp
 
                                @if($alasanUsulan)
                                    <div class="group relative flex items-center gap-1 cursor-help">
                                        <svg class="w-4 h-4 text-amber-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"/>
                                        </svg>
                                        <span class="text-[10px] text-amber-700 font-bold bg-amber-50 px-1.5 py-0.5 rounded border border-amber-200 uppercase tracking-tighter">
                                            Lihat Alasan
                                        </span>
                                        
                                        {{-- Tooltip Alasan --}}
                                        <div class="absolute bottom-full left-0 mb-2 hidden group-hover:block w-64 p-3 bg-gray-800 text-white text-[11px] rounded-lg shadow-xl z-50 leading-relaxed">
                                            <p class="font-bold border-b border-gray-600 pb-1 mb-1 text-amber-400 italic">Justifikasi Ketua Tim:</p>
                                            "{{ $alasanUsulan->alasan_pengusulan }}"
                                        </div>
                                    </div>
                                @else
                                    <span class="text-gray-400 text-xs">-</span>
                                @endif
                            </td>
                            @foreach($kriteria as $k)
                            <td class="px-3 py-3 text-center text-sm text-gray-700">
                                {{ $detail[$k->kode] ?? '—' }}
                            </td>
                            @endforeach
                            <td class="px-4 py-3 text-center">
                                <span class="text-base font-bold text-blue-700">
                                    {{ round($h->nilai_akhir, 4) }}
                                </span>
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