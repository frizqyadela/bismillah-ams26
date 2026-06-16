@extends('layouts.app')
@section('title', 'Monitoring Nilai')
@section('page-title', 'Monitoring Nilai')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Monitoring Nilai</h1>
            <p class="text-gray-500 text-sm mt-1">
                @if($periode)
                Pantau progres pengisian nilai kriteria (manual) semua kandidat — AMS {{ $periode->tahun }}
                @else
                Belum ada periode aktif
                @endif
            </p>
        </div>

        @if($periode)
            @if($sudahKonfirmasi)
                <button disabled
                    class="inline-flex items-center gap-2 px-5 py-2.5 bg-gray-200 text-gray-400 rounded-lg font-semibold cursor-not-allowed">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2z"/></svg>
                    Sudah Dikonfirmasi (Final)
                </button>
            @elseif($hasilSmart)
                <a href="{{ route('admin.smart.proses') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition shadow">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 14l-5-5 1.41-1.41L10 14.17l7.59-7.59L21 8l-9 9z"/></svg>
                    Lihat Proses SMART →
                </a>
            @elseif($siapHitung)
                <form action="{{ route('admin.smart.hitung') }}" method="POST"
                      onsubmit="event.preventDefault();amsConfirm({title:'Hitung SMART Sekarang?',message:'Pastikan semua nilai Kriteria sudah terisi sebelum melanjutkan.',type:'calc',confirmText:'Ya, Hitung SMART',onConfirm:()=>this.submit()})">
                    @csrf
                    <button type="submit"
                        class="inline-flex items-center gap-2 px-5 py-2.5 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 transition shadow">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 14l-5-5 1.41-1.41L10 14.17l7.59-7.59L21 8l-9 9z"/></svg>
                        Hitung SMART Sekarang
                    </button>
                </form>
            @else
                <button disabled
                    class="inline-flex items-center gap-2 px-5 py-2.5 bg-gray-200 text-gray-400 rounded-lg font-semibold cursor-not-allowed">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2z"/></svg>
                    Nilai Belum Lengkap
                </button>
            @endif
        @endif
    </div>

    @if(!$periode)
    <div class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg text-yellow-800 text-sm">
        Belum ada periode aktif.
    </div>
    @else

    {{-- Progress overview --}}
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 text-center">
            <p class="text-xs text-gray-500 mb-1">Total Kandidat</p>
            <p class="text-2xl font-bold text-gray-900">{{ $totalKandidat }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 text-center">
            <p class="text-xs text-gray-500 mb-1">Nilai Ketua Tim Lengkap</p>
            <p class="text-2xl font-bold {{ $totalLengkapKetua == $totalKandidat ? 'text-green-600' : 'text-orange-500' }}">
                {{ $totalLengkapKetua }}/{{ $totalKandidat }}
            </p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 text-center">
            <p class="text-xs text-gray-500 mb-1">Lengkap Keuangan</p>
            <p class="text-2xl font-bold {{ $totalLengkapKeu == $totalKandidat ? 'text-green-600' : 'text-orange-500' }}">
                {{ $totalLengkapKeu }}/{{ $totalKandidat }}
            </p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 text-center">
            <p class="text-xs text-gray-500 mb-1">Semua Lengkap</p>
            <p class="text-2xl font-bold {{ $totalLengkap == $totalKandidat ? 'text-green-600' : 'text-orange-500' }}">
                {{ $totalLengkap }}/{{ $totalKandidat }}
            </p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 text-center">
            <p class="text-xs text-gray-500 mb-1">Status SMART</p>
            @if($sudahKonfirmasi)
            <span class="text-xs bg-purple-100 text-purple-700 px-2 py-1 rounded-full font-semibold">🔒 Final</span>
            @elseif($hasilSmart)
            <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded-full font-semibold">✓ Sudah Dihitung</span>
            @else
            <span class="text-xs bg-gray-100 text-gray-500 px-2 py-1 rounded-full font-semibold">Belum</span>
            @endif
        </div>
    </div>

    {{-- Banner status --}}
    @if($sudahKonfirmasi)
    <div class="flex items-center gap-3 p-4 bg-purple-50 border border-purple-300 rounded-xl mt-4">
        <svg class="w-6 h-6 text-purple-600 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/></svg>
        <p class="text-purple-800 font-medium text-sm">Supervisor telah mengkonfirmasi Top 5 Mitra Teladan. Perhitungan SMART bersifat <strong>final</strong> dan tidak dapat diubah lagi. Lihat hasil di <a href="{{ route('admin.ranking.index') }}" class="underline font-bold">Ranking & Laporan</a>.</p>
    </div>
    @elseif($siapHitung && !$hasilSmart)
    <div class="flex items-center gap-3 p-4 bg-green-50 border border-green-300 rounded-xl mt-4">
        <svg class="w-6 h-6 text-green-600 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
        <p class="text-green-800 font-medium text-sm">Semua nilai sudah lengkap! Klik tombol <strong>"Hitung SMART Sekarang"</strong> untuk menghitung ranking.</p>
    </div>
    @elseif($hasilSmart)
    <div class="flex items-center gap-3 p-4 bg-blue-50 border border-blue-300 rounded-xl mt-4">
        <svg class="w-6 h-6 text-blue-600 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
        <p class="text-blue-800 font-medium text-sm">Perhitungan SMART sudah selesai. Untuk menghitung ulang, gunakan tombol <strong>"Hitung Ulang"</strong> di halaman <a href="{{ route('admin.smart.proses') }}" class="underline font-bold">Proses SMART</a>. Lihat juga <a href="{{ route('admin.ranking.index') }}" class="underline font-bold">Ranking & Laporan</a>.</p>
    </div>
    @else
    <div class="flex items-center gap-3 p-4 bg-orange-50 border border-orange-200 rounded-xl mt-4">
        <svg class="w-6 h-6 text-orange-500 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/></svg>
        <p class="text-orange-800 text-sm">Masih ada nilai yang belum diisi. Tombol hitung SMART akan aktif setelah semua nilai lengkap.</p>
    </div>
    @endif

    {{-- Filter --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 mt-4">
        <form method="GET" action="{{ route('admin.monitoring.nilai') }}" class="flex flex-wrap gap-3 items-center">
            <select name="tim" onchange="this.form.submit()"
                class="pl-3 pr-10 py-2 min-w-[160px] border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">Semua Tim</option>
                @foreach($timList as $t)
                <option value="{{ $t->id_tim }}" {{ request('tim') == $t->id_tim ? 'selected' : '' }}>
                    {{ $t->nama_tim }}
                </option>
                @endforeach
            </select>
            <select name="status" onchange="this.form.submit()"
                class="pl-3 pr-10 py-2 min-w-[160px] border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">Semua Status</option>
                <option value="lengkap" {{ request('status') == 'lengkap' ? 'selected' : '' }}>Lengkap</option>
                <option value="belum_c5" {{ request('status') == 'belum_c5' ? 'selected' : '' }}>Belum Lengkap Keuangan</option>
                <option value="belum" {{ request('status') == 'belum' ? 'selected' : '' }}>Belum Dinilai</option>
            </select>
            @if(request('tim') || request('status'))
            <a href="{{ route('admin.monitoring.nilai') }}" class="px-3 py-2 text-sm text-gray-500 hover:text-gray-700">Reset</a>
            @endif
            <span class="text-sm text-gray-400 ml-auto">{{ $data->count() }} kandidat</span>
        </form>
    </div>

    {{-- Tabel --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden pb-32">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">No</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase cursor-pointer hover:bg-gray-100 transition group select-none" onclick="toggleSortNama()">
                            <div class="flex items-center gap-1">
                                Mitra & Justifikasi
                                <span id="sort-icon" class="text-gray-300 group-hover:text-blue-500">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path></svg>
                                </span>
                            </div>
                        </th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Tim</th>
                        @foreach($kriteriaAktif as $k)
                        <th class="text-center px-3 py-3 text-xs font-semibold text-gray-500 uppercase">{{ $k->kode }}</th>
                        @endforeach
                        <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100" id="table-body">
                    @forelse($data as $idx => $row)
                    @php
                        $lengkapAll  = $row['is_lengkap'];
                        $lengkapKetua = $row['is_lengkap_ketua'];
                        $statusBadge = $lengkapAll
                            ? ['label'=>'Lengkap',  'class'=>'bg-green-100 text-green-700']
                            : ($lengkapKetua
                                ? ['label'=>'Belum Lengkap Keuangan', 'class'=>'bg-yellow-100 text-yellow-700']
                                : ['label'=>'Belum Lengkap Ketua',    'class'=>'bg-red-100 text-red-600']);
                    @endphp
                    <tr class="hover:bg-gray-50 transition sortable-row" data-nama="{{ strtolower($row['nama']) }}">
                        <td class="px-4 py-3 text-sm text-gray-500">{{ $idx + 1 }}</td>
                        
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="text-sm font-medium text-gray-900">{{ $row['nama'] }}</p>
                                
                                {{-- TOOLTIP JUSTIFIKASI --}}
                                @if(!empty($row['alasan_pengusulan']))
                                <div class="relative group cursor-help">
                                    <span class="bg-amber-100 text-amber-700 text-[10px] font-bold px-2 py-0.5 rounded-full border border-amber-300 shadow-sm flex items-center gap-1 transition-all group-hover:bg-amber-200">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                                        Justifikasi
                                    </span>
                                    
                                    <div class="absolute top-full left-0 mt-2 hidden group-hover:block w-80 z-50 animate-in fade-in duration-200">
                                        <div class="bg-gray-900 text-white text-xs rounded-xl p-3.5 shadow-2xl border border-gray-700 relative">
                                            <p class="font-bold text-amber-400 mb-2 border-b border-gray-700 pb-1.5 uppercase tracking-tighter">Catatan Ketua Tim:</p>
                                            <div class="text-gray-200 italic leading-relaxed space-y-2">
                                                @php
                                                    $alasanFormatted = preg_replace('/\[Dari Peringkat #(\d+)\]/', '<span class="inline-block bg-red-500 text-white px-1.5 py-0.5 rounded text-[10px] font-bold tracking-wider mr-1 shadow-sm not-italic">RANK #$1</span>', $row['alasan_pengusulan']);
                                                @endphp
                                                {!! $alasanFormatted !!}
                                            </div>
                                            <div class="absolute -top-1.5 left-6 w-3 h-3 bg-gray-900 transform rotate-45 border-t border-l border-gray-700"></div>
                                        </div>
                                    </div>
                                </div>
                                @endif

                                {{-- BADGE PERNAH TELADAN DIKEMBALIKAN DISINI --}}
                                @if($row['pernah_menang'])
                                <span class="text-xs bg-red-100 text-red-600 px-1.5 py-0.5 rounded-full font-semibold border border-red-200">🏆 Pernah Teladan</span>
                                @endif
                            </div>
                            <p class="text-xs text-gray-400 font-mono mt-0.5">{{ $row['kode_mitra'] }}</p>
                        </td>

                        <td class="py-4 px-4 border-b border-gray-100">
                            <div class="flex flex-wrap gap-1">
                                @php 
                                    $daftarTim = is_array($row['tim']) ? $row['tim'] : [$row['tim']]; 
                                @endphp
                                @foreach($daftarTim as $namaTim)
                                    <span class="inline-block text-[10px] font-bold uppercase tracking-wider bg-blue-50 text-blue-700 px-2.5 py-1 rounded-md border border-blue-200">
                                        {{ $namaTim }}
                                    </span>
                                @endforeach
                            </div>
                        </td>
                        @foreach($kriteriaAktif as $k)
                        <td class="px-3 py-3 text-center">
                            @if($row[$k->kode] !== null)
                            <span class="text-sm font-semibold {{ $k->tipe_input == 'otomatis' && $row[$k->kode] > 0 ? 'text-blue-700' : 'text-gray-900' }}">
                                {{ $row[$k->kode] }}
                            </span>
                            @else
                            <span class="text-gray-300 text-lg">—</span>
                            @endif
                        </td>
                        @endforeach
                        <td class="px-4 py-3 text-center">
                            <span class="px-2 py-1 text-[10px] font-bold uppercase rounded-full {{ $statusBadge['class'] }}">
                                {{ $statusBadge['label'] }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-4 py-12 text-center text-gray-400">
                            <p class="font-medium">Belum ada kandidat</p>
                            <p class="text-sm mt-1">Kandidat akan muncul setelah ketua tim mengusulkan nominasi</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @endif
</div>

@push('scripts')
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

    rows.forEach(row => tbody.appendChild(row));

    rows.forEach((row, index) => {
        row.querySelector('td:first-child').textContent = index + 1;
    });

    if (sortDirection === 1) {
        icon.innerHTML = '<svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12"></path></svg>';
    } else {
        icon.innerHTML = '<svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h9m5-4v12m0 0l-4-4m4 4l4-4"></path></svg>';
    }
}
</script>
@endpush
@endsection