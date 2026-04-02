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
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kode Mitra <span class="text-red-500">*</span></label>
                    <input type="text" name="kode_mitra" value="{{ old('kode_mitra', $mitra->kode_mitra) }}"
                        class="w-full px-3 py-2 border {{ $errors->has('kode_mitra') ? 'border-red-400' : 'border-gray-300' }} rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('kode_mitra') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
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
                    <input type="date" name="tanggal_lahir"
                        value="{{ old('tanggal_lahir', $mitra->tanggal_lahir ? $mitra->tanggal_lahir->format('Y-m-d') : '') }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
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
            <h2 class="text-sm font-bold text-gray-500 uppercase tracking-wide border-b border-gray-100 pb-2 pt-2">Status</h2>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status Aktif <span class="text-red-500">*</span></label>
                <select name="status_aktif"
                    class="w-full sm:w-48 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="1" {{ old('status_aktif', $mitra->status_aktif ? '1' : '0') == '1' ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ old('status_aktif', $mitra->status_aktif ? '1' : '0') == '0' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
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