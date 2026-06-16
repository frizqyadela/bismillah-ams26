@extends('layouts.keuangan')
@section('title', 'Input Nilai C5')

@section('content')
<div class="space-y-6">

@if(!$periode)
<div class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg text-yellow-800 text-sm">
    Belum ada periode aktif.
</div>

@elseif($faseStatus === 'belum')
<div class="flex flex-col items-center justify-center py-20 text-center">
    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
        <svg class="w-8 h-8 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2z"/></svg>
    </div>
    <h2 class="text-xl font-bold text-gray-700">Fase Input Nilai Belum Dibuka</h2>
    <p class="text-gray-500 text-sm mt-2">
        @if($fase4)
        Akan dibuka pada <span class="font-semibold">{{ \Carbon\Carbon::parse($fase4->tanggal_buka)->translatedFormat('d F Y') }}</span>
        @else
        Jadwal fase 4 belum diatur oleh admin.
        @endif
    </p>
</div>

@else
{{-- TAMPILAN JIKA FASE AKTIF ATAU SELESAI --}}
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Input Nilai Administrasi</h1>
        <p class="text-gray-500 text-sm mt-1 italic">
            "Responsivitas Penandatanganan Dokumen (BAST/Translog)" — AMS {{ $periode->tahun }}
        </p>
    </div>
    <div class="flex flex-col items-end">
        <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-bold uppercase tracking-wider">
            Fase: Input Nilai Keuangan
        </span>
        @if($fase4)
        <p class="text-[11px] text-gray-400 mt-1">Batas: {{ \Carbon\Carbon::parse($fase4->tanggal_tutup)->translatedFormat('d M Y') }}</p>
        @endif
    </div>
    </div>
</div>

@php
    $kriteriaAdmin = $kriteria->where('tipe_input', 'manual_keuangan');
@endphp

@if($kandidat->isNotEmpty() && !$isLocked)
<div class="flex flex-wrap gap-3 my-4">
    <a href="{{ route('tim-keuangan.penilaian.template') }}" class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-semibold hover:bg-green-700 transition shadow-sm flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
        Download Template Excel
    </a>
    <button type="button" onclick="document.getElementById('importModal').classList.remove('hidden')" class="px-4 py-2 bg-amber-500 text-white rounded-lg text-sm font-semibold hover:bg-amber-600 transition shadow-sm flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
        Import Excel
    </button>
</div>
@endif

{{-- ALERT JIKA SUDAH DIKUNCI SMART --}}
@if($isLocked)
<div class="flex items-center gap-3 p-4 bg-amber-50 border border-amber-200 rounded-xl text-amber-800 shadow-sm">
    <div class="w-10 h-10 bg-amber-100 rounded-full flex items-center justify-center flex-shrink-0">
        <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
        </svg>
    </div>
    <div>
        <p class="font-bold">Penilaian Dikunci!</p>
        <p class="text-sm opacity-90">Perhitungan SMART sudah dilakukan oleh Admin. Data nilai C5 untuk periode {{ $periode->tahun }} sudah permanen dan tidak dapat diubah lagi.</p>
    </div>
</div>
@endif

@if(session('success'))
<div class="p-4 bg-green-50 border border-green-200 rounded-lg text-green-800 text-sm flex items-center gap-2">
    <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="p-4 bg-red-50 border border-red-200 rounded-lg text-red-800 text-sm flex items-center gap-2">
    <svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
    {{ session('error') }}
</div>
@endif

@if(session('error_import'))
<div class="p-4 bg-red-50 border border-red-200 rounded-lg text-red-800 text-sm mb-4">
    <div class="flex items-center gap-2 font-bold mb-2">
        <svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
        Terdapat baris yang gagal di-import:
    </div>
    <ul class="list-disc list-inside space-y-1 ml-6 text-xs text-red-700">
        @foreach(session('error_import') as $err)
            <li>{{ $err }}</li>
        @endforeach
    </ul>
</div>
@endif

