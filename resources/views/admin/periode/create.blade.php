@extends('layouts.app')
@section('title', 'Buat Periode Baru')
@section('page-title', 'Buat Periode Baru')
 
@section('content')
<div class="max-w-2xl mx-auto space-y-6">
 
    {{-- Wizard stepper --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
        <div class="flex items-center justify-between">
            @foreach(['Buat Periode', 'Kelola Kriteria', 'Isi AHP', 'Atur Jadwal'] as $idx => $step)
            <div class="flex items-center">
                <div class="flex flex-col items-center">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold
                        {{ $idx === 0 ? 'bg-[#002b6a] text-white' : 'bg-gray-200 text-gray-500' }}">
                        {{ $idx + 1 }}
                    </div>
                    <p class="text-xs mt-1 {{ $idx === 0 ? 'text-[#002b6a] font-semibold' : 'text-gray-400' }}">
                        {{ $step }}
                    </p>
                </div>
                @if($idx < 3)
                <div class="w-12 h-0.5 mx-1 mb-4 bg-gray-200"></div>
                @endif
            </div>
            @endforeach
        </div>
    </div>
 
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-bold text-gray-900">Langkah 1 — Buat Periode Baru</h2>
            <p class="text-sm text-gray-500 mt-1">Tentukan tahun periode dan apakah ingin menyalin kriteria tahun lalu</p>
        </div>
 
        <form action="{{ route('admin.periode.store') }}" method="POST" class="p-6 space-y-5">
            @csrf
 
            {{-- Nama Periode --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Nama Periode <span class="text-red-500">*</span>
                </label>
                <input type="text" name="nama_periode" value="{{ old('nama_periode', $saranNama) }}"
                    placeholder="Contoh: AMS 2026-1"
                    class="w-full px-3 py-2 border {{ $errors->has('nama_periode') ? 'border-red-400' : 'border-gray-300' }} rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <p class="text-[10px] text-gray-400 mt-1 italic">* Contoh: AMS 2026-1, AMS 2026-2 (jika dalam setahun ada 2 kali periode)</p>
                @error('nama_periode') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Tahun --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Tahun <span class="text-red-500">*</span>
                </label>
                <input type="number" name="tahun" value="{{ old('tahun', $tahunBaru) }}"
                    min="2020" max="2099"
                    class="w-full px-3 py-2 border {{ $errors->has('tahun') ? 'border-red-400' : 'border-gray-300' }} rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('tahun') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
 
            {{-- Salin kriteria --}}
            @if($periodeSebelumnya)
            <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg space-y-3">
                <div class="flex items-start gap-3">
                    <input type="checkbox" name="salin_kriteria" id="salin_kriteria" value="1"
                        class="mt-0.5 w-4 h-4 text-blue-600" {{ old('salin_kriteria', '1') ? 'checked' : '' }}>
                    <div>
                        <label for="salin_kriteria" class="text-sm font-medium text-gray-800 cursor-pointer">
                            Salin kriteria dari {{ $periodeSebelumnya->nama_periode }}
                        </label>
                        <p class="text-xs text-gray-500 mt-0.5">
                            {{ $periodeSebelumnya->kriteria->count() }} kriteria akan disalin.
                            Bisa diedit di langkah berikutnya.
                        </p>
                    </div>
                </div>
                <input type="hidden" name="id_periode_asal" value="{{ $periodeSebelumnya->id }}">
 
                {{-- Daftar kriteria yang akan disalin --}}
                <div class="flex flex-wrap gap-2 pl-7">
                    @foreach($periodeSebelumnya->kriteria as $k)
                    <span class="px-2 py-0.5 bg-white border border-blue-200 text-blue-700 text-xs rounded-full">
                        {{ $k->kode }} — {{ $k->nama }}
                    </span>
                    @endforeach
                </div>
            </div>
            @else
            <div class="p-3 bg-yellow-50 border border-yellow-200 rounded-lg text-sm text-yellow-700">
                Ini adalah periode pertama. Kriteria akan dibuat dari awal di langkah berikutnya.
            </div>
            @endif
 
            <div class="flex gap-3 pt-2">
                <a href="{{ route('admin.periode.index') }}"
                   class="flex-1 py-2 text-center border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50 transition">
                    Batal
                </a>
                <button type="submit"
                    class="flex-1 py-2 bg-[#002b6a] text-white rounded-lg text-sm font-medium hover:bg-[#001f4f] transition">
                    Buat Periode & Lanjut →
                </button>
            </div>
        </form>
    </div>
 
</div>
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tahunInput = document.querySelector('input[name="tahun"]');
        const namaInput = document.querySelector('input[name="nama_periode"]');
        
        tahunInput.addEventListener('change', function() {
            const tahun = parseInt(this.value);
            const tahunSekarang = new Date().getFullYear();
            
            if (tahun !== tahunSekarang) {
                amsToast({
                    message: `Gagal! Anda sedang berada di tahun ${tahunSekarang}, jadi tidak bisa membuat periode tahun ${tahun}.`,
                    type: 'error'
                });
                this.value = tahunSekarang;
                
                // Trigger fetch ulang untuk tahun sekarang agar nama_periode kembali benar
                fetch(`{{ route('admin.periode.saran-nama') }}?tahun=${tahunSekarang}`)
                    .then(res => res.json())
                    .then(data => {
                        namaInput.value = data.saran;
                    });
            } else {
                fetch(`{{ route('admin.periode.saran-nama') }}?tahun=${tahun}`)
                    .then(res => res.json())
                    .then(data => {
                        namaInput.value = data.saran;
                    })
                    .catch(err => console.error('Gagal mengambil saran nama:', err));
            }
        });

        // Validasi saat form dikirim
        const form = document.querySelector('form');
        form.addEventListener('submit', function(e) {
            const tahun = tahunInput.value;
            const nama = namaInput.value;
            
            if (!nama.includes(tahun)) {
                e.preventDefault();
                amsToast({
                    message: `Gagal! Nama periode harus mencantumkan angka tahun yang benar (${tahun}).`,
                    type: 'error'
                });
            }
        });
    });
</script>
@endpush
@endsection