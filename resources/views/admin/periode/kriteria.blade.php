@extends('layouts.app')
@section('title', 'Kelola Kriteria')
@section('page-title', 'Kelola Kriteria Penilaian')
 @section('content')
<div class="max-w-3xl mx-auto space-y-6">
    @php
        $hasSemiOtomatis = $kriteria->where('tipe_input', 'semi_otomatis')->where('status_aktif', true)->isNotEmpty();
        $hasOtomatis = $kriteria->where('tipe_input', 'otomatis')->where('status_aktif', true)->isNotEmpty();
        $kriteriaWajibLengkap = $hasSemiOtomatis && $hasOtomatis;
    @endphp
 
    {{-- Wizard stepper --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
        <div class="flex items-center justify-between">
            @foreach(['Buat Periode', 'Kelola Kriteria', 'Isi AHP', 'Atur Jadwal'] as $idx => $step)
            <div class="flex items-center">
                <div class="flex flex-col items-center">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold
                        {{ $idx < 1 ? 'bg-green-500 text-white' : ($idx === 1 ? 'bg-[#002b6a] text-white' : 'bg-gray-200 text-gray-500') }}">
                        {{ $idx < 1 ? '✓' : $idx + 1 }}
                    </div>
                    <p class="text-xs mt-1 {{ $idx === 1 ? 'text-[#002b6a] font-semibold' : 'text-gray-400' }}">{{ $step }}</p>
                </div>
                @if($idx < 3)<div class="w-12 h-0.5 mx-1 mb-4 {{ $idx < 1 ? 'bg-green-500' : 'bg-gray-200' }}"></div>@endif
            </div>
            @endforeach
        </div>
    </div>
 
    @if(session('success'))
    <div class="flex items-center gap-3 p-4 bg-green-50 border border-green-200 rounded-lg text-green-800 text-sm">
        <svg class="w-5 h-5 text-green-600 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="flex items-center gap-3 p-4 bg-red-50 border border-red-200 rounded-lg text-red-800 text-sm">
        <svg class="w-5 h-5 text-red-600 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
        {{ session('error') }}
    </div>
    @endif
 
    {{-- Banner Informasi Kriteria Wajib --}}
    @if($kriteriaWajibLengkap)
        <div class="bg-green-50 border border-green-200 rounded-xl p-4 text-sm text-green-900 shadow-sm">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 text-green-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <div>
                    <strong class="font-bold text-green-800">Kriteria Wajib Terpenuhi!</strong>
                    <p class="mt-1 text-xs leading-relaxed text-green-700">
                        Kriteria wajib <strong class="font-semibold">Ketepatan Waktu</strong> (Semi-otomatis) dan <strong class="font-semibold">Jumlah Kegiatan / Jumlah Survei</strong> (Otomatis) sudah terdaftar dalam sistem. Anda dapat melanjutkan ke perbandingan AHP.
                    </p>
                </div>
            </div>
        </div>
    @else
        <div class="bg-red-50 border border-red-200 rounded-xl p-4 text-sm text-red-900 shadow-sm">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 text-red-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                <div>
                    <strong class="font-bold text-red-800">Peringatan: Kriteria Wajib Belum Lengkap!</strong>
                    <p class="mt-1 text-xs leading-relaxed text-red-700">
                        Sistem mendeteksi Anda belum melengkapi kriteria wajib. Anda <strong class="font-bold">tidak dapat melanjutkan</strong> ke proses AHP & Atur Jadwal sebelum menambahkan:
                    </p>
                    <ul class="list-disc list-inside mt-2 text-xs text-red-700 space-y-1">
                        @if(!$hasSemiOtomatis)
                            <li>Kriteria dengan tipe <strong class="font-semibold">Semi-otomatis</strong> (Nama kriteria harus mengandung kata <em class="not-italic font-semibold text-red-800">"Ketepatan Waktu"</em>)</li>
                        @endif
                        @if(!$hasOtomatis)
                            <li>Kriteria dengan tipe <strong class="font-semibold">Otomatis penuh</strong> (Nama kriteria harus mengandung kata <em class="not-italic font-semibold text-red-800">"Jumlah Kegiatan"</em> atau <em class="not-italic font-semibold text-red-800">"Jumlah Survei"</em>)</li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    @endif

    {{-- Daftar kriteria yang sudah ada --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
        <div class="p-6 border-b border-gray-200 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-gray-900">Kriteria Periode {{ $periode->tahun }}</h2>
                <p class="text-sm text-gray-500 mt-1">{{ $kriteria->count() }} kriteria aktif</p>
            </div>
        </div>
 
        @if($kriteria->count() > 0)
        <div class="divide-y divide-gray-100">
            @foreach($kriteria as $k)
            <div class="flex items-center justify-between px-6 py-4">
                <div class="flex items-center gap-3">
                    <span class="w-10 h-10 bg-blue-100 text-blue-700 font-bold text-sm rounded-lg flex items-center justify-center flex-shrink-0">
                        {{ $k->kode }}
                    </span>
                    <div>
                        <p class="text-sm font-medium text-gray-900">{{ $k->nama }}</p>
                        <div class="flex gap-2 mt-1">
                            <span class="text-xs px-2 py-0.5 rounded-full
                                {{ $k->tipe_input === 'otomatis'      ? 'bg-green-100 text-green-700' :
                                   ($k->tipe_input === 'semi_otomatis' ? 'bg-amber-100 text-amber-700' :
                                   ($k->tipe_input === 'manual_ketua'  ? 'bg-blue-100 text-blue-700'  : 'bg-yellow-100 text-yellow-700')) }}">
                                {{ $k->tipe_input === 'otomatis'       ? 'Otomatis penuh' :
                                   ($k->tipe_input === 'semi_otomatis'  ? 'Semi-otomatis' :
                                   ($k->tipe_input === 'manual_ketua'   ? 'Manual – Ketua Tim' : 'Manual – Tim Keuangan')) }}
                            </span>
                            @if($k->masuk_ahp)
                            <span class="text-xs px-2 py-0.5 bg-purple-100 text-purple-700 rounded-full">Masuk AHP</span>
                            @else
                            <span class="text-xs px-2 py-0.5 bg-gray-100 text-gray-600 rounded-full">
                                Bobot tetap: {{ number_format($k->bobot_tetap, 4, ',', '.') }} (Proporsi: {{ round($k->bobot_tetap * 100, 1) }}%)
                            </span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="flex gap-2">
                    <button type="button" 
                            onclick="openRubrikModal({{ json_encode($k) }})"
                            class="p-1.5 text-amber-500 hover:bg-amber-50 rounded-lg transition"
                            title="Lihat Rubrik Penilaian">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </button>
                    <button type="button" 
                            onclick="openEditModal({{ json_encode($k) }})"
                            class="p-1.5 text-blue-500 hover:bg-blue-50 rounded-lg transition"
                            title="Edit Kriteria">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                    </button>
                    <form action="{{ route('admin.periode.hapus-kriteria', [$periode->id_periode, $k->id_kriteria]) }}" method="POST"
                          onsubmit="event.preventDefault();amsConfirm({title:'Hapus Kriteria?',message:'Kriteria <strong>{{ $k->nama }}</strong> akan dihapus dari periode ini.',type:'danger',confirmText:'Ya, Hapus',onConfirm:()=>this.submit()})">
                        @csrf @method('DELETE')
                        <button type="submit" class="p-1.5 text-red-500 hover:bg-red-50 rounded-lg transition" title="Hapus Kriteria">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/></svg>
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="p-8 text-center text-gray-400">
            <p class="text-sm">Belum ada kriteria. Tambah kriteria di bawah.</p>
        </div>
        @endif
    </div>
 
    {{-- Form tambah kriteria --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-base font-bold text-gray-900">Tambah Kriteria</h3>
        </div>
        <form action="{{ route('admin.periode.simpan-kriteria', $periode->id_periode) }}" method="POST" class="p-6 space-y-4">
            @csrf
 
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Kriteria Preset <span class="text-red-500">*</span></label>
                    <select id="preset_kriteria" onchange="applyPreset(this.value)"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-amber-50">
                        <option value="">-- Pilih Kriteria (Preset C1-C5) --</option>
                        <option value="C1">C1 - Ketepatan Waktu</option>
                        <option value="C2">C2 - Kualitas Data</option>
                        <option value="C3">C3 - Sikap</option>
                        <option value="C4">C4 - Jumlah Kegiatan</option>
                        <option value="C5">C5 - Nilai Administrasi</option>
                        <option value="custom">-- Ketik Manual (Kustom) --</option>
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kode <span class="text-red-500">*</span></label>
                        <input type="text" name="kode" id="input_kode" placeholder="C1" maxlength="5" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama <span class="text-red-500">*</span></label>
                        <input type="text" name="nama" id="input_nama" placeholder="Contoh: Kedisiplinan" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
            </div>
 
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <input type="text" name="deskripsi" id="input_deskripsi" placeholder="Penjelasan singkat kriteria"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
 
            <div id="pengurang-skor-wrapper" class="hidden">
                <label class="block text-sm font-medium text-gray-700 mb-1">Pengurang Skor per Hari Terlambat <span class="text-red-500">*</span></label>
                <div class="flex items-center gap-3">
                    <input type="number" name="pengurang_skor" id="input_pengurang_skor" value="10" min="1" max="100"
                        oninput="updateRubrikC1('input')"
                        class="w-24 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <span class="text-xs text-gray-500">poin / hari. (Default: 10)</span>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Panduan Nilai (Rubrik) — <span class="text-xs text-gray-400">Akan muncul di halaman penilai</span></label>
                <textarea name="rubrik" id="input_rubrik" rows="3" placeholder="Contoh: 90-100 = Sangat Baik, dst"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tipe Input <span class="text-red-500">*</span></label>
                    <select name="tipe_input" id="tipe_input" onchange="handleTipeInput(this.value)"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="manual_ketua">Manual – Dinilai oleh Ketua Tim</option>
                        <option value="manual_keuangan">Manual – Dinilai oleh Tim Keuangan</option>
                    </select>
                    <div id="tipe_otomatis_badge" class="hidden mt-1 text-xs font-semibold text-[#002b6a]">
                        Tipe Input: <span id="tipe_otomatis_text"></span> (Dideteksi otomatis)
                    </div>
                    <div id="info-tipe" class="mt-2 text-xs rounded-lg px-3 py-2 bg-blue-50 text-blue-800 border border-blue-200">
                        Ketua Tim menginput nilai C2/C3 langsung di form penilaian (skala 1–100).
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tipe Kriteria <span class="text-red-500">*</span></label>
                    <select name="tipe_kriteria"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="benefit">Benefit (nilai tinggi = lebih baik)</option>
                        <option value="cost">Cost (nilai rendah = lebih baik)</option>
                    </select>
                    <p class="text-xs text-gray-400 mt-1">Contoh cost: biaya, jumlah keluhan</p>
                </div>
            </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Masuk AHP? <span class="text-red-500">*</span></label>
                    <select name="masuk_ahp" id="masuk_ahp" onchange="toggleBobot(this.value)"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="1">Ya — bobot dari AHP</option>
                        <option value="0">Tidak — bobot tetap</option>
                    </select>
                </div>
            </div>
 
            <div id="bobot-tetap-wrapper" class="hidden">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Bobot Tetap (0–1) <span class="text-red-500">*</span>
                </label>
                <input type="number" name="bobot_tetap" min="0" max="1" step="0.01"
                    placeholder="Contoh: 0.20 untuk 20%"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <p class="text-xs text-gray-400 mt-1">Masukkan nilai antara 0 dan 1. Contoh: 0.20 = 20%</p>
            </div>
 
            <button type="submit"
                class="w-full py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition">
                + Tambah Kriteria
            </button>
        </form>
    </div>
 
    {{-- Tombol lanjut --}}
    @if($kriteria->count() >= 2)
    <div class="flex flex-col items-end gap-2">
        @if($kriteriaWajibLengkap)
            <a href="{{ route('admin.periode.ahp', $periode->id_periode) }}?from=wizard"
               class="px-6 py-2 bg-[#002b6a] text-white rounded-lg text-sm font-medium hover:bg-[#001f4f] transition">
                Lanjut ke AHP →
            </a>
        @else
            <button type="button" disabled
               class="px-6 py-2 bg-gray-300 text-gray-500 rounded-lg text-sm font-medium cursor-not-allowed shadow-sm">
                Lanjut ke AHP (Terkunci) →
            </button>
            <span class="text-xs text-red-500 font-medium">Lengkapi kriteria wajib untuk membuka tombol ini.</span>
        @endif
    </div>
    @else
    <div class="p-3 bg-yellow-50 border border-yellow-200 rounded-lg text-sm text-yellow-700 text-center">
        Tambah minimal 2 kriteria yang masuk AHP untuk melanjutkan.
    </div>
    @endif
 
    </div>
 
    {{-- Modal Edit Kriteria --}}
    <div id="modal-edit-kriteria" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
        <div class="bg-white rounded-xl shadow-xl border border-gray-200 w-full max-w-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between bg-gray-50">
                <h3 class="font-bold text-gray-900">Edit Kriteria</h3>
                <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <form id="form-edit-kriteria" method="POST" class="p-6 space-y-4">
                @csrf @method('PUT')
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kode <span class="text-red-500">*</span></label>
                        <input type="text" name="kode" id="edit_kode" required maxlength="5"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kriteria <span class="text-red-500">*</span></label>
                        <input type="text" name="nama" id="edit_nama" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <input type="text" name="deskripsi" id="edit_deskripsi"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div id="edit-pengurang-skor-wrapper" class="hidden">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pengurang Skor per Hari Terlambat <span class="text-red-500">*</span></label>
                    <div class="flex items-center gap-3">
                        <input type="number" name="pengurang_skor" id="edit_pengurang_skor" min="1" max="100"
                            oninput="updateRubrikC1('edit')"
                            class="w-24 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <span class="text-xs text-gray-500">poin / hari</span>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Panduan Nilai (Rubrik)</label>
                    <textarea name="rubrik" id="edit_rubrik" rows="3"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tipe Input <span class="text-red-500">*</span></label>
                        <select name="tipe_input" id="edit_tipe_input" onchange="handleEditTipeInput(this.value)"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="manual_ketua">Manual – Dinilai oleh Ketua Tim</option>
                            <option value="manual_keuangan">Manual – Dinilai oleh Tim Keuangan</option>
                        </select>
                        <div id="edit_tipe_otomatis_badge" class="hidden mt-1 text-xs font-semibold text-[#002b6a]">
                            Tipe Input: <span id="edit_tipe_otomatis_text"></span> (Dideteksi otomatis)
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tipe Kriteria <span class="text-red-500">*</span></label>
                        <select name="tipe_kriteria" id="edit_tipe_kriteria"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="benefit">Benefit</option>
                            <option value="cost">Cost</option>
                        </select>
                    </div>
                </div>

                <div id="edit-info-tipe" class="text-xs rounded-lg px-3 py-2 bg-blue-50 text-blue-800 border border-blue-200"></div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Masuk AHP? <span class="text-red-500">*</span></label>
                    <select name="masuk_ahp" id="edit_masuk_ahp" onchange="toggleEditBobot(this.value)"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="1">Ya — bobot dari AHP</option>
                        <option value="0">Tidak — bobot tetap</option>
                    </select>
                </div>

                <div id="edit-bobot-tetap-wrapper" class="hidden">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Bobot Tetap (0–1) <span class="text-red-500">*</span></label>
                    <input type="number" name="bobot_tetap" id="edit_bobot_tetap" min="0" max="1" step="0.01"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="button" onclick="closeEditModal()"
                        class="flex-1 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50 transition">
                        Batal
                    </button>
                    <button type="submit"
                        class="flex-1 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
 
    {{-- Modal Lihat Rubrik --}}
    <div id="modal-lihat-rubrik" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
        <div class="bg-white rounded-xl shadow-xl border border-gray-200 w-full max-w-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between bg-amber-50">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-amber-100 text-amber-700 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5S19.832 5.477 21 6.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <h3 class="font-bold text-gray-900" id="rubrik-modal-title">Panduan Nilai</h3>
                </div>
                <button onclick="closeRubrikModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <div class="p-6">
                <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Isi Rubrik Penilaian:</p>
                    <div id="rubrik-modal-content" class="text-sm text-gray-700 whitespace-pre-line leading-relaxed"></div>
                </div>
                <div class="mt-6">
                    <button type="button" onclick="closeRubrikModal()"
                        class="w-full py-2 bg-gray-800 text-white rounded-lg text-sm font-medium hover:bg-gray-900 transition">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

@push('scripts')
<script>
const tipeInfoMap = {
    'manual_ketua':    'Ketua Tim menginput nilai langsung di form penilaian (skala 1–100).',
    'manual_keuangan': 'Tim Keuangan menginput nilai langsung di form penilaian (skala 1–100).',
    'semi_otomatis':   'Sistem menghitung keterlambatan. Ketua Tim menginput tanggal pengumpulan. Rumus: 100 – (hari telat × {poin}), minimal 0.',
    'otomatis':        'Nilai dihitung murni oleh sistem tanpa input manual. Saat ini menggunakan logika: jumlah keikutsertaan mitra di kegiatan BPS.',
};

const kriteriaPresets = {
    'C1': { 
        nama: 'Ketepatan Waktu', 
        tipe_input: 'semi_otomatis', 
        tipe_kriteria: 'benefit', 
        masuk_ahp: '1',
        deskripsi: 'Tingkat kedisiplinan mitra dalam menyelesaikan dan menyerahkan dokumen hasil survei sesuai dengan tenggat waktu (deadline) yang telah ditetapkan.',
        rubrik: 'Dihitung otomatis oleh sistem:\n• Tepat waktu/Lebih awal: 100\n• Terlambat: 100 - (hari_terlambat * 10)\n• Minimal skor: 0'
    },
    'C2': { 
        nama: 'Kualitas Data', 
        tipe_input: 'manual_ketua', 
        tipe_kriteria: 'benefit', 
        masuk_ahp: '1',
        deskripsi: 'Tingkat akurasi, kelengkapan, dan kebenaran data hasil sensus/survei yang dikumpulkan oleh mitra di lapangan.',
        rubrik: '• 90-100: Data sangat akurat, lengkap, dan bersih dari kesalahan.\n• 75-89: Data baik, terdapat 1-3 kesalahan minor yang tidak fatal.\n• 60-74: Data cukup, banyak kesalahan minor atau ada kesalahan fatal.\n• < 60: Data buruk, banyak kesalahan fatal dan tidak lengkap.'
    },
    'C3': { 
        nama: 'Sikap', 
        tipe_input: 'manual_ketua', 
        tipe_kriteria: 'benefit', 
        masuk_ahp: '1',
        deskripsi: 'Evaluasi terhadap etika kerja, kemampuan komunikasi, dan tingkat kooperatif mitra saat berkoordinasi dengan Ketua Tim maupun responden.',
        rubrik: '• 90-100: Sangat sopan, komunikatif, dan sangat mudah diajak koordinasi.\n• 75-89: Sopan dan kooperatif, namun respon terkadang lambat.\n• 60-74: Kurang komunikatif atau pernah mendapat keluhan dari responden.\n• < 60: Tidak sopan, sulit dihubungi, atau melanggar kode etik BPS.'
    },
    'C4': { 
        nama: 'Jumlah Kegiatan', 
        tipe_input: 'otomatis', 
        tipe_kriteria: 'benefit', 
        masuk_ahp: '1',
        deskripsi: 'Total frekuensi keikutsertaan atau rekam jejak (jam terbang) mitra dalam berbagai kegiatan survei BPS pada periode berjalan.',
        rubrik: 'Dihitung otomatis berdasarkan jumlah surat tugas/kegiatan yang diikuti mitra selama periode ini.'
    },
    'C5': { 
        nama: 'Nilai Administrasi', 
        tipe_input: 'manual_keuangan', 
        tipe_kriteria: 'benefit', 
        masuk_ahp: '0',
        deskripsi: 'Responsivitas mitra saat dihubungi untuk penandatanganan dokumen administratif wajib (BAST dan Translog).',
        rubrik: '• 90-100: Sangat Responsif (Datang di hari yang sama saat dihubungi).\n• 75-89: Responsif (Datang dalam 1-2 hari setelah dihubungi).\n• 60-74: Kurang Responsif (Datang > 3 hari atau perlu dihubungi berkali-kali).\n• < 60: Tidak Responsif (Sulit dihubungi atau tidak menyelesaikan kewajiban administrasi).'
    },
};

function applyPreset(code) {
    const kodeInput = document.getElementById('input_kode');
    const namaInput = document.getElementById('input_nama');
    const descInput = document.getElementById('input_deskripsi');
    const rubrikInput = document.getElementById('input_rubrik');
    const tipeSelect = document.getElementById('tipe_input');
    const masukAhpSelect = document.getElementById('masuk_ahp');

    if (code === 'custom') {
        kodeInput.value = '';
        namaInput.value = '';
        descInput.value = '';
        rubrikInput.value = '';
        kodeInput.readOnly = false;
        namaInput.readOnly = false;
        checkNamaOtomatis('', 'input');
        return;
    }

    const data = kriteriaPresets[code];
    if (data) {
        kodeInput.value = code;
        namaInput.value = data.nama;
        descInput.value = data.deskripsi;
        rubrikInput.value = data.rubrik;
        tipeSelect.value = data.tipe_input;
        masukAhpSelect.value = data.masuk_ahp;
        
        if (code === 'C1') {
            document.getElementById('input_pengurang_skor').value = 10;
            updateRubrikC1('input');
        }
        
        // Kode kriteria tetap bisa diubah agar tidak terikat C1/C4
        kodeInput.readOnly = false;
        namaInput.readOnly = true;

        checkNamaOtomatis(data.nama, 'input');
        handleTipeInput(data.tipe_input);
        toggleBobot(data.masuk_ahp);
    }
}

function checkNamaOtomatis(namaVal, mode = 'input') {
    const nameLower = namaVal.toLowerCase();
    const isKetepatanWaktu = nameLower.includes('ketepatan waktu');
    const isJumlahKegiatan = nameLower.includes('jumlah kegiatan') || nameLower.includes('jumlah survei');

    const selectEl = document.getElementById(mode === 'input' ? 'tipe_input' : 'edit_tipe_input');
    const badgeEl = document.getElementById(mode === 'input' ? 'tipe_otomatis_badge' : 'edit_tipe_otomatis_badge');
    const textEl = document.getElementById(mode === 'input' ? 'tipe_otomatis_text' : 'edit_tipe_otomatis_text');
    
    let hiddenInput = document.getElementById(mode === 'input' ? 'hidden_tipe_input' : 'edit_hidden_tipe_input');

    if (isKetepatanWaktu || isJumlahKegiatan) {
        // Sembunyikan select
        selectEl.classList.add('hidden');
        selectEl.disabled = true;
        
        // Tampilkan badge info
        badgeEl.classList.remove('hidden');
        textEl.textContent = isKetepatanWaktu ? 'Semi-otomatis' : 'Otomatis penuh';
        
        // Buat hidden input jika belum ada
        if (!hiddenInput) {
            hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'tipe_input';
            hiddenInput.id = mode === 'input' ? 'hidden_tipe_input' : 'edit_hidden_tipe_input';
            selectEl.parentNode.appendChild(hiddenInput);
        }
        hiddenInput.value = isKetepatanWaktu ? 'semi_otomatis' : 'otomatis';
        hiddenInput.disabled = false;

        // Show/hide pengurang-skor-wrapper
        document.getElementById(mode === 'input' ? 'pengurang-skor-wrapper' : 'edit-pengurang-skor-wrapper').classList.toggle('hidden', !isKetepatanWaktu);
        
        // Update info text
        const infoEl = document.getElementById(mode === 'input' ? 'info-tipe' : 'edit-info-tipe');
        if (infoEl) {
            const val = isKetepatanWaktu ? 'semi_otomatis' : 'otomatis';
            let text = tipeInfoMap[val] || '';
            if (isKetepatanWaktu) {
                const poin = document.getElementById(mode === 'input' ? 'input_pengurang_skor' : 'edit_pengurang_skor').value || 10;
                text = text.replace('{poin}', poin);
            }
            infoEl.textContent = text;
            infoEl.className = 'mt-2 text-xs rounded-lg px-3 py-2 border ' + (isKetepatanWaktu ? 'bg-amber-50 text-amber-800 border-amber-200' : 'bg-green-50 text-green-800 border-green-200');
        }
    } else {
        // Tampilkan select
        selectEl.classList.remove('hidden');
        selectEl.disabled = false;
        
        // Sembunyikan badge
        badgeEl.classList.add('hidden');
        
        // Nonaktifkan hidden input
        if (hiddenInput) {
            hiddenInput.disabled = true;
        }

        // Jalankan handleTipeInput normal
        if (mode === 'input') {
            handleTipeInput(selectEl.value);
        } else {
            handleEditTipeInput(selectEl.value);
        }
    }
}

function updateRubrikC1(mode) {
    const pengurang = document.getElementById(mode === 'input' ? 'input_pengurang_skor' : 'edit_pengurang_skor').value || 10;
    const rubrikArea = document.getElementById(mode === 'input' ? 'input_rubrik' : 'edit_rubrik');
    const kode = document.getElementById(mode === 'input' ? 'input_kode' : 'edit_kode').value;

    // Hanya update otomatis jika kodenya C1
    if (kode === 'C1') {
        rubrikArea.value = `Dihitung otomatis oleh sistem:\n• Tepat waktu/Lebih awal: 100\n• Terlambat: 100 - (hari_terlambat * ${pengurang})\n• Minimal skor: 0`;
        
        // Update juga teks bantuan tipe input jika sedang dipilih semi_otomatis
        const isKetepatanWaktu = document.getElementById(mode === 'input' ? 'input_nama' : 'edit_nama').value.toLowerCase().includes('ketepatan waktu');
        if (isKetepatanWaktu) {
            checkNamaOtomatis(document.getElementById(mode === 'input' ? 'input_nama' : 'edit_nama').value, mode);
        }
    }
}

function handleTipeInput(val) {
    const infoElement = document.getElementById('info-tipe');
    let text = tipeInfoMap[val] || '';

    // Jika semi-otomatis, ganti {poin} dengan nilai asli dari input
    if (val === 'semi_otomatis') {
        const poin = document.getElementById('input_pengurang_skor').value || 10;
        text = text.replace('{poin}', poin);
    }
    infoElement.textContent = text;

    // Show/Hide Pengurang Skor (khusus semi-otomatis/C1)
    document.getElementById('pengurang-skor-wrapper').classList.toggle('hidden', val !== 'semi_otomatis');

    const colorMap = {
        'manual_ketua':    'bg-blue-50 text-blue-800 border-blue-200',
        'manual_keuangan': 'bg-yellow-50 text-yellow-800 border-yellow-200',
        'semi_otomatis':   'bg-amber-50 text-amber-800 border-amber-200',
        'otomatis':        'bg-green-50 text-green-800 border-green-200',
    };
    infoElement.className = 'mt-2 text-xs rounded-lg px-3 py-2 border ' + (colorMap[val] || 'bg-blue-50 text-blue-800 border-blue-200');
}

function toggleBobot(val) {
    document.getElementById('bobot-tetap-wrapper').classList.toggle('hidden', val === '1');
}

// ── LOGIK MODAL EDIT ──────────────────────────────────────────
function openEditModal(kriteria) {
    const modal = document.getElementById('modal-edit-kriteria');
    const form = document.getElementById('form-edit-kriteria');
    
    // Set Action URL
    form.action = `{{ url('admin/periode') }}/{{ $periode->id_periode }}/kriteria/${kriteria.id_kriteria}`;
    
    // Set Values
    document.getElementById('edit_kode').value = kriteria.kode;
    document.getElementById('edit_nama').value = kriteria.nama;
    document.getElementById('edit_deskripsi').value = kriteria.deskripsi || '';
    document.getElementById('edit_rubrik').value = kriteria.rubrik || '';
    document.getElementById('edit_pengurang_skor').value = kriteria.pengurang_skor || 10;
    
    const isOtomatis = kriteria.tipe_input === 'semi_otomatis' || kriteria.tipe_input === 'otomatis';
    if (!isOtomatis) {
        document.getElementById('edit_tipe_input').value = kriteria.tipe_input;
    }
    
    document.getElementById('edit_tipe_kriteria').value = kriteria.tipe_kriteria;
    document.getElementById('edit_masuk_ahp').value = kriteria.masuk_ahp ? "1" : "0";
    document.getElementById('edit_bobot_tetap').value = kriteria.bobot_tetap || '';
    
    // Lock/unlock nama based on whether it is a preset (or let name always be editable for editing, but we trigger checkNamaOtomatis!)
    const nameLower = kriteria.nama.toLowerCase();
    const isPreset = nameLower.includes('ketepatan waktu') || nameLower.includes('kualitas data') || nameLower.includes('sikap') || nameLower.includes('jumlah kegiatan') || nameLower.includes('nilai administrasi');
    document.getElementById('edit_nama').readOnly = isPreset;
    
    // Trigger dependent UI
    checkNamaOtomatis(kriteria.nama, 'edit');
    toggleEditBobot(kriteria.masuk_ahp ? "1" : "0");
    
    modal.classList.remove('hidden');
}

function closeEditModal() {
    document.getElementById('modal-edit-kriteria').classList.add('hidden');
}

function handleEditTipeInput(val) {
    const infoElement = document.getElementById('edit-info-tipe');
    let text = tipeInfoMap[val] || '';

    if (val === 'semi_otomatis') {
        const poin = document.getElementById('edit_pengurang_skor').value || 10;
        text = text.replace('{poin}', poin);
    }
    infoElement.textContent = text;

    // Show/Hide Pengurang Skor (khusus semi-otomatis/C1)
    document.getElementById('edit-pengurang-skor-wrapper').classList.toggle('hidden', val !== 'semi_otomatis');

    const colorMap = {
        'manual_ketua':    'bg-blue-50 text-blue-800 border-blue-200',
        'manual_keuangan': 'bg-yellow-50 text-yellow-800 border-yellow-200',
        'semi_otomatis':   'bg-amber-50 text-amber-800 border-amber-200',
        'otomatis':        'bg-green-50 text-green-800 border-green-200',
    };
    infoElement.className = 'mt-2 text-xs rounded-lg px-3 py-2 border ' + (colorMap[val] || 'bg-blue-50 text-blue-800 border-blue-200');
}

function toggleEditBobot(val) {
    document.getElementById('edit-bobot-tetap-wrapper').classList.toggle('hidden', val === '1');
}

function openRubrikModal(kriteria) {
    document.getElementById('rubrik-modal-title').textContent = `Rubrik: ${kriteria.nama} (${kriteria.kode})`;
    document.getElementById('rubrik-modal-content').textContent = kriteria.rubrik || 'Belum ada panduan nilai untuk kriteria ini.';
    document.getElementById('modal-lihat-rubrik').classList.remove('hidden');
}

function closeRubrikModal() {
    document.getElementById('modal-lihat-rubrik').classList.add('hidden');
}

document.addEventListener('DOMContentLoaded', function() {
    const inputNama = document.getElementById('input_nama');
    if (inputNama) {
        inputNama.addEventListener('input', function() {
            checkNamaOtomatis(this.value, 'input');
        });
    }
    const editNama = document.getElementById('edit_nama');
    if (editNama) {
        editNama.addEventListener('input', function() {
            checkNamaOtomatis(this.value, 'edit');
        });
    }
});
</script>
@endpush
 
@endsection