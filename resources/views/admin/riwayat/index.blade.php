@extends('layouts.app')
@section('title', 'Riwayat Pemilihan AMS')
@section('page-title', 'Riwayat Pemilihan')
 
@section('content')
<div class="space-y-6">
 
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Riwayat Pemilihan AMS</h1>
        <p class="text-gray-500 text-sm mt-1">Arsip mitra teladan terpilih tiap tahun</p>
    </div>
 
    {{-- Filter Periode --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
        <form method="GET" action="{{ route('admin.riwayat.index') }}" class="flex flex-wrap gap-3 items-center">
            <label class="text-sm font-medium text-gray-700">Filter Periode:</label>
            <select name="periode_id"
                class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">Semua Periode</option>
                @foreach($periodeList as $p)
                <option value="{{ $p->id_periode }}" {{ $periodeDipilih == $p->id_periode ? 'selected' : '' }}>
                    {{ $p->nama_periode ?: 'AMS ' . $p->tahun }}
                </option>
                @endforeach
            </select>
            <button type="submit"
                class="px-4 py-2 bg-[#002b6a] text-white rounded-lg text-sm font-medium hover:bg-[#001f4f] transition">
                Tampilkan
            </button>
            @if($periodeDipilih)
            <a href="{{ route('admin.riwayat.index') }}"
               class="px-4 py-2 border border-gray-300 text-gray-600 rounded-lg text-sm hover:bg-gray-50 transition">
                Reset
            </a>
            @endif
        </form>
    </div>
 
    {{-- Konten riwayat --}}
    @forelse($riwayat as $id => $data)
    @php $periode = $data['periode']; $teladan = $data['teladan']; @endphp
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between bg-[#002b6a]">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M19 5h-2V3H7v2H5c-1.1 0-2 .9-2 2v1c0 2.55 1.92 4.63 4.39 4.94A5.01 5.01 0 0011 15.9V18H9v2h6v-2h-2v-2.1a5.01 5.01 0 003.61-2.96C19.08 12.63 21 10.55 21 8V7c0-1.1-.9-2-2-2z"/></svg>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-white">{{ $periode->nama_periode ?: 'Anugrah Mitra Statistik ' . $periode->tahun }}</h2>
                    <p class="text-blue-200 text-xs">{{ $teladan->count() }} mitra teladan terpilih</p>
                </div>
            </div>
            @if($teladan->first()?->confirmed_at)
            <div class="flex items-center gap-3">
                <p class="text-blue-200 text-xs hidden sm:block">
                    Dikonfirmasi: {{ \Carbon\Carbon::parse($teladan->first()->confirmed_at)->format('d M Y') }}
                </p>
                {{-- Tombol Cetak Laporan --}}
                <a href="{{ route('admin.riwayat.cetak', $periode->id_periode) }}" target="_blank"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/20 hover:bg-white/30 text-white text-xs font-semibold rounded-lg transition border border-white/30">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 8H5c-1.66 0-3 1.34-3 3v6h4v4h12v-4h4v-6c0-1.66-1.34-3-3-3zm-3 11H8v-5h8v5zm3-7c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm-1-9H6v4h12V3z"/></svg>
                    Cetak Laporan
                </a>
 
                {{-- Tombol Detail & Sertifikat (Menggunakan Ikon Mata) --}}
                <a href="{{ route('admin.laporan.arsip', $periode->id_periode) }}" 
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/20 hover:bg-white/30 text-white text-xs font-semibold rounded-lg transition border border-white/30">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    Detail & Sertifikat
                </a>
            </div>
            @endif
        </div>
 
        <div class="divide-y divide-gray-100">
            @foreach($teladan as $t)
            <div class="flex items-center gap-4 px-6 py-4 hover:bg-gray-50 transition">
                <div class="flex-shrink-0 w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm
                    {{ $t->ranking_final === 1 ? 'bg-yellow-400 text-yellow-900' :
                       ($t->ranking_final === 2 ? 'bg-gray-300 text-gray-700' :
                       ($t->ranking_final === 3 ? 'bg-orange-300 text-orange-800' :
                       'bg-blue-100 text-blue-700')) }}">
                    {{ $t->ranking_final }}
                </div>
                <div class="flex-1">
                    <p class="font-semibold text-gray-900">{{ $t->mitra->nama }}</p>
                    <p class="text-xs text-gray-400 font-mono">{{ $t->mitra->kode_mitra ?? '-' }}</p>
                </div>
                @php
                    $hasilSmart = \App\Models\HasilSmart::where('id_periode', $periode->id_periode)
                                                        ->where('kode_mitra', $t->kode_mitra)
                                                        ->first();
                @endphp
                @if($hasilSmart)
                <div class="text-right">
                    <p class="text-sm font-bold text-blue-700">{{ round($hasilSmart->nilai_akhir, 4) }}</p>
                    <p class="text-xs text-gray-400">Nilai Akhir</p>
                </div>
                @endif
                @if($t->catatan)
                <span class="px-2 py-1 text-xs bg-orange-100 text-orange-700 rounded-full">
                    Override: {{ $t->catatan }}
                </span>
                @endif
            </div>
            @endforeach
        </div>
 
        @if($teladan->first()?->konfirmator)
        <div class="px-6 py-3 bg-gray-50 border-t border-gray-200 text-xs text-gray-500">
            Dikonfirmasi oleh: <span class="font-medium text-gray-700">{{ $teladan->first()->konfirmator->nama }}</span>
        </div>
        @endif
    </div>
    @empty
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-12 text-center text-gray-400">
        <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="currentColor" viewBox="0 0 24 24"><path d="M19 5h-2V3H7v2H5c-1.1 0-2 .9-2 2v1c0 2.55 1.92 4.63 4.39 4.94A5.01 5.01 0 0011 15.9V18H9v2h6v-2h-2v-2.1a5.01 5.01 0 003.61-2.96C19.08 12.63 21 10.55 21 8V7c0-1.1-.9-2-2-2z"/></svg>
        <p class="font-medium text-gray-600 text-lg">Belum ada riwayat pemilihan</p>
        <p class="text-sm mt-2">Riwayat akan muncul setelah Kepala BPS mengkonfirmasi mitra teladan</p>
    </div>
    @endforelse
 
</div>
@endsection