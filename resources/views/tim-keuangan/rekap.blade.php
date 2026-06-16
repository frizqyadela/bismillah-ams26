@extends('layouts.keuangan')
@section('title', 'Rekap Nilai Administrasi')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 no-print">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-1">📊 Rekap Nilai Administrasi</h1>
            <p class="text-gray-500 text-sm">Ringkasan nilai administrasi semua kandidat pada periode aktif</p>
        </div>
        <div class="flex gap-3">
            {{-- TOMBOL CETAK PDF --}}
            <button onclick="downloadPDF(event)" id="btn-pdf"
                class="flex items-center gap-2 px-5 py-2.5 bg-white border border-gray-200 text-gray-700 font-bold rounded-lg hover:bg-gray-50 transition shadow-sm text-sm">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 8H5c-1.66 0-3 1.34-3 3v6h4v4h12v-4h4v-6c0-1.66-1.34-3-3-3zm-3 11H8v-5h8v5zm3-7c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm-1-9H6v4h12V3z"/></svg>
                <span id="text-btn-pdf">Unduh PDF</span>
            </button>

            <a href="{{ route('tim-keuangan.rekap.export') }}{{ request('tim') ? '?tim='.request('tim') : '' }}"
                class="flex items-center gap-2 px-5 py-2.5 bg-emerald-600 text-white font-bold rounded-lg hover:bg-emerald-700 transition shadow-sm text-sm">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 9h-4V3H9v6H5l7 7 7-7zM5 18v2h14v-2H5z"/></svg>
                Export Excel
            </a>
        </div>
    </div>

    @if(!$periode || $kandidat->isEmpty())
    <div class="bg-white rounded-2xl border border-gray-100 shadow-md shadow-gray-200/50 p-12 text-center text-gray-400 mt-4 no-print">
        <svg class="w-16 h-16 mx-auto mb-4 text-gray-200" fill="currentColor" viewBox="0 0 24 24"><path d="M9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z"/></svg>
        <p class="font-bold text-gray-600 text-lg">Belum ada data nilai</p>
        <p class="text-sm mt-2">Nilai akan muncul setelah kandidat diusulkan dan dinilai oleh Tim Keuangan.</p>
    </div>
    @else

    {{-- 3. STAT CARDS --}}
    @php
        $yangSudahDinilai = $kandidat->filter(fn($item) => $item['c5'] > 0);
    @endphp
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 no-print">
        <div class="bg-gradient-to-br from-indigo-50 to-white rounded-2xl border border-indigo-100 shadow-sm hover:shadow-md transition duration-300 p-6 flex flex-col justify-between">
            <p class="text-sm font-bold text-gray-500 mb-2">Total Dinilai</p>
            <p class="text-4xl font-black text-indigo-950">{{ $yangSudahDinilai->count() }}</p>
            <p class="text-xs font-medium text-gray-400 mt-2">dari {{ $kandidat->count() }} kandidat</p>
        </div>

        <div class="bg-gradient-to-br from-blue-50 to-white rounded-2xl border border-blue-100 shadow-sm hover:shadow-md transition duration-300 p-6 flex flex-col justify-between">
            <p class="text-sm font-bold text-gray-500 mb-2">Rata-rata Nilai</p>
            <p class="text-4xl font-black text-blue-700">{{ $yangSudahDinilai->count() > 0 ? round($yangSudahDinilai->avg('c5'), 1) : '-' }}</p>
            <p class="text-xs font-medium text-gray-400 mt-2">Poin administrasi (C5)</p>
        </div>

        <div class="bg-gradient-to-br from-emerald-50 to-white rounded-2xl border border-emerald-100 shadow-sm hover:shadow-md transition duration-300 p-6 flex flex-col justify-between">
            <p class="text-sm font-bold text-gray-500 mb-2">Nilai Tertinggi</p>
            <p class="text-4xl font-black text-emerald-600">{{ $yangSudahDinilai->count() > 0 ? $yangSudahDinilai->max('c5') : '-' }}</p>
            <p class="text-xs font-medium text-gray-400 mt-2">Skor maksimal saat ini</p>
        </div>

        <div class="bg-gradient-to-br from-orange-50 to-white rounded-2xl border border-orange-100 shadow-sm hover:shadow-md transition duration-300 p-6 flex flex-col justify-between">
            <p class="text-sm font-bold text-gray-500 mb-2">Nilai Terendah</p>
            <p class="text-4xl font-black text-orange-600">{{ $yangSudahDinilai->count() > 0 ? $yangSudahDinilai->min('c5') : '-' }}</p>
            <p class="text-xs font-medium text-gray-400 mt-2">Skor minimal saat ini</p>
        </div>
    </div>

    {{-- Filter tim --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 no-print flex flex-wrap items-center justify-between gap-4">
        <form method="GET" action="{{ route('tim-keuangan.rekap') }}" class="flex flex-wrap items-center gap-3">
            <div class="w-10 h-10 bg-gray-50 rounded-full flex items-center justify-center border border-gray-200">
                <svg class="w-5 h-5 text-gray-500" fill="currentColor" viewBox="0 0 24 24"><path d="M10 18h4v-2h-4v2zM3 6v2h18V6H3zm3 7h12v-2H6v2z"/></svg>
            </div>
            <select name="tim" onchange="this.form.submit()"
                class="px-4 py-2 border border-gray-300 rounded-xl text-sm font-medium text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 shadow-sm bg-gray-50 hover:bg-white transition cursor-pointer">
                <option value="">Semua Tim Penilai</option>
                @foreach($timList as $t)
                <option value="{{ $t->id_tim }}" {{ request('tim') == $t->id_tim ? 'selected' : '' }}>
                    {{ $t->nama_tim }}
                </option>
                @endforeach
            </select>
        </form>
        <span class="text-xs font-bold text-gray-500 bg-gray-100 px-4 py-2 rounded-xl border border-gray-200">
            Menampilkan {{ $kandidatFiltered->count() }} Kandidat
        </span>
    </div>

    {{-- AREA CETAK: Membungkus Tabel Detail dan Ringkasan Tim --}}
    <div id="print-area" class="bg-white sm:bg-transparent rounded-2xl sm:rounded-none p-4 sm:p-0">
        
        {{-- HEADER KHUSUS PDF (Sembunyi di web, Muncul di PDF) --}}
        <div id="pdf-header" class="hidden text-center mb-8">
            <h2 class="text-2xl font-black text-gray-900 tracking-tight">REKAPITULASI NILAI ADMINISTRASI (C5)</h2>
            <p class="text-gray-600 font-medium mt-1">Sistem Anugerah Mitra Statistik — BPS Kota Padang</p>
            <p class="text-gray-400 text-sm mt-1">Periode: {{ $periode?->tahun ?? '-' }} | Dicetak pada: {{ now()->format('d/m/Y H:i') }}</p>
            <div class="w-24 h-1 bg-blue-600 mx-auto mt-4 rounded-full"></div>
        </div>

        {{-- Tabel detail --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-md shadow-gray-200/50 overflow-hidden mb-8 break-inside-avoid">
            <div class="px-6 py-5 border-b border-gray-100 bg-white">
                <h2 class="font-bold text-gray-900 text-lg">Detail Nilai Administrasi</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50/50">
                        <tr>
                            <th class="text-left py-4 px-6 text-xs font-bold text-gray-500 uppercase tracking-wider">No</th>
                            <th class="text-left py-4 px-6 text-xs font-bold text-gray-500 uppercase tracking-wider">Kode Mitra</th>
                            <th class="text-left py-4 px-6 text-xs font-bold text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 transition group select-none" onclick="toggleSortNama()">
                                <div class="flex items-center gap-1">
                                    NAMA MITRA
                                    <span id="sort-icon" class="text-gray-300 group-hover:text-blue-500">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path></svg>
                                    </span>
                                </div>
                            </th>
                            <th class="text-left py-4 px-6 text-xs font-bold text-gray-500 uppercase tracking-wider">Tim Pengusul</th>
                            <th class="text-left py-4 px-6 text-xs font-bold text-gray-500 uppercase tracking-wider">Nilai C5</th>
                            <th class="text-left py-4 px-6 text-xs font-bold text-gray-500 uppercase tracking-wider">Kategori</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50" id="table-body">
                        @forelse($kandidatFiltered as $idx => $item)
                        @php
                            $c5 = $item['c5'];
                            $kategori = $c5 >= 90 ? ['label'=>'Sangat Baik', 'class'=>'bg-emerald-100 border-emerald-200 text-emerald-700']
                                     : ($c5 >= 80 ? ['label'=>'Baik',        'class'=>'bg-blue-100 border-blue-200 text-blue-700']
                                     : ($c5 >= 70 ? ['label'=>'Cukup',       'class'=>'bg-yellow-100 border-yellow-200 text-yellow-700']
                                     : ($c5 > 0   ? ['label'=>'Kurang',      'class'=>'bg-red-100 border-red-200 text-red-700']
                                     :              ['label'=>'Belum Dinilai','class'=>'bg-gray-100 border-gray-200 text-gray-500'])));
                        @endphp
                        <tr class="hover:bg-blue-50/30 transition sortable-row" data-nama="{{ strtolower($item['nama']) }}">
                            <td class="py-4 px-6 text-sm font-medium text-gray-400">{{ $idx + 1 }}</td>
                            <td class="py-4 px-6">
                                <span class="font-mono text-xs font-bold text-gray-500 bg-gray-100 px-2 py-1 rounded-md border border-gray-200">{{ $item['kode_mitra'] }}</span>
                            </td>
                            <td class="py-4 px-6 font-bold text-gray-900 text-sm">{{ $item['nama'] }}</td>
                            <td class="py-4 px-6">
                                <div class="flex flex-wrap gap-1">
                                    @php
                                        $daftarTim = is_array($item['tim']) ? $item['tim'] : explode(', ', $item['tim']);
                                    @endphp
                                    @foreach($daftarTim as $namaTim)
                                    <span class="px-2.5 py-1 bg-indigo-50 border border-indigo-100 text-indigo-700 rounded-md text-[10px] font-bold uppercase tracking-wider whitespace-nowrap">
                                        {{ $namaTim }}
                                    </span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                @if($c5 > 0)
                                <div class="flex items-center gap-3">
                                    <div class="w-28 bg-gray-100 rounded-full h-2.5 border border-gray-200/50 overflow-hidden no-print" data-html2canvas-ignore="true">
                                        <div class="h-2.5 rounded-full bg-gradient-to-r from-blue-400 to-blue-600 shadow-sm" style="width: {{ $c5 }}%"></div>
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <span class="text-sm font-black text-gray-700 w-8 text-right">{{ $c5 }}</span>
                                        
                                        {{-- Ikon Mata --}}
                                        @if(isset($item['rincian_c5']) && count($item['rincian_c5']) > 1)
                                        <button type="button" data-html2canvas-ignore="true"
                                                onclick="showDetailC5('{{ addslashes($item['nama']) }}', {{ json_encode($item['rincian_c5']) }}, {{ $c5 }})"
                                                class="p-1 text-blue-600 hover:bg-blue-100 rounded-md transition no-print"
                                                title="Lihat rincian perhitungan">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943-9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </button>
                                        @endif
                                    </div>
                                </div>
                                @else
                                <span class="text-sm text-gray-400 font-medium italic">—</span>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-3 py-1 rounded-full text-[10px] uppercase tracking-wider font-bold shadow-sm border {{ $kategori['class'] }}">
                                    {{ $kategori['label'] }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-gray-400 text-sm font-medium">Belum ada data kandidat untuk filter ini</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Ringkasan per tim --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-md shadow-gray-200/50 p-8 break-inside-avoid">
            <h2 class="font-bold text-gray-900 text-xl mb-6">Ringkasan per Tim Penilai</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($ringkasanTim as $r)
                <div class="bg-gray-50/50 border border-gray-100 rounded-2xl p-6 break-inside-avoid">
                    <h3 class="font-black text-gray-800 text-lg mb-4">{{ $r['nama_tim'] }}</h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between items-center border-b border-gray-200/60 pb-2">
                            <span class="text-gray-500 font-medium">Kandidat Diusulkan:</span>
                            <span class="font-bold text-gray-900 bg-white px-2 py-0.5 rounded border border-gray-200 shadow-sm">{{ $r['jumlah'] }} Orang</span>
                        </div>
                        <div class="flex justify-between items-center border-b border-gray-200/60 pb-2">
                            <span class="text-gray-500 font-medium">Nilai Rata-rata:</span>
                            <span class="font-black text-blue-600">{{ $r['rata'] }}</span>
                        </div>
                        <div class="flex justify-between items-center border-b border-gray-200/60 pb-2">
                            <span class="text-gray-500 font-medium">Skor Tertinggi:</span>
                            <span class="font-black text-emerald-600">{{ $r['tertinggi'] }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-500 font-medium">Skor Terendah:</span>
                            <span class="font-black text-orange-600">{{ $r['terendah'] }}</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    {{-- AKHIR AREA CETAK --}}

    {{-- MODAL RINCIAN C5 --}}
    <div id="modalDetailC5" class="fixed inset-0 z-[60] hidden overflow-y-auto no-print">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-black/50 transition-opacity" onclick="closeModalC5()"></div>
            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 w-full max-w-md p-6 relative z-10">
                <div class="flex justify-between items-start mb-4">
                    <h3 class="text-lg font-bold text-gray-900" id="modalTitle">Rincian Nilai</h3>
                    <button onclick="closeModalC5()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div id="modalBody" class="space-y-4">
                    {{-- Konten Rincian akan dimuat melalui Javascript --}}
                </div>
            </div>
        </div>
    </div>

    @endif
</div>

@push('scripts')
{{-- Library HTML to PDF --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<style>
/* ── CSS KHUSUS SAAT EXPORT PDF AGAR COMPACT, RAPI, & PRESISI ── */
.exporting-pdf {
    background: white !important;
    padding: 0 !important;
    margin: 0 !important;
    box-shadow: none !important;
    width: 1050px !important; /* Paksa lebar pas A4 Landscape */
    max-width: 1050px !important;
}

/* Matikan scroll agar tabel tidak terpotong ke kiri */
.exporting-pdf .overflow-x-auto {
    overflow: visible !important;
    overflow-x: visible !important;
}

/* 1. Header Laporan */
.exporting-pdf #pdf-header { margin-bottom: 20px !important; }
.exporting-pdf #pdf-header h2 { font-size: 18px !important; margin-bottom: 2px !important; }
.exporting-pdf #pdf-header p { font-size: 11px !important; margin-top: 0 !important; }
.exporting-pdf #pdf-header .h-1 { height: 2px !important; margin-top: 8px !important; }

/* 2. Tabel Detail C5 (Mengecilkan Padding & Font) */
.exporting-pdf .mb-8 { margin-bottom: 20px !important; } /* Jarak antar kotak */
.exporting-pdf .px-6 { padding-left: 12px !important; padding-right: 12px !important; }
.exporting-pdf .py-5 { padding-top: 10px !important; padding-bottom: 10px !important; }
.exporting-pdf .py-4 { padding-top: 6px !important; padding-bottom: 6px !important; }

.exporting-pdf th { font-size: 10px !important; }
.exporting-pdf td { font-size: 11px !important; }

/* 3. Badge Tim & Kategori */
.exporting-pdf .px-2\.5, .exporting-pdf .px-3 { padding-left: 6px !important; padding-right: 6px !important; }
.exporting-pdf .py-1 { padding-top: 2px !important; padding-bottom: 2px !important; }
.exporting-pdf .text-\[10px\] { font-size: 8px !important; }

/* 4. Progress Bar */
.exporting-pdf .w-28 { width: 50px !important; }
.exporting-pdf .h-2\.5 { height: 6px !important; }
.exporting-pdf .text-sm { font-size: 11px !important; }

/* 5. Kotak Ringkasan Per Tim */
.exporting-pdf .p-8 { padding: 20px !important; }
.exporting-pdf .p-6 { padding: 15px !important; }
.exporting-pdf .gap-6 { gap: 15px !important; }
.exporting-pdf .text-xl { font-size: 14px !important; margin-bottom: 10px !important; }
.exporting-pdf .text-lg { font-size: 13px !important; }
.exporting-pdf .pb-2 { padding-bottom: 4px !important; }
.exporting-pdf .space-y-3 > :not([hidden]) ~ :not([hidden]) { margin-top: 6px !important; }
</style>

<script>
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
        
        let compare = valA.localeCompare(valB, undefined, { numeric: true, sensitivity: 'base' });
        return compare * sortDirection;
    });

    // Kosongkan tbody dan masukkan kembali row yang sudah di-sort
    rows.forEach(row => tbody.appendChild(row));

    // Perbarui penomoran urut (kolom pertama) agar tetap 1, 2, 3...
    rows.forEach((row, index) => {
        row.querySelector('td:first-child').textContent = index + 1;
    });

    // Update icon
    if (sortDirection === 1) {
        icon.innerHTML = '<svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12"></path></svg>';
    } else {
        icon.innerHTML = '<svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h9m5-4v12m0 0l-4-4m4 4l4-4"></path></svg>';
    }
}

// FUNGSI UNTUK GENERATE PDF
function downloadPDF(event) {
    const btn = event.currentTarget;
    const textSpan = document.getElementById('text-btn-pdf');
    const originalText = textSpan.innerText;
    
    // Ubah status tombol jadi loading
    btn.disabled = true;
    btn.classList.add('opacity-75', 'cursor-not-allowed');
    textSpan.innerText = 'Menyimpan PDF...';

    // KUNCI AMAN: Scroll layar ke paling atas kiri sebelum memfoto!
    window.scrollTo(0, 0);

    // Ambil div yang mau dicetak
    const element = document.getElementById('print-area');
    const header = document.getElementById('pdf-header');

    // Munculkan kop surat / judul dan aktifkan class "Auto-Kecil"
    header.classList.remove('hidden');
    element.classList.add('exporting-pdf');

    // PENGATURAN PDF
    const opt = {
        margin:       [0.3, 0.3, 0.3, 0.3], // Margin dikurangi agar lebih luas
        filename:     'Rekapitulasi_C5_AMS_{{ $periode?->tahun ?? date("Y") }}.pdf',
        image:        { type: 'jpeg', quality: 0.98 },
        html2canvas:  { 
            scale: 2, 
            useCORS: true,
            scrollX: 0,
            scrollY: 0
        },
        jsPDF:        { unit: 'in', format: 'a4', orientation: 'landscape' },
        pagebreak:    { mode: ['avoid-all', 'css', 'legacy'] }
    };

    // Proses generate PDF
    html2pdf().set(opt).from(element).save().then(() => {
        // Kembalikan ke tampilan awal setelah beres
        header.classList.add('hidden');
        element.classList.remove('exporting-pdf');
        
        btn.disabled = false;
        btn.classList.remove('opacity-75', 'cursor-not-allowed');
        textSpan.innerText = originalText;
    }).catch(err => {
        alert("Gagal mengunduh PDF. Silakan periksa koneksi Anda.");
        header.classList.add('hidden');
        element.classList.remove('exporting-pdf');
        btn.disabled = false;
        btn.classList.remove('opacity-75', 'cursor-not-allowed');
        textSpan.innerText = originalText;
    });
}


// FUNGSI UNTUK MENAMPILKAN MODAL RINCIAN C5
function showDetailC5(nama, rincian, rata) {
    const modal = document.getElementById('modalDetailC5');
    const title = document.getElementById('modalTitle');
    const body = document.getElementById('modalBody');

    title.innerText = `Rincian C5: ${nama}`;
    
    let listHtml = `<div class="space-y-3">`;
    let sumString = "";
    
    rincian.forEach((item, index) => {
        listHtml += `
            <div class="flex justify-between items-center p-3 bg-gray-50 rounded-xl border border-gray-100">
                <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">${item.nama_tim}</span>
                <span class="font-black text-gray-900">${item.nilai}</span>
            </div>
        `;
        sumString += item.nilai + (index < rincian.length - 1 ? " + " : "");
    });

    listHtml += `</div>`;
    
    listHtml += `
        <div class="mt-6 pt-4 border-t border-dashed border-gray-200">
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Logika Perhitungan (Rata-rata)</p>
            <div class="bg-blue-50 p-4 rounded-xl border border-blue-100">
                <div class="flex items-center justify-center text-sm font-mono text-blue-800">
                    (${sumString}) / ${rincian.length} = <span class="ml-2 font-black text-lg">${rata}</span>
                </div>
            </div>
        </div>
    `;

    body.innerHTML = listHtml;
    modal.classList.remove('hidden');
}

function closeModalC5() {
    document.getElementById('modalDetailC5').classList.add('hidden');
}
</script>
@endpush

@endsection