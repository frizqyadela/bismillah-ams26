@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="space-y-6">

    {{-- Page Header --}}
    <div>
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Dashboard Admin</h1>
        <p class="text-gray-600">Ringkasan Sistem AMS — Anugrah Mitra Statistik</p>
    </div>

    {{-- Stat Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Total Mitra Aktif</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $totalMitra }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Tim Menggunakan Mitra</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $totalTim }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M20 7H4c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V9c0-1.1-.9-2-2-2zm-9 3h2v2h-2v-2zm0 4h2v2h-2v-2zM7 10h2v2H7v-2zm0 4h2v2H7v-2zm10 4H7v-2h10v2zm0-4h-2v-2h2v2zm0-4h-2v-2h2v2z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Status Bobot AHP</p>
                    @if($ahpValid)
                        <p class="text-lg font-bold text-green-600">Valid ✓ CR={{ $cr }}</p>
                    @else
                        <p class="text-lg font-bold text-orange-500">Belum Dikonfigurasi</p>
                    @endif
                </div>
                <div class="w-12 h-12 {{ $ahpValid ? 'bg-green-100' : 'bg-orange-100' }} rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 {{ $ahpValid ? 'text-green-600' : 'text-orange-500' }}" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 14l-5-5 1.41-1.41L12 14.17l7.59-7.59L21 8l-9 9z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Status Periode</p>
                    @if($periode)
                        <p class="text-2xl font-bold text-gray-900">{{ $periode->tahun }}</p>
                        <span class="inline-block mt-1 px-2 py-1 text-xs font-semibold rounded-full
                            {{ $periode->status === 'aktif' ? 'bg-green-100 text-green-700' :
                               ($periode->status === 'draft' ? 'bg-yellow-100 text-yellow-700' :
                               'bg-gray-100 text-gray-600') }}">
                            {{ ucfirst($periode->status) }}
                        </span>
                    @else
                        <p class="text-lg font-bold text-gray-400">Belum Ada</p>
                    @endif
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17 12h-5v5h5v-5zM16 1v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2h-1V1h-2zm3 18H5V8h14v11z"/>
                    </svg>
                </div>
            </div>
        </div>

    </div>

    {{-- Timeline Fase --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-6">
            Timeline Fase AMS {{ $periode ? $periode->tahun : date('Y') }}
        </h2>
        <div class="flex items-center justify-between overflow-x-auto pb-2">
            @php
                $faseLabels = ['0 Konfigurasi', '1 Setup', '2 Kegiatan', '3 Pengusulan', '4 Penilaian', '5 Perhitungan', '6 Konfirmasi'];
                $faseAktif  = $faseAktif ?? 0;
            @endphp
            @foreach($faseLabels as $idx => $label)
                <div class="flex items-center">
                    <div class="flex flex-col items-center">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold
                            {{ $idx < $faseAktif ? 'bg-green-500 text-white' :
                               ($idx == $faseAktif ? 'bg-[#1F4E79] text-white ring-4 ring-blue-200' :
                               'bg-gray-200 text-gray-500') }}">
                            {{ $idx < $faseAktif ? '✓' : $idx }}
                        </div>
                        <p class="text-xs mt-2 text-center w-16
                            {{ $idx == $faseAktif ? 'text-[#1F4E79] font-bold' : 'text-gray-500' }}">
                            {{ $label }}
                        </p>
                    </div>
                    @if(!$loop->last)
                        <div class="w-8 h-0.5 mx-1 mb-4 {{ $idx < $faseAktif ? 'bg-green-500' : 'bg-gray-200' }}"></div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    {{-- Status Pengisian Nilai --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Status Pengusulan & Penilaian</h2>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-200">
                        <th class="text-left py-3 px-4 font-semibold text-gray-700">Tim</th>
                        <th class="text-left py-3 px-4 font-semibold text-gray-700">Ketua Tim</th>
                        <th class="text-left py-3 px-4 font-semibold text-gray-700">Usulan</th>
                        <th class="text-left py-3 px-4 font-semibold text-gray-700">Nilai Teknis</th>
                        <th class="text-left py-3 px-4 font-semibold text-gray-700">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($statusTim as $item)
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="py-4 px-4 font-medium text-gray-900">{{ $item['nama_tim'] }}</td>
                        <td class="py-4 px-4 text-gray-600">{{ $item['ketua'] ?? '-' }}</td>
                        <td class="py-4 px-4">
                            <span class="font-semibold {{ $item['usulan'] == 5 ? 'text-green-600' : 'text-gray-500' }}">
                                {{ $item['usulan'] }}/5
                            </span>
                        </td>
                        <td class="py-4 px-4">
                            <div class="flex items-center gap-3">
                                <div class="flex-1 bg-gray-200 rounded-full h-2.5 max-w-32">
                                    <div class="bg-blue-600 h-2.5 rounded-full"
                                         style="width: {{ $item['persen_nilai'] }}%"></div>
                                </div>
                                <span class="text-sm font-medium text-gray-700">{{ $item['persen_nilai'] }}%</span>
                            </div>
                        </td>
                        <td class="py-4 px-4">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full
                                {{ $item['status'] === 'selesai' ? 'bg-green-100 text-green-700' :
                                   ($item['status'] === 'sebagian' ? 'bg-yellow-100 text-yellow-700' :
                                   'bg-gray-100 text-gray-600') }}">
                                {{ ucfirst($item['status']) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-gray-400">
                            Belum ada data periode aktif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Aktivitas Terbaru --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Aktivitas Terbaru</h2>
        <div class="space-y-4">
            <div class="flex items-start gap-3 pb-4 border-b border-gray-100">
                <div class="w-2 h-2 bg-blue-600 rounded-full mt-2"></div>
                <div>
                    <p class="text-sm text-gray-900">Sistem berhasil diinisialisasi</p>
                    <p class="text-xs text-gray-500 mt-1">Baru saja</p>
                </div>
            </div>
            <div class="flex items-start gap-3 pb-4 border-b border-gray-100">
                <div class="w-2 h-2 bg-green-600 rounded-full mt-2"></div>
                <div>
                    <p class="text-sm text-gray-900">
                        <span class="font-semibold">{{ Auth::user()->nama }}</span> login sebagai Admin
                    </p>
                    <p class="text-xs text-gray-500 mt-1">{{ now()->format('d M Y, H:i') }}</p>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection