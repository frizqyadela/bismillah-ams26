@extends('layouts.keuangan')
@section('title', 'Rekap Nilai Administrasi')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 no-print">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">📊 Rekap Nilai Administrasi</h1>
            <p class="text-gray-500 text-sm mt-1">Ringkasan nilai administrasi semua kandidat</p>
        </div>
        <div class="flex gap-2">
            <button onclick="cetakHalaman()"
                class="flex items-center gap-2 px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition text-sm">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 8H5c-1.66 0-3 1.34-3 3v6h4v4h12v-4h4v-6c0-1.66-1.34-3-3-3zm-3 11H8v-5h8v5zm3-7c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm-1-9H6v4h12V3z"/></svg>
                Cetak
            </button>
            <a href="{{ route('tim-keuangan.rekap.export') }}{{ request('tim') ? '?tim='.request('tim') : '' }}"
                class="flex items-center gap-2 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition text-sm">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 9h-4V3H9v6H5l7 7 7-7zM5 18v2h14v-2H5z"/></svg>
                Export Excel
            </a>
        </div>
    </div>

    @if(!$periode || $kandidat->isEmpty())
    <div class="bg-white rounded-xl border border-gray-200 p-12 text-center text-gray-400">
        <p class="font-medium">Belum ada data nilai</p>
        <p class="text-sm mt-1">Nilai akan muncul setelah kandidat diusulkan dan dinilai</p>
    </div>
    @else

    {{-- Stat cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 no-print">
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
            <p class="text-sm text-gray-500 mb-1">Total Dinilai</p>
            <p class="text-3xl font-bold text-gray-900">{{ $nilaiAda->count() }}</p>
            <p class="text-xs text-gray-400 mt-1">dari {{ $kandidat->count() }} kandidat</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
            <p class="text-sm text-gray-500 mb-1">Rata-rata Nilai</p>
            <p class="text-3xl font-bold text-blue-600">
                {{ $nilaiAda->count() > 0 ? round($nilaiAda->avg('c5'), 1) : '-' }}
            </p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
            <p class="text-sm text-gray-500 mb-1">Nilai Tertinggi</p>
            <p class="text-3xl font-bold text-green-600">
                {{ $nilaiAda->count() > 0 ? $nilaiAda->max('c5') : '-' }}
            </p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
            <p class="text-sm text-gray-500 mb-1">Nilai Terendah</p>
            <p class="text-3xl font-bold text-orange-600">
                {{ $nilaiAda->count() > 0 ? $nilaiAda->min('c5') : '-' }}
            </p>
        </div>
    </div>

    {{-- Filter tim --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 no-print">
        <form method="GET" action="{{ route('tim-keuangan.rekap') }}" class="flex flex-wrap items-center gap-3">
            <svg class="w-5 h-5 text-gray-500" fill="currentColor" viewBox="0 0 24 24"><path d="M10 18h4v-2h-4v2zM3 6v2h18V6H3zm3 7h12v-2H6v2z"/></svg>
            <select name="tim" onchange="this.form.submit()"
                class="px-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">Semua Tim</option>
                @foreach($timList as $t)
                <option value="{{ $t->id }}" {{ request('tim') == $t->id ? 'selected' : '' }}>
                    {{ $t->nama_tim }}
                </option>
                @endforeach
            </select>
            <span class="text-sm text-gray-500">Menampilkan {{ $kandidatFiltered->count() }} kandidat</span>
        </form>
    </div>

    {{-- Tabel detail — ini yang dicetak --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden print-area">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="font-bold text-gray-900">Detail Nilai Administrasi</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left py-3 px-4 text-xs font-semibold text-gray-500 uppercase">No</th>
                        <th class="text-left py-3 px-4 text-xs font-semibold text-gray-500 uppercase">Kode Mitra</th>
                        <th class="text-left py-3 px-4 text-xs font-semibold text-gray-500 uppercase">Nama Mitra</th>
                        <th class="text-left py-3 px-4 text-xs font-semibold text-gray-500 uppercase">Tim</th>
                        <th class="text-left py-3 px-4 text-xs font-semibold text-gray-500 uppercase">Nilai C5</th>
                        <th class="text-left py-3 px-4 text-xs font-semibold text-gray-500 uppercase">Kategori</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($kandidatFiltered as $idx => $item)
                    @php
                        $c5 = $item['c5'];
                        $kategori = $c5 >= 90 ? ['label'=>'Sangat Baik', 'class'=>'bg-green-100 text-green-700']
                                 : ($c5 >= 80 ? ['label'=>'Baik',        'class'=>'bg-blue-100 text-blue-700']
                                 : ($c5 >= 70 ? ['label'=>'Cukup',       'class'=>'bg-yellow-100 text-yellow-700']
                                 : ($c5 > 0   ? ['label'=>'Kurang',      'class'=>'bg-red-100 text-red-700']
                                 :              ['label'=>'Belum dinilai','class'=>'bg-gray-100 text-gray-500'])));
                    @endphp
                    <tr class="hover:bg-gray-50 transition">
                        <td class="py-4 px-4 text-sm text-gray-500">{{ $idx + 1 }}</td>
                        <td class="py-4 px-4">
                            <span class="font-mono text-xs text-gray-500">{{ $item['kode_mitra'] }}</span>
                        </td>
                        <td class="py-4 px-4 font-medium text-gray-900 text-sm">{{ $item['nama'] }}</td>
                        <td class="py-4 px-4">
                            <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-medium">
                                {{ $item['tim'] }}
                            </span>
                        </td>
                        <td class="py-4 px-4">
                            @if($c5 > 0)
                            <div class="flex items-center gap-3">
                                <div class="w-28 bg-gray-200 rounded-full h-2">
                                    <div class="h-2 rounded-full bg-blue-500" style="width: {{ $c5 }}%"></div>
                                </div>
                                <span class="text-base font-bold text-gray-900">{{ $c5 }}</span>
                            </div>
                            @else
                            <span class="text-sm text-gray-400 italic">—</span>
                            @endif
                        </td>
                        <td class="py-4 px-4">
                            <span class="px-3 py-1 rounded-full text-xs font-medium {{ $kategori['class'] }}">
                                {{ $kategori['label'] }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-gray-400 text-sm">Belum ada data</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Ringkasan per tim --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 no-print">
        <h2 class="font-bold text-gray-900 mb-4">Ringkasan per Tim</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($ringkasanTim as $r)
            <div class="border border-gray-200 rounded-xl p-4">
                <h3 class="font-bold text-gray-900 mb-3">{{ $r['nama_tim'] }}</h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Jumlah Kandidat:</span>
                        <span class="font-medium text-gray-900">{{ $r['jumlah'] }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Rata-rata:</span>
                        <span class="font-bold text-blue-700">{{ $r['rata'] }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Tertinggi:</span>
                        <span class="font-medium text-green-700">{{ $r['tertinggi'] }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Terendah:</span>
                        <span class="font-medium text-orange-700">{{ $r['terendah'] }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    @endif
</div>

@push('scripts')
<style>
@media print {
    /* Sembunyikan semua kecuali print-area */
    body * { visibility: hidden; }
    .print-area, .print-area * { visibility: visible; }
    .print-area {
        position: fixed;
        top: 0; left: 0;
        width: 100%;
        padding: 20px;
    }
    /* Tambah judul saat print */
    .print-area::before {
        content: "Rekap Nilai Administrasi - Periode {{ $periode?->tahun ?? '' }}";
        display: block;
        font-size: 16px;
        font-weight: bold;
        text-align: center;
        margin-bottom: 16px;
        visibility: visible;
    }
}
</style>
<script>
function cetakHalaman() {
    window.print();
}
</script>
@endpush

@endsection