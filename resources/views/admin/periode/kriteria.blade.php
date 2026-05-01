@extends('layouts.app')
@section('title', 'Kelola Kriteria')
@section('page-title', 'Kelola Kriteria Penilaian')
 
@section('content')
<div class="max-w-3xl mx-auto space-y-6">
 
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
                                {{ $k->tipe_input === 'otomatis'       ? 'Otomatis penuh (C4)' :
                                   ($k->tipe_input === 'semi_otomatis'  ? 'Semi-otomatis (C1)' :
                                   ($k->tipe_input === 'manual_ketua'   ? 'Manual – Ketua Tim' : 'Manual – Tim Keuangan')) }}
                            </span>
                            @if($k->masuk_ahp)
                            <span class="text-xs px-2 py-0.5 bg-purple-100 text-purple-700 rounded-full">Masuk AHP</span>
                            @else
                            <span class="text-xs px-2 py-0.5 bg-gray-100 text-gray-600 rounded-full">
                                Bobot tetap: {{ round($k->bobot_tetap * 100, 1) }}%
                            </span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="flex gap-2">
                    <button type="button" 
                            onclick="openEditModal({{ json_encode($k) }})"
                            class="p-1.5 text-blue-500 hover:bg-blue-50 rounded-lg transition"
                            title="Edit Kriteria">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                    </button>
                    <form action="{{ route('admin.periode.hapus-kriteria', [$periode->id, $k->id]) }}" method="POST"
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
        <form action="{{ route('admin.periode.simpan-kriteria', $periode->id) }}" method="POST" class="p-6 space-y-4">
            @csrf
 
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kode <span class="text-red-500">*</span></label>
                    <input type="text" name="kode" placeholder="C1" maxlength="5"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kriteria <span class="text-red-500">*</span></label>
                    <input type="text" name="nama" placeholder="Ketepatan Waktu"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
 
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <input type="text" name="deskripsi" placeholder="Penjelasan singkat kriteria"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
 
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tipe Input <span class="text-red-500">*</span></label>
                    <select name="tipe_input" id="tipe_input" onchange="handleTipeInput(this.value)"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="manual_ketua">Manual – Ketua Tim (C2, C3)</option>
                        <option value="manual_keuangan">Manual – Tim Keuangan (C5)</option>
                        <option value="semi_otomatis">Semi-otomatis – sistem hitung dari tanggal (C1)</option>
                        <option value="otomatis">Otomatis penuh – sistem hitung dari database (C4)</option>
                    </select>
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
    <div class="flex justify-end">
        <a href="{{ route('admin.periode.ahp', $periode->id) }}?from=wizard"
           class="px-6 py-2 bg-[#002b6a] text-white rounded-lg text-sm font-medium hover:bg-[#001f4f] transition">
            Lanjut ke AHP →
        </a>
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

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tipe Input <span class="text-red-500">*</span></label>
                        <select name="tipe_input" id="edit_tipe_input" onchange="handleEditTipeInput(this.value)"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="manual_ketua">Manual – Ketua Tim (C2, C3)</option>
                            <option value="manual_keuangan">Manual – Tim Keuangan (C5)</option>
                            <option value="semi_otomatis">Semi-otomatis – sistem hitung dari tanggal (C1)</option>
                            <option value="otomatis">Otomatis penuh – sistem hitung dari database (C4)</option>
                        </select>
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
 
@push('scripts')
<script>
const tipeInfoMap = {
    'manual_ketua':    'Ketua Tim menginput nilai langsung di form penilaian (skala 1–100). Contoh: C2 (Kualitas Data), C3 (Sikap).',
    'manual_keuangan': 'Tim Keuangan menginput nilai langsung di form penilaian (skala 1–100). Contoh: C5 (Administrasi).',
    'semi_otomatis':   'Ketua Tim menginput tanggal deadline dan tanggal pengumpulan dokumen per mitra. Sistem menghitung nilai otomatis: 100 − (hari telat × 10), minimal 0. Contoh: C1 (Ketepatan Waktu).',
    'otomatis':        'Nilai dihitung murni oleh sistem tanpa input apapun dari pengguna. Dihitung dari COUNT keikutsertaan mitra di kegiatan. Contoh: C4 (Jumlah Kegiatan).',
};

function handleTipeInput(val) {
    const info = document.getElementById('info-tipe');
    info.textContent = tipeInfoMap[val] || '';

    const colorMap = {
        'manual_ketua':    'bg-blue-50 text-blue-800 border-blue-200',
        'manual_keuangan': 'bg-yellow-50 text-yellow-800 border-yellow-200',
        'semi_otomatis':   'bg-amber-50 text-amber-800 border-amber-200',
        'otomatis':        'bg-green-50 text-green-800 border-green-200',
    };
    info.className = 'mt-2 text-xs rounded-lg px-3 py-2 border ' + (colorMap[val] || 'bg-blue-50 text-blue-800 border-blue-200');
}

function toggleBobot(val) {
    document.getElementById('bobot-tetap-wrapper').classList.toggle('hidden', val === '1');
}

// ── LOGIK MODAL EDIT ──────────────────────────────────────────
function openEditModal(kriteria) {
    const modal = document.getElementById('modal-edit-kriteria');
    const form = document.getElementById('form-edit-kriteria');
    
    // Set Action URL
    form.action = `{{ url('admin/periode') }}/{{ $periode->id }}/kriteria/${kriteria.id}`;
    
    // Set Values
    document.getElementById('edit_kode').value = kriteria.kode;
    document.getElementById('edit_nama').value = kriteria.nama;
    document.getElementById('edit_deskripsi').value = kriteria.deskripsi || '';
    document.getElementById('edit_tipe_input').value = kriteria.tipe_input;
    document.getElementById('edit_tipe_kriteria').value = kriteria.tipe_kriteria;
    document.getElementById('edit_masuk_ahp').value = kriteria.masuk_ahp ? "1" : "0";
    document.getElementById('edit_bobot_tetap').value = kriteria.bobot_tetap || '';
    
    // Trigger dependent UI
    handleEditTipeInput(kriteria.tipe_input);
    toggleEditBobot(kriteria.masuk_ahp ? "1" : "0");
    
    modal.classList.remove('hidden');
}

function closeEditModal() {
    document.getElementById('modal-edit-kriteria').classList.add('hidden');
}

function handleEditTipeInput(val) {
    const info = document.getElementById('edit-info-tipe');
    info.textContent = tipeInfoMap[val] || '';
    const colorMap = {
        'manual_ketua':    'bg-blue-50 text-blue-800 border-blue-200',
        'manual_keuangan': 'bg-yellow-50 text-yellow-800 border-yellow-200',
        'semi_otomatis':   'bg-amber-50 text-amber-800 border-amber-200',
        'otomatis':        'bg-green-50 text-green-800 border-green-200',
    };
    info.className = 'mt-2 text-xs rounded-lg px-3 py-2 border ' + (colorMap[val] || 'bg-blue-50 text-blue-800 border-blue-200');
}

function toggleEditBobot(val) {
    document.getElementById('edit-bobot-tetap-wrapper').classList.toggle('hidden', val === '1');
}
</script>
@endpush
 
@endsection