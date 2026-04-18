@extends('layouts.app')
@section('title', 'Data Kegiatan Survei')
@section('page-title', 'Data Kegiatan Survei')

@section('content')
<div class="space-y-6">

    @php
    $namaBulan = ['','Januari','Februari','Maret','April','Mei','Juni',
                  'Juli','Agustus','September','Oktober','November','Desember'];
    @endphp

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Data Kegiatan Survei</h1>
            <p class="text-gray-500 text-sm mt-1">
                {{-- Hanya tampilkan tahun dan jumlah jika periode sudah AKTIF atau SELESAI --}}
                @if($periode && $periode->status !== 'draft')
                    Periode: {{ $periode->tahun }} — {{ $kegiatan->total() }} kegiatan
                @else
                    Belum ada periode aktif
                @endif
            </p>
        </div>
        
        {{-- TOMBOL TAMBAH HANYA MUNCUL JIKA BUKAN DRAFT --}}
        @if($periode && $periode->status !== 'draft')
            @if($periode->status === 'selesai')
                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-gray-100 text-gray-400 text-sm font-medium cursor-not-allowed border border-gray-200"
                      title="Periode sudah ditutup">
                    🔒 Periode Selesai
                </span>
            @elseif($smartDihitung ?? false)
                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-gray-100 text-gray-400 text-sm font-medium cursor-not-allowed border border-gray-200"
                      title="Tidak dapat ditambah karena perhitungan SMART sudah dilakukan">
                    🔒 Tambah Kegiatan
                </span>
            @else
                <a href="{{ route('admin.kegiatan.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#002b6a] text-white text-sm font-medium hover:bg-[#001f4f] transition">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
                    Tambah Kegiatan
                </a>
            @endif
        @endif
    </div>

    @if(session('success'))
    <div class="flex items-center gap-3 p-4 bg-green-50 border border-green-200 rounded-lg text-green-800 text-sm">
        <svg class="w-5 h-5 text-green-600 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="flex items-center gap-3 p-4 bg-red-50 border border-red-200 rounded-lg text-red-800 text-sm">
        <svg class="w-5 h-5 text-red-600 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
        {{ session('error') }}
    </div>
    @endif

    {{-- KOTAK PERINGATAN KUNING: JIKA BELUM ADA PERIODE ATAU MASIH DRAFT --}}
    @if(!$periode || $periode->status === 'draft')
        <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded-lg text-sm flex items-center gap-3">
            <svg class="w-5 h-5 text-yellow-600 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 15v-2h2v2h-2zm0-4V7h2v6h-2z"/></svg>
            <span>Belum ada periode aktif. <a href="{{ route('admin.periode.index') }}" class="underline font-semibold hover:text-yellow-900">Buat atau aktifkan periode terlebih dahulu</a>.</span>
        </div>

    {{-- JIKA PERIODE SUDAH AKTIF ATAU SELESAI (TAMPILKAN TABEL) --}}
    @else

        @if($smartDihitung ?? false)
        <div class="flex items-center gap-3 p-4 bg-amber-50 border border-amber-200 rounded-lg text-amber-800 text-sm mb-4">
            <svg class="w-5 h-5 text-amber-600 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/></svg>
            <span>Perhitungan SMART sudah dilakukan. Jadwal kegiatan <strong>tidak dapat diubah</strong>.</span>
        </div>
        @endif

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
            <form method="GET" action="{{ route('admin.kegiatan.index') }}" class="flex gap-3">
                <div class="flex-1 relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M15.5 14h-.79l-.28-.27A6.471 6.471 0 0 0 16 9.5 6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari nama kegiatan..."
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <button type="submit" class="px-4 py-2 bg-[#002b6a] text-white rounded-lg text-sm font-medium">Cari</button>
                @if(request('search'))
                <a href="{{ route('admin.kegiatan.index') }}" class="px-4 py-2 border border-gray-300 text-gray-600 rounded-lg text-sm">Reset</a>
                @endif
            </form>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden mt-4">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">No</th>
                            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Nama Kegiatan</th>
                            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Bulan</th>
                            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Assigned Tim</th>
                            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Mitra Terlibat</th>
                            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($kegiatan as $index => $k)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3 text-sm text-gray-500">
                                {{ ($kegiatan->currentPage() - 1) * $kegiatan->perPage() + $index + 1 }}
                            </td>
                            <td class="px-4 py-3">
                                <p class="text-sm font-medium text-gray-900">{{ $k->nama_kegiatan }}</p>
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 bg-blue-50 text-blue-700 text-xs font-semibold rounded-full">
                                    {{ $namaBulan[$k->bulan] }} {{ $k->tahun_kegiatan }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                @if($k->tim->isEmpty())
                                    <span class="inline-flex items-center gap-1 px-2 py-1 bg-yellow-50 text-yellow-700 text-xs font-semibold rounded-full">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/></svg>
                                        Belum di-assign
                                    </span>
                                @else
                                    <div class="flex flex-wrap gap-1">
                                        @foreach($k->tim as $t)
                                        <span class="px-2 py-0.5 bg-indigo-50 text-indigo-700 text-xs font-semibold rounded-full">
                                            {{ $t->nama_tim }}
                                        </span>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <span class="text-sm font-semibold text-gray-900">{{ $k->kegiatanMitra()->count() }}</span>
                                <span class="text-xs text-gray-400 ml-1">mitra</span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-1">
                                    @if(($smartDihitung ?? false) || $periode->status === 'selesai')
                                    <span class="p-1.5 text-gray-300 cursor-not-allowed rounded-lg" title="Aksi dikunci">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                                    </span>
                                    <span class="p-1.5 text-gray-300 cursor-not-allowed rounded-lg" title="Aksi dikunci">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/></svg>
                                    </span>
                                    @else
                                    <a href="{{ route('admin.kegiatan.edit', $k) }}"
                                       class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Edit">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                                    </a>
                                    <form action="{{ route('admin.kegiatan.destroy', $k) }}" method="POST"
                                          onsubmit="event.preventDefault();amsConfirm({title:'Hapus Kegiatan?',message:'Data kegiatan ini akan dihapus permanen.',type:'danger',confirmText:'Ya, Hapus',onConfirm:()=>this.submit()})">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-1.5 text-red-600 hover:bg-red-50 rounded-lg transition" title="Hapus">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/></svg>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-gray-400">
                                <p class="font-medium">Belum ada kegiatan survei</p>
                                <p class="text-sm mt-1">Tambah kegiatan survei untuk memulai pencatatan mitra</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($kegiatan->hasPages())
            <div class="px-4 py-3 border-t border-gray-200">{{ $kegiatan->links() }}</div>
            @endif
        </div>
    @endif
</div>
@endsection