@extends('layouts.app')
@section('title', 'Kriteria Penilaian')
@section('page-title', 'Kriteria Penilaian')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Kriteria Penilaian</h1>
            <p class="text-gray-500 text-sm mt-1">
                @if($periode)
                    Periode aktif: <span class="font-semibold text-blue-700">AMS {{ $periode->tahun }}</span>
                @else
                    Belum ada periode aktif
                @endif
            </p>
        </div>
        @if($periode)
        <div class="flex items-center gap-2">
            @if($ahpValid)
            <a href="{{ route('admin.periode.proses-ahp', $periode->id_periode) }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-purple-300 text-purple-700 text-sm font-medium hover:bg-purple-50 transition">
                📋 Lihat Proses AHP
            </a>
            @endif

            @if($smartDihitung ?? false)
            <button type="button" 
                onclick="amsToast({message:'Bobot AHP tidak dapat diubah karena perhitungan SMART sudah dilakukan untuk menjaga integritas data ranking.', type:'warning'})"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-gray-100 text-gray-400 text-sm font-medium border border-gray-200 hover:bg-gray-200 transition">
                🔒 Ubah Bobot AHP
            </button>
            @elseif($penilaianDimulai)
            <button type="button"
                onclick="amsToast({message:'Bobot AHP tidak dapat diubah karena Fase Pengusulan atau Penilaian sedang berlangsung.', type:'warning'})"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-gray-100 text-gray-400 text-sm font-medium border border-gray-200 hover:bg-gray-200 transition">
                🔒 Ubah Bobot AHP
            </button>
            @else
            <a href="{{ route('admin.periode.ahp', $periode->id_periode) }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#002b6a] text-white text-sm font-medium hover:bg-[#001f4f] transition">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19.14,12.94c0.04-0.3,0.06-0.61,0.06-0.94c0-0.32-0.02-0.64-0.07-0.94l2.03-1.58c0.18-0.14,0.23-0.41,0.12-0.61l-1.92-3.32c-0.12-0.22-0.37-0.29-0.59-0.22l-2.39,0.96c-0.5-0.38-1.03-0.7-1.62-0.94L14.4,2.81c-0.04-0.24-0.24-0.41-0.48-0.41h-3.84c-0.24,0-0.43,0.17-0.47,0.41L9.25,5.35C8.66,5.59,8.12,5.92,7.63,6.29L5.24,5.33c-0.22-0.08-0.47,0-0.59,0.22L2.74,8.87C2.62,9.08,2.66,9.34,2.86,9.48l2.03,1.58C4.84,11.36,4.8,11.69,4.8,12s0.02,0.64,0.07,0.94l-2.03,1.58c-0.18,0.14-0.23,0.41-0.12,0.61l1.92,3.32c0.12,0.22,0.37,0.29,0.59,0.22l2.39-0.96c0.5,0.38,1.03,0.7,1.62,0.94l0.36,2.54c0.05,0.24,0.24,0.41,0.48,0.41h3.84c0.24,0,0.44-0.17,0.47-0.41l0.36-2.54c0.59-0.24,1.13-0.56,1.62-0.94l2.39,0.96c0.22,0.08,0.47,0,0.59-0.22l1.92-3.32c0.12-0.22,0.07-0.47-0.12-0.61L19.14,12.94z M12,15.6c-1.98,0-3.6-1.62-3.6-3.6s1.62-3.6,3.6-3.6s3.6,1.62,3.6,3.6S13.98,15.6,12,15.6z"/></svg>
                Ubah Bobot AHP
            </a>
            @endif
        </div>
        @endif
    </div>

    @if(!$periode)
    <div class="flex items-center gap-3 p-4 bg-yellow-50 border border-yellow-200 rounded-lg text-yellow-800 text-sm">
        <svg class="w-5 h-5 text-yellow-600 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/></svg>
        <span>Belum ada periode aktif. <a href="{{ route('admin.periode.create') }}" class="underline font-medium">Buat periode terlebih dahulu</a>.</span>
    </div>
    @else

    @if($smartDihitung ?? false)
    <div class="flex items-center gap-3 p-4 bg-amber-50 border border-amber-200 rounded-lg text-amber-800 text-sm">
        <svg class="w-5 h-5 text-amber-600 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/></svg>
        <span>Perhitungan SMART sudah dilakukan. Bobot AHP <strong>tidak dapat diubah</strong> untuk menjaga integritas hasil ranking.</span>
    </div>
    @elseif($penilaianDimulai)
    <div class="flex items-center gap-3 p-4 bg-amber-50 border border-amber-200 rounded-lg text-amber-800 text-sm">
        <svg class="w-5 h-5 text-amber-600 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/></svg>
        <span>Fase pengusulan atau penilaian sudah dimulai. Bobot AHP <strong>tidak dapat diubah</strong> untuk menjaga integritas proses AMS yang sedang berjalan.</span>
    </div>
    @endif

    {{-- Status AHP --}}
    @if($hasilPeriode)
    <div class="flex items-center gap-4 p-4 {{ $hasilPeriode->status_valid ? 'bg-green-50 border-green-200' : 'bg-red-50 border-red-200' }} border rounded-xl">
        <div class="w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0
            {{ $hasilPeriode->status_valid ? 'bg-green-500' : 'bg-red-500' }}">
            @if($hasilPeriode->status_valid)
            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
            @else
            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
            @endif
        </div>
        <div>
            <p class="font-semibold {{ $hasilPeriode->status_valid ? 'text-green-800' : 'text-red-800' }}">
                {{ $hasilPeriode->status_valid ? 'Bobot AHP Valid' : 'Bobot AHP Tidak Valid' }}
            </p>
            
            <p class="text-sm {{ $hasilPeriode->status_valid ? 'text-green-700' : 'text-red-700' }}">
                CR = {{ round($hasilPeriode->cr, 4) }}
                {{ $hasilPeriode->status_valid ? '≤ 0.10 ✓' : '> 0.10 — perlu diisi ulang' }}
                &nbsp;|&nbsp; λmax = {{ round($hasilPeriode->lambda_max, 4) }}
                &nbsp;|&nbsp; CI = {{ round($hasilPeriode->ci, 4) }}
            </p>
        </div>
    </div>
    @else
    <div class="flex items-center gap-3 p-4 bg-orange-50 border border-orange-200 rounded-lg text-orange-800 text-sm">
        <svg class="w-5 h-5 text-orange-600 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/></svg>
        <span>Bobot AHP belum dikonfigurasi.
            <a href="{{ route('admin.periode.ahp', $periode->id_periode) }}" class="underline font-medium">Isi sekarang →</a>
        </span>
    </div>
    @endif
    

    {{-- Tabel Kriteria --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
            <h2 class="text-base font-bold text-gray-900">Daftar Kriteria</h2>
            <span class="text-sm text-gray-500">{{ $kriteria->count() }} kriteria</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full table-fixed">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="text-left px-3 py-3 text-xs font-semibold text-gray-500 uppercase w-14">Kode</th>
                        <th class="text-left px-3 py-3 text-xs font-semibold text-gray-500 uppercase">Nama Kriteria</th>
                        <th class="text-left px-3 py-3 text-xs font-semibold text-gray-500 uppercase w-28">Input</th>
                        <th class="text-left px-3 py-3 text-xs font-semibold text-gray-500 uppercase w-24">Tipe</th>
                        <th class="text-left px-3 py-3 text-xs font-semibold text-gray-500 uppercase w-20">Metode</th>
                        <th class="text-right px-3 py-3 text-xs font-semibold text-gray-500 uppercase w-20">Bobot</th>
                        <th class="px-3 py-3 text-xs font-semibold text-gray-500 uppercase w-28">Proporsi</th>
                        <th class="px-3 py-3 text-xs font-semibold text-gray-500 uppercase w-16 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($kriteria as $k)
                    @php
                        $hasil = $hasilKriteria[$k->id_kriteria] ?? null;
                        $bobot  = $k->masuk_ahp ? ($hasil->bobot ?? null) : $k->bobot_tetap;
                        $persen = $bobot !== null ? round($bobot * 100, 2) : null;
                        $tipeKriteria = $k->tipe_kriteria ?? 'benefit';
                    @endphp
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-3 py-4">
                            <span class="w-9 h-9 bg-blue-100 text-blue-700 font-bold text-xs rounded-lg flex items-center justify-center">
                                {{ $k->kode }}
                            </span>
                        </td>
                        <td class="px-3 py-4">
                            <p class="text-sm font-medium text-gray-900">{{ $k->nama }}</p>
                            @if($k->deskripsi)
                            <p class="text-xs text-gray-400 mt-0.5 line-clamp-2">{{ $k->deskripsi }}</p>
                            @endif
                        </td>
                        <td class="px-3 py-4">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full
                                {{ $k->tipe_input === 'otomatis'      ? 'bg-green-100 text-green-700' :
                                   ($k->tipe_input === 'semi_otomatis' ? 'bg-amber-100 text-amber-700' :
                                   ($k->tipe_input === 'manual_ketua'  ? 'bg-blue-100 text-blue-700'  : 'bg-yellow-100 text-yellow-700')) }}">
                                {{ $k->tipe_input === 'otomatis'      ? 'Otomatis' :
                                   ($k->tipe_input === 'semi_otomatis' ? 'Semi-otomatis' :
                                   ($k->tipe_input === 'manual_ketua'  ? 'Ketua Tim' : 'Keuangan')) }}
                            </span>
                        </td>
                        <td class="px-3 py-4">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full
                                {{ $tipeKriteria === 'benefit' ? 'bg-teal-100 text-teal-700' : 'bg-red-100 text-red-700' }}">
                                {{ ucfirst($tipeKriteria) }}
                            </span>
                        </td>
                        <td class="px-3 py-4">
                            @if($k->masuk_ahp)
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-700">AHP</span>
                            @else
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-600">Tetap</span>
                            @endif
                        </td>
                        <td class="px-3 py-4 text-right">
                            @if($bobot !== null)
                            <span class="text-base font-bold {{ $k->masuk_ahp ? 'text-blue-700' : 'text-orange-600' }}">
                                {{ number_format($bobot, 4, ',', '.') }}
                            </span>
                            @else
                            <span class="text-sm text-gray-400">—</span>
                            @endif
                        </td>
                        <td class="px-3 py-4">
                            @if($persen !== null)
                            <div class="flex items-center gap-1">
                                <div class="flex-1 bg-gray-200 rounded-full h-2">
                                    <div class="h-2 rounded-full {{ $k->masuk_ahp ? 'bg-blue-500' : 'bg-orange-400' }}"
                                         style="width: {{ min($persen, 100) }}%"></div>
                                </div>
                                <span class="text-xs text-gray-400 w-8 text-right">{{ $persen }}%</span>
                            </div>
                            @endif
                        </td>
                        <td class="px-3 py-4 text-center">
                            <button type="button" 
                                    onclick="openRubrikModal({{ json_encode($k) }})"
                                    class="p-1.5 text-amber-500 hover:bg-amber-50 rounded-lg transition"
                                    title="Lihat Rubrik Penilaian">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="bg-gray-50 border-t-2 border-gray-300">
                        <td colspan="5" class="px-3 py-3 text-sm font-bold text-gray-700">Total</td>
                        <td class="px-3 py-3 text-right">
                            @php
                                $totalBobotDesimal = $kriteria->sum(function($k) use ($hasilKriteria) {
                                    if ($k->masuk_ahp) {
                                        $hk = $hasilKriteria[$k->id_kriteria] ?? null;
                                        return $hk ? $hk->bobot : 0;
                                    }
                                    return $k->bobot_tetap;
                                });
                                $totalBobotPersen = $totalBobotDesimal * 100;
                            @endphp
                            <span class="text-base font-bold {{ round($totalBobotPersen) == 100 ? 'text-green-700' : 'text-red-600' }}">
                                {{ number_format($totalBobotDesimal, 4, ',', '.') }}
                            </span>
                        </td>
                        <td class="px-3 py-3">
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-bold {{ round($totalBobotPersen) == 100 ? 'text-green-700' : 'text-red-600' }}">
                                    {{ number_format($totalBobotPersen, 2, ',', '.') }}%
                                </span>
                                @if(round($totalBobotPersen) == 100)
                                <span class="text-xs text-green-600 font-semibold bg-green-50 border border-green-200 px-1.5 py-0.5 rounded">✓ Valid</span>
                                @else
                                <span class="text-xs text-red-600 font-semibold bg-red-50 border border-red-200 px-1.5 py-0.5 rounded">≠ 100%</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    @endif

    {{-- Detail Perhitungan AHP --}}
    @if($hasilPeriode && $hasilPeriode->status_valid)
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <button type="button" onclick="toggleDetail()"
            class="w-full flex items-center justify-between px-6 py-4 text-left hover:bg-gray-50 transition">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/></svg>
                <span class="text-sm font-semibold text-gray-700">Sembunyikan Detail Perhitungan AHP</span>
            </div>
            <svg id="icon-chevron" class="w-5 h-5 text-gray-400 transition-transform" fill="currentColor" viewBox="0 0 24 24"><path d="M7.41 8.59L12 13.17l4.59-4.58L18 10l-6 6-6-6 1.41-1.41z"/></svg>
        </button>

        <div id="detail-ahp" class="px-6 pb-6">
            <div class="bg-gray-50 rounded-lg p-4 text-sm text-gray-700">
                <p class="font-bold mb-3">Langkah Perhitungan:</p>
                <ol class="list-decimal list-inside space-y-1.5 text-sm text-gray-600">
                    <li>Menyusun matriks perbandingan berpasangan dari input pakar</li>
                    <li>Normalisasi kolom (membagi tiap elemen dengan jumlah kolom)</li>
                    <li>Menghitung vektor bobot (rata-rata baris dari matriks normalisasi)</li>
                    <li>Menghitung λmax, CI = (λmax - n) / (n - 1)</li>
                    <li>Menghitung CR = CI / RI, dimana RI({{ $kriteria->where('masuk_ahp', true)->count() }}) = {{ [0,0,0,0.58,0.89,1.11,1.25,1.35,1.40,1.45,1.49][$kriteria->where('masuk_ahp', true)->count()] ?? 1.49 }}</li>
                    <li>CR = {{ round($hasilPeriode->cr, 4) }} ≤ 0.10 → KONSISTEN</li>
                </ol>
            </div>
        </div>
    </div>
    @endif
    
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
            <button onclick="closeRubrikModal()" class="text-gray-400 hover:text-gray-600 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        <div class="p-6">
            {{-- Mode View --}}
            <div id="rubrik-view-mode">
                <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                    <div class="flex justify-between items-center mb-2">
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Isi Rubrik Penilaian:</p>
                        <span id="rubrik-pengurang-label" class="text-[10px] bg-red-50 text-red-600 px-2 py-0.5 rounded border border-red-100 font-bold"></span>
                    </div>
                    <div id="rubrik-modal-content" class="text-sm text-gray-700 whitespace-pre-line leading-relaxed min-h-[100px]"></div>
                </div>
                <div class="mt-6 flex gap-3">
                    <button type="button" onclick="closeRubrikModal()"
                        class="flex-1 py-2.5 bg-gray-100 text-gray-600 rounded-xl text-sm font-bold hover:bg-gray-200 transition">
                        Tutup
                    </button>
                </div>
            </div>


        </div>
    </div>
</div>

@push('scripts')
<script>
    let currentKriteria = null;

    function toggleDetail() {
        const detail  = document.getElementById('detail-ahp');
        const chevron = document.getElementById('icon-chevron');
        const btn     = detail.previousElementSibling.querySelector('span');

        if (detail.classList.contains('hidden')) {
            detail.classList.remove('hidden');
            chevron.style.transform = 'rotate(0deg)';
            btn.textContent = 'Sembunyikan Detail Perhitungan AHP';
        } else {
            detail.classList.add('hidden');
            chevron.style.transform = 'rotate(-90deg)';
            btn.textContent = 'Tampilkan Detail Perhitungan AHP';
        }
    }

    function openRubrikModal(kriteria) {
        currentKriteria = kriteria;
        document.getElementById('rubrik-modal-title').textContent = `Rubrik: ${kriteria.nama} (${kriteria.kode})`;
        document.getElementById('rubrik-modal-content').textContent = kriteria.rubrik || 'Belum ada panduan nilai untuk kriteria ini.';
        
        const pengurangLabel = document.getElementById('rubrik-pengurang-label');
        if (kriteria.tipe_input === 'semi_otomatis') {
            pengurangLabel.textContent = `-${kriteria.pengurang_skor} poin/hari`;
            pengurangLabel.classList.remove('hidden');
        } else {
            pengurangLabel.classList.add('hidden');
        }


        document.getElementById('modal-lihat-rubrik').classList.remove('hidden');
    }

    function closeRubrikModal() {
        document.getElementById('modal-lihat-rubrik').classList.add('hidden');
    }


</script>
@endpush
@endsection