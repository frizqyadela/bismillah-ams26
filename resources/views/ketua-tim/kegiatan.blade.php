@extends('layouts.ketua')
@section('title', 'Kegiatan Survei')

@section('content')
<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-900">Kegiatan Survei</h1>
        <p class="text-gray-500 text-sm mt-1">Tandai mitra yang ikut kegiatan survei tim Anda</p>
    </div>

    {{-- DIKEMBALIKAN KE KODINGAN ASLI MILIKMU --}}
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
    {{-- BATAS KODINGAN ASLI --}}

    @if($smartDihitung ?? false)
    <div class="flex items-center gap-3 p-4 bg-amber-50 border border-amber-200 rounded-lg text-amber-800 text-sm">
        <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/></svg>
        <span> Perhitungan SMART sudah dilakukan — semua kegiatan <strong>terkunci</strong> dan tidak dapat diubah.</span>
    </div>
    @elseif(isset($fase2Tutup) && $fase2Tutup)
    <div class="flex items-center gap-3 p-4 bg-orange-50 border border-orange-200 rounded-lg text-orange-800 text-sm">
        <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/></svg>
        <span>Fase pengusulan kandidat sudah dimulai — pencatatan keikutsertaan mitra telah <strong>ditutup</strong>. Data ditampilkan sebagai arsip.</span>
    </div>
    @endif

    @if(!$tim || !$periode)
    <div class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg text-yellow-800 text-sm">
        {{ !$tim ? 'Anda belum di-assign ke tim.' : 'Belum ada periode aktif.' }}
    </div>
    @elseif($kegiatan->isEmpty())
    @if($fase4Aktif)
    <div class="flex items-center gap-3 p-4 bg-orange-50 border border-orange-200 rounded-lg text-orange-800 text-sm">
        <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/></svg>
        <span>Fase input nilai sudah dimulai — pencatatan keikutsertaan mitra telah ditutup. Data kegiatan ditampilkan sebagai arsip.</span>
    </div>
    @endif
    
    <div class="bg-white rounded-xl border border-gray-200 p-12 text-center text-gray-400">
        <p class="font-medium">Belum ada kegiatan survei</p>
        <p class="text-sm mt-1">Admin belum menambahkan kegiatan untuk periode ini</p>
    </div>
    @else

    @php
        $namaBulan = ['','JANUARI','FEBRUARI','MARET','APRIL','MEI','JUNI',
                      'JULI','AGUSTUS','SEPTEMBER','OKTOBER','NOVEMBER','DESEMBER'];
        $kegiatanPerBulan = $kegiatan->groupBy('bulan');
    @endphp

    <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 text-sm text-blue-800">
        ℹ️ Klik <strong>"Assign Mitra"</strong> untuk memilih mitra yang ikut kegiatan dan atur tanggal deadline spesifik untuk masing-masing mitra.
    </div>

    {{-- Timeline per bulan --}}
    <div class="space-y-8">
        @foreach($kegiatanPerBulan as $bulan => $kegiatanBulan)
        <div class="flex gap-4">
            {{-- Dot timeline --}}
            <div class="flex flex-col items-center">
                <div class="w-4 h-4 rounded-full bg-blue-600 flex-shrink-0 mt-1"></div>
                @if(!$loop->last)
                <div class="w-0.5 bg-blue-200 flex-1 mt-1"></div>
                @endif
            </div>

            {{-- Konten bulan --}}
            <div class="flex-1 pb-6">
                <h2 class="text-base font-bold text-gray-800 mb-3">
                    {{ $namaBulan[$bulan] }} {{ $periode->tahun }}
                </h2>

                <div class="space-y-3">
                    @foreach($kegiatanBulan as $k)
                    @php
                        $mitraKegiatan = $mitraTertandai[$k->id] ?? collect();
                        $jumlahMitra = $mitraKegiatan->count();
                    @endphp
                    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-2 h-2 rounded-full {{ $jumlahMitra > 0 ? 'bg-blue-500' : 'bg-gray-300' }}"></div>
                                <div>
                                    <p class="font-semibold text-gray-900">{{ $k->nama_kegiatan }}</p>
                                    @if($jumlahMitra > 0)
                                    <p class="text-xs text-green-600 font-medium mt-0.5">
                                        ✅ {{ $jumlahMitra }} mitra assigned
                                        &nbsp;·&nbsp;<span class="text-amber-600">⏰ Deadline diset per mitra</span>
                                    </p>
                                    @else
                                    <p class="text-xs text-orange-500 mt-0.5">⚠️ Belum ada mitra</p>
                                    @endif
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                @if($smartDihitung ?? false)
                                <span class="text-xs text-amber-600 font-medium">🔒 Terkunci</span>
                                @elseif(!$fase2Tutup)
                                <button type="button"
                                    onclick="openModal({{ $k->id }}, '{{ addslashes($k->nama_kegiatan) }}', '{{ $namaBulan[$bulan] }} {{ $periode->tahun }}', '{{ route('ketua-tim.assign-bulk', $k->id) }}', {{ $bulan }}, {{ $periode->tahun }})"
                                    class="px-4 py-1.5 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition">
                                    Assign Mitra
                                </button>
                                @else
                                <span class="text-xs text-orange-500 font-medium">Ditutup</span>
                                @endif
                            </div>
                        </div>

                        {{-- Badge mitra --}}
                        @if($jumlahMitra > 0)
                        <div class="flex flex-wrap gap-1.5 mt-3 pl-5">
                            @foreach($mitraKegiatan as $km)
                            <span class="px-2 py-0.5 bg-blue-50 border border-blue-200 text-blue-700 text-xs rounded-full font-mono">
                                {{ $km->mitra->kode_mitra ?? '-' }}
                            </span>
                            @endforeach
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endforeach
    </div>

    @endif
