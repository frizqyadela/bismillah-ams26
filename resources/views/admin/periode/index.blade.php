@extends('layouts.app')
@section('title', 'Periode Penilaian')
@section('page-title', 'Periode Penilaian')
 
@section('content')
<div class="space-y-6">
 
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Periode Penilaian AMS</h1>
            <p class="text-gray-500 text-sm mt-1">Kelola periode tahunan program Anugrah Mitra Statistik</p>
        </div>
        
        @if($adaPeriodeAktif)
        {{-- Tombol dimanipulasi dengan CSS agar terlihat disabled, dan memanggil amsToast saat diklik --}}
        <button type="button" 
            onclick="amsToast({message:'Tutup periode aktif terlebih dahulu sebelum membuat periode baru!', type:'warning'})"
            class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-gray-200 text-gray-500 text-sm font-medium cursor-not-allowed hover:bg-gray-300 transition">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
            Buat Periode Baru
        </button>
        @else
        <a href="{{ route('admin.periode.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#002b6a] text-white text-sm font-medium hover:bg-[#001f4f] transition">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
            Buat Periode Baru
        </a>
        @endif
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
 
    @forelse($periodeList as $p)
    @php
        $ahpValid = \App\Models\AhpHasilPeriode::where('id_periode', $p->id_periode)->where('status_valid', true)->exists();
        $faseDone = \App\Models\FasePeriode::where('id_periode', $p->id_periode)->count() === 3;
    @endphp
    <div class="bg-white rounded-xl border {{ $p->status === 'aktif' ? 'border-blue-400 shadow-md' : 'border-gray-200 shadow-sm' }} p-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-4">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-xl flex items-center justify-center
                    {{ $p->status === 'aktif' ? 'bg-blue-600' : ($p->status === 'selesai' ? 'bg-gray-400' : 'bg-yellow-500') }}">
                    <span class="text-white font-bold text-lg">{{ substr($p->tahun, 2) }}</span>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900">{{ $p->nama_periode }}</h3>
                    <span class="px-2 py-0.5 text-xs font-semibold rounded-full
                        {{ $p->status === 'aktif' ? 'bg-blue-100 text-blue-700' :
                           ($p->status === 'selesai' ? 'bg-gray-100 text-gray-600' : 'bg-yellow-100 text-yellow-700') }}">
                        {{ ucfirst($p->status) }}
                    </span>
                </div>
            </div>
            <div class="flex gap-2">
                {{-- Tombol Edit Jadwal — Tampilan Seragam dengan Tutup Periode --}}
                @if($faseDone)
                    @php
                        // Cek apakah perhitungan SMART sudah ada untuk periode ini
                        $smartDihitung = \App\Models\HasilSmart::where('id_periode', $p->id_periode)->exists();
                    @endphp
                    
                    @if($p->status === 'selesai')
                        {{-- Tombol Versi Periode Selesai/Tutup --}}
                        <button type="button" 
                            onclick="amsToast({
                                message: 'Gagal! Periode {{ $p->nama_periode }} telah ditutup secara permanen. Perubahan jadwal tidak dapat dilakukan.',
                                type: 'error'
                            })"
                            class="px-3 py-1.5 text-sm border border-gray-200 text-gray-300 bg-white rounded-lg cursor-not-allowed flex items-center gap-1.5"
                            title="Periode telah ditutup">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                            Edit Jadwal
                        </button>
                    @elseif($smartDihitung)
                        {{-- Tombol Versi Terkunci (SMART sudah dihitung tapi periode masih aktif) --}}
                        <button type="button" 
                            onclick="amsToast({
                                message: 'Jadwal Terkunci! Selesaikan atau Reset perhitungan SMART terlebih dahulu jika ingin mengubah jadwal.',
                                type: 'warning'
                            })"
                            class="px-3 py-1.5 text-sm border border-gray-200 text-gray-300 bg-white rounded-lg cursor-not-allowed flex items-center gap-1.5"
                            title="Jadwal sudah dikunci oleh sistem">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                            Edit Jadwal
                        </button>
                    @else
                        {{-- Tombol Versi Aktif (Warna Biru) --}}
                        <a href="{{ route('admin.periode.edit', $p->id_periode) }}" 
                            class="px-3 py-1.5 text-sm border border-blue-300 text-blue-600 rounded-lg hover:bg-blue-50 transition flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            Edit Jadwal
                        </a>
                    @endif
                @endif
 
                @if($p->status === 'aktif')
    @php
        $sudahKonfirmasi = \App\Models\KonfirmasiTeladan::where('id_periode', $p->id_periode)
                                                        ->where('status_teladan', true)
                                                        ->exists();
    @endphp
 
                    @if($sudahKonfirmasi)
                        {{-- Tombol Tutup Periode Aktif (Siap Ditutup) --}}
                        <form action="{{ route('admin.periode.tutup', $p->id_periode) }}" method="POST"
                            onsubmit="event.preventDefault();amsConfirm({title:'Tutup Periode {{ $p->nama_periode }}?',message:'Setelah ditutup, periode tidak bisa diaktifkan kembali.',type:'close',confirmText:'Ya, Tutup Periode',onConfirm:()=>this.submit()})">
                            @csrf
                            <button type="submit"
                                class="px-3 py-1.5 text-sm border border-red-300 text-red-600 hover:bg-red-50 rounded-lg transition"
                                title="Tutup periode">
                                Tutup Periode
                            </button>
                        </form>
                    @else
                        {{-- Tombol Tutup Periode Terkunci (Belum Konfirmasi Top 5) --}}
                        <button type="button" 
                            onclick="amsToast({
                                message: 'Gagal! Periode tidak bisa ditutup sebelum Kepala BPS mengkonfirmasi Top 5 mitra teladan.', 
                                type: 'warning'
                            })"
                            class="px-3 py-1.5 text-sm border border-gray-200 text-gray-300 bg-white rounded-lg cursor-not-allowed flex items-center gap-1.5"
                            title="Tunggu konfirmasi Kepala BPS">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                            Tutup Periode
                        </button>
                    @endif
                @endif
                
                {{-- Tombol lanjutkan setup jika draft --}}
                @if($p->status === 'draft')
                    {{-- Tombol Utama: Kelola Kriteria (Disembunyikan jika AHP sudah valid) --}}
                    @if(!$ahpValid)
                    <a href="{{ route('admin.periode.kriteria', $p->id_periode) }}"
                       class="px-3 py-1.5 text-sm bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        Kelola Kriteria
                    </a>
                    @endif

                    {{-- Tombol Sekunder: Muncul jika kriteria sudah cukup --}}
                    @if($p->kriteria_count >= 2 && !$ahpValid)
                    <a href="{{ route('admin.periode.ahp', $p->id_periode) }}"
                       class="px-3 py-1.5 text-sm border border-orange-500 text-orange-600 rounded-lg hover:bg-orange-50 transition">
                        Isi AHP
                    </a>
                    @elseif($ahpValid && !$faseDone)
                    <a href="{{ route('admin.periode.jadwal', $p->id_periode) }}"
                       class="px-3 py-1.5 text-sm border border-blue-500 text-blue-600 rounded-lg hover:bg-blue-50 transition">
                        Atur Jadwal
                    </a>
                    @endif
                    
                    <form action="{{ route('admin.periode.destroy', $p->id_periode) }}" method="POST"
                          onsubmit="event.preventDefault();amsConfirm({title:'Hapus Periode?',message:'Periode <strong>{{ $p->nama_periode }}</strong> akan dihapus permanen.',type:'danger',confirmText:'Ya, Hapus',onConfirm:()=>this.submit()})">
                        @csrf @method('DELETE')
                        <button type="submit" class="px-3 py-1.5 text-sm border border-red-300 text-red-600 rounded-lg hover:bg-red-50 transition">
                            Hapus
                        </button>
                    </form>
                @endif
 
                @if($p->status !== 'selesai')
