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
        <h1 class="text-2xl font-bold text-gray-900">Input Nilai C5 (Administrasi)</h1>
        <p class="text-gray-500 text-sm mt-1 italic">
            "Ketepatan & Kelengkapan Pengembalian Dokumen Lapangan" — AMS {{ $periode->tahun }}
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

<form action="{{ route('tim-keuangan.simpan-c5') }}" method="POST">
    @csrf
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">No</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">Nama Mitra</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">Tim / Sektor</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase" width="200">Nilai C5 (1-100)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($kandidat as $index => $k)
                    @php
                        $nilaiObj = $nilaiAda->where('id_mitra', $k->id_mitra)->where('id_tim', $k->id_tim)->first();
                        $nilai    = $nilaiObj ? $nilaiObj->c5 : '';
                    @endphp
                    <tr class="hover:bg-gray-50 transition">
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
                            <input type="hidden" name="nilai[{{ $index }}][id_mitra]" value="{{ $k->id_mitra }}">
                            <input type="hidden" name="nilai[{{ $index }}][id_tim]" value="{{ $k->id_tim }}">
                            <input type="number" 
                                   name="nilai[{{ $index }}][c5]" 
                                   value="{{ old('nilai.'.$index.'.c5', $nilai) }}"
                                   min="1" max="100" step="0.01" required
                                   class="w-full px-3 py-2 text-center text-sm font-bold border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 {{ $isLocked ? 'bg-gray-100 cursor-not-allowed text-gray-400' : 'bg-white text-blue-600' }}"
                                   placeholder="..."
                                   {{ $isLocked ? 'disabled' : '' }}>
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

{{-- PERBAIKAN: Dibuat full-width dengan membuang grid-cols-2 --}}
<div class="mt-6 w-full">
    <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
        <button onclick="togglePanduan()" class="flex items-center justify-between w-full">
            <h3 class="font-bold text-gray-900 flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Panduan Pemberian Nilai C5
            </h3>
            <svg id="icon-panduan" class="w-5 h-5 text-gray-400 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
        </button>
        
        <div id="panduan-content" class="mt-4 space-y-4">
            <div class="p-3 bg-gray-50 rounded-lg text-xs leading-relaxed text-gray-600 border-l-4 border-blue-500">
                <ul class="space-y-2">
                    <li>• <strong>90–100:</strong> Semua dokumen dikembalikan tepat waktu dan lengkap, tidak ada revisi</li>
                    <li>• <strong>75–89:</strong> Dokumen lengkap, keterlambatan maksimal 3 hari dari deadline</li>
                    <li>• <strong>60–74:</strong> Dokumen lengkap namun terlambat 4–7 hari, atau ada sedikit kekurangan</li>
                    <li>• <strong>45–59:</strong> Dokumen tidak lengkap atau terlambat lebih dari 1 minggu</li>
                    <li>• <strong>1–44:</strong> Dokumen tidak dikembalikan atau sangat tidak lengkap</li>
                </ul>
            </div>

            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 text-sm text-blue-800">
                <p class="font-semibold mb-1">Dokumen yang dinilai meliputi:</p>
                <ul class="list-disc list-inside space-y-0.5 text-xs">
                    <li>BAST (Berita Acara Serah Terima) hasil survei</li>
                    <li>Kelengkapan kuesioner/dokumen lapangan</li>
                    <li>Laporan kegiatan survei</li>
                    <li>Bukti pengeluaran/kwitansi (jika ada)</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endif
</div>

@push('scripts')
<script>
function togglePanduan() {
    const content = document.getElementById('panduan-content');
    const icon    = document.getElementById('icon-panduan');
    content.classList.toggle('hidden');
    icon.style.transform = content.classList.contains('hidden') ? 'rotate(-90deg)' : 'rotate(0deg)';
}
</script>
@endpush
@endsection