@extends('layouts.supervisor')
@section('title', 'Dashboard Kepala BPS')

@section('content')
<div class="space-y-6">
    
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Dashboard Kepala BPS</h1>
            <p class="text-gray-500 text-sm mt-1">
                Selamat datang, <span class="font-semibold">{{ Auth::user()->nama }}</span>
                @if($periode) — <span class="text-blue-700 font-bold">{{ $periode->nama_periode }}</span> @endif
            </p>
        </div>
        <div class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 rounded-xl shadow-sm text-sm font-bold text-gray-700">
            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span id="live-clock">Memuat waktu...</span>
        </div>
    </div>
    

    @if(!$periode || $hasil->isEmpty())
    <div class="bg-white rounded-2xl border border-gray-100 shadow-md shadow-gray-200/50 p-12 text-center text-gray-400 mt-4">
        <svg class="w-16 h-16 mx-auto mb-4 text-gray-200" fill="currentColor" viewBox="0 0 24 24"><path d="M19 5h-2V3H7v2H5c-1.1 0-2 .9-2 2v1c0 2.55 1.92 4.63 4.39 4.94A5.01 5.01 0 0011 15.9V18H9v2h6v-2h-2v-2.1a5.01 5.01 0 003.61-2.96C19.08 12.63 21 10.55 21 8V7c0-1.1-.9-2-2-2z"/></svg>
        <p class="font-bold text-lg text-gray-600">Hasil SMART belum tersedia</p>
        <p class="text-sm mt-1">Tunggu Tim Admin menyelesaikan perhitungan SMART</p>
    </div>
    @else

    @if(session('success'))
    <div class="flex items-center gap-3 p-4 bg-emerald-50 border border-emerald-200 rounded-2xl text-emerald-800 text-sm shadow-sm">
        <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
        {{ session('success') }}
    </div>
    @endif

    {{-- Banner Utama --}}
    <div class="rounded-2xl p-8 text-white shadow-lg relative overflow-hidden"
         style="background: linear-gradient(135deg, #002b6a 0%, #1e40af 100%)">
        {{-- Dekorasi Background --}}
        <div class="absolute top-0 right-0 -mt-10 -mr-10 w-40 h-40 bg-white opacity-5 rounded-full blur-2xl"></div>
        <div class="absolute bottom-0 right-20 w-24 h-24 bg-blue-400 opacity-20 rounded-full blur-xl"></div>
        
        <div class="relative z-10">
            <h1 class="text-3xl font-black mb-2 flex items-center gap-3">
                <span class="text-4xl drop-shadow-md">🏆</span> Top 5 Mitra Teladan {{ $periode->nama_periode }}
            </h1>
            <p class="text-blue-100 text-sm font-medium mb-4">
                Berdasarkan metode SMART | Ranking 1–5 dari {{ $hasil->count() }} finalis
            </p>
            @if($ahpValid)
            <span class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-500/20 border border-emerald-400/50 text-emerald-50 rounded-full text-xs font-bold tracking-wider uppercase shadow-sm backdrop-blur-sm">
                ✅ CR AHP = {{ round($ahpValid->cr, 4) }} — Bobot Valid
            </span>
            @endif
        </div>
    </div>

    {{-- Podium Top 3 --}}
    @php $top5 = $hasil->take(5); @endphp
    <div class="bg-white rounded-2xl border border-gray-100 shadow-md shadow-gray-200/50 p-8 pt-10">
        <h2 class="text-2xl font-black text-gray-900 mb-1 text-center">Top 3 Mitra Terbaik</h2>
        <p class="text-center text-sm text-gray-500 mb-12">Podium 3 teratas dari 5 Mitra Teladan terpilih</p>

        <div class="flex items-end justify-center gap-4 sm:gap-8 mb-4">

            {{-- Rank 2 (Perak) --}}
            @if($top5->count() >= 2)
            @php 
                $r2 = $top5->get(1); 
                $t2 = \App\Models\Usulan::with('tim')->where('id_periode',$periode->id)->where('id_mitra',$r2->id_mitra)->get()->pluck('tim.nama_tim')->filter()->unique()->toArray();
            @endphp
            <div class="flex flex-col items-center w-1/3 max-w-[160px]">
                <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full flex items-center justify-center mb-4 shadow-lg border-4 border-white z-10"
                     style="background: linear-gradient(135deg, #f3f4f6, #9ca3af)">
                    <span class="text-3xl sm:text-4xl drop-shadow-sm">🥈</span>
                </div>
                <div class="text-center mb-4 px-2">
                    <p class="font-bold text-gray-900 leading-tight text-sm sm:text-base">{{ $r2->mitra->nama }}</p>
                    <p class="text-[10px] sm:text-xs text-gray-500 mt-1 leading-tight">{{ !empty($t2) ? implode(' & ', $t2) : '-' }}</p>
                    <div class="mt-2 px-2 py-1 sm:px-3 sm:py-1.5 bg-gray-50 border border-gray-200 rounded-lg shadow-sm inline-block">
                        <p class="text-sm sm:text-lg font-black text-gray-700">{{ round($r2->nilai_akhir, 4) }}</p>
                    </div>
                </div>
                <div class="w-full h-24 sm:h-32 rounded-t-xl flex items-start justify-center pt-4 shadow-inner border border-gray-200 border-b-0"
                     style="background: linear-gradient(to top, #e5e7eb, #f9fafb)">
                    <span class="text-4xl font-black text-gray-300 drop-shadow-sm">2</span>
                </div>
            </div>
            @endif

            {{-- Rank 1 (Emas) --}}
            @if($top5->count() >= 1)
            @php 
                $r1 = $top5->get(0); 
                $t1 = \App\Models\Usulan::with('tim')->where('id_periode',$periode->id)->where('id_mitra',$r1->id_mitra)->get()->pluck('tim.nama_tim')->filter()->unique()->toArray();
            @endphp
            <div class="flex flex-col items-center w-1/3 max-w-[180px] -mt-10">
                <div class="w-24 h-24 sm:w-32 sm:h-32 rounded-full flex items-center justify-center mb-4 shadow-xl border-4 border-white ring-4 ring-yellow-100 z-10"
                     style="background: linear-gradient(135deg, #fde047, #f59e0b, #d97706)">
                    <span class="text-4xl sm:text-5xl drop-shadow-md">🥇</span>
                </div>
                <div class="text-center mb-4 px-2">
                    <p class="font-black text-base sm:text-lg text-gray-900 leading-tight">{{ $r1->mitra->nama }}</p>
                    <p class="text-[10px] sm:text-xs text-gray-500 mt-1 font-medium leading-tight">{{ !empty($t1) ? implode(' & ', $t1) : '-' }}</p>
                    <div class="mt-2 px-3 py-1.5 sm:px-4 sm:py-2 rounded-lg border border-yellow-300 shadow-sm inline-block"
                         style="background: linear-gradient(135deg, #fefce8, #fef9c3)">
                        <p class="text-lg sm:text-2xl font-black text-yellow-700">{{ round($r1->nilai_akhir, 4) }}</p>
                    </div>
                </div>
                <div class="w-full h-32 sm:h-44 rounded-t-xl flex items-start justify-center pt-4 shadow-inner border border-yellow-200 border-b-0"
                     style="background: linear-gradient(to top, #fde68a, #fef08a)">
                    <span class="text-5xl font-black text-yellow-100 drop-shadow-sm">1</span>
                </div>
            </div>
            @endif

            {{-- Rank 3 (Perunggu) --}}
            @if($top5->count() >= 3)
            @php 
                $r3 = $top5->get(2); 
                $t3 = \App\Models\Usulan::with('tim')->where('id_periode',$periode->id)->where('id_mitra',$r3->id_mitra)->get()->pluck('tim.nama_tim')->filter()->unique()->toArray();
            @endphp
            <div class="flex flex-col items-center w-1/3 max-w-[160px]">
                <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full flex items-center justify-center mb-4 shadow-lg border-4 border-white z-10"
                     style="background: linear-gradient(135deg, #fdba74, #ea580c)">
                    <span class="text-3xl sm:text-4xl drop-shadow-sm">🥉</span>
                </div>
                <div class="text-center mb-4 px-2">
                    <p class="font-bold text-gray-900 leading-tight text-sm sm:text-base">{{ $r3->mitra->nama }}</p>
                    <p class="text-[10px] sm:text-xs text-gray-500 mt-1 leading-tight">{{ !empty($t3) ? implode(' & ', $t3) : '-' }}</p>
                    <div class="mt-2 px-2 py-1 sm:px-3 sm:py-1.5 bg-orange-50 border border-orange-200 rounded-lg shadow-sm inline-block">
                        <p class="text-sm sm:text-lg font-black text-orange-700">{{ round($r3->nilai_akhir, 4) }}</p>
                    </div>
                </div>
                <div class="w-full h-20 sm:h-24 rounded-t-xl flex items-start justify-center pt-4 shadow-inner border border-orange-200 border-b-0"
                     style="background: linear-gradient(to top, #ffedd5, #fff7ed)">
                    <span class="text-4xl font-black text-orange-200 drop-shadow-sm">3</span>
                </div>
            </div>
            @endif
        </div>
    </div>

    {{-- Bobot Kriteria --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-md shadow-gray-200/50 p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-lg font-bold text-gray-900">⚖️ Bobot Kriteria Saat Ini</h2>
            <a href="{{ route('admin.periode.proses-ahp', $periode->id) }}"
               class="flex items-center gap-2 px-4 py-2 bg-gray-50 border border-gray-200 text-gray-700 rounded-lg text-xs font-bold uppercase tracking-wider hover:bg-gray-100 transition shadow-sm">
                Detail AHP
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/></svg>
            </a>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-4">
            @foreach($kriteria as $k)
            @php
                $persen = $k->masuk_ahp
                    ? round(($bobotMap[$k->id] ?? 0) * 100, 2)
                    : round(($k->bobot_tetap ?? 0) * 100, 2);
                $colors = [
                    'C1'=>'bg-gradient-to-br from-blue-50 to-white border border-blue-100 text-blue-700',
                    'C2'=>'bg-gradient-to-br from-indigo-50 to-white border border-indigo-100 text-indigo-700',
                    'C3'=>'bg-gradient-to-br from-purple-50 to-white border border-purple-100 text-purple-700',
                    'C4'=>'bg-gradient-to-br from-emerald-50 to-white border border-emerald-100 text-emerald-700',
                    'C5'=>'bg-gradient-to-br from-orange-50 to-white border border-orange-100 text-orange-700'
                ];
                $color = $colors[$k->kode] ?? 'bg-gray-50 border border-gray-200 text-gray-700';
            @endphp
            <div class="text-center p-4 rounded-2xl shadow-sm hover:shadow-md transition duration-300 {{ $color }}">
                <p class="text-2xl font-black">{{ $persen }}%</p>
                <p class="text-[10px] mt-1 font-bold uppercase tracking-wider">{{ $k->kode }}</p>
                <p class="text-xs mt-0.5 font-medium text-gray-500 truncate" title="{{ $k->nama }}">{{ $k->nama }}</p>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Ranking Table Top 5 --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-md shadow-gray-200/50 overflow-hidden flex flex-col">
        <div class="p-6 border-b border-gray-100 bg-white">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-4">
                <div>
                    <div class="flex items-center gap-3">
                        <h2 class="text-xl font-bold text-gray-900">Daftar Lengkap Top 5</h2>
                        <span class="px-3 py-1 bg-yellow-50 border border-yellow-200 text-yellow-700 text-[10px] font-black uppercase tracking-wider rounded-full shadow-sm">RANKING 1–5</span>
                    </div>
                    <p class="text-sm text-gray-500 mt-1">Detail skor dari 5 mitra dengan nilai tertinggi</p>
                </div>
                {{-- Search --}}
                <div class="relative w-full sm:w-64">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <input type="text" id="search-mitra" placeholder="Cari nama mitra..."
                        oninput="filterMitra()"
                        class="w-full pl-9 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition">
                </div>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50/50">
                    <tr>
                        <th class="text-left py-4 px-6 text-xs font-bold text-gray-500 uppercase tracking-wider">Rank</th>
                        <th class="text-left py-4 px-6 text-xs font-bold text-gray-500 uppercase tracking-wider">Nama & Tim</th>
                        @foreach($kriteria as $k)
                        <th class="text-center py-4 px-3 text-[10px] font-bold text-gray-500 uppercase tracking-wider" title="{{ $k->nama }}">{{ $k->kode }}</th>
                        @endforeach
                        <th class="text-left py-4 px-6 text-xs font-bold text-gray-500 uppercase tracking-wider">Skor SMART</th>
                    </tr>
                </thead>
                <tbody id="tbody-mitra" class="divide-y divide-gray-50">
                    @foreach($top5 as $h)
                    @php
                        $detail = json_decode($h->detail_raw, true) ?? [];
                        // Ambil semua tim untuk kandidat ini di tabel
                        $daftarTim = \App\Models\Usulan::with('tim')
                            ->where('id_periode',$periode->id)
                            ->where('id_mitra',$h->id_mitra)
                            ->get()
                            ->pluck('tim.nama_tim')
                            ->filter()
                            ->unique();
                    @endphp
                    <tr class="mitra-row hover:bg-blue-50/30 transition" data-nama="{{ strtolower($h->mitra->nama) }}">
                        <td class="py-4 px-6">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center font-black text-sm shadow-sm
                                {{ $h->ranking == 1 ? 'bg-gradient-to-br from-yellow-300 to-amber-500 text-white' :
                                   ($h->ranking == 2 ? 'bg-gradient-to-br from-gray-200 to-gray-400 text-gray-800' :
                                   ($h->ranking == 3 ? 'bg-gradient-to-br from-orange-300 to-orange-600 text-white' :
                                   'bg-gray-100 border border-gray-200 text-gray-500')) }}">
                                {{ $h->ranking == 1 ? '1' : ($h->ranking == 2 ? '2' : ($h->ranking == 3 ? '3' : $h->ranking)) }}
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            <p class="font-bold text-gray-900 text-sm">{{ $h->mitra->nama }}</p>
                            
                            {{-- Modifikasi Badge Tim menjadi Multi-Tim --}}
                            <div class="flex flex-wrap gap-1 mt-1">
                                @forelse($daftarTim as $namaTim)
                                    <span class="inline-block px-2.5 py-0.5 bg-gray-100 border border-gray-200 text-gray-600 rounded-md text-[10px] font-bold uppercase tracking-wider whitespace-nowrap">
                                        {{ $namaTim }}
                                    </span>
                                @empty
                                    <span class="text-gray-400 italic text-[10px]">-</span>
                                @endforelse
                            </div>
                        </td>
                        @foreach($kriteria as $k)
                        <td class="py-4 px-3 text-center text-sm font-medium text-gray-600">{{ $detail[$k->kode] ?? '—' }}</td>
                        @endforeach
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3">
                                <div class="w-24 bg-gray-100 border border-gray-200/50 rounded-full h-2.5 overflow-hidden">
                                    <div class="h-full rounded-full {{ $h->ranking == 1 ? 'bg-gradient-to-r from-amber-400 to-amber-500' : 'bg-gradient-to-r from-blue-400 to-blue-600' }}"
                                         style="width: {{ min(round($h->nilai_akhir * 100), 100) }}%"></div>
                                </div>
                                <span class="text-base font-black text-gray-800 w-12">{{ round($h->nilai_akhir, 4) }}</span>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

{{-- Tombol Konfirmasi --}}
        <div class="p-6 bg-gray-50/50 border-t border-gray-100 flex items-center justify-between mt-auto">
            @if(!$sudahKonfirmasi)
            <div class="flex-1 max-w-xl mx-auto">
                {{-- Diubah menjadi tombol Link/Redirect ke halaman Ranking --}}
                <a href="{{ route('supervisor.ranking') }}"
                    class="w-full flex items-center justify-center gap-2 py-3.5 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-xl font-bold hover:from-blue-700 hover:to-blue-800 transition shadow-md shadow-blue-500/30">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                    Tinjau & Konfirmasi Top 5 di Halaman Ranking →
                </a>
            </div>
            @else
            <div class="w-full flex flex-col sm:flex-row items-center justify-center gap-4 py-2">
                <span class="inline-flex items-center gap-2 px-4 py-2 bg-green-100 border border-green-200 text-green-700 rounded-full font-bold text-sm shadow-sm">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                    Top 5 Telah Dikonfirmasi
                </span>
                <a href="{{ route('supervisor.ranking') }}" class="text-sm text-blue-600 hover:text-blue-800 font-bold underline decoration-2 underline-offset-4 transition">
                    Lihat detail laporan →
                </a>
            </div>
            @endif
        </div>
    </div>

    @endif
</div>

@push('scripts')
<script src="{{ asset('js/dashboard-alive.js') }}"></script>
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

@push('scripts')
<script>
    function updateClock() {
        const now = new Date();
        const hariArr = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const bulanArr = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        
        const hari = hariArr[now.getDay()];
        const tanggal = now.getDate();
        const bulan = bulanArr[now.getMonth()];
        const tahun = now.getFullYear();
        
        // Pad dengan 0 di depan jika angka < 10 (contoh: 8 jadi 08)
        const jam = String(now.getHours()).padStart(2, '0');
        const menit = String(now.getMinutes()).padStart(2, '0');
        const detik = String(now.getSeconds()).padStart(2, '0');
        
        const formatWaktu = `${hari}, ${tanggal} ${bulan} ${tahun} • ${jam}:${menit}:${detik} WIB`;
        
        const clockEl = document.getElementById('live-clock');
        if (clockEl) {
            clockEl.textContent = formatWaktu;
        }
    }

    // Jalankan pertama kali saat halaman dimuat
    document.addEventListener('DOMContentLoaded', function() {
        updateClock();
        setInterval(updateClock, 1000);
    });
</script>
@endpush

@endsection