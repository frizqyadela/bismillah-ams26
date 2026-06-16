@extends('layouts.app')
@section('title', 'Form AHP')
@section('page-title', 'Konfigurasi Bobot AHP')
 
@section('content')
<div class="max-w-3xl mx-auto space-y-6">
 
    {{-- Wizard stepper --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
        <div class="flex items-center justify-between">
            @foreach(['Buat Periode', 'Kelola Kriteria', 'Isi AHP', 'Atur Jadwal'] as $idx => $step)
            <div class="flex items-center">
                <div class="flex flex-col items-center">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold
                        {{ $idx < 2 ? 'bg-green-500 text-white' : ($idx === 2 ? 'bg-[#002b6a] text-white' : 'bg-gray-200 text-gray-500') }}">
                        {{ $idx < 2 ? '✓' : $idx + 1 }}
                    </div>
                    <p class="text-xs mt-1 {{ $idx === 2 ? 'text-[#002b6a] font-semibold' : 'text-gray-400' }}">{{ $step }}</p>
                </div>
                @if($idx < 3)<div class="w-12 h-0.5 mx-1 mb-4 {{ $idx < 2 ? 'bg-green-500' : 'bg-gray-200' }}"></div>@endif
            </div>
            @endforeach
        </div>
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
 
    {{-- Hasil AHP jika sudah valid --}}
    @if($hasilPeriode && $hasilPeriode->status_valid)
    <div class="bg-green-50 border border-green-300 rounded-xl p-5">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
            </div>
            <div>
                <p class="font-bold text-green-800">Bobot AHP Valid!</p>
                <p class="text-sm text-green-700">CR = {{ round($hasilPeriode->cr, 3) }} ≤ 0.10 ✓</p>
            </div>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            @foreach($kriteria as $k)
            @php $hk = $hasilKriteria[$k->id_kriteria] ?? null; @endphp
            <div class="bg-white rounded-lg p-3 text-center border border-green-200">
                <p class="text-xs text-gray-500">{{ $k->kode }}</p>
                <p class="text-sm font-medium text-gray-800">{{ $k->nama }}</p>
                <p class="text-lg font-bold text-green-700 mt-1">
                    {{ $hk ? round($hk->bobot * 100, 2).'%' : '-' }}
                </p>
            </div>
            @endforeach
        </div>
        <div class="mt-4 flex justify-between items-center">
            <p class="text-sm text-green-700">Ingin mengubah bobot? Klik tombol "Hitung Kembali Skala Saaty" di samping</p>
            <div class="flex items-center gap-2">
                {{-- TOMBOL HITUNG KEMBALI --}}
                <button type="button" 
                        onclick="toggleAhpForm()"
                        class="px-4 py-2 border border-green-400 text-green-700 rounded-lg text-sm font-medium hover:bg-green-100 transition">
                    ↺ Hitung Kembali Skala Saaty
                </button>
 
                {{-- TOMBOL LANJUT KE JADWAL --}}
                @if(!($smartDihitung ?? false) && ($periode->status === 'draft' || request('from') === 'wizard'))
                <a href="{{ route('admin.periode.jadwal', $periode->id_periode) }}"
                   class="px-4 py-2 bg-[#002b6a] text-white rounded-lg text-sm font-medium hover:bg-[#001f4f] transition">
                    Lanjut ke Atur Jadwal →
                </a>
                @endif
            </div>
        </div>
    </div>
    @endif
 
    <div id="ahp-form-section" class="{{ $hasilPeriode && $hasilPeriode->status_valid ? 'hidden' : '' }} space-y-6">
    {{-- Panduan --}}
    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 text-sm text-blue-800">
        <p class="font-semibold mb-2">Panduan Pengisian:</p>
        <p>Geser slider ke <strong>kiri</strong> jika kriteria kiri lebih penting, ke <strong>kanan</strong> jika kriteria kanan lebih penting. Biarkan di tengah jika kedua kriteria sama penting (nilai = 1).</p>
        <div class="mt-2 flex flex-wrap gap-3 text-xs">
            <span><strong>1</strong> = Sama penting</span>
            <span><strong>3</strong> = Sedikit lebih penting</span>
            <span><strong>5</strong> = Lebih penting</span>
            <span><strong>7</strong> = Sangat lebih penting</span>
            <span><strong>9</strong> = Mutlak lebih penting</span>
            <span><strong>2, 4, 6, 8</strong> = Gunakan jika merasa antara dua skala diatas, misal antara 3 dan 5 --> gunakan 4</span>
        </div>
    </div>
 
    {{-- Form perbandingan berpasangan --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-bold text-gray-900">Form Perbandingan Berpasangan</h2>
            <p class="text-sm text-gray-500 mt-1">
                {{ $kriteria->count() }} kriteria →
                {{ $kriteria->count() * ($kriteria->count()-1) / 2 }} pasang perbandingan
            </p>
        </div>
 
        @if($smartDihitung ?? false)
        <div class="mx-0 mb-0 flex items-center gap-3 p-4 bg-amber-50 border-b border-amber-200 text-amber-800 text-sm">
            <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/></svg>
            <span>🔒 Perhitungan SMART sudah dilakukan. Bobot AHP <strong>tidak dapat diubah</strong>.</span>
        </div>
        @endif
        <form action="{{ route('admin.periode.hitung-ahp', $periode->id_periode) }}" method="POST" class="p-6 space-y-4">
            @csrf
            
            {{-- TAMBAHKAN HIDDEN INPUT UNTUK MENGIRIM PARAMETER FROM --}}
            <input type="hidden" name="from" value="{{ request('from') }}">
 
            @php $saaty = [9,8,7,6,5,4,3,2,1,1/2,1/3,1/4,1/5,1/6,1/7,1/8,1/9]; @endphp
 
            @for($i = 0; $i < $kriteria->count(); $i++)
                @for($j = $i + 1; $j < $kriteria->count(); $j++)
                @php
                    $ki = $kriteria[$i];
                    $kj = $kriteria[$j];
                    $keyMatriks = $ki->id_kriteria.'_'.$kj->id_kriteria;
                    $nilaiAda = $matriks[$keyMatriks]->nilai ?? 1;
                    // Cari index slider yang paling dekat dengan nilai yang ada
                    $defaultIdx = 8; // tengah = 1
                    $minDiff = 999;
                    foreach($saaty as $idx => $sv) {
                        $diff = abs($nilaiAda - $sv);
                        if ($diff < $minDiff) { $minDiff = $diff; $defaultIdx = $idx; }
                    }
                @endphp
                <div class="border border-gray-200 rounded-xl p-4 bg-gray-50/50"
                     id="card_{{ $ki->id_kriteria }}_{{ $kj->id_kriteria }}">
 
                    {{-- Label dua kriteria --}}
                    <div class="flex items-center justify-between gap-2 mb-1">
                        <div class="flex-1 text-center px-3 py-1.5 bg-blue-100 text-blue-800 rounded-lg text-sm font-medium">
                            {{ $ki->kode }} — {{ $ki->nama }}
                        </div>
                        <span class="text-xs text-gray-400 font-medium flex-shrink-0">vs</span>
                        <div class="flex-1 text-center px-3 py-1.5 bg-blue-100 text-blue-800 rounded-lg text-sm font-medium">
                            {{ $kj->kode }} — {{ $kj->nama }}
                        </div>
                    </div>
 
                    {{-- Panduan arah -- TAMBAHAN BARU --}}
                    <div class="flex justify-between text-xs mb-1">
                        <span class="text-blue-600 font-medium">← {{ $ki->kode }} lebih penting</span>
                        <span class="text-gray-400">sama penting</span>
                        <span class="text-blue-600 font-medium">{{ $kj->kode }} lebih penting →</span>
                    </div>
 
                    {{-- Angka skala --}}
                    <div class="flex justify-between text-xs text-gray-400 mb-1 px-1">
                        @foreach(['9','8','7','6','5','4','3','2','1','2','3','4','5','6','7','8','9'] as $num)
                        <span class="w-5 text-center">{{ $num }}</span>
                        @endforeach
                    </div>
 
                    {{-- Slider --}}
                    <input type="range" min="0" max="16" step="1"
                        value="{{ $defaultIdx }}"
                        id="slider_{{ $ki->id_kriteria }}_{{ $kj->id_kriteria }}"
                        oninput="updateSlider('{{ $ki->id_kriteria }}','{{ $kj->id_kriteria }}','{{ $ki->kode }}','{{ $kj->kode }}',this.value)"
                        class="w-full accent-[#002b6a]"
                        style="height:6px;">
 
                    {{-- Hidden input untuk nilai sebenarnya --}}
                    <div class="flex items-center justify-center gap-2 mt-2">
                        <span class="text-xs text-gray-400">Nilai:</span>
                        <input type="number"
                            name="nilai_{{ $ki->id_kriteria }}_{{ $kj->id_kriteria }}"
                            id="val_{{ $ki->id_kriteria }}_{{ $kj->id_kriteria }}"
                            value="{{ round($nilaiAda, 4) }}"
                            min="0.1111" max="9" step="any"
                            class="w-24 px-2 py-1 border border-gray-300 rounded-lg text-sm text-center focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <span class="text-xs text-gray-400">(1/9 s.d. 9)</span>
                    </div>
 
                    {{-- Deskripsi pilihan --}}
                    <p class="text-center text-xs text-gray-500 mt-2"
                       id="desc_{{ $ki->id_kriteria }}_{{ $kj->id_kriteria }}">
                    </p>
                </div>
                @endfor
            @endfor
 
            <button type="submit" {{ ($smartDihitung ?? false) ? 'disabled' : '' }}
                class="w-full py-3 bg-[#002b6a] text-white rounded-lg font-medium hover:bg-[#001f4f] transition">
                Hitung Bobot AHP →
            </button>
        </form>
    </div>
    </div>
 
</div>
 
@push('scripts')
<script>
function toggleAhpForm() {
    const section = document.getElementById('ahp-form-section');
    section.classList.toggle('hidden');
    if (!section.classList.contains('hidden')) {
        section.scrollIntoView({ behavior: 'smooth' });
    }
}
 
const SAATY = [9,8,7,6,5,4,3,2,1,1/2,1/3,1/4,1/5,1/6,1/7,1/8,1/9];
 
function updateSlider(ki_id, kj_id, ki_kode, kj_kode, idx) {
    idx = parseInt(idx);
    const val = SAATY[idx];
 
    document.getElementById('val_' + ki_id + '_' + kj_id).value = val.toFixed(6);
 
    const desc = document.getElementById('desc_' + ki_id + '_' + kj_id);
    if (idx === 8) {
        desc.innerHTML = '<span class="text-gray-500">Sama penting (nilai = 1)</span>';
    } else if (idx < 8) {
        // Kiri = ki lebih penting
        desc.innerHTML = '<span class="font-semibold text-blue-700">' + ki_kode + '</span> <span class="text-gray-500">' + Math.round(val) + '× lebih penting dari ' + kj_kode + '</span>';
    } else {
        // Kanan = kj lebih penting
        const angka = Math.round(1/val);
        desc.innerHTML = '<span class="font-semibold text-blue-700">' + kj_kode + '</span> <span class="text-gray-500">' + angka + '× lebih penting dari ' + ki_kode + '</span>';
    }
 
    // Warna card sesuai arah
    const card = document.getElementById('card_' + ki_id + '_' + kj_id);
    if (idx === 8) {
        card.style.borderColor = '#e5e7eb';
        card.style.background = 'rgba(249,250,251,0.5)';
    } else if (idx < 8) {
        card.style.borderColor = '#93c5fd';
        card.style.background = '#eff6ff';
    } else {
        card.style.borderColor = '#93c5fd';
        card.style.background = '#eff6ff';
    }
}
 
// Init semua slider saat halaman load
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('input[type=range]').forEach(function(slider) {
        const parts = slider.id.replace('slider_','').split('_');
        const ki_id = parts[0], kj_id = parts[1];
        // Cari kode dari label
        const card = document.getElementById('card_'+ki_id+'_'+kj_id);
        const labels = card.querySelectorAll('.bg-blue-100');
        const ki_kode = labels[0].textContent.trim().split('—')[0].trim();
        const kj_kode = labels[1].textContent.trim().split('—')[0].trim();
        updateSlider(ki_id, kj_id, ki_kode, kj_kode, slider.value);
    });
});
</script>
@endpush
 
@endsection