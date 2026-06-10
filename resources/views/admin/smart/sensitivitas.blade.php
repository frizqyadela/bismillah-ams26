@extends('layouts.app')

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
        <div class="flex items-center gap-3">
            <button @click="resetWeights" class="px-4 py-2 text-sm bg-white border border-gray-200 text-gray-600 rounded-lg hover:bg-gray-50 hover:border-gray-300 transition-all font-bold shadow-sm flex items-center gap-2">
                <span>🔄</span> Reset ke Asli
            </button>
            <div class="w-px h-6 bg-gray-200 mx-1"></div>
            <div class="px-3 py-1 bg-amber-50 border border-amber-200 text-amber-700 rounded-full text-[10px] font-black uppercase tracking-widest shadow-sm">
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

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
        
        {{-- PANEL SLIDER (KIRI) --}}
        <div class="lg:col-span-4 flex flex-col h-full space-y-4">
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 flex-shrink-0">
                <h3 class="font-bold text-gray-900 mb-4 flex items-center gap-2 text-sm">
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                    Atur Bobot Kriteria (%)
                </h3>
                
                <div class="space-y-5">
                    <template x-for="k in kriteria" :key="k.kode">
                        <div class="space-y-2">
                            <div class="flex justify-between items-center text-[10px] font-black uppercase tracking-wide">
                                <span class="text-gray-600" x-text="k.kode + ' - ' + k.nama"></span>
                                <div class="flex items-center gap-1">
                                    <input type="number" min="0" max="100" step="0.01" 
                                        x-model.number="weights[k.kode]" 
                                        @input="normalizeWeights(k.kode)"
                                        class="w-16 text-right px-2 py-0.5 text-blue-700 bg-blue-50 border border-blue-200 rounded outline-none focus:border-blue-500 font-bold text-xs"
                                        title="Ketik angka bobot (0-100)">
                                    <span class="text-blue-700 bg-blue-50 px-1.5 py-0.5 rounded border border-blue-100">%</span>
                                </div>
                            </div>
                            <input type="range" min="0" max="100" step="0.01" 
                                   x-model.number="weights[k.kode]" 
                                   @input="normalizeWeights(k.kode)"
                                   class="w-full h-1.5 bg-gray-100 rounded-lg appearance-none cursor-pointer accent-blue-600">
                        </div>
                    </template>
                </div>

                <div class="mt-6 pt-4 border-t border-gray-100">
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-500 font-medium">Total Bobot:</span>
                        <div class="flex items-center gap-3">
                            <button x-show="Math.abs(totalWeight - 100) >= 0.01" @click="autoBalance()" 
                                class="px-3 py-1 bg-blue-100 text-blue-700 hover:bg-blue-200 rounded text-[10px] font-bold uppercase transition">
                                Seimbangkan (100%)
                            </button>
                            <span :class="Math.abs(totalWeight - 100) < 0.01 ? 'text-emerald-600' : 'text-rose-600'" class="font-black text-xl" x-text="totalWeight.toFixed(2) + '%'"></span>
                        </div>
                    </div>
                    <p x-show="Math.abs(totalWeight - 100) >= 0.01" class="text-[10px] text-rose-500 mt-1 italic font-medium">
                        * Total bobot saat ini <span x-text="totalWeight < 100 ? 'kurang' : 'lebih'"></span> dari 100%. Skor simulasi akan dihitung secara proporsional.
                    </p>
                </div>
            </div>

            <div class="bg-blue-50/50 rounded-xl p-4 border border-blue-100 text-[11px] text-blue-700 flex-1">
                <h4 class="font-black text-blue-800 mb-2 uppercase tracking-wider">Tips Analisis:</h4>
                <ul class="space-y-2 list-none">
                    <li class="flex gap-2">
                        <span class="text-blue-400">•</span>
                        <span>Geser slider kriteria untuk memberi penekanan lebih pada aspek tertentu.</span>
                    </li>
                    <li class="flex gap-2">
                        <span class="text-blue-400">•</span>
                        <span>Sistem secara otomatis akan menyeimbangkan bobot kriteria lain agar total tetap 100%.</span>
                    </li>
                    <li class="flex gap-2">
                        <span class="text-blue-400">•</span>
                        <span>Perhatikan apakah Ranking 1 berubah saat kriteria tertentu diperbesar bobotnya.</span>
                    </li>
                </ul>
            </div>
        </div>

        {{-- TABEL RANKING SIMULASI (KANAN) --}}
        <div class="lg:col-span-8 flex flex-col h-full">
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden flex flex-col h-full">
                <div class="p-4 bg-gray-50 border-b border-gray-200 flex items-center justify-between flex-shrink-0">
                    <h3 class="font-bold text-gray-900">Hasil Simulasi Ranking</h3>
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">REAL-TIME RANKING</span>
                </div>
                
                <div class="flex-1 relative min-h-[500px]">
                    <div class="absolute inset-0 overflow-y-auto overflow-x-hidden custom-scrollbar">
                        <table class="w-full text-sm text-left border-collapse">
                            <thead class="bg-white sticky top-0 z-10 shadow-sm">
                                <tr class="text-[10px] font-black text-gray-400 uppercase tracking-widest border-b border-gray-100">
                                    <th class="px-6 py-4 text-center w-20">Rank</th>
                                    <th class="px-6 py-4">Nama Mitra</th>
                                    <th class="px-6 py-4 text-center">Skor Simulasi</th>
                                    <th class="px-6 py-4 text-center">Perubahan</th>
                                    <th class="px-6 py-4 text-center">Skor Asli</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                <template x-for="(m, index) in simulatedData" :key="m.id_mitra">
                                    <tr class="hover:bg-blue-50/30 transition-colors">
                                        <td class="px-6 py-3.5 text-center">
                                            <div :class="getRankClass(index + 1)" class="w-8 h-8 rounded-full flex items-center justify-center mx-auto text-xs font-bold shadow-sm" x-text="index + 1"></div>
                                        </td>
                                        <td class="px-6 py-3.5">
                                            <div class="font-bold text-gray-800" x-text="m.nama"></div>
                                            <div class="text-[10px] text-gray-400 font-mono tracking-tighter" x-text="m.kode_mitra"></div>
                                        </td>
                                        <td class="px-6 py-3.5 text-center">
                                            <div class="text-blue-600 font-black text-base" x-text="m.score.toFixed(4)"></div>
                                        </td>
                                        <td class="px-6 py-3.5 text-center">
                                            <template x-if="(m.ranking_asli - (index + 1)) > 0">
                                                <span class="text-emerald-600 font-black text-[11px] flex items-center justify-center gap-1 bg-emerald-50 py-1 px-2 rounded-lg border border-emerald-100 inline-flex">
                                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M7 14l5-5 5 5H7z"/></svg>
                                                    <span x-text="m.ranking_asli - (index + 1)"></span>
                                                </span>
                                            </template>
                                            <template x-if="(m.ranking_asli - (index + 1)) < 0">
                                                <span class="text-rose-600 font-black text-[11px] flex items-center justify-center gap-1 bg-rose-50 py-1 px-2 rounded-lg border border-rose-100 inline-flex">
                                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M7 10l5 5 5-5H7z"/></svg>
                                                    <span x-text="Math.abs(m.ranking_asli - (index + 1))"></span>
                                                </span>
                                            </template>
                                            <template x-if="(m.ranking_asli - (index + 1)) == 0">
                                                <span class="text-gray-300 font-bold">-</span>
                                            </template>
                                        </td>
                                        <td class="px-6 py-3.5 text-center text-gray-400 text-[10px] font-bold" x-text="m.nilai_asli.toFixed(4)"></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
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
            // Konversi bobot 0.x ke persen 1-100 dengan presisi 4 desimal
            for (let kode in this.initialWeights) {
                this.weights[kode] = parseFloat((this.initialWeights[kode] * 100).toFixed(4));
            }
            this.calculateTotal();
        },

        resetWeights() {
            for (let kode in this.initialWeights) {
                this.weights[kode] = parseFloat((this.initialWeights[kode] * 100).toFixed(4));
            }
            this.calculateTotal();
        },

        normalizeWeights(changedKode) {
            let val = parseFloat(this.weights[changedKode]);
            if (isNaN(val)) return; 
            if (val > 100) { val = 100; this.weights[changedKode] = 100; }
            if (val < 0) { val = 0; this.weights[changedKode] = 0; }

            // Hapus auto-adjust yang mengganggu, biarkan user menset slider sebebasnya
            this.calculateTotal();
        },

        autoBalance() {
            let total = this.calculateTotal();
            if (total === 0 || Math.abs(total - 100) < 0.01) return;

            let newWeights = {};
            let newTotal = 0;
            let keys = Object.keys(this.weights);
            
            for (let i = 0; i < keys.length - 1; i++) {
                let k = keys[i];
                let prop = parseFloat(this.weights[k]) / total;
                newWeights[k] = parseFloat((prop * 100).toFixed(4));
                newTotal += newWeights[k];
            }
            
            // Atasi selisih pembulatan di elemen terakhir agar pas 100%
            let lastKey = keys[keys.length - 1];
            newWeights[lastKey] = parseFloat((100 - newTotal).toFixed(4));
            
            this.weights = newWeights;
            this.calculateTotal();
        },

        calculateTotal() {
            let sum = 0;
            for (let kode in this.weights) {
                sum += parseFloat(this.weights[kode]);
            }
            this.totalWeight = parseFloat(sum.toFixed(4));
            return this.totalWeight;
        },

        get simulatedData() {
            let actualTotal = this.totalWeight === 0 ? 1 : this.totalWeight; // Mencegah division by zero

            let data = this.mitra.map(m => {
                let score = 0;
                for (let kode in this.weights) {
                    // Menggunakan proporsi bobot aktual terhadap total agar skor valid (0-1) meski total != 100
                    let w = (parseFloat(this.weights[kode]) / actualTotal);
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
