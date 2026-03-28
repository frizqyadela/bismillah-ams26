@extends('layouts.supervisor')
@section('title', 'Dashboard Kepala BPS')

@section('content')
<div class="space-y-6">
      <div>
        <h1 class="text-2xl font-bold text-gray-900">Dashboard Kepala BPS</h1>
        <p class="text-gray-500 text-sm mt-1">
            Selamat datang, <span class="font-semibold">{{ Auth::user()->nama }}</span>
            @if($periode) — <span class="text-blue-700 font-semibold">AMS {{ $periode->tahun }}</span> @endif
        </p>
    </div>

@if(!$periode || $hasil->isEmpty())
<div class="bg-white rounded-xl border border-gray-200 p-12 text-center text-gray-400">
    <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="currentColor" viewBox="0 0 24 24"><path d="M19 5h-2V3H7v2H5c-1.1 0-2 .9-2 2v1c0 2.55 1.92 4.63 4.39 4.94A5.01 5.01 0 0011 15.9V18H9v2h6v-2h-2v-2.1a5.01 5.01 0 003.61-2.96C19.08 12.63 21 10.55 21 8V7c0-1.1-.9-2-2-2z"/></svg>
    <p class="font-medium text-lg text-gray-600">Hasil SMART belum tersedia</p>
    <p class="text-sm mt-1">Tunggu Admin menyelesaikan perhitungan SMART</p>
</div>

@else

@if(session('success'))
<div class="flex items-center gap-3 p-4 bg-green-50 border border-green-200 rounded-lg text-green-800 text-sm">
    <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
    {{ session('success') }}
</div>
@endif

{{-- Page Header --}}
<div class="rounded-xl p-8 text-white shadow-2xl"
     style="background: linear-gradient(135deg, #1F4E79 0%, #2E75B6 50%, #1F4E79 100%)">
    <h1 class="text-3xl font-bold mb-2">🏆 Top 5 Mitra Teladan {{ $periode->tahun }}</h1>
    <p class="text-blue-100 text-base mb-3">
        Berdasarkan metode SMART | Ranking 1–5 dari {{ $hasil->count() }} finalis
    </p>
    @if($ahpValid)
    <span class="inline-flex items-center gap-2 px-4 py-2 bg-green-500 text-white rounded-full text-sm font-medium">
        ✅ CR AHP = {{ round($ahpValid->cr, 4) }} — Bobot Valid
    </span>
    @endif
</div>

