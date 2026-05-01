@extends('layouts.ketua')
@section('title', 'Usulkan Kandidat')

@section('content')
<div class="space-y-6">

@php
    $smartDihitung = $periode ? \App\Models\HasilSmart::where('id_periode', $periode->id)->exists() : false;
@endphp

@if(!$tim || !$periode)
<div class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg text-yellow-800 text-sm">
    {{ !$tim ? 'Anda belum di-assign ke tim.' : 'Belum ada periode aktif.' }}
</div>

@elseif($faseStatus === 'belum')
{{-- Fase 3 belum dimulai --}}
<div class="flex flex-col items-center justify-center py-20 text-center">
    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
        <svg class="w-8 h-8 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M17 12h-5v5h5v-5zM16 1v2H8V1H6v2H5c-1.1 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2h-1V1h-2zm3 18H5V8h14v11z"/></svg>
    </div>
    <h2 class="text-xl font-bold text-gray-700">Fase Pengusulan Kandidat Belum Dimulai</h2>
    <p class="text-gray-500 text-sm mt-2">
        Fase pengusulan akan dibuka pada
        <span class="font-semibold text-blue-700">{{ \Carbon\Carbon::parse($fase3->tanggal_buka)->format('d M Y') }}</span>
    </p>
    <p class="text-gray-400 text-xs mt-1">Gunakan waktu ini untuk menandai keikutsertaan mitra di kegiatan survei</p>
    <a href="{{ route('ketua-tim.kegiatan') }}"
       class="mt-4 px-5 py-2 bg-[#002b6a] text-white rounded-lg text-sm font-medium hover:bg-[#001f4f] transition">
        Ke Halaman Kegiatan →
    </a>
</div>

@else
{{-- Fase 3 aktif atau sudah selesai (menampilkan halaman asli tapi Read-Only) --}}

@php
    // Menentukan apakah halaman harus dikunci dari interaksi user
    $isReadOnly = ($faseStatus === 'selesai' || $smartDihitung || $dikunci);
@endphp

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

{{-- BANNER READ ONLY --}}
@if($isReadOnly)
<div class="bg-[#FFFDF0] border border-[#FDE08B] rounded-lg px-4 py-3 flex items-center gap-3 mb-4 shadow-sm">
    <svg class="w-5 h-5 text-[#A15C17] flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
        <path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/>
    </svg>
    <span class="text-[#A15C17] text-sm font-medium">
        @if($smartDihitung)
            Halaman dikunci karena perhitungan AHP dan SMART sudah dilakukan.
        @elseif($faseStatus === 'selesai')
            Halaman dikunci karena fase pengusulan telah ditutup.
        @else
            Halaman dikunci karena nominasi kandidat telah disubmit.
        @endif
    </span>
</div>
@endif

{{-- Header --}}
<div class="bg-[#002b6a] rounded-xl p-6 text-white mt-4">
    <div class="flex items-center gap-3 mb-2">
        <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center">
            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M19 5h-2V3H7v2H5c-1.1 0-2 .9-2 2v1c0 2.55 1.92 4.63 4.39 4.94A5.01 5.01 0 0011 15.9V18H9v2h6v-2h-2v-2.1a5.01 5.01 0 003.61-2.96C19.08 12.63 21 10.55 21 8V7c0-1.1-.9-2-2-2z"/></svg>
        </div>
        <div>
            <h1 class="text-xl font-bold">Nominasi 5 Kandidat — {{ $tim->nama_tim }}</h1>
            <p class="text-blue-200 text-sm">Pilih 5 mitra terbaik dari {{ $mitraList->count() }} anggota tim Anda untuk maju ke seleksi akhir</p>
        </div>
    </div>
</div>

