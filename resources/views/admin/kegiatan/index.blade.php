@extends('layouts.app')
@section('title', 'Data Kegiatan Survei')
@section('page-title', 'Data Kegiatan Survei')

@section('content')
<div class="space-y-6">

    @php
    $namaBulan = ['','Januari','Februari','Maret','April','Mei','Juni',
                  'Juli','Agustus','September','Oktober','November','Desember'];
    
    // --- LOGIKA GEMBOK FASE 3 ---
    $fase3 = $periode ? \App\Models\FasePeriode::where('id_periode', $periode->id_periode)->where('fase', '3')->first() : null;
    $isFase3Closed = $fase3 && now()->gt($fase3->tanggal_tutup);
    @endphp

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Data Kegiatan Survei</h1>
            <p class="text-gray-500 text-sm mt-1">
                @if($periode && $periode->status !== 'draft')
                    Periode: {{ $periode->tahun }} — {{ $kegiatan->total() }} kegiatan
                @else
                    Belum ada periode aktif
                @endif
            </p>
        </div>
        
        @if($periode && $periode->status !== 'draft')
            {{-- LOGIKA TOMBOL TAMBAH DENGAN GEMBOK FASE 3 --}}
            @if($periode->status === 'selesai')
                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-gray-100 text-gray-400 text-sm font-medium cursor-not-allowed border border-gray-200"
                      title="Periode sudah ditutup">
                    🔒 Periode Selesai
                </span>
            @elseif(($smartDihitung ?? false) || $isFase3Closed)
                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-gray-100 text-gray-400 text-sm font-medium cursor-not-allowed border border-gray-200"
                      title="Tidak dapat ditambah (SMART sudah dihitung atau Fase 3 tutup)">
                    🔒 Aksi Ditutup
                </span>
            @else
                <div class="flex flex-wrap gap-2">
                    {{-- Import Excel --}}
                    <button onclick="document.getElementById('modal-import').classList.remove('hidden')"
                        class="inline-flex items-center gap-2 px-4 py-2 border border-green-500 text-green-600 rounded-lg text-sm font-medium hover:bg-green-50 transition">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16h6v-6h4l-7-7-7 7h4zm-4 2h14v2H5z"/></svg>
                        Import Excel
                    </button>
                    
                    @if($kegiatan->total() > 0)
                    <button type="button"
                        onclick="amsConfirm({title:'Pindahkan Semua ke Sampah?',message:'Ini akan memindahkan SEMUA <strong>{{ $kegiatan->total() }} kegiatan</strong> ke Tempat Sampah.',type:'danger',confirmText:'Ya, Pindahkan',onConfirm:()=>document.getElementById('form-hapus-semua').submit()})"
                        class="inline-flex items-center gap-2 px-4 py-2 border border-red-400 text-red-600 rounded-lg text-sm hover:bg-red-50 transition">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/></svg>
                        Hapus Semua ({{ $kegiatan->total() }})
                    </button>
                    @endif
                    
                    <a href="{{ route('admin.kegiatan.create') }}"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#002b6a] text-white text-sm font-medium hover:bg-[#001f4f] shadow-sm transition">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
                        Tambah Kegiatan
                    </a>
                </div>
            @endif
        @endif
    </div>

    {{-- KOTAK PERINGATAN KUNING: JIKA BELUM ADA PERIODE ATAU MASIH DRAFT --}}
    @if(!$periode || $periode->status === 'draft')
        <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded-lg text-sm flex items-center gap-3">
            <svg class="w-5 h-5 text-yellow-600 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 15v-2h2v2h-2zm0-4V7h2v6h-2z"/></svg>
            <span>Belum ada periode aktif. <a href="{{ route('admin.periode.index') }}" class="underline font-semibold hover:text-yellow-900">Buat atau aktifkan periode terlebih dahulu</a>.</span>
        </div>
    @else

        {{-- Form Pencarian & Filter --}}
        <div class="bg-white p-3 rounded-xl border border-gray-200 shadow-sm">
            <form method="GET" action="{{ route('admin.kegiatan.index') }}" class="flex flex-col lg:flex-row gap-3">
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari nama kegiatan..."
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-[#002b6a] focus:ring-1 focus:ring-[#002b6a] transition">
                </div>
                <div class="flex flex-wrap sm:flex-nowrap gap-3">
                    <select name="bulan" onchange="this.form.submit()" class="flex-1 sm:flex-none border border-gray-300 rounded-lg text-sm px-3 py-2 bg-white focus:outline-none focus:border-[#002b6a] focus:ring-1 focus:ring-[#002b6a] transition cursor-pointer">
                        <option value="">Semua Bulan</option>
                        @foreach($namaBulan as $index => $nama)
                            @if($index > 0)
                                <option value="{{ $index }}" {{ request('bulan') == $index ? 'selected' : '' }}>{{ $nama }}</option>
                            @endif
                        @endforeach
                    </select>
                    <select name="tim_id" onchange="this.form.submit()" class="flex-1 sm:flex-none border border-gray-300 rounded-lg text-sm px-3 py-2 bg-white max-w-[200px] truncate focus:outline-none focus:border-[#002b6a] focus:ring-1 focus:ring-[#002b6a] transition cursor-pointer" title="Filter berdasarkan Tim Kerja">
                        <option value="">Semua Tim</option>
                        @foreach($timList as $t)
                            <option value="{{ $t->id_tim }}" {{ request('tim_id') == $t->id_tim ? 'selected' : '' }}>{{ $t->nama_tim }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="px-5 py-2 bg-[#002b6a] hover:bg-[#001f4f] text-white rounded-lg text-sm font-medium transition shadow-sm">
                        Cari
                    </button>
                    @if(request('search') || request('bulan') || request('tim_id'))
                    <a href="{{ route('admin.kegiatan.index') }}" class="px-4 py-2 border border-gray-300 text-gray-600 rounded-lg text-sm hover:bg-gray-50 transition flex items-center" title="Reset Pencarian">
                        Reset
                    </a>
                    @endif
                </div>
            </form>
        </div>

        @if(session('success'))
        <div class="flex items-center gap-3 p-4 mt-4 bg-green-50 border border-green-200 rounded-lg text-green-800 text-sm">
            <svg class="w-5 h-5 text-green-600 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
            {{ session('success') }}
        </div>
        @endif
        @if(session('error'))
        <div class="flex items-center gap-3 p-4 mt-4 bg-red-50 border border-red-200 rounded-lg text-red-800 text-sm">
            <svg class="w-5 h-5 text-red-600 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
            {{ session('error') }}
        </div>
        @endif

        @if($smartDihitung ?? false)
        <div class="flex items-center gap-3 p-4 mt-4 bg-amber-50 border border-amber-200 rounded-lg text-amber-800 text-sm">
            <svg class="w-5 h-5 text-amber-600 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/></svg>
            <span>Perhitungan SMART sudah dilakukan. Jadwal kegiatan <strong>tidak dapat diubah</strong>.</span>
        </div>
        @endif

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
                                        <span class="px-2 py-0.5 bg-indigo-50 text-indigo-700 text-xs font-semibold rounded-full" title="{{ $t->nama_tim }}">
                                            {{ \Illuminate\Support\Str::limit($t->nama_tim, 25) }}
                                        </span>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <span class="text-sm font-semibold text-gray-900">{{ $k->detailMitra()->count() }}</span>
                                <span class="text-xs text-gray-400 ml-1">mitra</span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-1">
                                    {{-- LOGIKA TOMBOL EDIT & HAPUS DENGAN GEMBOK FASE 3 --}}
                                    @if(($smartDihitung ?? false) || $periode->status === 'selesai' || $isFase3Closed)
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
                                          onsubmit="event.preventDefault();amsConfirm({title:'Hapus Kegiatan?',message:'Data kegiatan ini akan dipindahkan ke Tempat Sampah.',type:'danger',confirmText:'Ya, Hapus',onConfirm:()=>this.submit()})">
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
                                <p class="font-medium">Tidak ada kegiatan survei ditemukan</p>
                                @if(request('search') || request('bulan') || request('tim_id'))
                                    <p class="text-sm mt-1">Coba sesuaikan filter pencarian Anda.</p>
                                @else
                                    <p class="text-sm mt-1">Tambah kegiatan survei untuk memulai pencatatan mitra</p>
                                @endif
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

<form id="form-hapus-semua" action="{{ route('admin.kegiatan.destroy-all') }}" method="POST" style="display:none">
    @csrf @method('DELETE')
</form>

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
                    <p class="text-white font-bold">Upload Data Kegiatan</p>
                    <p class="text-green-200 text-xs">Import data kegiatan dari file Excel</p>
                </div>
            </div>
            <button onclick="document.getElementById('modal-import').classList.add('hidden')"
                class="text-white/70 hover:text-white transition">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>
            </button>
        </div>
        <form action="{{ route('admin.kegiatan.import') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="p-6 space-y-5">
                {{-- Step 1 --}}
                <div class="flex items-start gap-3">
                    <div class="w-7 h-7 bg-green-600 rounded-full flex items-center justify-center text-white text-xs font-bold flex-shrink-0 mt-0.5">1</div>
                    <div class="flex-1">
                        <p class="font-semibold text-gray-900 text-sm">Download Template</p>
                        <p class="text-xs text-gray-500 mb-2">Download template Excel terlebih dahulu</p>
                        <a href="{{ route('admin.kegiatan.template') }}"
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
                        <li>Format bulan bisa berupa nama bulan (e.g. Februari) atau angka (e.g. 2)</li>
                        <li>Isian 'tim' dipisahkan koma untuk multiple tim (e.g. "Sosial, IPDS")</li>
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

<script>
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