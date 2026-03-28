@extends('layouts.supervisor')
@section('title', 'Ranking SMART')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Hasil Ranking SMART</h1>
            <p class="text-gray-500 text-sm mt-1">AMS {{ $periode?->tahun }} — Tinjau dan konfirmasi Top 5</p>
        </div>
        @if($hasil->count() > 0 && !$sudahKonfirmasi)
        <form action="{{ route('supervisor.konfirmasi') }}" method="POST"
              onsubmit="return confirm('Konfirmasi Top 5 ini sebagai mitra teladan?\n\nAksi tidak bisa dibatalkan.')">
            @csrf
            <button type="submit"
                class="inline-flex items-center gap-2 px-5 py-2.5 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 transition shadow">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                Konfirmasi Top 5
            </button>
        </form>
        @elseif($sudahKonfirmasi)
        <span class="inline-flex items-center gap-2 px-5 py-2.5 bg-green-100 text-green-700 rounded-lg font-semibold">
            ✓ Sudah Dikonfirmasi
        </span>
        @endif
    </div>

    @if(!$periode || $hasil->isEmpty())
    <div class="bg-white rounded-xl border border-gray-200 p-12 text-center text-gray-400">
        <p class="font-medium">Belum ada hasil perhitungan SMART</p>
    </div>
    @else

    @if(session('success'))
    <div class="flex items-center gap-3 p-4 bg-green-50 border border-green-200 rounded-lg text-green-800 text-sm">
        <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
        {{ session('success') }}
    </div>
    @endif

    {{-- Top 5 cards --}}
    <div>
        <h2 class="text-base font-bold text-gray-900 mb-3">🏆 Top 5 Mitra Teladan Rekomendasi Sistem</h2>
        <div class="grid grid-cols-1 sm:grid-cols-5 gap-3">
            @foreach($hasil->take(5) as $h)
            <div class="bg-white rounded-xl border-2 p-4 text-center relative
                {{ $h->ranking == 1 ? 'border-yellow-400 bg-yellow-50' :
                   ($h->ranking == 2 ? 'border-gray-300 bg-gray-50' :
                   ($h->ranking == 3 ? 'border-orange-300 bg-orange-50' :
                   'border-blue-200 bg-blue-50/30')) }}">
                @if($sudahKonfirmasi && isset($konfirmasi[$h->id_mitra]))
                <div class="absolute -top-2 -right-2 w-6 h-6 bg-green-500 rounded-full flex items-center justify-center">
                    <svg class="w-3.5 h-3.5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                </div>
                @endif
                <div class="text-2xl mb-1">
                    {{ $h->ranking == 1 ? '🥇' : ($h->ranking == 2 ? '🥈' : ($h->ranking == 3 ? '🥉' : '#'.$h->ranking)) }}
                </div>
                <p class="text-sm font-bold text-gray-900">{{ $h->mitra->nama }}</p>
                <p class="text-xs text-gray-400 font-mono mt-0.5">{{ $h->mitra->sobat_id }}</p>
                <p class="text-lg font-bold text-blue-700 mt-2">{{ round($h->nilai_akhir, 4) }}</p>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Tabel lengkap --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
            <h2 class="font-bold text-gray-900">Ranking Lengkap</h2>
            <span class="text-sm text-gray-400">{{ $hasil->count() }} kandidat</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-16">Rank</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Nama Mitra</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Tim</th>
                        @foreach($kriteria as $k)
                        <th class="text-center px-3 py-3 text-xs font-semibold text-gray-500 uppercase w-16">{{ $k->kode }}</th>
                        @endforeach
                        <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Nilai Akhir</th>
                        <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-24">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($hasil as $h)
                    @php
                        $detail  = json_decode($h->detail_raw, true) ?? [];
                        $usulan  = \App\Models\Usulan::with('tim')->where('id_periode', $periode->id)->where('id_mitra', $h->id_mitra)->first();
                        $isTop5  = $h->ranking <= 5;
                        $isKonfirmasi = isset($konfirmasi[$h->id_mitra]);
                    @endphp
                    <tr class="hover:bg-gray-50 transition {{ $isTop5 ? 'bg-yellow-50/20' : '' }}">
                        <td class="px-4 py-3 text-center">
                            <div class="w-8 h-8 rounded-full mx-auto flex items-center justify-center font-bold text-sm
                                {{ $h->ranking == 1 ? 'bg-yellow-400 text-yellow-900' :
                                   ($h->ranking == 2 ? 'bg-gray-300 text-gray-700' :
                                   ($h->ranking == 3 ? 'bg-orange-300 text-orange-800' :
                                   ($isTop5 ? 'bg-blue-100 text-blue-700' :
                                   'bg-gray-100 text-gray-500'))) }}">
                                {{ $h->ranking }}
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <p class="text-sm font-medium text-gray-900">{{ $h->mitra->nama }}</p>
                            <p class="text-xs text-gray-400 font-mono">{{ $h->mitra->sobat_id }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <span class="text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded-full">
                                {{ $usulan?->tim->nama_tim ?? '-' }}
                            </span>
                        </td>
                        @foreach($kriteria as $k)
                        <td class="px-3 py-3 text-center text-sm text-gray-700">
                            {{ $detail[$k->kode] ?? '—' }}
                        </td>
                        @endforeach
                        <td class="px-4 py-3 text-center">
                            <span class="text-base font-bold text-blue-700">{{ round($h->nilai_akhir, 4) }}</span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($isKonfirmasi)
                            <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded-full font-semibold">✓ Teladan</span>
                            @elseif($isTop5)
                            <span class="px-2 py-1 text-xs bg-yellow-100 text-yellow-700 rounded-full">Top 5</span>
                            @else
                            <span class="text-xs text-gray-300">—</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @if($sudahKonfirmasi)
    {{-- Override section --}}
    <div class="bg-white rounded-xl border border-orange-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-orange-200 bg-orange-50">
            <h2 class="font-bold text-orange-800">⚠️ Override Ranking (Opsional)</h2>
            <p class="text-xs text-orange-600 mt-0.5">Ganti salah satu dari Top 5 jika ada pertimbangan khusus</p>
        </div>
        <div class="p-6">
            <form action="{{ route('supervisor.override') }}" method="POST"
                  onsubmit="return confirm('Override ranking ini? Pastikan ada alasan yang kuat.')">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Ganti Mitra (dari Top 5)</label>
                        <select name="id_mitra_lama"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-500">
                            <option value="">-- Pilih mitra yang diganti --</option>
                            @foreach($konfirmasi as $k)
                            <option value="{{ $k->id_mitra }}">
                                #{{ $k->ranking_final }} — {{ $k->mitra->nama }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Ganti Dengan</label>
                        <select name="id_mitra_baru"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-500">
                            <option value="">-- Pilih mitra pengganti --</option>
                            @foreach($hasil->skip(5) as $h)
                            <option value="{{ $h->id_mitra }}">
                                #{{ $h->ranking }} — {{ $h->mitra->nama }} ({{ round($h->nilai_akhir, 4) }})
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Posisi Ranking</label>
                        <select name="ranking_final"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-500">
                            @for($i = 1; $i <= 5; $i++)
                            <option value="{{ $i }}">Ranking {{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Alasan Override <span class="text-red-500">*</span></label>
                        <input type="text" name="catatan" placeholder="Contoh: Pertimbangan senioritas..."
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-500">
                    </div>
                </div>
                <button type="submit"
                    class="px-5 py-2 bg-orange-500 text-white rounded-lg text-sm font-semibold hover:bg-orange-600 transition">
                    Lakukan Override
                </button>
            </form>
        </div>
    </div>
    @endif

    @endif
</div>
@endsection