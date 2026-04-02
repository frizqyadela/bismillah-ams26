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
        Akan dibuka pada <span class="font-semibold text-blue-700">{{ \Carbon\Carbon::parse($fase4->tanggal_buka)->format('d M Y') }}</span>
        @else
        Admin belum mengatur jadwal fase input nilai.
        @endif
    </p>
</div>

@elseif($kandidat->isEmpty())
<div class="bg-white rounded-xl border border-gray-200 p-12 text-center text-gray-400">
    <p class="font-medium">Belum ada kandidat yang diusulkan</p>
    <p class="text-sm mt-1">Tunggu ketua tim mengusulkan kandidat terlebih dahulu</p>
</div>

@else

@if(session('success'))
<div class="flex items-center gap-3 p-4 bg-green-50 border border-green-200 rounded-lg text-green-800 text-sm">
    <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
    {{ session('success') }}
</div>
@endif

{{-- Header --}}
<div class="bg-gradient-to-r from-[#002b6a] to-[#2E75B6] rounded-xl p-6 text-white shadow-lg">
    <h1 class="text-2xl font-bold mb-1">📋 Input Nilai Administrasi (C5)</h1>
    <p class="text-blue-100 text-sm">Berikan nilai administrasi untuk semua kandidat dari semua tim</p>
    <div class="flex flex-wrap items-center gap-4 text-blue-100 text-sm mt-3">
        <span>📊 {{ $kandidat->count() }} kandidat total</span>
        <span>•</span>
        <span>✅ Sudah dinilai: {{ $nilaiAda->count() }}/{{ $kandidat->count() }}</span>
        @if($fase4)
        <span>•</span>
        <span>⏰ Deadline: {{ \Carbon\Carbon::parse($fase4->tanggal_tutup)->format('d M Y') }}</span>
        @endif
    </div>
</div>

{{-- Info C5 --}}
<div class="bg-blue-50 rounded-lg p-4 border border-blue-200">
    <div class="flex items-start gap-3">
        <svg class="w-5 h-5 text-blue-600 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>
        <div class="text-sm text-blue-900">
            <p><strong>C5 — Nilai Administrasi (bobot 20%)</strong></p>
            <p class="mt-1">Tingkat kepatuhan dan kecepatan mitra dalam melengkapi dokumen administrasi pertanggungjawaban, seperti pengembalian BAST (Berita Acara Serah Terima). Skala 1–100.</p>
        </div>
    </div>
</div>

{{-- Form --}}
<form action="{{ route('tim-keuangan.simpan-c5') }}" method="POST">
    @csrf
    <div class="bg-white rounded-xl border border-gray-200 shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left py-4 px-4 font-semibold text-gray-700 border-r border-gray-100 w-10">No</th>
                        <th class="text-left py-4 px-4 font-semibold text-gray-700 border-r border-gray-100">Nama Mitra</th>
                        <th class="text-left py-4 px-4 font-semibold text-gray-700 border-r border-gray-100 w-40">Tim Pengusul</th>
                        <th class="text-center py-4 px-4 font-semibold text-gray-700 w-36">
                            C5 — Administrasi
                            <div class="text-xs text-gray-400 font-normal">(1–100)</div>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kandidat as $idx => $u)
                    @php $nm = $nilaiAda[$u->id_mitra] ?? null; @endphp
                    <input type="hidden" name="nilai[{{ $idx }}][id_mitra]" value="{{ $u->id_mitra }}">
                    <tr class="{{ $idx % 2 == 0 ? 'bg-white' : 'bg-gray-50' }} border-b border-gray-100 hover:bg-blue-50/30 transition">
                        <td class="py-4 px-4 text-gray-500 text-sm border-r border-gray-100">{{ $idx+1 }}</td>
                        <td class="py-4 px-4 border-r border-gray-100">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 bg-[#002b6a] rounded-full flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                                    {{ strtoupper(substr($u->mitra->nama, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $u->mitra->nama }}</p>
                                    <p class="text-xs text-gray-400 font-mono">{{ $u->mitra->sobat_id }}</p>
                                </div>
                                @if($nm)
                                <span class="ml-2 text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full">✓ Dinilai</span>
                                @endif
                            </div>
                        </td>
                        <td class="py-4 px-4 border-r border-gray-100">
                            @php
                                $timPengusul = \App\Models\Usulan::where('id_periode', $periode->id)
                                    ->where('id_mitra', $u->id_mitra)
                                    ->with('tim')->get();
                            @endphp
                            <div class="flex flex-wrap gap-1">
                                @foreach($timPengusul as $up)
                                <span class="text-xs bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full">
                                    {{ $up->tim->nama_tim }}
                                </span>
                                @endforeach
                            </div>
                        </td>
                        <td class="py-4 px-4 text-center">
                            <input type="number" name="nilai[{{ $idx }}][c5]"
                                value="{{ old("nilai.$idx.c5", $nm?->c5) }}"
                                min="1" max="100" step="0.01"
                                placeholder="0"
                                class="w-24 px-2 py-2 border border-gray-300 rounded-lg text-sm text-center focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Actions --}}
        <div class="bg-gray-50 p-6 border-t border-gray-200 space-y-4">
            <button type="submit"
                class="w-full flex items-center justify-center gap-2 px-6 py-4 bg-[#002b6a] text-white rounded-lg hover:bg-[#001f4f] transition shadow-lg text-base font-semibold">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17 3H5c-1.11 0-2 .9-2 2v14c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V7l-4-4zm-5 16c-1.66 0-3-1.34-3-3s1.34-3 3-3 3 1.34 3 3-1.34 3-3 3zm3-10H5V5h10v4z"/></svg>
                💾 Simpan Semua Nilai C5
            </button>
            <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg text-sm text-blue-900">
                <strong>Catatan:</strong> Nilai C5 yang disimpan akan digunakan bersama nilai C1-C4 untuk menghitung skor SMART akhir.
            </div>
        </div>
    </div>
</form>

{{-- Panduan Rubrik C5 --}}
<div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
    <button type="button" onclick="togglePanduan()"
        class="w-full flex items-center justify-between p-5 hover:bg-gray-50 transition text-left">
        <h2 class="text-base font-bold text-gray-900">📖 Panduan Pengisian Nilai C5</h2>
        <svg id="icon-panduan" class="w-5 h-5 text-gray-400 transition-transform rotate-[-90deg]" fill="currentColor" viewBox="0 0 24 24"><path d="M7.41 8.59L12 13.17l4.59-4.58L18 10l-6 6-6-6 1.41-1.41z"/></svg>
    </button>
    <div id="panduan-content" class="hidden border-t border-gray-200 p-5 space-y-4">
        <div class="bg-gray-50 rounded-lg p-4">
            <h3 class="font-bold text-gray-900 mb-2">C5 — Nilai Administrasi:</h3>
            <ul class="space-y-1 text-sm text-gray-700">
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