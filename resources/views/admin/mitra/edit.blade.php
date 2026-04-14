@extends('layouts.app')
@section('title', 'Edit Mitra')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <div class="flex items-center gap-3">
        <a href="{{ route('admin.mitra.index') }}" class="p-2 rounded-lg hover:bg-gray-100 text-gray-500 transition">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Edit Mitra</h1>
            <p class="text-gray-500 text-sm">Perbarui data mitra — <span class="font-mono text-blue-600">{{ $mitra->kode_mitra }}</span></p>
        </div>
    </div>

    <form action="{{ route('admin.mitra.update', $mitra) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-5">

            {{-- Identitas --}}
            <h2 class="text-sm font-bold text-gray-500 uppercase tracking-wide border-b border-gray-100 pb-2">Identitas</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kode Mitra</label>
                    <div class="flex gap-2">
                        <input type="text" value="{{ $mitra->kode_mitra }}"
                            readonly
                            class="flex-1 px-3 py-2 border border-gray-200 bg-gray-50 rounded-lg text-sm font-mono text-gray-500 cursor-not-allowed">
                        <span class="px-3 py-2 bg-gray-100 border border-gray-200 text-gray-500 rounded-lg text-xs font-medium flex items-center gap-1">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/></svg>
                            Terkunci
                        </span>
                    </div>
                    <p class="text-xs text-gray-400 mt-1">Kode mitra tidak dapat diubah</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="nama" value="{{ old('nama', $mitra->nama) }}"
                        class="w-full px-3 py-2 border {{ $errors->has('nama') ? 'border-red-400' : 'border-gray-300' }} rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('nama') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Posisi / Jabatan</label>
                    <input type="text" name="posisi" value="{{ old('posisi', $mitra->posisi) }}"
                        placeholder="Contoh: Mitra Lapangan"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin</label>
                    <select name="jenis_kelamin"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Pilih --</option>
                        <option value="L" {{ old('jenis_kelamin', $mitra->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('jenis_kelamin', $mitra->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $mitra->tempat_lahir) }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir</label>
                    <div class="relative">
                        {{-- Input Tanggal --}}
                        <input type="date" name="tanggal_lahir"
                            value="{{ old('tanggal_lahir', $mitra->tanggal_lahir ? $mitra->tanggal_lahir->format('Y-m-d') : '') }}"
                            class="w-full pl-3 pr-10 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                        
                        {{-- Ikon Kalender --}}
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-gray-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pendidikan Terakhir</label>
                    <select name="pendidikan"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Pilih --</option>
                        @foreach(['SD','SMP','SMA/SMK','D1','D2','D3','D4/S1','S2','S3'] as $p)
                        <option value="{{ $p }}" {{ old('pendidikan', $mitra->pendidikan) == $p ? 'selected' : '' }}>{{ $p }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pekerjaan Lain</label>
                    <input type="text" name="pekerjaan_lain" value="{{ old('pekerjaan_lain', $mitra->pekerjaan_lain) }}"
                        placeholder="Pekerjaan selain mitra BPS"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            {{-- Kontak --}}
            <h2 class="text-sm font-bold text-gray-500 uppercase tracking-wide border-b border-gray-100 pb-2 pt-2">Kontak</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">No. Telepon</label>
                    <input type="text" name="no_telp" value="{{ old('no_telp', $mitra->no_telp) }}"
                        placeholder="08xx-xxxx-xxxx"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', $mitra->email) }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                    <textarea name="alamat" rows="2"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('alamat', $mitra->alamat) }}</textarea>
                </div>
            </div>

            {{-- Status --}}
            <h2 class="text-sm font-bold text-gray-500 uppercase tracking-wide border-b border-gray-100 pb-2 pt-2">Status & Keanggotaan</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status Aktif <span class="text-red-500">*</span></label>
                    <select name="status_aktif"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="1" {{ old('status_aktif', $mitra->status_aktif ? '1' : '0') == '1' ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ old('status_aktif', $mitra->status_aktif ? '1' : '0') == '0' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tahun Bergabung</label>
                    <input type="number" name="tahun_bergabung"
                        value="{{ old('tahun_bergabung', $mitra->tahun_bergabung) }}"
                        min="2000" max="{{ date('Y') + 1 }}" placeholder="Contoh: 2022"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('tahun_bergabung') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit"
                    class="px-6 py-2.5 bg-[#002b6a] text-white rounded-lg text-sm font-medium hover:bg-[#001f4f] transition">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.mitra.index') }}"
                   class="px-6 py-2.5 border border-gray-300 text-gray-600 rounded-lg text-sm hover:bg-gray-50 transition">
                    Batal
                </a>
            </div>
        </div>
    </form>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<style>
    .flatpickr-input { background: white !important; cursor: pointer; }
    .flatpickr-day.selected, .flatpickr-day.selected:hover { background: #002b6a; border-color: #002b6a; }
    .flatpickr-day:hover { background: #e8f0fe; }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
<script>
document.querySelectorAll('input[type="date"]').forEach(function(el) {
    var savedVal = el.value;
    flatpickr(el, {
        dateFormat: 'Y-m-d',
        altInput: true,
        altFormat: 'd/m/Y',
        defaultDate: savedVal || null,
        locale: 'id',
        allowInput: true,
    });
});
</script>
@endpush