{{-- Podium Top 3 --}}
@php $top5 = $hasil->take(5); @endphp
<div class="bg-white rounded-xl border border-gray-200 shadow-lg p-8">
    <h2 class="text-xl font-bold text-gray-900 mb-1 text-center">🥇 Top 3 Mitra Terbaik</h2>
    <p class="text-center text-sm text-gray-500 mb-8">Podium 3 teratas dari 5 Mitra Teladan terpilih</p>

    <div class="flex items-end justify-center gap-6 mb-8">

        {{-- Rank 2 --}}
        @if($top5->count() >= 2)
        @php $r2 = $top5->get(1); $u2 = \App\Models\Usulan::with('tim')->where('id_periode',$periode->id)->where('id_mitra',$r2->id_mitra)->first(); @endphp
        <div class="flex flex-col items-center">
            <div class="w-24 h-24 rounded-full flex items-center justify-center mb-3 shadow-xl border-4 border-white"
                 style="background: linear-gradient(135deg, #d1d5db, #9ca3af)">
                <span class="text-4xl">🥈</span>
            </div>
            <div class="text-center mb-3">
                <p class="font-bold text-gray-900">{{ $r2->mitra->nama }}</p>
                <p class="text-xs text-gray-500">{{ $u2?->tim->nama_tim ?? '-' }}</p>
                <div class="mt-2 px-3 py-1.5 bg-gray-100 rounded-lg">
                    <p class="text-xl font-bold text-gray-700">{{ round($r2->nilai_akhir, 4) }}</p>
                    <p class="text-xs text-gray-400">Skor SMART</p>
                </div>
            </div>
            <div class="w-36 h-28 rounded-t-lg flex items-center justify-center shadow-lg"
                 style="background: linear-gradient(to top, #9ca3af, #d1d5db)">
                <span class="text-4xl font-bold text-white">2</span>
            </div>
        </div>
        @endif

        {{-- Rank 1 --}}
        @if($top5->count() >= 1)
        @php $r1 = $top5->get(0); $u1 = \App\Models\Usulan::with('tim')->where('id_periode',$periode->id)->where('id_mitra',$r1->id_mitra)->first(); @endphp
        <div class="flex flex-col items-center -mt-8">
            <div class="w-32 h-32 rounded-full flex items-center justify-center mb-3 shadow-2xl border-4 border-white ring-4 ring-yellow-200"
                 style="background: linear-gradient(135deg, #fbbf24, #f59e0b, #d97706)">
                <span class="text-5xl">🥇</span>
            </div>
            <div class="text-center mb-3">
                <p class="font-bold text-xl text-gray-900">{{ $r1->mitra->nama }}</p>
                <p class="text-xs text-gray-500">{{ $u1?->tim->nama_tim ?? '-' }}</p>
                <div class="mt-2 px-4 py-2 rounded-lg border-2 border-yellow-400"
                     style="background: linear-gradient(135deg, #fefce8, #fef9c3)">
                    <p class="text-2xl font-bold text-yellow-700">{{ round($r1->nilai_akhir, 4) }}</p>
                    <p class="text-xs text-yellow-600 font-medium">Skor SMART</p>
                </div>
            </div>
            <div class="w-36 h-40 rounded-t-lg flex items-center justify-center shadow-xl"
                 style="background: linear-gradient(to top, #f59e0b, #fbbf24)">
                <span class="text-5xl font-bold text-white">1</span>
            </div>
        </div>
        @endif

        {{-- Rank 3 --}}
        @if($top5->count() >= 3)
        @php $r3 = $top5->get(2); $u3 = \App\Models\Usulan::with('tim')->where('id_periode',$periode->id)->where('id_mitra',$r3->id_mitra)->first(); @endphp
        <div class="flex flex-col items-center">
            <div class="w-24 h-24 rounded-full flex items-center justify-center mb-3 shadow-xl border-4 border-white"
                 style="background: linear-gradient(135deg, #fb923c, #ea580c)">
                <span class="text-4xl">🥉</span>
            </div>
            <div class="text-center mb-3">
                <p class="font-bold text-gray-900">{{ $r3->mitra->nama }}</p>
                <p class="text-xs text-gray-500">{{ $u3?->tim->nama_tim ?? '-' }}</p>
                <div class="mt-2 px-3 py-1.5 bg-orange-50 rounded-lg">
                    <p class="text-xl font-bold text-orange-700">{{ round($r3->nilai_akhir, 4) }}</p>
                    <p class="text-xs text-orange-400">Skor SMART</p>
                </div>
            </div>
            <div class="w-36 h-20 rounded-t-lg flex items-center justify-center shadow-lg"
                 style="background: linear-gradient(to top, #ea580c, #fb923c)">
                <span class="text-3xl font-bold text-white">3</span>
            </div>
        </div>
        @endif
    </div>
</div>

{{-- Bobot Kriteria --}}
<div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-lg font-bold text-gray-900">⚖️ Bobot Kriteria Saat Ini</h2>
        <a href="{{ route('admin.periode.ahp', $periode->id) }}"
           class="flex items-center gap-2 px-4 py-2 bg-[#2E75B6] text-white rounded-lg text-sm hover:bg-[#1F4E79] transition">
            Lihat Detail AHP
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/></svg>
        </a>
    </div>
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
        @foreach($kriteria as $k)
        @php
            $persen = $k->masuk_ahp
                ? round(($bobotMap[$k->id] ?? 0) * 100, 2)
                : round(($k->bobot_tetap ?? 0) * 100, 2);
            $colors = ['C1'=>'bg-blue-50 text-blue-700','C2'=>'bg-green-50 text-green-700','C3'=>'bg-purple-50 text-purple-700','C4'=>'bg-orange-50 text-orange-700','C5'=>'bg-pink-50 text-pink-700'];
            $color = $colors[$k->kode] ?? 'bg-gray-50 text-gray-700';
        @endphp
        <div class="text-center p-4 rounded-xl {{ $color }}">
            <p class="text-2xl font-bold">{{ $persen }}%</p>
            <p class="text-xs mt-1 font-medium">{{ $k->kode }} — {{ Str::limit($k->nama, 12) }}</p>
        </div>
        @endforeach
    </div>
</div>

