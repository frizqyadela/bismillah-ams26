@extends('layouts.app')
@section('title', 'Data Mitra')
@section('page-title', 'Data Mitra')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Data Mitra Statistik</h1>
            <p class="text-gray-500 text-sm mt-1">{{ $mitra->total() }} total mitra terdaftar</p>
        </div>
        <div class="flex flex-wrap gap-2">
            {{-- Cetak PDF --}}
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open" @click.outside="open = false"
                    class="inline-flex items-center gap-2 px-4 py-2 border border-gray-300 text-gray-600 rounded-lg text-sm hover:bg-gray-50 transition">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 8H5c-1.66 0-3 1.34-3 3v6h4v4h12v-4h4v-6c0-1.66-1.34-3-3-3zm-3 11H8v-5h8v5zm3-7c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm-1-9H6v4h12V3z"/></svg>
                    Cetak PDF
                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M7 10l5 5 5-5z"/></svg>
                </button>
                <div x-show="open" x-transition
                    class="absolute left-0 mt-1 w-52 bg-white rounded-xl border border-gray-200 shadow-lg z-50 py-1">
                    <a href="{{ route('admin.mitra.cetak') }}" target="_blank"
                       class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                        <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 14l-5-5 1.41-1.41L12 14.17l7.59-7.59L21 8l-9 9z"/></svg>
                        Semua Mitra
                    </a>
                    <a href="{{ route('admin.mitra.cetak', ['status' => '1']) }}" target="_blank"
                       class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                        <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                        Mitra Aktif Saja
                    </a>
                    <a href="{{ route('admin.mitra.cetak', ['status' => '0']) }}" target="_blank"
                       class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                        <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                        Mitra Tidak Aktif
                    </a>
                    <hr class="my-1 border-gray-100">
                    <a href="{{ route('admin.mitra.cetak') }}" target="_blank"
                       class="flex items-center gap-2 px-4 py-2 text-sm text-blue-600 hover:bg-blue-50">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M10 18h4v-2h-4v2zM3 6v2h18V6H3zm3 7h12v-2H6v2z"/></svg>
                        Filter per Tahun...
                    </a>
                </div>
            </div>

            {{-- Import Excel --}}
            <button onclick="document.getElementById('modal-import').classList.remove('hidden')"
                class="inline-flex items-center gap-2 px-4 py-2 border border-green-500 text-green-600 rounded-lg text-sm font-medium hover:bg-green-50 transition">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16h6v-6h4l-7-7-7 7h4zm-4 2h14v2H5z"/></svg>
                Import Excel
            </button>

            {{-- Hapus Semua --}}
            <button type="button"
                onclick="amsConfirm({title:'Pindahkan Semua ke Sampah?',message:'Ini akan memindahkan SEMUA <strong>{{ $mitra->total() }} mitra</strong> ke Tempat Sampah.',type:'danger',confirmText:'Ya, Pindahkan',onConfirm:()=>document.getElementById('form-hapus-semua').submit()})"
                class="inline-flex items-center gap-2 px-4 py-2 border border-red-400 text-red-600 rounded-lg text-sm hover:bg-red-50 transition">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/></svg>
                Hapus Semua ({{ $mitra->total() }})
            </button>

            {{-- Tambah Mitra --}}
            <a href="{{ route('admin.mitra.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-[#002b6a] text-white rounded-lg text-sm font-medium hover:bg-[#001f4f] transition">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
                Tambah Mitra
            </a>
        </div>
    </div>

    {{-- Alert --}}
    @if(session('success'))
    <div class="flex items-center gap-3 p-4 bg-green-50 border border-green-200 rounded-lg text-green-800 text-sm">
        <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="flex items-center gap-3 p-4 bg-red-50 border border-red-200 rounded-lg text-red-800 text-sm">
        <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
        {!! session('error') !!}
    </div>
    @endif
    @if(session('import_warnings'))
    <div class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg text-sm">
        <p class="font-semibold text-yellow-800 mb-2">Peringatan import — beberapa baris tidak diproses:</p>
        <ul class="space-y-1">
            @foreach(session('import_warnings') as $warn)
            <li class="text-yellow-700 flex items-start gap-2">
                <svg class="w-4 h-4 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/></svg>
                {!! $warn !!}
            </li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- Filter --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
        <form method="GET" action="{{ route('admin.mitra.index') }}" class="flex flex-wrap gap-3">
            <div class="flex-1 relative min-w-48">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M15.5 14h-.79l-.28-.27A6.471 6.471 0 0 0 16 9.5 6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari nama atau kode mitra..."
                    class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <select name="status" onchange="this.form.submit()"
                class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">Semua Status</option>
                <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Aktif</option>
                <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Tidak Aktif</option>
            </select>
            <button type="submit" class="px-4 py-2 bg-[#002b6a] text-white rounded-lg text-sm">Cari</button>
            @if(request('search') || request('status') !== null)
            <a href="{{ route('admin.mitra.index') }}" class="px-4 py-2 border border-gray-300 text-gray-600 rounded-lg text-sm">Reset</a>
            @endif
        </form>
    </div>

    {{-- Tabel --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">No</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Kode Mitra</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Nama</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Posisi</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">No. Telp</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Thn Gabung</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($mitra as $index => $m)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 text-sm text-gray-500">
                            {{ ($mitra->currentPage()-1) * $mitra->perPage() + $index + 1 }}
                        </td>
                        <td class="px-4 py-3">
                            <span class="font-mono text-sm text-blue-600">{{ $m->kode_mitra }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center text-blue-700 font-bold text-sm flex-shrink-0">
                                    {{ strtoupper(substr($m->nama, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $m->nama }}</p>
                                    @if($m->email)
                                    <p class="text-xs text-gray-400">{{ $m->email }}</p>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $m->posisi ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $m->no_telp ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-500 text-center">{{ $m->tahun_bergabung ?? '-' }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full
                                {{ $m->status_aktif ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                {{ $m->status_aktif ? 'Aktif' : 'Tidak Aktif' }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-1">
                                <button type="button" onclick="openDetail('{{ $m->kode_mitra }}')"
                                    class="p-1.5 text-gray-500 hover:bg-gray-100 rounded-lg transition" title="Detail">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/></svg>
                                </button>
                                <a href="{{ route('admin.mitra.edit', $m) }}"
                                   class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Edit">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                                </a>
                                <form action="{{ route('admin.mitra.destroy', $m) }}" method="POST"
                                      onsubmit="event.preventDefault();amsConfirm({title:'Hapus Mitra?',message:'Data mitra <strong>{{ $m->nama }}</strong> akan dipindahkan ke Tempat Sampah.',type:'danger',confirmText:'Ya, Hapus',onConfirm:()=>this.submit()})">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-1.5 text-red-600 hover:bg-red-50 rounded-lg transition" title="Hapus">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-12 text-center text-gray-400">
                            <p class="font-medium">Belum ada data mitra</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($mitra->hasPages())
        <div class="px-4 py-3 border-t border-gray-200">{{ $mitra->links() }}</div>
        @endif
    </div>

</div>

{{-- ═══════ FORM HIDDEN ═══════ --}}

<form id="form-hapus-semua" action="{{ route('admin.mitra.destroy-all') }}" method="POST" style="display:none">
    @csrf @method('DELETE')
</form>

{{-- ═══════ MODAL DETAIL MITRA ═══════ --}}
<div id="modal-detail" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-lg mx-4 overflow-hidden">
        <div class="flex items-center justify-between p-5 border-b border-gray-200">
            <h3 class="text-lg font-bold text-gray-900">Detail Mitra</h3>
            <button onclick="document.getElementById('modal-detail').classList.add('hidden')"
                class="p-1 rounded-lg hover:bg-gray-100 text-gray-500">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>
            </button>
        </div>
        <div id="detail-content" class="p-5 space-y-4 max-h-96 overflow-y-auto"></div>
        <div class="p-4 border-t border-gray-200 flex gap-2">
            <a id="btn-edit-detail" href="#"
               class="flex-1 text-center py-2 bg-[#002b6a] text-white rounded-lg text-sm font-medium hover:bg-[#001f4f] transition">
                Edit Data
            </a>
            <button onclick="document.getElementById('modal-detail').classList.add('hidden')"
                class="flex-1 py-2 border border-gray-300 text-gray-600 rounded-lg text-sm hover:bg-gray-50 transition">
                Tutup
            </button>
        </div>
    </div>
</div>

{{-- ═══════ MODAL IMPORT ═══════ --}}
<div id="modal-import" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-md mx-4 overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4"
             style="background: linear-gradient(135deg, #16a34a, #15803d)">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-white/20 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16h6v-6h4l-7-7-7 7h4zm-4 2h14v2H5z"/></svg>
                </div>
                <div>
                    <p class="text-white font-bold">Upload Data Mitra</p>
                    <p class="text-green-200 text-xs">Import data mitra dari file Excel</p>
                </div>
            </div>
            <button onclick="document.getElementById('modal-import').classList.add('hidden')"
                class="text-white/70 hover:text-white transition">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>
            </button>
        </div>
        <form action="{{ route('admin.mitra.import') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="p-6 space-y-5">
                {{-- Step 1 --}}
                <div class="flex items-start gap-3">
                    <div class="w-7 h-7 bg-green-600 rounded-full flex items-center justify-center text-white text-xs font-bold flex-shrink-0 mt-0.5">1</div>
                    <div class="flex-1">
                        <p class="font-semibold text-gray-900 text-sm">Download Template</p>
                        <p class="text-xs text-gray-500 mb-2">Download template Excel terlebih dahulu</p>
                        <a href="{{ route('admin.mitra.template') }}"
                           class="inline-flex items-center gap-2 px-4 py-2 bg-blue-50 border border-blue-200 text-blue-700 rounded-lg text-sm font-medium hover:bg-blue-100 transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 9h-4V3H9v6H5l7 7 7-7zM5 18v2h14v-2H5z"/></svg>
                            Download Template Excel
                        </a>
                    </div>
                </div>
                <div class="border-t border-gray-100"></div>
                {{-- Step 2 --}}
                <div class="flex items-start gap-3">
                    <div class="w-7 h-7 bg-green-600 rounded-full flex items-center justify-center text-white text-xs font-bold flex-shrink-0 mt-0.5">2</div>
                    <div class="flex-1">
                        <p class="font-semibold text-gray-900 text-sm">Upload File</p>
                        <p class="text-xs text-gray-500 mb-2">Pilih file Excel yang sudah diisi</p>
                        <div id="dropzone"
                             class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-green-400 hover:bg-green-50 transition cursor-pointer"
                             onclick="document.getElementById('file-input').click()"
                             ondragover="event.preventDefault(); this.classList.add('border-green-400','bg-green-50')"
                             ondragleave="this.classList.remove('border-green-400','bg-green-50')"
                             ondrop="handleDrop(event)">
                            <svg class="w-10 h-10 text-gray-400 mx-auto mb-2" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16h6v-6h4l-7-7-7 7h4zm-4 2h14v2H5z"/></svg>
                            <p id="dropzone-text" class="font-medium text-gray-700 text-sm">Klik untuk pilih file</p>
                            <p class="text-xs text-gray-400 mt-1">atau drag & drop file di sini</p>
                            <p class="text-xs text-gray-400 mt-1">Format: .xlsx, .xls (Maks. 5MB)</p>
                        </div>
                        <input type="file" id="file-input" name="file" accept=".xlsx,.xls,.csv"
                               class="hidden" onchange="handleFileSelect(this)">
                    </div>
                </div>
                {{-- Perhatian --}}
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3">
                    <p class="text-xs font-semibold text-yellow-800 mb-1">⚠️ Perhatian</p>
                    <ul class="text-xs text-yellow-700 space-y-0.5 list-disc list-inside">
                        <li>Pastikan format file sesuai dengan template yang diberikan</li>
                        <li>Kode Mitra akan dibuat otomatis oleh sistem</li>
                        <li>Proses upload membutuhkan waktu, mohon tunggu hingga selesai</li>
                    </ul>
                </div>
            </div>
            <div class="px-6 pb-6 flex gap-3">
                <button type="button" onclick="document.getElementById('modal-import').classList.add('hidden')"
                    class="flex-1 py-2.5 border border-gray-300 text-gray-600 rounded-lg text-sm font-medium hover:bg-gray-50 transition">
                    Batal
                </button>
                <button type="submit" id="btn-submit-import" disabled
                    class="flex-1 py-2.5 rounded-lg text-sm font-medium bg-gray-100 text-gray-400 cursor-not-allowed transition">
                    ⚠️ Pilih File Terlebih Dahulu
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ═══════ DATA & SCRIPT ═══════ --}}
<script>
const mitraData = {
    @foreach($mitra as $m)
    '{{ $m->kode_mitra }}': {
        kode_mitra:     "{{ $m->kode_mitra }}",
        nama:           "{{ addslashes($m->nama) }}",
        posisi:         "{{ addslashes($m->posisi ?? '-') }}",
        tempat_lahir:   "{{ addslashes($m->tempat_lahir ?? '-') }}",
        tanggal_lahir:  "{{ $m->tanggal_lahir ? $m->tanggal_lahir->format('d/m/Y') : '-' }}",
        jenis_kelamin:  "{{ $m->jenis_kelamin == 'L' ? 'Laki-laki' : ($m->jenis_kelamin == 'P' ? 'Perempuan' : '-') }}",
        pendidikan:     "{{ addslashes($m->pendidikan ?? '-') }}",
        pekerjaan_lain: "{{ addslashes($m->pekerjaan_lain ?? '-') }}",
        no_telp:        "{{ $m->no_telp ?? '-' }}",
        email:          "{{ $m->email ?? '-' }}",
        alamat:         "{{ addslashes($m->alamat ?? '-') }}",
        status:          "{{ $m->status_aktif ? 'Aktif' : 'Tidak Aktif' }}",
        tahun_bergabung: "{{ $m->tahun_bergabung ?? '-' }}",
        edit_url:        "{{ route('admin.mitra.edit', $m) }}",
    },
    @endforeach
};

function openDetail(id) {
    const m = mitraData[id];
    if (!m) return;
    document.getElementById('btn-edit-detail').href = m.edit_url;
    document.getElementById('detail-content').innerHTML = `
        <div class="flex items-center gap-4 pb-4 border-b border-gray-100">
            <div class="w-14 h-14 bg-blue-100 rounded-full flex items-center justify-center text-blue-700 font-bold text-xl flex-shrink-0">
                ${m.nama.charAt(0).toUpperCase()}
            </div>
            <div>
                <p class="text-lg font-bold text-gray-900">${m.nama}</p>
                <p class="text-sm font-mono text-blue-600">${m.kode_mitra}</p>
                <span class="px-2 py-0.5 text-xs font-semibold rounded-full ${m.status === 'Aktif' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500'}">
                    ${m.status}
                </span>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-3 text-sm">
            <div><p class="text-xs text-gray-400">Posisi</p><p class="font-medium text-gray-900">${m.posisi}</p></div>
            <div><p class="text-xs text-gray-400">Jenis Kelamin</p><p class="font-medium text-gray-900">${m.jenis_kelamin}</p></div>
            <div><p class="text-xs text-gray-400">Tempat Lahir</p><p class="font-medium text-gray-900">${m.tempat_lahir}</p></div>
            <div><p class="text-xs text-gray-400">Tanggal Lahir</p><p class="font-medium text-gray-900">${m.tanggal_lahir}</p></div>
            <div><p class="text-xs text-gray-400">Pendidikan</p><p class="font-medium text-gray-900">${m.pendidikan}</p></div>
            <div><p class="text-xs text-gray-400">Pekerjaan Lain</p><p class="font-medium text-gray-900">${m.pekerjaan_lain}</p></div>
            <div><p class="text-xs text-gray-400">No. Telp</p><p class="font-medium text-gray-900">${m.no_telp}</p></div>
            <div><p class="text-xs text-gray-400">Email</p><p class="font-medium text-gray-900">${m.email}</p></div>
        </div>
        <div><p class="text-xs text-gray-400">Alamat</p><p class="font-medium text-gray-900">${m.alamat}</p></div>
    `;
    document.getElementById('modal-detail').classList.remove('hidden');
}

function toggleAll(checkbox) {
    document.querySelectorAll('.check-item').forEach(cb => cb.checked = checkbox.checked);
    updateTerpilih();
}

function updateTerpilih() {
    const checked = document.querySelectorAll('.check-item:checked');
    const jumlah  = checked.length;
    const btn     = document.getElementById('btn-hapus-terpilih');
    document.getElementById('jumlah-terpilih').textContent = jumlah;
    if (jumlah > 0) {
        btn.classList.remove('hidden');
        btn.classList.add('inline-flex');
    } else {
        btn.classList.add('hidden');
        btn.classList.remove('inline-flex');
    }
}

function hapusTerpilih() {
    const checked = document.querySelectorAll('.check-item:checked');
    if (checked.length === 0) return;
    amsConfirm({title:'Hapus '+checked.length+' Mitra?',message:'Mitra yang dipilih akan dihapus permanen.<br>Aksi ini tidak bisa dibatalkan!',type:'danger',confirmText:'Ya, Hapus',onConfirm:()=>{document.getElementById('form-bulk-delete').submit()}}); return;
    const form    = document.getElementById('form-hapus-massal');
    const bulkIds = document.getElementById('bulk-ids');
    bulkIds.innerHTML = '';
    checked.forEach(cb => {
        const input = document.createElement('input');
        input.type  = 'hidden';
        input.name  = 'ids[]';
        input.value = cb.value;
        bulkIds.appendChild(input);
    });
    form.submit();
}

function handleFileSelect(input) {
    const file = input.files[0];
    if (!file) return;
    updateDropzone(file.name);
}

function handleDrop(event) {
    event.preventDefault();
    const file = event.dataTransfer.files[0];
    if (!file) return;
    document.getElementById('file-input').files = event.dataTransfer.files;
    updateDropzone(file.name);
    document.getElementById('dropzone').classList.remove('border-green-400','bg-green-50');
}

function updateDropzone(filename) {
    document.getElementById('dropzone-text').textContent = '✓ ' + filename;
    const btn = document.getElementById('btn-submit-import');
    btn.disabled = false;
    btn.className = 'flex-1 py-2.5 rounded-lg text-sm font-medium bg-green-600 text-white hover:bg-green-700 cursor-pointer transition';
    btn.textContent = 'Upload & Import Sekarang';
}
</script>

@endsection