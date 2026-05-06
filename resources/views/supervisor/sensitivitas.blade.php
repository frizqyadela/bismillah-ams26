@extends('layouts.supervisor')

@section('title', 'Analisis Sensitivitas')

@section('content')
<div class="space-y-6" x-data="sensitivityAnalysis()">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">🔬 Analisis Sensitivitas (Simulasi)</h1>
            <p class="text-gray-500 text-sm mt-1">
                Gunakan slider untuk mensimulasikan perubahan bobot kriteria dan melihat dampaknya pada ranking secara real-time.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <button @click="resetWeights" class="px-4 py-2 text-sm bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200 transition font-medium">
                🔄 Reset ke Asli
            </button>
            <div class="px-3 py-1 bg-amber-100 text-amber-700 rounded-full text-xs font-bold uppercase tracking-wider">
                Mode Simulasi
            </div>
        </div>
    </div>

    {{-- ALERT INFO --}}
    <div class="p-4 bg-blue-50 border border-blue-200 rounded-xl text-blue-800 flex items-start gap-3 shadow-sm">
        <svg class="w-5 h-5 text-blue-600 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>
        <div class="text-sm">
            <strong>Keterangan:</strong> Perubahan di halaman ini <strong>TIDAK AKAN</strong> mengubah data di database. Ini hanya alat bantu untuk melihat sensitivitas model terhadap perubahan bobot kriteria.
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        {{-- PANEL SLIDER (KIRI) --}}
        <div class="lg:col-span-4 space-y-4">
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
                <h3 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                    Atur Bobot Kriteria (%)
                </h3>
                
                <div class="space-y-6">
                    <template x-for="k in kriteria" :key="k.kode">
                        <div class="space-y-2">
                            <div class="flex justify-between items-center text-xs font-bold uppercase tracking-wide">
                                <span class="text-gray-600" x-text="k.kode + ' - ' + k.nama"></span>
                                <span class="text-blue-700 bg-blue-50 px-2 py-0.5 rounded" x-text="weights[k.kode] + '%'"></span>
                            </div>
                            <input type="range" min="0" max="100" step="1" 
                                   x-model="weights[k.kode]" 
                                   @input="normalizeWeights(k.kode)"
                                   class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-blue-600">
                        </div>
                    </template>
                </div>

                <div class="mt-6 pt-4 border-t border-gray-100">
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-500">Total Bobot:</span>
                        <span :class="totalWeight == 100 ? 'text-green-600' : 'text-red-600'" class="font-bold text-lg" x-text="totalWeight + '%'"></span>
                    </div>
                    <p x-show="totalWeight != 100" class="text-[10px] text-red-500 mt-1 italic">
                        * Total bobot harus 100% agar perhitungan valid.
                    </p>
                </div>
            </div>

            <div class="bg-gray-50 rounded-xl p-4 border border-gray-200 text-xs text-gray-500">
                <h4 class="font-bold text-gray-700 mb-2">Tips Analisis:</h4>
                <ul class="space-y-2 list-disc list-inside">
                    <li>Geser slider kriteria untuk memberi penekanan lebih pada aspek tertentu.</li>
                    <li>Sistem secara otomatis akan menyeimbangkan bobot kriteria lain agar total tetap 100%.</li>
                    <li>Perhatikan apakah Ranking 1 berubah saat kriteria tertentu diperbesar bobotnya.</li>
                </ul>
            </div>
        </div>

        {{-- TABEL RANKING SIMULASI (KANAN) --}}
        <div class="lg:col-span-8">
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="p-4 bg-gray-50 border-b border-gray-200 flex items-center justify-between">
                    <h3 class="font-bold text-gray-900">Hasil Simulasi Ranking</h3>
                    <span class="text-xs text-gray-400">Diurutkan berdasarkan skor simulasi tertinggi</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50 text-xs font-bold text-gray-500 uppercase tracking-wider">
                            <tr>
                                <th class="px-6 py-4 text-center w-16">Rank</th>
                                <th class="px-6 py-4">Nama Mitra</th>
                                <th class="px-6 py-4 text-center">Skor Simulasi</th>
                                <th class="px-6 py-4 text-center">Perubahan</th>
                                <th class="px-6 py-4 text-center">Skor Asli</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <template x-for="(m, index) in simulatedData" :key="m.id_mitra">
                                <tr class="hover:bg-blue-50/50 transition-colors" :class="index < 5 ? 'bg-green-50/20' : ''">
                                    <td class="px-6 py-4 text-center">
                                        <div :class="getRankClass(index + 1)" class="w-8 h-8 rounded-full flex items-center justify-center mx-auto text-xs font-bold" x-text="index + 1"></div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="font-bold text-gray-900" x-text="m.nama"></div>
                                        <div class="text-[10px] text-gray-400 font-mono" x-text="m.kode_mitra"></div>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <div class="text-blue-700 font-black text-lg" x-text="m.score.toFixed(4)"></div>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <template x-if="(m.ranking_asli - (index + 1)) > 0">
                                            <span class="text-green-600 font-bold flex items-center justify-center gap-1">
                                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M7 14l5-5 5 5H7z"/></svg>
                                                <span x-text="m.ranking_asli - (index + 1)"></span>
                                            </span>
                                        </template>
                                        <template x-if="(m.ranking_asli - (index + 1)) < 0">
                                            <span class="text-red-600 font-bold flex items-center justify-center gap-1">
                                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M7 10l5 5 5-5H7z"/></svg>
                                                <span x-text="Math.abs(m.ranking_asli - (index + 1))"></span>
                                            </span>
                                        </template>
                                        <template x-if="(m.ranking_asli - (index + 1)) == 0">
                                            <span class="text-gray-300">-</span>
                                        </template>
                                    </td>
                                    <td class="px-6 py-4 text-center text-gray-400 text-xs" x-text="m.nilai_asli.toFixed(4)"></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- SCRIPT ANALISIS SENSITIVITAS --}}