{{-- Ranking Table Top 5 --}}
<div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
    <div class="p-5 border-b border-gray-200">
        <div class="flex items-center justify-between mb-3">
            <div>
                <div class="flex items-center gap-3">
                    <h2 class="text-lg font-bold text-gray-900">🏆 Top 5 Mitra Teladan Terpilih</h2>
                    <span class="px-3 py-1 bg-yellow-100 text-yellow-800 text-xs font-bold rounded-full">RANKING 1–5</span>
                </div>
                <p class="text-sm text-gray-500 mt-0.5">5 mitra dengan skor tertinggi dari {{ $hasil->count() }} finalis</p>
            </div>
        </div>
        {{-- Search --}}
        <div class="relative">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M15.5 14h-.79l-.28-.27A6.471 6.471 0 0 0 16 9.5 6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
            <input type="text" id="search-mitra" placeholder="Cari nama mitra..."
                oninput="filterMitra()"
                class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left py-3 px-4 text-xs font-semibold text-gray-500 uppercase">Rank</th>
                    <th class="text-left py-3 px-4 text-xs font-semibold text-gray-500 uppercase">Nama</th>
                    <th class="text-left py-3 px-4 text-xs font-semibold text-gray-500 uppercase">Tim</th>
                    @foreach($kriteria as $k)
                    <th class="text-center py-3 px-3 text-xs font-semibold text-gray-500 uppercase">{{ $k->kode }}</th>
                    @endforeach
                    <th class="text-left py-3 px-4 text-xs font-semibold text-gray-500 uppercase">Skor SMART</th>
                </tr>
            </thead>
            <tbody id="tbody-mitra" class="divide-y divide-gray-100">
                @foreach($top5 as $h)
                @php
                    $detail = json_decode($h->detail_raw, true) ?? [];
                    $usulan = \App\Models\Usulan::with('tim')->where('id_periode',$periode->id)->where('id_mitra',$h->id_mitra)->first();
                    $rowBg  = $h->ranking == 1 ? 'bg-yellow-50' : ($h->ranking == 2 ? 'bg-gray-50' : ($h->ranking == 3 ? 'bg-orange-50' : ''));
                @endphp
                <tr class="mitra-row hover:bg-gray-50 transition {{ $rowBg }}"
                    data-nama="{{ strtolower($h->mitra->nama) }}">
                    <td class="py-4 px-4">
                        <div class="w-9 h-9 rounded-full flex items-center justify-center font-bold text-sm
                            {{ $h->ranking == 1 ? 'bg-yellow-400 text-yellow-900' :
                               ($h->ranking == 2 ? 'bg-gray-300 text-gray-700' :
                               ($h->ranking == 3 ? 'bg-orange-300 text-orange-800' :
                               'bg-blue-100 text-blue-700')) }}">
                            {{ $h->ranking == 1 ? '🥇' : ($h->ranking == 2 ? '🥈' : ($h->ranking == 3 ? '🥉' : $h->ranking)) }}
                        </div>
                    </td>
                    <td class="py-4 px-4 font-medium text-gray-900">{{ $h->mitra->nama }}</td>
                    <td class="py-4 px-4 text-gray-500 text-sm">{{ $usulan?->tim->nama_tim ?? '-' }}</td>
                    @foreach($kriteria as $k)
                    <td class="py-4 px-3 text-center text-sm text-gray-600">{{ $detail[$k->kode] ?? '—' }}</td>
                    @endforeach
                    <td class="py-4 px-4">
                        <div class="flex items-center gap-2">
                            <div class="w-24 bg-gray-200 rounded-full h-2">
                                <div class="h-2 rounded-full bg-blue-500"
                                     style="width: {{ min(round($h->nilai_akhir * 100), 100) }}%"></div>
                            </div>
                            <span class="text-sm font-bold text-blue-700">{{ round($h->nilai_akhir, 4) }}</span>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Tombol konfirmasi --}}
    <div class="p-5 bg-gray-50 border-t border-gray-200">
        @if(!$sudahKonfirmasi)
        <form action="{{ route('supervisor.konfirmasi') }}" method="POST"
              onsubmit="return confirm('Konfirmasi Top 5 ini sebagai mitra teladan AMS {{ $periode->tahun }}?\n\nAksi ini tidak bisa dibatalkan.')">
            @csrf
            <button type="submit"
                class="w-full py-3 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 transition flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                Konfirmasi Top 5 Sebagai Mitra Teladan AMS {{ $periode->tahun }}
            </button>
        </form>
        @else
        <div class="text-center py-2">
            <span class="text-green-600 font-semibold">✓ Top 5 sudah dikonfirmasi</span>
            <a href="{{ route('supervisor.ranking') }}" class="ml-3 text-sm text-blue-600 underline">Lihat detail & override →</a>
        </div>
        @endif
    </div>
</div>

@endif
</div>

@push('scripts')
<script>
function filterMitra() {
    const search = document.getElementById('search-mitra').value.toLowerCase();
    document.querySelectorAll('.mitra-row').forEach(row => {
        const nama = row.getAttribute('data-nama');
        row.style.display = nama.includes(search) ? '' : 'none';
    });
}
</script>
@endpush

@endsection