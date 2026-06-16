@extends('layouts.ketua')
@section('title', 'Input Ketepatan Waktu (C1)')
 
@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<style>
    .flatpickr-input { background: white !important; cursor: pointer; }
    .flatpickr-day.selected, .flatpickr-day.selected:hover { background: #002b6a; border-color: #002b6a; }
    .flatpickr-day:hover { background: #e8f0fe; }
</style>
@endpush
 
@section('content')
<div class="space-y-6">
 
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Input Tanggal Pengumpulan Dokumen</h1>
        <p class="text-gray-500 text-sm mt-1">Isi tanggal aktual mitra mengumpulkan dokumen — nilai C1 dihitung otomatis berdasarkan deadline yang sudah ditetapkan</p>
    </div>
 
    @php
        $smartDihitung = $periode ? \App\Models\HasilSmart::where('id_periode', $periode->id_periode)->exists() : false;
        // Pengecekan fase di sisi blade sebagai pengaman tambahan
        $fase3 = $periode ? \App\Models\FasePeriode::where('id_periode', $periode->id_periode)->where('fase', '3')->first() : null;
        $fase2TutupBlade = $fase3 && now()->gte($fase3->tanggal_buka);
        
        $terkunci = $smartDihitung || $fase2TutupBlade;
    @endphp
 
    @if(session('success'))
    <div class="flex items-center gap-3 p-4 bg-green-50 border border-green-200 rounded-lg text-green-800 text-sm">
        <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
        {{ session('success') }}
    </div>
    @endif
 
    {{-- ALERT TERKUNCI --}}
    @if($terkunci)
    <div class="flex items-center gap-3 p-4 bg-amber-50 border border-amber-200 rounded-lg text-amber-800 text-sm font-medium">
        <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/></svg>
        <span>
            @if($smartDihitung)
                Halaman dikunci karena perhitungan SMART sudah dilakukan.
            @else
                Halaman dikunci karena Fase Pencatatan Kegiatan (Fase 2) sudah berakhir.
            @endif
        </span>
    </div>
    @endif
 
    @if(!$tim || !$periode)
    <div class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg text-yellow-800 text-sm">
        {{ !$tim ? 'Anda belum di-assign ke tim.' : 'Belum ada periode aktif.' }}
    </div>
    @else
 
    {{-- Info cara kerja --}}
    <div class="bg-blue-50 border border-blue-200 rounded-xl p-5">
        <h3 class="font-bold text-blue-900 text-sm mb-3 flex items-center gap-2">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>
            Cara Kerja Perhitungan C1 (Otomatis)
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 text-sm text-blue-900">
            <div class="bg-white rounded-lg p-3 border border-blue-200">
                <div class="font-semibold text-green-700 mb-1">✅ Tepat waktu / lebih awal</div>
                <div class="font-mono text-lg font-bold">= 100</div>
            </div>
            <div class="bg-white rounded-lg p-3 border border-blue-200">
                <div class="font-semibold text-orange-700 mb-1">⚠️ Terlambat N hari</div>
                <div class="font-mono text-lg font-bold">= 100 − (N × {{ $pengurangSkor }})</div>
                <div class="text-xs text-gray-500 mt-1">minimal 0</div>
            </div>
            <div class="bg-white rounded-lg p-3 border border-blue-200">
                <div class="font-semibold text-blue-700 mb-1">📊 Nilai C1 akhir</div>
                <div class="text-xs text-gray-600">Rata-rata dari semua kegiatan yang diikuti mitra di periode ini</div>
            </div>
        </div>
    </div>
 
    @php
        $namaBulan = ['','Januari','Februari','Maret','April','Mei','Juni',
                      'Juli','Agustus','September','Oktober','November','Desember'];
        $kegiatanPerBulan = $kegiatan->groupBy(function($item) {
            return $item->tahun_kegiatan . '-' . $item->bulan;
        });
    @endphp
 
    @if($kegiatan->isEmpty())
    <div class="bg-white rounded-xl border border-gray-200 p-12 text-center text-gray-400">
        <p class="font-medium">Belum ada kegiatan survei</p>
        <p class="text-sm mt-1">Admin belum menambahkan kegiatan untuk periode ini</p>
    </div>
    @else
 
    <form action="{{ route('ketua-tim.simpan-pengumpulan') }}" method="POST" id="form-pengumpulan">
        @csrf
 
        <div class="space-y-6">
            @php $inputIndex = 0; @endphp
 
            @foreach($kegiatanPerBulan as $key => $kegiatanBulan)
            @php
                $parts = explode('-', $key);
                $tahunKey = $parts[0];
                $bulanKey = (int)$parts[1];
            @endphp
            @foreach($kegiatanBulan as $k)
            @php
                $mitraList = $kegiatanMitraMap[$k->id_kegiatan] ?? collect();
            @endphp
 
            <div x-data="{ open: true, search: '' }" class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden mb-6">
                <div @click="open = !open" class="bg-gray-50 px-5 py-3 border-b border-gray-200 flex items-center justify-between cursor-pointer hover:bg-gray-100 transition select-none">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-gray-500 transform transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        <div>
                            <span class="font-semibold text-gray-900">{{ $k->nama_kegiatan }}</span>
                            <span class="ml-2 text-sm text-gray-500">— {{ $namaBulan[$bulanKey] }} {{ $tahunKey }}</span>
                        </div>
                    </div>
                    <span class="text-xs px-2 py-1 rounded-full {{ $mitraList->isEmpty() ? 'bg-gray-100 text-gray-500' : 'bg-blue-100 text-blue-700' }}">
                        {{ $mitraList->count() }} mitra
                    </span>
                </div>
 
                <div x-show="open" x-transition style="display:none;">
                    @if($mitraList->isEmpty())
                    <div class="p-5 text-center text-gray-400 text-sm">
                        Belum ada mitra yang di-assign ke kegiatan ini
                    </div>
                    @else
                    <div class="p-4 border-b border-gray-100 bg-white flex items-center">
                        <div class="relative w-full max-w-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </div>
                            <input x-model="search" type="text" placeholder="Cari nama atau kode mitra..." class="w-full pl-9 pr-3 py-1.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                        <thead class="bg-gray-50 border-b border-gray-100">
                            <tr>
                                <th class="text-left py-3 px-4 font-semibold text-gray-600 w-8">No</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-600">Nama Mitra</th>
                                <th class="text-center py-3 px-4 font-semibold text-gray-600 w-44">Deadline Pengumpulan</th>
                                <th class="text-center py-3 px-4 font-semibold text-gray-600 w-60">Tanggal Pengumpulan</th>
                                <th class="text-center py-3 px-4 font-semibold text-gray-600 w-28">Nilai C1</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($mitraList as $no => $km)
                            @php
                                $c1Preview = $km->hitungC1();
                                
                                // LOGIKA TEKS STATUS DI PHP (SAAT HALAMAN DIMUAT)
                                $statusText = '';
                                $statusColor = '';
                                if ($km->tanggal_deadline && $km->tanggal_pengumpulan) {
                                    $dl = strtotime($km->tanggal_deadline->format('Y-m-d'));
                                    $pg = strtotime($km->tanggal_pengumpulan->format('Y-m-d'));
                                    $diffDays = ($dl - $pg) / 86400; // Selisih dalam hari
                                    
                                    if ($diffDays >= 0) {
                                        $statusText = 'Tepat waktu';
                                        $statusColor = 'text-green-600';
                                    } else {
                                        $telat = abs($diffDays);
                                        $statusText = "Terlambat {$telat} hari";
                                        $statusColor = 'text-red-500';
                                    }
                                }
                            @endphp
                            <input type="hidden" name="pengumpulan[{{ $inputIndex }}][id_kegiatan_mitra]" value="{{ $km->id_detail_kegiatan_mitra }}">
                            <tr x-show="search === '' || '{{ addslashes(strtolower($km->mitra->nama)) }}'.includes(search.toLowerCase()) || '{{ addslashes(strtolower($km->mitra->kode_mitra)) }}'.includes(search.toLowerCase())" class="{{ $no % 2 == 0 ? 'bg-white' : 'bg-gray-50' }} border-b border-gray-100 hover:bg-blue-50/20 transition">
                                <td class="py-3 px-4 text-gray-400">{{ $no + 1 }}</td>
                                <td class="py-3 px-4">
                                    <div class="flex items-center gap-2">
                                        <div class="w-7 h-7 bg-[#002b6a] rounded-full flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                                            {{ strtoupper(substr($km->mitra->nama, 0, 1)) }}
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-900">{{ $km->mitra->nama }}</p>
                                            <p class="text-xs text-gray-400 font-mono">{{ $km->mitra->kode_mitra }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <div class="w-full px-2 py-1.5 border border-gray-200 rounded-lg text-sm text-center bg-gray-100 text-gray-500 cursor-not-allowed select-none">
                                        {{ $km->tanggal_deadline ? $km->tanggal_deadline->format('d M Y') : 'Belum diset' }}
                                    </div>
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <div class="flex items-center gap-2 relative text-left">
                                        {{-- INPUT DISABLE JIKA TERKUNCI --}}
                                        @php
                                            $minDateCarbon = \Carbon\Carbon::create($k->tahun_kegiatan, $k->bulan, 1);
                                            if ($k->bulan == 9 && $k->tahun_kegiatan == ($periode->tahun - 1)) {
                                                $minDateCarbon = \Carbon\Carbon::create($k->tahun_kegiatan, 9, 27);
                                            }
                                        @endphp
                                        <div class="relative flex-1">
                                            <input type="text"
                                                id="input-tgl-{{ $km->id_detail_kegiatan_mitra }}"
                                                name="pengumpulan[{{ $inputIndex }}][tanggal_pengumpulan]"
                                                value="{{ $km->tanggal_pengumpulan ? $km->tanggal_pengumpulan->format($terkunci ? 'd/m/Y' : 'Y-m-d') : '' }}"
                                                data-min-date="{{ $minDateCarbon->format('Y-m-d') }}"
                                                data-km-id="{{ $km->id_detail_kegiatan_mitra }}"
                                                class="w-full pl-3 pr-8 py-1.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $terkunci ? 'bg-gray-100 cursor-not-allowed text-center' : 'bg-white text-left' }} date-picker"
                                                {{ $terkunci ? 'disabled' : 'readonly' }}
                                                onchange="updateC1Preview('{{ $km->id_detail_kegiatan_mitra }}', this)">
                                            
                                            @if(!$terkunci)
                                            <div class="absolute inset-y-0 right-0 flex items-center pr-2 pointer-events-none text-gray-400">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            </div>
                                            @endif
                                        </div>
                                        @if(!$terkunci)
                                        <button type="button" title="Isi Tanggal Hari Ini" onclick="setHariIni('{{ $km->id_detail_kegiatan_mitra }}')" class="p-1.5 text-blue-600 bg-blue-50 hover:bg-blue-100 rounded border border-blue-200 transition flex-shrink-0">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7v-5z"/></svg>
                                        </button>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-3 px-4 text-center">
                                    {{-- BUNGKUSAN NILAI DAN KETERANGAN STATUS --}}
                                    <div class="flex flex-col items-center justify-center gap-1">
                                        <span id="c1-preview-{{ $km->id_detail_kegiatan_mitra }}" class="inline-block px-3 py-1 rounded-full text-sm font-bold {{ $c1Preview === null ? 'bg-gray-100 text-gray-400' : ($c1Preview >= 80 ? 'bg-green-100 text-green-700' : ($c1Preview >= 50 ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700')) }}">
                                            {{ $c1Preview !== null ? number_format($c1Preview, 0) : '—' }}
                                        </span>
                                        <span id="c1-status-{{ $km->id_detail_kegiatan_mitra }}" class="text-[11px] font-medium leading-tight {{ $statusColor }}">
                                            {{ $statusText }}
                                        </span>
                                    </div>
                                </td>
                            </tr>
                            @php $inputIndex++; @endphp
                            @endforeach
                        </tbody>
                        </table>
                    </div>
                    @endif
                </div>
            </div>
            @endforeach
            @endforeach
        </div>
 
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 flex items-center justify-between gap-4 mt-4">
            <p class="text-sm text-gray-500">Nilai C1 dihitung otomatis saat Anda menyimpan nilai di halaman Input Nilai Teknis.</p>
            
            {{-- TOMBOL DISABLE JIKA TERKUNCI --}}
            @if($terkunci)
            <button type="button" disabled class="flex-shrink-0 flex items-center gap-2 px-6 py-3 bg-gray-300 text-gray-500 rounded-lg cursor-not-allowed font-semibold text-sm shadow">
                🔒 Terkunci
            </button>
            @else
            <button type="submit" class="flex-shrink-0 flex items-center gap-2 px-6 py-3 bg-[#002b6a] text-white rounded-lg hover:bg-[#001f4f] transition font-semibold text-sm shadow">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17 3H5c-1.11 0-2 .9-2 2v14c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V7l-4-4zm-5 16c-1.66 0-3-1.34-3-3s1.34-3 3-3 3 1.34 3 3-1.34 3-3 3zm3-10H5V5h10v4z"/></svg>
                Simpan Data Pengumpulan
            </button>
            @endif
        </div>
    </form>
 
    @endif
    @endif
</div>
 
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
<script>
const deadlineMap = {
    @foreach($kegiatanMitraMap as $kegId => $kmList)
    @foreach($kmList as $km)
    "{{ $km->id_detail_kegiatan_mitra }}": '{{ $km->tanggal_deadline ? $km->tanggal_deadline->format('Y-m-d') : '' }}',
    @endforeach
    @endforeach
};
 
function updateC1Preview(kmId, inputEl) {
    const deadline    = deadlineMap[kmId] || '';
    const pengumpulan = inputEl.value;
    const badge = document.getElementById('c1-preview-' + kmId);
    const statusText = document.getElementById('c1-status-' + kmId);
    
    if (!badge) return;
 
    if (!deadline || !pengumpulan) {
        badge.textContent = '—';
        badge.className = 'inline-block px-3 py-1 rounded-full text-sm font-bold bg-gray-100 text-gray-400';
        if (statusText) {
            statusText.textContent = '';
            statusText.className = 'text-[11px] font-medium leading-tight';
        }
        return;
    }
 
    // Set waktu ke tengah malam agar perhitungan hari konsisten
    const d = new Date(deadline + 'T00:00:00');
    const p = new Date(pengumpulan + 'T00:00:00');
    const diffDays = Math.floor((d - p) / 86400000);
 
    let nilai = (diffDays >= 0) ? 100 : Math.max(0, 100 + (diffDays * 10));
 
    badge.textContent = nilai;
    if (nilai >= 80) badge.className = 'inline-block px-3 py-1 rounded-full text-sm font-bold bg-green-100 text-green-700';
    else if (nilai >= 50) badge.className = 'inline-block px-3 py-1 rounded-full text-sm font-bold bg-yellow-100 text-yellow-700';
    else badge.className = 'inline-block px-3 py-1 rounded-full text-sm font-bold bg-red-100 text-red-700';
 
    // UPDATE TEKS STATUS KETERLAMBATAN
    if (statusText) {
        if (diffDays >= 0) {
            statusText.textContent = 'Tepat waktu';
            statusText.className = 'text-[11px] font-medium leading-tight text-green-600';
        } else {
            statusText.textContent = 'Terlambat ' + Math.abs(diffDays) + ' hari';
            statusText.className = 'text-[11px] font-medium leading-tight text-red-500';
        }
    }
}
 
document.querySelectorAll('.date-picker').forEach(function(el) {
    if (el.disabled) return; 
    
    var savedVal = el.value;
    var kmId = el.getAttribute('data-km-id');
 
    var fp = flatpickr(el, {
        dateFormat: 'Y-m-d',
        altInput: true,
        altFormat: 'd/m/Y',
        defaultDate: savedVal || null,
        locale: 'id',
        minDate: '{{ $periode->tahun - 1 }}-09-27',
        maxDate: '{{ $periode->tahun }}-09-26', // Batas akhir AMS
        onChange: function(selectedDates, dateStr) {
            if (kmId !== null) updateC1Preview(kmId, el);
        }
    });
    
    // Simpan instance ke elemen untuk bisa diakses tombol Set Hari Ini
    el._flatpickr_instance = fp;
});
 
function setHariIni(kmId) {
    var el = document.getElementById('input-tgl-' + kmId);
    if(el && el._flatpickr_instance) {
        var today = new Date();
        var yyyy = today.getFullYear();
        var mm = String(today.getMonth() + 1).padStart(2, '0');
        var dd = String(today.getDate()).padStart(2, '0');
        var dateStr = yyyy + '-' + mm + '-' + dd;
        el._flatpickr_instance.setDate(dateStr, true); // true men-trigger onChange
    }
}
</script>
@endpush
@endsection