<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<script>
function sensitivityAnalysis() {
    return {
        kriteria: @json($kriteria),
        initialWeights: @json($bobotMap),
        weights: {},
        mitra: @json($mitraData),
        totalWeight: 100,

        init() {
            // Konversi bobot 0.x ke persen 1-100
            for (let kode in this.initialWeights) {
                this.weights[kode] = Math.round(this.initialWeights[kode] * 100);
            }
            this.calculateTotal();
        },

        resetWeights() {
            for (let kode in this.initialWeights) {
                this.weights[kode] = Math.round(this.initialWeights[kode] * 100);
            }
            this.calculateTotal();
        },

        normalizeWeights(changedKode) {
            let total = this.calculateTotal();
            if (total === 100) return;

            let remainingTotal = 100 - this.weights[changedKode];
            let otherKriteria = this.kriteria.filter(k => k.kode !== changedKode);
            let currentOtherTotal = otherKriteria.reduce((sum, k) => sum + parseInt(this.weights[k.kode]), 0);

            if (currentOtherTotal === 0) {
                // Jika semua nol, bagi rata sisa bobot
                let avg = Math.floor(remainingTotal / otherKriteria.length);
                otherKriteria.forEach(k => this.weights[k.kode] = avg);
            } else {
                // Proporsional adjustment
                otherKriteria.forEach(k => {
                    let prop = parseInt(this.weights[k.kode]) / currentOtherTotal;
                    this.weights[k.kode] = Math.round(prop * remainingTotal);
                });
            }

            // Final check to fix rounding errors
            this.totalWeight = this.calculateTotal();
            if (this.totalWeight !== 100) {
                let diff = 100 - this.totalWeight;
                this.weights[otherKriteria[0].kode] += diff;
            }
            this.totalWeight = this.calculateTotal();
        },

        calculateTotal() {
            let sum = 0;
            for (let kode in this.weights) {
                sum += parseInt(this.weights[kode]);
            }
            this.totalWeight = sum;
            return sum;
        },

        get simulatedData() {
            let data = this.mitra.map(m => {
                let score = 0;
                for (let kode in this.weights) {
                    let w = parseInt(this.weights[kode]) / 100;
                    let u = m.utility[kode] || 0;
                    score += w * u;
                }
                return { ...m, score: score };
            });

            // Sorting: Score (desc) > C4 (desc) > Tahun Bergabung (asc)
            return data.sort((a, b) => {
                if (Math.abs(b.score - a.score) > 0.000001) {
                    return b.score - a.score;
                }
                
                // Tie-breaker 1: C4
                let c4a = a.raw.C4 || 0;
                let c4b = b.raw.C4 || 0;
                if (c4a !== c4b) return c4b - c4a;

                // Tie-breaker 2: Tahun Bergabung (yang lebih lama/kecil tahunnya)
                return a.tahun_bergabung - b.tahun_bergabung;
            });
        },

        getRankClass(rank) {
            if (rank === 1) return 'bg-yellow-400 text-white shadow-sm ring-2 ring-yellow-200';
            if (rank === 2) return 'bg-gray-300 text-white';
            if (rank === 3) return 'bg-amber-600 text-white'; // Bronze
            if (rank <= 5) return 'bg-green-100 text-green-700';
            return 'bg-gray-100 text-gray-500';
        }
    }
}
</script>

<style>
/* Custom Slider Style */
input[type=range]::-webkit-slider-thumb {
    -webkit-appearance: none;
    height: 18px;
    width: 18px;
    border-radius: 50%;
    background: #002b6a;
    cursor: pointer;
    box-shadow: 0 0 2px 0 rgba(0,0,0,0.5);
    margin-top: -5px;
}
</style>
@endsection