{{-- PERBAIKAN: Dibuat full-width dengan membuang grid-cols-2 --}}
<div class="mb-6 w-full">
    <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
        <button onclick="togglePanduan()" class="flex items-center justify-between w-full">
            <h3 class="font-bold text-gray-900 flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Panduan Pemberian Nilai Administrasi
            </h3>
            <svg id="icon-panduan" class="w-5 h-5 text-gray-400 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
        </button>
        
        <div id="panduan-content" class="hidden mt-4 space-y-4">
            @foreach($kriteriaAdmin as $kr)
            <div class="mb-4">
                <h4 class="font-bold text-blue-800 text-sm mb-2">{{ $kr->kode }} - {{ $kr->nama }}</h4>
                <div class="p-4 bg-gray-50 rounded-lg text-sm leading-relaxed text-gray-700 border-l-4 border-blue-500 whitespace-pre-line font-medium">
                    {!! $kr->rubrik ?? 'Belum ada panduan penilaian.' !!}
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<form action="{{ route('tim-keuangan.simpan-c5') }}" method="POST">
    @csrf



    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">No</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase cursor-pointer hover:bg-gray-100 transition group select-none" onclick="toggleSortNama()">
                            <div class="flex items-center gap-1">
                                NAMA MITRA
                                <span id="sort-icon" class="text-gray-300 group-hover:text-blue-500">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path></svg>
                                </span>
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">Tim / Sektor</th>
                        @foreach($kriteriaAdmin as $k)
                        <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase" width="200">Nilai {{ $k->kode }} (1-100)</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200" id="table-body">
                    @forelse($kandidat as $index => $k)
                    @php
                        $nilaiObj = $nilaiAda->where('kode_mitra', $k->kode_mitra)->where('id_tim', $k->id_tim)->first();
                        $nilai    = $nilaiObj ? $nilaiObj->nilai : '';
                    @endphp
                    <tr class="hover:bg-gray-50 transition sortable-row" 
                        data-nama="{{ strtolower($k->mitra->nama ?? '') }}" 
                        data-kode="{{ strtolower($k->mitra->kode_mitra ?? 'zzzz') }}">
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-bold text-gray-900">{{ $k->mitra->nama }}</div>
                            <div class="text-[11px] text-gray-400 mt-0.5">KODE MITRA: {{ $k->mitra->kode_mitra ?? '-' }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 bg-gray-100 text-gray-600 rounded text-[11px] font-medium border border-gray-200">
                                {{ $k->tim->nama_tim }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <input type="hidden" name="nilai[{{ $index }}][id_mitra]" value="{{ $k->kode_mitra }}">
                            <input type="hidden" name="nilai[{{ $index }}][id_tim]" value="{{ $k->id_tim }}">
                            @foreach($kriteriaAdmin as $kr)
                            @php
                                $nilaiObj = $nilaiAda->where('kode_mitra', $k->kode_mitra)->where('id_tim', $k->id_tim)->where('id_kriteria', $kr->id_kriteria)->first();
                                $nilai    = $nilaiObj ? $nilaiObj->nilai : '';
                            @endphp
                            <div class="mb-2">
                                <label class="text-xs text-gray-500 block mb-1 font-bold">{{ $kr->kode }}</label>
                                <input type="number" 
                                       name="nilai[{{ $index }}][{{ $kr->id_kriteria }}]" 
                                       value="{{ old('nilai.'.$index.'.'.$kr->id_kriteria, $nilai) }}"
                                       min="1" max="100" step="0.01" required
                                       class="w-full px-3 py-2 text-center text-sm font-bold border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 {{ $isLocked ? 'bg-gray-100 cursor-not-allowed text-gray-400' : 'bg-white text-blue-600' }}"
                                       placeholder="..."
                                       {{ $isLocked ? 'disabled' : '' }}>
                            </div>
                            @endforeach
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-10 text-center text-gray-400">
                            Tidak ada kandidat mitra yang lolos penilaian teknis.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{-- Hanya tampilkan tombol simpan jika BELUM DIKUNCI --}}
        @if($kandidat->isNotEmpty() && !$isLocked)
        <div class="p-4 bg-gray-50 border-t border-gray-200 flex justify-end">
            <button type="submit" 
                    class="px-6 py-2.5 bg-[#002b6a] text-white rounded-lg text-sm font-bold hover:bg-[#001f4f] transition shadow-md flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                Simpan Semua Nilai C5
            </button>
        </div>
        @endif
    </div>
</form>

@endif
</div>

{{-- Modal Import Excel --}}
<div id="importModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-xl max-w-md w-full overflow-hidden">
        <div class="p-4 border-b border-gray-200 flex justify-between items-center bg-gray-50">
            <h3 class="font-bold text-gray-800">Import Nilai Excel</h3>
            <button type="button" onclick="document.getElementById('importModal').classList.add('hidden')" class="text-gray-400 hover:text-red-500">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        <form action="{{ route('tim-keuangan.penilaian.import') }}" method="POST" enctype="multipart/form-data" class="p-6">
            @csrf
            <div class="mb-4 text-sm text-gray-600">
                <p class="mb-2">1. Download Template Excel terlebih dahulu.</p>
                <p class="mb-2">2. Isi nilai pada kolom yang disediakan (1-100).</p>
                <p>3. Upload kembali file Excel yang sudah diisi di bawah ini.</p>
            </div>
            
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Pilih File Excel (.xlsx, .xls, .csv)</label>
                <input type="file" name="file" accept=".xlsx, .xls, .csv" required class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('importModal').classList.add('hidden')" class="px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg transition">Batal</button>
                <button type="submit" class="px-4 py-2 bg-[#002b6a] text-white text-sm font-bold rounded-lg hover:bg-[#001f4f] transition">Import Data</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function togglePanduan() {
    const content = document.getElementById('panduan-content');
    const icon    = document.getElementById('icon-panduan');
    content.classList.toggle('hidden');
    icon.style.transform = content.classList.contains('hidden') ? 'rotate(-90deg)' : 'rotate(0deg)';
}

let sortDirection = -1; // -1 default, first click makes it 1 (asc)

function toggleSortNama() {
    const tbody = document.getElementById('table-body');
    const rows = Array.from(tbody.getElementsByClassName('sortable-row'));
    const icon = document.getElementById('sort-icon');

    // Ubah arah
    sortDirection = sortDirection * -1;

    rows.sort((a, b) => {
        let valA = a.getAttribute('data-nama');
        let valB = b.getAttribute('data-nama');
        
        // Sorting natural (angka diurutkan sebagai angka, misal Mitra 2 < Mitra 10)
        let compare = valA.localeCompare(valB, undefined, { numeric: true, sensitivity: 'base' });
        return compare * sortDirection;
    });

    // Kosongkan tbody dan masukkan kembali row yang sudah di-sort
    rows.forEach(row => tbody.appendChild(row));

    // Perbarui penomoran urut (kolom pertama) agar tetap 1, 2, 3...
    rows.forEach((row, index) => {
        row.querySelector('td:first-child').textContent = index + 1;
    });

    // Update icon panah
    if (sortDirection === 1) {
        icon.innerHTML = '<svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12"></path></svg>'; // Panah A-Z
    } else {
        icon.innerHTML = '<svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h9m5-4v12m0 0l-4-4m4 4l4-4"></path></svg>'; // Panah Z-A
    }
}
</script>
@endpush
@endsection