</div>

{{-- ═══════ MODAL ASSIGN MITRA ═══════ --}}
<div id="modal-assign" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-lg mx-4 flex flex-col" style="max-height: 90vh;">

        {{-- Header modal --}}
        <div class="p-6 border-b border-gray-200 flex-shrink-0">
            <div class="flex items-start justify-between">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Assign Mitra ke Kegiatan</h3>
                    <p class="text-sm text-gray-500 mt-0.5" id="modal-subtitle"></p>
                </div>
                <button onclick="closeModal()" class="p-1 rounded-lg hover:bg-gray-100 text-gray-500 ml-4">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>
                </button>
            </div>

            {{-- INI PERINGATAN CANTIK SAAT MITRA TERKUNCI DIKLIK (PENGGANTI POPUP WINDOWS) --}}
            <div id="modal-warning-locked" class="hidden mt-3 px-3 py-2 bg-red-50 text-red-600 rounded-lg border border-red-200 text-xs font-bold flex items-center gap-2 transition-all">
                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                Mitra ini sudah lapor dokumen, deadline tidak dapat diubah lagi!
            </div>

            {{-- Search --}}
            <div class="relative mt-3">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M15.5 14h-.79l-.28-.27A6.471 6.471 0 0 0 16 9.5 6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
                <input type="text" id="modal-search"
                    oninput="filterModalMitra()"
                    placeholder="Cari mitra berdasarkan nama, kode, atau tim..."
                    class="w-full pl-10 pr-10 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                
                <button type="button" id="btn-reset-search" onclick="resetSearchModal()" style="display: none;" 
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>
                </button>
            </div>

            {{-- Setel Serentak --}}
            <div class="mt-3 flex flex-wrap sm:flex-nowrap items-center gap-3 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2.5">
                <label for="modal-deadline-global" class="text-sm font-bold text-amber-800 flex-shrink-0">Setel Cepat:</label>
                <div class="relative flex-1 min-w-[130px]">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 text-amber-600">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V10h14v10zm0-12H5V6h14v2z"/></svg>
                    </div>
                    <input type="text" id="modal-deadline-global"
                        class="w-full pl-9 pr-3 py-1.5 border border-amber-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 bg-white" 
                        placeholder="Pilih tanggal...">
                </div>
                <p class="text-[11px] text-amber-700 leading-tight flex-1">Isi serentak ke semua mitra yang <strong>sudah dicentang</strong>.</p>
            </div>

            <div class="mt-2 px-3 py-2 bg-blue-50 rounded-lg flex items-center justify-between">
                <p class="text-sm text-blue-700" id="modal-counter">0 mitra dipilih dari {{ $semuaMitra->count() }} total mitra</p>
            </div>
        </div>

        {{-- List mitra --}}
        <div class="overflow-y-auto flex-1 p-4 space-y-2" id="modal-list">
            @foreach($semuaMitra as $m)
            <div id="mitra-item-{{ $m->id }}"
                data-id="{{ $m->id }}"
                data-nama="{{ strtolower($m->nama) }}"
                data-sobat="{{ strtolower($m->kode_mitra ?? '') }}"
                class="mitra-row flex items-center justify-between gap-3 p-3 border border-gray-200 rounded-xl transition hover:border-blue-300 hover:bg-blue-50">
                
                <label class="flex items-center gap-3 cursor-pointer flex-1" onclick="toggleMitra({{ $m->id }})">
                    <div id="check-{{ $m->id }}"
                        class="w-6 h-6 rounded-full border-2 border-gray-300 flex items-center justify-center flex-shrink-0 transition">
                    </div>
                    <div class="flex-1">
                        <p class="font-medium text-gray-900 text-sm">{{ $m->nama }}</p>
                        <div class="flex items-center gap-2 mt-0.5">
                            <span class="text-xs font-mono text-gray-400">{{ $m->kode_mitra ?? '-' }}</span>
                        </div>
                    </div>
                </label>

                <div id="wrap-deadline-{{ $m->id }}" class="hidden flex-shrink-0 relative">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none z-10 text-gray-400">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V10h14v10zm0-12H5V6h14v2z"/></svg>
                    </div>
                    <input type="text" id="input-deadline-{{ $m->id }}"
                        class="date-row-input w-36 pl-8 pr-2 py-1.5 border border-gray-300 rounded-lg text-xs focus:ring-blue-500 focus:border-blue-500 bg-white cursor-pointer"
                        placeholder="Pilih tanggal...">
                </div>
            </div>
            @endforeach
        </div>

        {{-- Footer modal --}}
        <div class="p-4 border-t border-gray-200 flex gap-3 flex-shrink-0">
            <button type="button" onclick="closeModal()"
                class="flex-1 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50 transition">
                Batal
            </button>
            <button type="button" onclick="simpanAssign()"
                id="btn-simpan"
                class="flex-1 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition">
                Simpan Assignment (0 mitra)
            </button>
        </div>
    </div>