<form action="{{ route('admin.periode.reset-data', $p->id_periode) }}" method="POST" id="form-reset-{{ $p->id_periode }}">
    @csrf
    {{-- Input hidden untuk menampung password dari modal konfirmasi --}}
    <input type="hidden" name="password_konfirmasi" id="input-pass-{{ $p->id_periode }}">
    
    <button type="button"
        onclick="amsConfirm({
            title: 'Reset Data {{ $p->nama_periode }}?',
            message: 'Ini akan menghapus semua usulan, nilai kriteria, kegiatan mitra, dan hasil SMART.<br><br><strong style=color:#dc2626>Aksi ini tidak bisa dibatalkan!</strong><br><br>Masukkan password Anda:',
            type: 'reset',
            showInput: true, {{-- INI WAJIB: Agar kotak input muncul di modal --}}
            confirmText: 'Ya, Reset Semua',
            onConfirm: (password) => {
                if (password) {
                    // Salin password dari modal ke input hidden sebelum submit
                    document.getElementById('input-pass-{{ $p->id_periode }}').value = password;
                    document.getElementById('form-reset-{{ $p->id_periode }}').submit();
                } else {
                    amsToast({message: 'Password konfirmasi wajib diisi!', type: 'error'});
                }
            }
        })"
        class="px-3 py-1.5 text-sm border border-red-300 text-red-600 rounded-lg hover:bg-red-50 transition">
        Reset Data
    </button>
