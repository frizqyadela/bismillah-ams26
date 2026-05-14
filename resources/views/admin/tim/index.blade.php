@extends('layouts.app')

@section('title', 'Data Tim Kerja')
@section('page-title', 'Data Tim Kerja')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Data Tim Kerja</h1>
            <p class="text-gray-500 text-sm mt-1">
                Total {{ \App\Models\Tim::count() }} tim terdaftar 
                @if($periodeAktif)
                    — Menampilkan Ketua Tim Periode: <span class="font-semibold text-[#002b6a]">{{ $periodeAktif->nama_periode }}</span>
                @else
                    — <span class="text-red-500 font-medium">Tidak ada periode aktif</span>
                @endif
            </p>
        </div>
        
        <div class="flex items-center gap-3">
            {{-- Toggle Button Grid/List --}}
            <div class="bg-white border border-gray-200 rounded-lg p-1 flex items-center shadow-sm">
                <button id="btn-grid" onclick="setView('grid')" class="p-1.5 rounded bg-gray-100 text-gray-800 transition focus:outline-none" title="Tampilan Grid">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                </button>
                <button id="btn-list" onclick="setView('list')" class="p-1.5 rounded text-gray-400 hover:text-gray-800 transition focus:outline-none" title="Tampilan List">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>

            <a href="{{ route('admin.tim.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#002b6a] text-white text-sm font-medium hover:bg-[#001f4f] shadow-sm transition">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
                Tambah Tim
            </a>
        </div>
    </div>

    {{-- Form Pencarian & Filter (Desain Baru sesuai Request) --}}
    <div class="bg-white p-3 rounded-xl border border-gray-200 shadow-sm">
        <form method="GET" action="{{ route('admin.tim.index') }}" class="flex flex-col sm:flex-row gap-3">
            {{-- Input Search --}}
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Cari nama tim atau nama ketua tim..." 
                       class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-[#002b6a] focus:ring-1 focus:ring-[#002b6a] transition">
            </div>
            
            {{-- Dropdown Filter & Button --}}
            <div class="flex gap-3">
                <select name="filter" onchange="this.form.submit()" 
                        class="border border-gray-300 rounded-lg text-sm px-4 py-2 bg-white focus:outline-none focus:border-[#002b6a] focus:ring-1 focus:ring-[#002b6a] transition cursor-pointer">
                    <option value="">Semua Status</option>
                    <option value="sudah" {{ request('filter') == 'sudah' ? 'selected' : '' }}>Sudah Ada Ketua</option>
                    <option value="belum" {{ request('filter') == 'belum' ? 'selected' : '' }}>Belum Ada Ketua</option>
                </select>
                <button type="submit" class="px-6 py-2 bg-[#002b6a] hover:bg-[#001f4f] text-white rounded-lg text-sm font-medium transition shadow-sm">
                    Cari
                </button>
                @if(request('search') || request('filter'))
                    <a href="{{ route('admin.tim.index') }}" class="px-4 py-2 border border-gray-300 text-gray-600 rounded-lg text-sm hover:bg-gray-50 transition flex items-center" title="Reset Pencarian">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>
    

    {{-- Alert --}}
    @if(session('success'))
    <div class="flex items-center gap-3 p-4 bg-green-50 border border-green-200 rounded-lg text-green-800 text-sm">
        <svg class="w-5 h-5 text-green-600 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="flex items-center gap-3 p-4 bg-red-50 border border-red-200 rounded-lg text-red-800 text-sm">
        <svg class="w-5 h-5 text-red-600 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
        {!! session('error') !!}
    </div>
    @endif

    {{-- Info: Ketua Tim Belum Assign --}}
    @if($totalBelumKetua > 0)
    <div class="flex items-center gap-3 p-4 bg-yellow-50 border border-yellow-200 rounded-lg text-yellow-800 text-sm">
        <svg class="w-5 h-5 text-yellow-600 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/></svg>
        <span>{{ $totalBelumKetua }} tim belum memiliki ketua tim. Assign ketua tim agar bisa menggunakan sistem.</span>
    </div>
    @endif

    {{-- ========================================== --}}
    {{-- TAMPILAN 1: GRID VIEW (KOTAK-KOTAK)        --}}
    {{-- ========================================== --}}
    <div id="view-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 transition-opacity duration-300">
        @forelse($tim as $t)
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 hover:shadow-md transition">
            <div class="flex items-start justify-between mb-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0"
                         style="background: #EFF6FF;">
                        <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900 text-sm leading-tight">{{ $t->nama_tim }}</h3>
                        <p class="text-xs text-gray-400 mt-0.5">ID: {{ $t->id }}</p>
                    </div>
                </div>
                <div class="flex gap-1">
                    <a href="{{ route('admin.tim.edit', $t) }}"
                       class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Edit">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                    </a>
                    <form action="{{ route('admin.tim.destroy', $t) }}" method="POST"
                          onsubmit="event.preventDefault();amsConfirm({title:'Hapus Tim?',message:'Tim <strong>{{ $t->nama_tim }}</strong> akan dipindahkan ke Tempat Sampah.',type:'danger',confirmText:'Ya, Hapus',onConfirm:()=>this.submit()})">
                        @csrf @method('DELETE')
                        <button type="submit"
                            class="p-1.5 text-red-600 hover:bg-red-50 rounded-lg transition" title="Hapus">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/></svg>
                        </button>
                    </form>
                </div>
            </div>

            {{-- Ketua Tim --}}
            <div class="border-t border-gray-100 pt-3">
                @php $ketua = $t->pimpinan->first()?->user; @endphp
                @if($ketua)
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 bg-[#002b6a] rounded-full flex items-center justify-center flex-shrink-0">
                        <span class="text-white text-xs font-bold">
                            {{ strtoupper(substr($ketua->nama, 0, 1)) }}
                        </span>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-900">{{ $ketua->nama }}</p>
                        <p class="text-xs text-gray-400">Ketua Tim (Aktif)</p>
                    </div>
                </div>
                @else
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 bg-gray-200 rounded-full flex items-center justify-center flex-shrink-0">
                        <svg class="w-3.5 h-3.5 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                    </div>
                    <div>
                        <p class="text-sm text-gray-400 italic">Belum ada ketua @if($periodeAktif) di {{ $periodeAktif->tahun }} @endif</p>
                        <a href="{{ route('admin.tim.edit', $t) }}"
                           class="text-xs text-blue-600 hover:underline">Assign sekarang →</a>
                    </div>
                </div>
                @endif
            </div>
        </div>
        @empty
        <div class="col-span-3 bg-white rounded-xl border border-gray-200 p-12 text-center text-gray-400">
            <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="currentColor" viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
            <p class="font-medium">Data tim tidak ditemukan</p>
            @if(request('search') || request('filter'))
                <p class="text-sm mt-1">Coba ubah kata kunci atau filter pencarian Anda.</p>
            @else
                <p class="text-sm mt-1">Tambah tim kerja untuk memulai.</p>
            @endif
        </div>
        @endforelse
    </div>

    {{-- ========================================== --}}
    {{-- TAMPILAN 2: LIST VIEW (TABEL)              --}}
    {{-- ========================================== --}}
    <div id="view-list" class="hidden bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden transition-opacity duration-300">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-xs text-gray-500 uppercase tracking-wider">
                        <th class="py-3 px-4 font-semibold w-16 text-center">No</th>
                        <th class="py-3 px-4 font-semibold">Tim Kerja</th>
                        <th class="py-3 px-4 font-semibold">Ketua Tim</th>
                        <th class="py-3 px-4 font-semibold w-28 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($tim as $index => $t)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="py-3 px-4 text-center text-sm text-gray-500">{{ $index + 1 }}</td>
                        <td class="py-3 px-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded bg-[#EFF6FF] flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900 text-sm">{{ $t->nama_tim }}</p>
                                    <p class="text-xs text-gray-400">ID: {{ $t->id }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-3 px-4">
                            @php $ketuaList = $t->pimpinan->first()?->user; @endphp
                            @if($ketuaList)
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 bg-[#002b6a] rounded-full flex items-center justify-center flex-shrink-0">
                                        <span class="text-white text-[10px] font-bold">{{ strtoupper(substr($ketuaList->nama, 0, 1)) }}</span>
                                    </div>
                                    <span class="text-sm font-medium text-gray-900">{{ $ketuaList->nama }}</span>
                                </div>
                            @else
                                <div class="flex items-center gap-2">
                                    <span class="text-sm text-gray-400 italic">Belum ada ketua</span>
                                    <a href="{{ route('admin.tim.edit', $t) }}" class="text-xs text-blue-600 hover:underline">Assign →</a>
                                </div>
                            @endif
                        </td>
                        <td class="py-3 px-4">
                            <div class="flex items-center justify-center gap-1">
                                <a href="{{ route('admin.tim.edit', $t) }}"
                                   class="p-1.5 text-blue-600 hover:bg-blue-50 rounded transition" title="Edit">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                                </a>
                                <form action="{{ route('admin.tim.destroy', $t) }}" method="POST"
                                      onsubmit="event.preventDefault();amsConfirm({title:'Hapus Tim?',message:'Tim <strong>{{ $t->nama_tim }}</strong> akan dipindahkan ke Tempat Sampah.',type:'danger',confirmText:'Ya, Hapus',onConfirm:()=>this.submit()})">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-1.5 text-red-600 hover:bg-red-50 rounded transition" title="Hapus">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-8 text-center text-gray-400">
                            <p class="font-medium text-gray-900 text-sm">Data tim tidak ditemukan</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- SCRIPT PENGATUR TOGGLE VIEW --}}
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Cek apakah user sebelumnya memilih grid atau list di browser ini
        const savedView = localStorage.getItem('timViewPreference') || 'grid';
        setView(savedView);
    });

    function setView(viewMode) {
        const gridView = document.getElementById('view-grid');
        const listView = document.getElementById('view-list');
        const btnGrid = document.getElementById('btn-grid');
        const btnList = document.getElementById('btn-list');

        if (viewMode === 'list') {
            // Tampilkan List, Sembunyikan Grid
            gridView.classList.add('hidden');
            listView.classList.remove('hidden');
            
            // Ubah warna tombol aktif
            btnList.classList.add('bg-gray-100', 'text-gray-800');
            btnList.classList.remove('text-gray-400');
            btnGrid.classList.remove('bg-gray-100', 'text-gray-800');
            btnGrid.classList.add('text-gray-400');
            
            // Simpan pilihan
            localStorage.setItem('timViewPreference', 'list');
        } else {
            // Tampilkan Grid, Sembunyikan List
            listView.classList.add('hidden');
            gridView.classList.remove('hidden');
            
            // Ubah warna tombol aktif
            btnGrid.classList.add('bg-gray-100', 'text-gray-800');
            btnGrid.classList.remove('text-gray-400');
            btnList.classList.remove('bg-gray-100', 'text-gray-800');
            btnList.classList.add('text-gray-400');
            
            // Simpan pilihan
            localStorage.setItem('timViewPreference', 'grid');
        }
    }
</script>
@endsection