</div>

<form id="form-assign" method="POST" style="display:none;">
    @csrf
    <div id="form-inputs"></div>
</form>

@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<style>
    .flatpickr-input[readonly] { background: white !important; cursor: pointer; }
    .flatpickr-day.selected, .flatpickr-day.selected:hover { background: #002b6a; border-color: #002b6a; }
    .flatpickr-day:hover { background: #e8f0fe; }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
<script>
const dataAssign = {
    @foreach($kegiatan as $k)
    {{ $k->id }}: {
        @foreach($mitraTertandai[$k->id] ?? [] as $km)
        @if($km->mitra)
        {{ $km->mitra->id }}: {
            deadline: "{{ $km->tanggal_deadline ? $km->tanggal_deadline->format('Y-m-d') : '' }}",
            locked: {{ $km->tanggal_pengumpulan ? 'true' : 'false' }}
        },
        @endif
        @endforeach
    },
    @endforeach
};

let currentKegiatanId = null;
let currentUrl = null; 
let selectedMitra = new Set();
let fpGlobal;
let fpRows = {};
let warnTimeout; // Variabel untuk ngilangin tulisan peringatan otomatis

document.addEventListener('DOMContentLoaded', function() {
    fpGlobal = flatpickr("#modal-deadline-global", {
        dateFormat: 'Y-m-d',
        altInput: true,
        altFormat: 'd/m/Y',
        locale: 'id',
        onChange: function(selectedDates, dateStr) {
            applyGlobalDeadline(dateStr);
        }
    });

    document.querySelectorAll('.date-row-input').forEach(function(input) {
        const id = input.id.replace('input-deadline-', '');
        fpRows[id] = flatpickr(input, {
            dateFormat: 'Y-m-d',
            altInput: true,
            altFormat: 'd/m/Y',
            locale: 'id'
        });
    });
});

function openModal(kegiatanId, namaKegiatan, bulanTahun, url, bulan, tahun) {
    currentKegiatanId = kegiatanId;
    currentUrl = url;
    
    // Tentukan tanggal minimum (tanggal 1 di bulan kegiatan)
    const minDateStr = tahun + '-' + String(bulan).padStart(2, '0') + '-01';
    
    // Setel minDate untuk picker global dan semua baris
    if(fpGlobal) fpGlobal.set('minDate', minDateStr);
    Object.values(fpRows).forEach(fp => fp.set('minDate', minDateStr));

    const infoKegiatan = dataAssign[kegiatanId] || {};
    selectedMitra = new Set(Object.keys(infoKegiatan).map(Number));

    document.getElementById('modal-subtitle').textContent = namaKegiatan + ' — ' + bulanTahun;
    document.getElementById('modal-search').value = '';
    document.getElementById('btn-reset-search').style.display = 'none';
    
    // Pastikan peringatan merah di dalam modal hilang saat modal baru dibuka
    document.getElementById('modal-warning-locked').classList.add('hidden');
    
    if(fpGlobal) fpGlobal.clear();

    document.querySelectorAll('#modal-list .mitra-row').forEach(function(row) {
        row.style.display = 'flex'; 
        const mitraId = parseInt(row.getAttribute('data-id'));
        const mitraInfo = infoKegiatan[mitraId] || { deadline: '', locked: false };

        row.removeAttribute('title'); // Buang tooltip Windows jelek

        if (selectedMitra.has(mitraId)) {
            if(fpRows[mitraId]) fpRows[mitraId].setDate(mitraInfo.deadline);
            updateItemStyle(mitraId, true, mitraInfo.locked);
        } else {
            if(fpRows[mitraId]) fpRows[mitraId].clear();
            updateItemStyle(mitraId, false, false);
        }
    });

    sortMitraList();
    updateCounter();
    document.getElementById('modal-assign').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('modal-assign').classList.add('hidden');
    currentKegiatanId = null;
    selectedMitra = new Set();
}

function toggleMitra(mitraId) {
    const infoKegiatan = dataAssign[currentKegiatanId] || {};
    const isLocked = infoKegiatan[mitraId] ? infoKegiatan[mitraId].locked : false;

    // JIKA MITRA DIGEMBOK: MUNCULKAN TULISAN MERAH DI DALAM MODAL
    if (isLocked) {
        const warnBox = document.getElementById('modal-warning-locked');
        warnBox.classList.remove('hidden'); // Munculkan kotaknya
        
        // Timer agar otomatis hilang dalam 3 detik
        clearTimeout(warnTimeout);
        warnTimeout = setTimeout(() => {
            warnBox.classList.add('hidden');
        }, 3000);
        
        return; 
    }

    if (selectedMitra.has(mitraId)) {
        selectedMitra.delete(mitraId);
        updateItemStyle(mitraId, false, false);
        if(fpRows[mitraId]) fpRows[mitraId].clear();
    } else {
        selectedMitra.add(mitraId);
        updateItemStyle(mitraId, true, false);
    }
    updateCounter();
}

function sortMitraList() {
    const list = document.getElementById('modal-list');
    const allItems = Array.from(list.querySelectorAll('.mitra-row'));
    const checked = [];
    const unchecked = [];

    allItems.forEach(el => {
        if (selectedMitra.has(parseInt(el.getAttribute('data-id')))) checked.push(el);
        else unchecked.push(el);
        el.remove();
    });

    const oldSep1 = document.getElementById('separator-checked');
    const oldSep2 = document.getElementById('separator-all');
    if (oldSep1) oldSep1.remove();
    if (oldSep2) oldSep2.remove();

    if (checked.length > 0) {
        const sep1 = document.createElement('div');
        sep1.id = 'separator-checked';
        sep1.className = 'text-xs font-bold text-blue-800 uppercase px-3 py-2 mt-1 mb-2 bg-blue-100 rounded-lg';
        sep1.textContent = 'Sudah dipilih (' + checked.length + ')';
        list.appendChild(sep1);
        checked.forEach(el => list.appendChild(el));

        const sep2 = document.createElement('div');
        sep2.id = 'separator-all';
        sep2.className = 'text-xs font-bold text-gray-500 uppercase px-3 py-2 mt-4 mb-2 bg-gray-100 rounded-lg';
        sep2.textContent = 'Semua mitra';
        list.appendChild(sep2);
    }
    unchecked.forEach(el => list.appendChild(el));
}

function updateItemStyle(mitraId, selected, locked = false) {
    const row = document.getElementById('mitra-item-' + mitraId);
    const check = document.getElementById('check-' + mitraId);
    const wrapDate = document.getElementById('wrap-deadline-' + mitraId);
    const inputDate = document.getElementById('input-deadline-' + mitraId);
    
    if (!row || !check || !wrapDate) return;

    if (selected) {
        row.classList.add('border-blue-400', 'bg-blue-50');
        row.classList.remove('border-gray-200', 'opacity-60', 'cursor-not-allowed');
        row.removeAttribute('title'); // Buang tooltip Windows
        
        check.classList.add('border-blue-600', 'bg-blue-600');
        check.innerHTML = '<svg class="w-3.5 h-3.5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>';
        wrapDate.classList.remove('hidden');

        if (locked) {
            row.classList.add('opacity-60', 'cursor-not-allowed');
            if(fpRows[mitraId]) fpRows[mitraId].set('clickOpens', false);
            inputDate.classList.add('bg-gray-100', 'cursor-not-allowed', 'pointer-events-none');
        } else {
            if(fpRows[mitraId]) fpRows[mitraId].set('clickOpens', true);
            inputDate.classList.remove('bg-gray-100', 'cursor-not-allowed', 'pointer-events-none');
        }
    } else {
        row.classList.remove('border-blue-400', 'bg-blue-50', 'opacity-60', 'cursor-not-allowed');
        row.classList.add('border-gray-200');
        row.removeAttribute('title'); // Buang tooltip Windows
        
        check.classList.remove('border-blue-600', 'bg-blue-600');
        check.innerHTML = '';
        wrapDate.classList.add('hidden');
    }
}

function applyGlobalDeadline(dateStr) {
    if (!dateStr) return;
    const infoKegiatan = dataAssign[currentKegiatanId] || {};
    selectedMitra.forEach(function(id) {
        const isLocked = infoKegiatan[id] ? infoKegiatan[id].locked : false;
        if(fpRows[id] && !isLocked) {
            fpRows[id].setDate(dateStr); 
        }
    });
}

function updateCounter() {
    const count = selectedMitra.size;
    const total = document.querySelectorAll('#modal-list .mitra-row').length;
    document.getElementById('modal-counter').textContent = count + ' mitra dipilih dari ' + total + ' total mitra';
    document.getElementById('btn-simpan').textContent = 'Simpan Assignment (' + count + ' mitra)';
}

function filterModalMitra() {
    const search = document.getElementById('modal-search').value.toLowerCase();
    const btnReset = document.getElementById('btn-reset-search');
    if (btnReset) btnReset.style.display = search.length > 0 ? 'block' : 'none';

    document.querySelectorAll('#modal-list .mitra-row').forEach(function(row) {
        const nama = row.getAttribute('data-nama') || '';
        const sobat = row.getAttribute('data-sobat') || '';
        row.style.display = (nama.includes(search) || sobat.includes(search)) ? 'flex' : 'none';
    });
    const sep1 = document.getElementById('separator-checked');
    const sep2 = document.getElementById('separator-all');
    if (sep1) sep1.style.display = search ? 'none' : 'block';
    if (sep2) sep2.style.display = search ? 'none' : 'block';
}

function resetSearchModal() {
    const inputSearch = document.getElementById('modal-search');
    inputSearch.value = '';
    filterModalMitra();
    sortMitraList();
    inputSearch.focus();
}

function simpanAssign() {
    if (!currentKegiatanId) return;
    const form = document.getElementById('form-assign');
    const inputs = document.getElementById('form-inputs');
    form.action = currentUrl;
    inputs.innerHTML = '';

    selectedMitra.forEach(function(id) {
        const inputId = document.createElement('input');
        inputId.type = 'hidden'; inputId.name = 'mitra_ids[]'; inputId.value = id;
        inputs.appendChild(inputId);

        const dateVal = document.getElementById('input-deadline-' + id).value;
        const inputDate = document.createElement('input');
        inputDate.type = 'hidden'; inputDate.name = 'deadlines[' + id + ']'; inputDate.value = dateVal;
        inputs.appendChild(inputDate);
    });
    form.submit();
}
</script>
@endpush