</form>
@endif
            </div>
        </div>
 
        {{-- Progress setup --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            <div class="flex items-center gap-2 p-3 rounded-lg {{ $p->kriteria_count > 0 ? 'bg-green-50' : 'bg-gray-50' }}">
                <span class="text-lg">
                    @if($p->kriteria_count > 0)
                        {{ $p->status === 'selesai' ? '✔️' : ($p->status === 'aktif' ? '🟢' : '✅') }}
                    @else
                        ⬜
                    @endif
                </span>
                <div>
                    <p class="text-xs font-medium text-gray-700">Kriteria</p>
                    <p class="text-xs text-gray-500">{{ $p->kriteria_count }} kriteria</p>
                </div>
            </div>
            <div class="flex items-center gap-2 p-3 rounded-lg {{ $ahpValid ? 'bg-green-50' : 'bg-gray-50' }}">
                <span class="text-lg">
                    @if($ahpValid)
                        {{ $p->status === 'selesai' ? '✔️' : ($p->status === 'aktif' ? '🟢' : '✅') }}
                    @else
                        ⬜
                    @endif
                </span>
                <div>
                    <p class="text-xs font-medium text-gray-700">Bobot AHP</p>
                    <p class="text-xs text-gray-500">{{ $ahpValid ? 'Valid' : 'Belum' }}</p>
                </div>
            </div>
            <div class="flex items-center gap-2 p-3 rounded-lg {{ $faseDone ? 'bg-green-50' : 'bg-gray-50' }}">
                <span class="text-lg">
                    @if($faseDone)
                        {{ $p->status === 'selesai' ? '✔️' : ($p->status === 'aktif' ? '🟢' : '✅') }}
                    @else
                        ⬜
                    @endif
                </span>
                <div>
                    <p class="text-xs font-medium text-gray-700">Jadwal Fase</p>
                    <p class="text-xs text-gray-500">{{ $faseDone ? 'Sudah diatur' : 'Belum' }}</p>
                </div>
            </div>
            <div class="flex items-center gap-2 p-3 rounded-lg {{ $p->status !== 'draft' ? 'bg-green-50' : 'bg-gray-50' }}">
                <span class="text-lg">
                    @if($p->status === 'selesai')
                        ✔️
                    @elseif($p->status === 'aktif')
                        🟢
                    @elseif($p->status === 'draft')
                        ⬜
                    @else
                        ✅
                    @endif
                </span>
                <div>
                    <p class="text-xs font-medium text-gray-700">Status</p>
                    <p class="text-xs text-gray-500">{{ ucfirst($p->status) }}</p>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="bg-white rounded-xl border border-gray-200 p-12 text-center text-gray-400">
        <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="currentColor" viewBox="0 0 24 24"><path d="M17 12h-5v5h5v-5zM16 1v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2h-1V1h-2zm3 18H5V8h14v11z"/></svg>
        <p class="font-medium">Belum ada periode penilaian</p>
        <p class="text-sm mt-1">Buat periode baru untuk memulai program AMS</p>
    </div>
    @endforelse
 
</div>
@endsection