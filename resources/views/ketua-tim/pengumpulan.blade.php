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

    @if(session('success'))
    <div class="flex items-center gap-3 p-4 bg-green-50 border border-green-200 rounded-lg text-green-800 text-sm">
        <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="flex items-center gap-3 p-4 bg-red-50 border border-red-200 rounded-lg text-red-800 text-sm">
        <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
        {{ session('error') }}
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
                <div class="font-mono text-lg font-bold">= 100 − (N × 10)</div>
                <div class="text-xs text-gray-500 mt-1">minimal 0</div>
            </div>
            <div class="bg-white rounded-lg p-3 border border-blue-200">
                <div class="font-semibold text-blue-700 mb-1">📊 Nilai C1 akhir</div>
                <div class="text-xs text-gray-600">Rata-rata dari semua kegiatan yang diikuti mitra di periode ini</div>
            </div>
        </div>
        <p class="text-xs text-blue-700 mt-3">Contoh: Mitra telat 3 hari → 100 − (3 × 10) = <strong>70</strong>. Mitra ikut 2 kegiatan dengan skor 100 dan 70 → C1 = <strong>85</strong></p>
    </div>

    @php
        $namaBulan = ['','Januari','Februari','Maret','April','Mei','Juni',
                      'Juli','Agustus','September','Oktober','November','Desember'];
        $kegiatanPerBulan = $kegiatan->groupBy('bulan');
    @endphp

    @php
        $smartDihitung = $periode ? \App\Models\HasilSmart::where('id_periode', $periode->id)->exists() : false;
    @endphp

    @if($smartDihitung)
    <div class="flex items-center gap-3 p-4 bg-amber-50 border border-amber-200 rounded-lg text-amber-800 text-sm">
        <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/></svg>
        <span>🔒 Perhitungan SMART sudah dilakukan — pengumpulan dokumen <strong>terkunci</strong> dan tidak dapat diubah.</span>
    </div>
    @endif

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

            @foreach($kegiatanPerBulan as $bulan => $kegiatanBulan)
            @foreach($kegiatanBulan as $k)
            @php
                $mitraList = $kegiatanMitraMap[$k->id] ?? collect();
            @endphp

            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                {{-- Header kegiatan --}}
                <div class="bg-gray-50 px-5 py-3 border-b border-gray-200 flex items-center justify-between">
                    <div>
                        <span class="font-semibold text-gray-900">{{ $k->nama_kegiatan }}</span>
                        <span class="ml-2 text-sm text-gray-500">— {{ $namaBulan[$bulan] }} {{ $periode->tahun }}</span>
                    </div>
                    <span class="text-xs px-2 py-1 rounded-full {{ $mitraList->isEmpty() ? 'bg-gray-100 text-gray-500' : 'bg-blue-100 text-blue-700' }}">
                        {{ $mitraList->count() }} mitra
                    </span>
                </div>

                @if($mitraList->isEmpty())
                <div class="p-5 text-center text-gray-400 text-sm">
                    Belum ada mitra yang di-assign ke kegiatan ini
                </div>
                @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 border-b border-gray-100">
                            <tr>
                                <th class="text-left py-3 px-4 font-semibold text-gray-600 w-8">No</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-600">Nama Mitra</th>
                                <th class="text-center py-3 px-4 font-semibold text-gray-600 w-44">
                                    Deadline Pengumpulan
                                    <div class="text-xs font-normal text-gray-400">Ditetapkan saat assign mitra</div>
                                </th>
                                <th class="text-center py-3 px-4 font-semibold text-gray-600 w-44">
                                    Tanggal Pengumpulan
                                    <div class="text-xs font-normal text-gray-400">Aktual mitra mengumpulkan</div>
                                </th>
                                <th class="text-center py-3 px-4 font-semibold text-gray-600 w-28">
                                    Nilai C1
                                    <div class="text-xs font-normal text-gray-400">Otomatis</div>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($mitraList as $no => $km)
                            @php
                                $c1Preview = $km->hitungC1();
                            @endphp
                            <input type="hidden" name="pengumpulan[{{ $inputIndex }}][id_kegiatan_mitra]" value="{{ $km->id }}">
                            <tr class="{{ $no % 2 == 0 ? 'bg-white' : 'bg-gray-50' }} border-b border-gray-100 hover:bg-blue-50/20 transition">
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
                                {{-- Deadline: read-only, abu-abu, tidak bisa diubah --}}
                                <td class="py-3 px-4 text-center">
                                    @if($km->tanggal_deadline)
                                    <div class="w-full px-2 py-1.5 border border-gray-200 rounded-lg text-sm text-center bg-gray-100 text-gray-500 cursor-not-allowed select-none">
                                        {{ $km->tanggal_deadline->format('d M Y') }}
                                    </div>
                                    <p class="text-xs text-gray-400 mt-0.5">🔒 Dari halaman assign</p>
                                    @else
                                    <div class="w-full px-2 py-1.5 border border-dashed border-gray-300 rounded-lg text-sm text-center bg-gray-50 text-gray-400">
                                        Belum diset
                                    </div>
                                    <p class="text-xs text-amber-500 mt-0.5">⚠️ Set di halaman kegiatan</p>
                                    @endif
                                </td>
                                {{-- Tanggal pengumpulan: bisa diisi (DENGAN IKON KALENDER) --}}
                                <td class="py-3 px-4 text-center">
                                    <div class="relative text-left">
                                        <input type="date"
                                            name="pengumpulan[{{ $inputIndex }}][tanggal_pengumpulan]"
                                            value="{{ $km->tanggal_pengumpulan ? $km->tanggal_pengumpulan->format('Y-m-d') : '' }}"
                                            class="w-full pl-3 pr-8 py-1.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 {{ $smartDihitung ? 'bg-gray-100 cursor-not-allowed text-center' : 'bg-white text-left' }}"
                                            {{ $smartDihitung ? 'disabled' : '' }}
                                            onchange="updateC1Preview({{ $km->id }}, this)">
                                        
                                        <div class="absolute inset-y-0 right-0 flex items-center pr-2 pointer-events-none text-gray-400">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <span id="c1-preview-{{ $km->id }}"
                                        class="inline-block px-3 py-1.5 rounded-full text-sm font-bold
                                        {{ $c1Preview === null ? 'bg-gray-100 text-gray-400' :
                                           ($c1Preview >= 80 ? 'bg-green-100 text-green-700' :
                                           ($c1Preview >= 50 ? 'bg-yellow-100 text-yellow-700' :
                                           'bg-red-100 text-red-700')) }}">
                                        {{ $c1Preview !== null ? number_format($c1Preview, 0) : '—' }}
                                    </span>
                                    {{-- Keterangan singkat di bawah badge --}}
                                    <div id="c1-label-{{ $km->id }}" class="text-xs mt-0.5
                                        {{ $c1Preview === null ? 'text-gray-400' :
                                           ($c1Preview >= 80 ? 'text-green-600' :
                                           ($c1Preview >= 50 ? 'text-yellow-600' :
                                           'text-red-600')) }}">
                                        @if($c1Preview === null)
                                            Belum diisi
                                        @elseif($c1Preview == 100) {{-- HANYA NILAI 100 YANG TEPAT WAKTU --}}
                                            Tepat waktu
                                        @else
                                            {{-- SISANYA PASTI TERLAMBAT --}}
                                            {{ (int)(($km->tanggal_pengumpulan && $km->tanggal_deadline) ? $km->tanggal_pengumpulan->diffInDays($km->tanggal_deadline, false) * -1 : 0) }} hari terlambat
                                        @endif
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
            @endforeach
            @endforeach
        </div>

        {{-- Tombol simpan --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 flex items-center justify-between gap-4 mt-4">
            <p class="text-sm text-gray-500">
                Setelah menyimpan, nilai C1 akan dihitung ulang secara otomatis saat Anda menyimpan nilai di halaman <strong>Input Nilai Teknis</strong>.
            </p>
            @if($smartDihitung)
            <button type="button" disabled
                class="flex-shrink-0 flex items-center gap-2 px-6 py-3 bg-gray-300 text-gray-500 rounded-lg cursor-not-allowed font-semibold text-sm shadow">
                🔒 Terkunci
            </button>
            @else
            <button type="submit"
                class="flex-shrink-0 flex items-center gap-2 px-6 py-3 bg-[#002b6a] text-white rounded-lg hover:bg-[#001f4f] transition font-semibold text-sm shadow">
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
// Data deadline per kegiatan_mitra (dari server, tidak bisa diubah user)
const deadlineMap = {
    @foreach($kegiatanMitraMap as $kegId => $kmList)
    @foreach($kmList as $km)
    {{ $km->id }}: '{{ $km->tanggal_deadline ? $km->tanggal_deadline->format('Y-m-d') : '' }}',
    @endforeach
    @endforeach
};

// Preview C1 secara real-time saat tanggal pengumpulan diubah
function updateC1Preview(kmId, inputEl) {
    const deadline    = deadlineMap[kmId] || '';
    const pengumpulan = inputEl.value;
    const badge = document.getElementById('c1-preview-' + kmId);
    const label = document.getElementById('c1-label-' + kmId);
    if (!badge) return;

    if (!deadline || !pengumpulan) {
        badge.textContent = '—';
        badge.className = 'inline-block px-3 py-1.5 rounded-full text-sm font-bold bg-gray-100 text-gray-400';
        if (label) { label.textContent = 'Belum diisi'; label.className = 'text-xs mt-0.5 text-gray-400'; }
        return;
    }

    const d = new Date(deadline);
    const p = new Date(pengumpulan);
    const diffDays = Math.floor((d - p) / 86400000); // positif = lebih awal, negatif = terlambat

    let nilai;
    if (diffDays >= 0) {
        nilai = 100;
    } else {
        nilai = Math.max(0, 100 + (diffDays * 10));
    }

    // 1. Atur Warna Lingkaran (Badge)
    badge.textContent = nilai;
    if (nilai >= 80) {
        badge.className = 'inline-block px-3 py-1.5 rounded-full text-sm font-bold bg-green-100 text-green-700';
    } else if (nilai >= 50) {
        badge.className = 'inline-block px-3 py-1.5 rounded-full text-sm font-bold bg-yellow-100 text-yellow-700';
    } else {
        badge.className = 'inline-block px-3 py-1.5 rounded-full text-sm font-bold bg-red-100 text-red-700';
    }

    // 2. Atur Teks Keterangan (Label)
    if (label) {
        if (nilai == 100) {
            label.textContent = 'Tepat waktu';
            label.className = 'text-xs mt-0.5 text-green-600';
        } else {
            const hariTelat = Math.abs(diffDays);
            label.textContent = hariTelat + ' hari terlambat';

            // Warna teks mengikuti nilai
            if (nilai >= 80) label.className = 'text-xs mt-0.5 text-green-600';
            else if (nilai >= 50) label.className = 'text-xs mt-0.5 text-yellow-600';
            else label.className = 'text-xs mt-0.5 text-red-600';
        }
    }
}

// Inisialisasi Flatpickr untuk semua input date di halaman ini
// Gunakan onReady agar onchange tetap terpanggil
document.querySelectorAll('input[type="date"]').forEach(function(el) {
    var savedVal = el.value;
    // Ambil kmId dari atribut onchange jika ada
    var onchangeAttr = el.getAttribute('onchange') || '';
    var kmIdMatch = onchangeAttr.match(/updateC1Preview\((\d+)/);
    var kmId = kmIdMatch ? parseInt(kmIdMatch[1]) : null;

    flatpickr(el, {
        dateFormat: 'Y-m-d',
        altInput: true,
        altFormat: 'd/m/Y',
        defaultDate: savedVal || null,
        locale: 'id',
        allowInput: true,
        onChange: function(selectedDates, dateStr) {
            // Tetap panggil updateC1Preview jika input ini punya kmId
            if (kmId !== null) {
                // el.value sudah diset oleh flatpickr (dateFormat Y-m-d)
                updateC1Preview(kmId, el);
            }
        }
    });
});
</script>
@endpush

@endsection