{{-- Info --}}
<div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
    <div class="flex items-start gap-3">
        <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
            <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>
        </div>
        <div class="text-sm text-blue-800 space-y-1">
            <p class="font-semibold">Informasi Nominasi</p>
            <ul class="list-disc list-inside space-y-0.5 text-xs">
                {{-- UPDATE PRIORITAS INFO — JAM TERBANG NOMOR 1 --}}
                <li>Semua <strong>{{ $mitraList->count() }} mitra</strong> ditampilkan dengan urutan prioritas: <strong>1. Jumlah Survei (Jam Terbang)</strong>, <strong>2. Nilai C1 Tertinggi</strong>, dan <strong>3. Keterlibatan Tim Lain</strong>.</li>
                <li>Mitra yang direkomendasikan otomatis berada di urutan teratas (Ranking #1 dst).</li>
                <li>Pilih <strong>5 terbaik</strong> untuk masuk ke papan nominasi dan maju ke seleksi akhir.</li>
                <li>Pemilihan mitra di luar peringkat 5 besar memerlukan alasan justifikasi yang akan dilaporkan ke pimpinan.</li>
            </ul>
        </div>
    </div>
</div>

{{-- Main content: ranking + slot kandidat --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Kiri: Ranking sementara --}}
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
            <div class="px-6 py-4 border-b border-gray-200 rounded-t-xl bg-white">
                <h2 class="font-bold text-gray-900">Daftar Anggota {{ $tim->nama_tim }} ({{ $mitraList->count() }} Orang)</h2>
                <p class="text-xs text-gray-400 mt-0.5">Berdasarkan jam terbang (survei) yang diikuti — Klik panel mitra untuk usulkan/batalkan</p>
            </div>

            @if($mitraList->isEmpty())
            <div class="p-8 text-center text-gray-400 text-sm rounded-b-xl">
                Belum ada mitra yang ditandai di kegiatan survei.
                @if(!$isReadOnly)
                <a href="{{ route('ketua-tim.kegiatan') }}" class="text-blue-600 underline">Tandai mitra dulu →</a>
                @endif
            </div>
            @else
            <div class="divide-y divide-gray-100 rounded-b-xl">
                @foreach($mitraList as $idx => $m)
                @php 
                    $sudahUsul         = in_array($m->id, $usulanAda); 
                    $pernahMenangMitra = in_array($m->id, $pernahMenang);
                    $timLain           = $m->nama_tim_lain ?? collect();
                @endphp
                
                {{-- Bagian Klik Mitra dengan Logika Peringatan --}}
                <div class="flex items-center gap-4 px-6 py-4 transition relative
                    {{ $sudahUsul ? 'bg-blue-50' . (!$isReadOnly ? ' cursor-pointer hover:bg-blue-100' : '') : (!$pernahMenangMitra && count($usulanAda) < 5 && !$isReadOnly ? 'hover:bg-gray-50 cursor-pointer' : '') }}"
                    
                    @if(!$isReadOnly)
                        @if($sudahUsul || (!$pernahMenangMitra && count($usulanAda) < 5))
                            onclick="handlePilihMitra('{{ $m->id }}', '{{ $idx + 1 }}', '{{ $sudahUsul ? 1 : 0 }}', '{{ addslashes($m->nama) }}')"
                        @endif
                    @endif
                >
                    {{-- Checkbox --}}
                    <div class="flex-shrink-0">
                        @if($pernahMenangMitra)
                        <div class="w-6 h-6 rounded-full border-2 border-gray-200 flex items-center justify-center">
                            <svg class="w-3 h-3 text-gray-300" fill="currentColor" viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2z"/></svg>
                        </div>
                        @elseif($sudahUsul)
                        <div class="w-6 h-6 rounded-full bg-blue-600 border-2 border-blue-600 flex items-center justify-center">
                            <svg class="w-3.5 h-3.5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                        </div>
                        @else
                        <div class="w-6 h-6 rounded-full border-2 border-gray-300"></div>
                        @endif
                    </div>

                    {{-- Ranking --}}
                    <span class="text-sm font-bold text-gray-400 w-6">#{{ $idx+1 }}</span>

                    {{-- Info mitra --}}
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-gray-900 text-sm">{{ $m->nama }}</p>
                        <div class="flex flex-wrap items-center gap-1.5 mt-0.5">
                            <span class="text-xs font-mono text-gray-400">{{ $m->kode_mitra }}</span>
                            @if($pernahMenangMitra)
                            <span class="text-xs bg-red-100 text-red-600 px-2 py-0.5 rounded-full font-semibold">🏆 Pernah Teladan</span>
                            @endif
                            
                            @if($timLain->isNotEmpty())
                            <div class="relative group ml-1" onclick="event.stopPropagation();">
                                <span class="text-[10px] text-purple-700 font-bold bg-purple-50 border border-purple-200 px-2 py-0.5 rounded-full flex items-center gap-1 cursor-help transition hover:bg-purple-100">
                                    <svg class="w-3 h-3 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    Di {{ $timLain->count() }} tim lain
                                </span>
                                
                                <div class="absolute left-0 bottom-full mb-2 hidden group-hover:block w-max max-w-xs z-50">
                                    <div class="bg-gray-800 text-white text-xs rounded-lg border border-gray-700 py-2 px-3 shadow-xl">
                                        <p class="font-bold text-gray-300 mb-1 border-b border-gray-600 pb-1">Juga ditugaskan di tim:</p>
                                        <ul class="list-disc list-inside space-y-0.5 text-gray-100">
                                            @foreach($timLain as $tn)
                                            <li>{{ $tn }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    <div class="absolute top-full left-4 -mt-1 w-2.5 h-2.5 bg-gray-800 border-b border-r border-gray-700 transform rotate-45"></div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                    {{-- Data Kanan: Total survei & Nilai C1 --}}
                    <div class="flex-shrink-0 flex flex-col items-end gap-1.5">
                        <div class="text-[11px] bg-blue-100 text-blue-700 px-2 py-0.5 rounded-md font-bold text-center w-24">
                            {{ $m->jumlah_kegiatan }} Survei
                        </div>
                        @if($m->rata_c1 !== null)
                            <div class="text-[11px] px-2 py-0.5 rounded-md font-bold text-center w-24 border
                                {{ $m->rata_c1 >= 80 ? 'bg-green-50 border-green-200 text-green-700' : 
                                  ($m->rata_c1 >= 50 ? 'bg-yellow-50 border-yellow-200 text-yellow-700' : 
                                  'bg-red-50 border-red-200 text-red-700') }}">
                                C1: {{ $m->rata_c1 }}
                            </div>
                        @else
                            <div class="text-[10px] px-2 py-0.5 rounded-md font-medium text-center w-24 bg-gray-50 border border-gray-200 text-gray-500">
                                C1: Belum diset
                            </div>
                        @endif
                    </div>

                    {{-- Form hidden untuk aksi --}}
                    @if(!$isReadOnly)
                        @if($sudahUsul)
                        @php $usulanObj = \App\Models\Usulan::where('id_periode', $periode->id)->where('id_tim', $tim->id)->where('id_mitra', $m->id)->first(); @endphp
                        <form id="form-hapus-{{ $m->id }}" action="{{ route('ketua-tim.hapus-usulan', $usulanObj->id ?? 0) }}" method="POST" style="display:none">
                            @csrf @method('DELETE')
                        </form>
                        @elseif(!$pernahMenangMitra && count($usulanAda) < 5)
                        <form id="form-usul-{{ $m->id }}" action="{{ route('ketua-tim.simpan-usulan') }}" method="POST" style="display:none">
                            @csrf
                            <input type="hidden" name="id_mitra" value="{{ $m->id }}">
                        </form>
                        @endif
                    @endif
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>

    {{-- Kanan: Slot kandidat --}}
    <div class="lg:col-span-1">
        <div class="bg-yellow-50 border border-yellow-300 rounded-xl p-5 sticky top-6">
            <div class="flex items-center gap-2 mb-4">
                <svg class="w-5 h-5 text-yellow-600" fill="currentColor" viewBox="0 0 24 24"><path d="M16 6l2.29 2.29-4.88 4.88-4-4L2 16.59 3.41 18l6-6 4 4 6.3-6.29L22 12V6z"/></svg>
                <h3 class="font-bold text-gray-900">Kandidat {{ $tim->nama_tim }} — {{ $periode->tahun }}</h3>
            </div>

            {{-- 5 slot --}}
            <div class="space-y-2 mb-4">
                @for($slot = 1; $slot <= 5; $slot++)
                @php $usulanSlot = isset($usulanList[$slot-1]) ? $usulanList[$slot-1] : null; @endphp
                <div class="flex items-center gap-2 p-3 rounded-lg border
                    {{ $usulanSlot ? 'bg-white border-yellow-300 shadow-sm' : 'bg-yellow-100/50 border-yellow-200 border-dashed' }}">
                    <span class="text-xs font-semibold text-gray-400 w-12 flex-shrink-0">Slot {{ $slot }}:</span>
                    
                    @if($usulanSlot)
                    <span class="text-sm font-medium text-gray-900 flex-1 truncate">{{ $usulanSlot->mitra->nama }}</span>
                    
                        @if(!$isReadOnly)
                        {{-- Tombol hapus hanya muncul jika tidak terkunci --}}
                        @php $usulanObj2 = \App\Models\Usulan::where('id_periode', $periode->id)->where('id_tim', $tim->id)->where('id_mitra', $usulanSlot->mitra->id)->first(); @endphp
                        <form action="{{ route('ketua-tim.hapus-usulan', $usulanObj2->id ?? 0) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-gray-400 hover:text-red-500 transition" title="Batalkan">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>
                            </button>
                        </form>
                        @else
                        {{-- Ganti tombol hapus dengan indikator centang terkunci --}}
                        <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 24 24" title="Terkunci"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                        @endif

                    @else
                    <span class="text-xs text-gray-400 italic">Belum dipilih</span>
                    @endif
                </div>
                @endfor
            </div>

            {{-- Counter --}}
            <div class="text-center py-2 rounded-lg font-bold text-sm mb-3
                {{ count($usulanAda) == 5 ? 'bg-green-500 text-white shadow-md' : 'bg-yellow-200 text-yellow-800' }}">
                Dipilih: {{ count($usulanAda) }} / 5
            </div>

            {{-- Tombol submit --}}
            @if($isReadOnly)
                @if($smartDihitung)
                <button disabled class="w-full py-3 rounded-lg font-bold text-sm bg-gray-200 text-gray-400 cursor-not-allowed">
                    🔒 Terkunci — SMART Dihitung
                </button>
                @elseif($faseStatus === 'selesai')
                <button disabled class="w-full py-3 rounded-lg font-bold text-sm bg-gray-200 text-gray-400 cursor-not-allowed">
                    🔒 Terkunci — Fase Ditutup
                </button>
                @else
                <button disabled class="w-full py-3 bg-green-100 text-green-700 rounded-lg font-semibold cursor-not-allowed flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/></svg>
                    Nominasi Terkunci
                </button>
                @endif
                <p class="text-xs text-center text-gray-400 mt-2">Data tidak dapat diubah lagi</p>
                
            @elseif(count($usulanAda) == 5)
            <button type="button" onclick="openKonfirmasi()"
                class="w-full py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition shadow-md flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                Submit Nominasi
            </button>
            <p class="text-xs text-center text-gray-400 mt-2">Klik tombol di atas untuk mengkonfirmasi nominasi</p>
            
            @else
            <button disabled
                class="w-full py-3 bg-gray-200 text-gray-400 rounded-lg font-semibold cursor-not-allowed">
                Pilih {{ 5 - count($usulanAda) }} kandidat lagi
            </button>
            @endif
        </div>
    </div>

</div>

{{-- MODAL JUSTIFIKASI --}}
<div id="modal-alasan" class="hidden fixed inset-0 z-[70] flex items-center justify-center bg-black/50 p-4 transition-opacity">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md p-6 border-t-4 border-yellow-500 transform transition-all">
        <div class="flex items-center gap-3 mb-3">
            <div class="w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 text-yellow-600" fill="currentColor" viewBox="0 0 24 24"><path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/></svg>
            </div>
            <h3 class="text-lg font-bold text-gray-900">Konfirmasi Nominasi</h3>
        </div>
        
        <p id="teks-peringatan-modal" class="text-sm text-gray-700 mb-4"></p>
        
        <div class="relative">
            <textarea id="input-alasan" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 outline-none transition" placeholder="Tuliskan alasan/pertimbangan khusus Anda..."></textarea>
            <p id="error-alasan" class="hidden text-xs text-red-500 mt-1 font-medium flex items-center gap-1">
                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                Alasan wajib diisi!
            </p>
        </div>

        <div class="flex gap-3 mt-6">
            <button type="button" onclick="closeModalAlasan()" class="flex-1 py-2 text-sm font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-lg transition">Batal</button>
            <button type="button" onclick="submitFinalUsulan()" class="flex-1 py-2 text-sm font-semibold text-white bg-[#002b6a] hover:bg-[#001f4f] rounded-lg transition shadow-sm">Ya, Lanjutkan</button>
        </div>
    </div>
</div>

{{-- Modal Konfirmasi Utama --}}
<div id="modal-konfirmasi" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-md mx-4">
        <div class="p-6">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-yellow-600" fill="currentColor" viewBox="0 0 24 24"><path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/></svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Konfirmasi Nominasi</h3>
                    <p class="text-xs text-gray-500">Pastikan pilihan Anda sudah benar</p>
                </div>
            </div>

            <p class="text-sm text-gray-700 mb-3">Anda akan menominasikan 5 kandidat berikut:</p>

            <div class="bg-blue-50 rounded-lg p-3 mb-4 space-y-2">
                @foreach($usulanList as $idx => $u)
                <div class="flex items-center gap-2">
                    <div class="w-5 h-5 bg-blue-600 rounded-full flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                        {{ $idx + 1 }}
                    </div>
                    <span class="text-sm font-medium text-gray-900">{{ $u->mitra->nama }}</span>
                </div>
                @endforeach
            </div>

            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 mb-5 text-xs text-yellow-800">
                <p class="font-semibold mb-1">⚠️ Perhatian:</p>
                <ul class="list-disc list-inside space-y-1">
                    <li>Nominasi akan tersimpan sebagai finalis dari {{ $tim->nama_tim }}</li>
                    <li>Setelah submit, Anda akan diarahkan ke halaman <strong>Input Nilai Teknis</strong></li>
                </ul>
            </div>

            <div class="flex gap-3">
                <button type="button" onclick="closeKonfirmasi()"
                    class="flex-1 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50 font-medium">
                    Batal
                </button>
                <form action="{{ route('ketua-tim.submit-nominasi') }}" method="POST" class="flex-1">
                    @csrf
                    <button type="submit"
                        class="w-full py-2.5 bg-blue-600 text-white rounded-lg text-sm font-semibold hover:bg-blue-700 shadow-sm">
                        Ya, Simpan Nominasi
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endif
</div>

@push('scripts')
<script>
function openKonfirmasi() { document.getElementById('modal-konfirmasi').classList.remove('hidden'); }
function closeKonfirmasi() { document.getElementById('modal-konfirmasi').classList.add('hidden'); }

const totalTerpilih = {{ count($usulanAda) }};
let mitraDiproses = null;
let peringkatDiproses = null; 

function handlePilihMitra(id, rank, sudahUsul, nama) {
    if (sudahUsul == '1') {
        document.getElementById('form-hapus-' + id).submit();
        return;
    }

    if (totalTerpilih >= 5) { return; }

    const peringkat = parseInt(rank);
    mitraDiproses = id;
    peringkatDiproses = peringkat; 

    if (peringkat > 5) {
        document.getElementById('error-alasan').classList.add('hidden');
        document.getElementById('input-alasan').classList.remove('border-red-500');
        document.getElementById('teks-peringatan-modal').innerHTML = `Yakin ingin menominasikan <strong>${nama}</strong>?<br><br>Mitra ini berada di peringkat <strong>#${peringkat}</strong>. Sistem menyarankan mitra di Top 5 berdasarkan Jam Terbang & Nilai C1.<br><br>Mohon berikan alasan/justifikasi:`;
        document.getElementById('input-alasan').value = `(Dari Peringkat #${peringkat}) - `;
        document.getElementById('modal-alasan').classList.remove('hidden');
        document.getElementById('input-alasan').focus();
    } else {
        document.getElementById('form-usul-' + id).submit();
    }
}

function closeModalAlasan() {
    document.getElementById('modal-alasan').classList.add('hidden');
    document.getElementById('input-alasan').value = '';
    document.getElementById('error-alasan').classList.add('hidden');
}

function submitFinalUsulan() {
    const alasan = document.getElementById('input-alasan').value;
    const cekKosong = `(Dari Peringkat #${peringkatDiproses}) - `;
    if (!alasan.trim() || alasan.trim() === cekKosong) {
        document.getElementById('error-alasan').classList.remove('hidden');
        document.getElementById('input-alasan').classList.add('border-red-500');
        return;
    }
    const form = document.getElementById('form-usul-' + mitraDiproses);
    const input = document.createElement('input');
    input.type = 'hidden'; 
    input.name = 'alasan_pengusulan'; 
    input.value = alasan;
    form.appendChild(input);
    form.submit();
}
</script>
@endpush
@endsection