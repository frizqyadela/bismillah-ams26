@extends('layouts.supervisor')
@section('title', 'Ranking SMART')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Hasil Ranking SMART</h1>
            <p class="text-gray-500 text-sm mt-1">AMS {{ $periode?->tahun }} — Tinjau dan konfirmasi Top 5</p>
        </div>
        @if($hasil->count() > 0 && !$sudahKonfirmasi)
        <form action="{{ route('supervisor.konfirmasi') }}" method="POST"
              onsubmit="event.preventDefault();amsConfirm({title:'Konfirmasi Top 5 Mitra Teladan?',message:'Anda akan menetapkan <strong>Top 5</strong> kandidat ini sebagai Mitra Teladan AMS {{ $periode?->tahun }}.<br><br><strong style=\'color:#dc2626\'>Aksi ini tidak dapat dibatalkan.</strong>',type:'success',confirmText:'Ya, Konfirmasi Sekarang',cancelText:'Batal',onConfirm:()=>this.submit()})">
            @csrf
            <button type="submit"
                class="inline-flex items-center gap-2 px-5 py-2.5 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 transition shadow">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                Konfirmasi Top 5
            </button>
        </form>
        @elseif($sudahKonfirmasi)
        <span class="inline-flex items-center gap-2 px-5 py-2.5 bg-green-100 text-green-700 rounded-lg font-semibold">
            ✓ Sudah Dikonfirmasi
        </span>
        @endif
    </div>

    @if(!$periode || $hasil->isEmpty())
    <div class="bg-white rounded-xl border border-gray-200 p-12 text-center text-gray-400">
        <p class="font-medium">Belum ada hasil perhitungan SMART</p>
    </div>
    @else

    @if(session('success'))
    <div class="flex items-center gap-3 p-4 bg-green-50 border border-green-200 rounded-lg text-green-800 text-sm">
        <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
        {{ session('success') }}
    </div>
    @endif

    {{-- Top 5 cards --}}
    <div>
        <h2 class="text-base font-bold text-gray-900 mb-3">🏆 Top 5 Mitra Teladan Rekomendasi Sistem</h2>
        <div class="grid grid-cols-1 sm:grid-cols-5 gap-3">
            @foreach($hasil->take(5) as $h)
            <div class="bg-white rounded-xl border-2 p-4 text-center relative
                {{ $h->ranking == 1 ? 'border-yellow-400 bg-yellow-50' :
                   ($h->ranking == 2 ? 'border-gray-300 bg-gray-50' :
                   ($h->ranking == 3 ? 'border-orange-300 bg-orange-50' :
                   'border-blue-200 bg-blue-50/30')) }}">
                @if($sudahKonfirmasi && isset($konfirmasi[$h->id_mitra]))
                <div class="absolute -top-2 -right-2 w-6 h-6 bg-green-500 rounded-full flex items-center justify-center">
                    <svg class="w-3.5 h-3.5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                </div>
                @endif
                <div class="text-2xl mb-1">
                    {{ $h->ranking == 1 ? '🥇' : ($h->ranking == 2 ? '🥈' : ($h->ranking == 3 ? '🥉' : '#'.$h->ranking)) }}
                </div>
                <p class="text-sm font-bold text-gray-900">{{ $h->mitra->nama ?? 'Mitra Tidak Ditemukan' }}</p>
                <p class="text-xs text-gray-400 font-mono mt-0.5">{{ $h->mitra->kode_mitra ?? '-' }}</p>
                @if($pernahMenang->contains($h->id_mitra))
                <span class="inline-block mt-1 text-xs font-semibold bg-amber-100 text-amber-700 border border-amber-300 px-1.5 py-0.5 rounded-full">
                    ⭐ Pernah Menang
                </span>
                @endif
                <p class="text-lg font-bold text-blue-700 mt-2">{{ round($h->nilai_akhir, 4) }}</p>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Tabel lengkap --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
            <h2 class="font-bold text-gray-900">Ranking Lengkap</h2>
            <span class="text-sm text-gray-400">{{ $hasil->count() }} kandidat</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-16">Rank</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Nama Mitra</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Tim</th>
                        @foreach($kriteria as $k)
                        <th class="text-center px-3 py-3 text-xs font-semibold text-gray-500 uppercase w-16">{{ $k->kode }}</th>
                        @endforeach
                        <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Nilai Akhir</th>
                        <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-24">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($hasil as $h)
                    @php
                        $detail  = json_decode($h->detail_raw, true) ?? [];
                        
                        // LOGIK MULTI-PASUKAN DIAMBIL TERUS DARI PANGKALAN DATA (PASTI BERJAYA)
                        $daftarTim = \App\Models\Usulan::with('tim')
                            ->where('id_periode', $periode->id)
                            ->where('id_mitra', $h->id_mitra)
                            ->get()
                            ->pluck('tim.nama_tim')
                            ->filter()
                            ->unique();
                            
                        $isTop5  = $h->ranking <= 5;
                        $isKonfirmasi = isset($konfirmasi[$h->id_mitra]);

                        // LOGIKA DETEKSI DRAF OVERRIDE
                        $rankAsli = $hasil->sortByDesc('nilai_akhir')->values()->search(fn($item) => $item->id_mitra == $h->id_mitra) + 1;
                        $isOverrideDraft = !$sudahKonfirmasi && ($rankAsli != $h->ranking);
                    @endphp
                    <tr class="hover:bg-gray-50 transition {{ $isTop5 ? 'bg-yellow-50/20' : '' }}">
                        <td class="px-4 py-3 text-center">
                            <div class="w-8 h-8 rounded-full mx-auto flex items-center justify-center font-bold text-sm
                                {{ $h->ranking == 1 ? 'bg-yellow-400 text-yellow-900' :
                                   ($h->ranking == 2 ? 'bg-gray-300 text-gray-700' :
                                   ($h->ranking == 3 ? 'bg-orange-300 text-orange-800' :
                                   ($isTop5 ? 'bg-blue-100 text-blue-700' :
                                   'bg-gray-100 text-gray-500'))) }}">
                                {{ $h->ranking }}
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <p class="text-sm font-medium text-gray-900">{{ $h->mitra->nama ?? 'Mitra Tidak Ditemukan' }}</p>
                                
                                {{-- TANDA DRAF OVERRIDE --}}
                                @if($isOverrideDraft)
                                <span class="text-[10px] bg-blue-100 border border-blue-200 text-blue-700 px-1.5 py-0.5 rounded font-bold tracking-wide flex items-center gap-1 cursor-help" 
                                      title="Ranking ini telah Anda ubah secara manual. (Ranking Asli Sistem: #{{ $rankAsli }})">
                                    🔄 Draf Override
                                </span>
                                @endif
                            </div>
                            <p class="text-xs text-gray-400 font-mono">{{ $h->mitra->kode_mitra ?? '-' }}</p>
                            @if($pernahMenang->contains($h->id_mitra))
                            <span class="inline-block mt-0.5 text-xs font-semibold bg-amber-100 text-amber-700 border border-amber-300 px-1.5 py-0.5 rounded-full">
                                ⭐ Pernah Menang
                            </span>
                            @endif
                        </td>
                        
                        {{-- PAPARAN BADGE MULTI-PASUKAN --}}
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap gap-1 mt-1">
                                @forelse($daftarTim as $namaTim)
                                    <span class="inline-block px-2.5 py-0.5 bg-gray-100 border border-gray-200 text-gray-600 rounded-md text-[10px] font-bold uppercase tracking-wider whitespace-nowrap">
                                        {{ $namaTim }}
                                    </span>
                                @empty
                                    <span class="text-gray-400 italic text-[10px]">-</span>
                                @endforelse
                            </div>
                        </td>
                        
                        @foreach($kriteria as $k)
                        <td class="px-3 py-3 text-center text-sm text-gray-700">
                            {{ $detail[$k->kode] ?? '—' }}
                        </td>
                        @endforeach
                        <td class="px-4 py-3 text-center">
                            <span class="text-base font-bold text-blue-700">{{ round($h->nilai_akhir, 4) }}</span>
                            {{-- Tampilkan info rank asli jika sedang dalam mode draf override --}}
                            @if($isOverrideDraft)
                                <div class="text-[9px] text-gray-400 mt-0.5">Asli: #{{ $rankAsli }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($isKonfirmasi)
                            <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded-full font-semibold">✓ Teladan</span>
                            @elseif($isTop5)
                            <span class="px-2 py-1 text-xs bg-yellow-100 text-yellow-700 rounded-full">Top 5</span>
                            @else
                            <span class="text-xs text-gray-300">—</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @if($sudahKonfirmasi)
    {{-- Status final — proses selesai, tidak ada override --}}
    <div class="bg-green-50 border border-green-200 rounded-xl p-5 flex items-start gap-4">
        <div class="flex-shrink-0 w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
            <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
        </div>
        <div>
            <p class="font-semibold text-green-800">Proses Konfirmasi Selesai</p>
            <p class="text-sm text-green-700 mt-0.5">
                Top 5 mitra teladan telah dikonfirmasi dan tidak dapat diubah lagi.
                Hasil ini bersifat final untuk periode AMS {{ $periode->tahun }}.
            </p>
        </div>
    </div>
    @else
{{-- Form Override/Swap — hanya tampil sebelum konfirmasi --}}
    <div class="bg-white rounded-xl border border-amber-300 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-amber-200 bg-amber-50 flex items-center gap-3">
            <svg class="w-5 h-5 text-amber-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L1 21h22L12 2zm0 3.5L20.5 19h-17L12 5.5zM11 10v4h2v-4h-2zm0 6v2h2v-2h-2z"/></svg>
            <div>
                <h3 class="font-bold text-amber-900">Override / Tukar Posisi Ranking</h3>
                <p class="text-xs text-amber-700 mt-0.5">
                    Pilih mitra dari Top 5 yang ingin diganti, lalu pilih penggantinya.
                    Jika pengganti juga berasal dari Top 5, posisi keduanya akan ditukar (swap).
                </p>
            </div>
        </div>
        <div class="p-6">
            @if(session('error'))
            <div class="flex items-center gap-3 p-3 mb-4 bg-red-50 border border-red-200 rounded-lg text-red-700 text-sm">
                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                {{ session('error') }}
            </div>
            @endif

            {{-- Data Top 5 untuk JS (Sudah disesuaikan agar membaca $hasil yang terurut) --}}
            <script>
                const top5Data = @json($top5Sistem->map(fn($t) => ['id' => $t->id_mitra, 'nama' => $t->mitra->nama ?? 'Mitra Dihapus', 'ranking' => $t->ranking]));
                const semuaUsulan = @json($hasil->map(fn($h) => ['id' => $h->id_mitra, 'nama' => $h->mitra->nama ?? 'Mitra Dihapus', 'ranking' => $h->ranking]));
            </script>

            <form id="formOverride" action="{{ route('supervisor.override') }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    {{-- Kolom 1: Mitra dari Top 5 yang akan diganti --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Kolom 1 — Mitra Top 5 yang Diganti
                            <span class="text-red-500">*</span>
                        </label>
                        <select id="selectDiganti" name="id_mitra_diganti" required
                            class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 bg-white">
                            <option value="">-- Pilih dari Top 5 --</option>
                            @foreach($top5Sistem as $t)
                            <option value="{{ $t->id_mitra }}" data-ranking="{{ $t->ranking }}">
                                #{{ $t->ranking }} — {{ $t->mitra->nama ?? 'Mitra Dihapus' }}
                            </option>
                            @endforeach
                        </select>
                        <p class="text-xs text-gray-400 mt-1">Hanya menampilkan 5 mitra rekomendasi sistem.</p>
                    </div>

                    {{-- Kolom 2: Mitra pengganti (Menggunakan $hasil agar urut ranking) --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Kolom 2 — Mitra Pengganti
                            <span class="text-red-500">*</span>
                        </label>
                        <select id="selectBaru" name="id_mitra_baru" required
                            class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 bg-white">
                            <option value="">-- Pilih Pengganti --</option>
                            @foreach($hasil as $h)
                            <option value="{{ $h->id_mitra }}"
                                data-id="{{ $h->id_mitra }}"
                                class="opt-pengganti">
                                #{{ $h->ranking }} — {{ $h->mitra->nama ?? 'Mitra Dihapus' }}
                            </option>
                            @endforeach
                        </select>
                        <p id="infoSwap" class="text-xs mt-1 text-gray-400 hidden"></p>
                        <p class="text-xs text-gray-400 mt-0.5">Menampilkan seluruh mitra yang disusun rapi berdasarkan Ranking SMART.</p>
                    </div>
                </div>

                {{-- Preview hasil swap --}}
                <div id="previewSwap" class="hidden mt-4 p-4 bg-blue-50 border border-blue-200 rounded-lg text-sm text-blue-800">
                    <p class="font-semibold mb-1">📋 Preview Hasil Override:</p>
                    <p id="previewTeks"></p>
                </div>

                {{-- Alasan override --}}
                <div class="mt-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Alasan Override <span class="text-red-500">*</span>
                    </label>
                    <textarea name="catatan" required minlength="10" maxlength="500" rows="2"
                        placeholder="Contoh: Mitra memiliki rekam jejak lebih baik secara kualitatif berdasarkan pertimbangan lapangan..."
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 resize-none"></textarea>
                    <p class="text-xs text-gray-400 mt-0.5">Minimal 10 karakter. Alasan ini akan tersimpan sebagai catatan audit.</p>
                </div>

                <div class="mt-4 flex justify-end">
                    <button type="submit" id="btnOverride"
                        class="inline-flex items-center gap-2 px-5 py-2.5 bg-amber-500 hover:bg-amber-600 text-white rounded-lg font-semibold text-sm transition shadow">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M7.5 21H2V9l5.5 3V21zm7-9.5l-3.5 2V21H16V11.5zm4.5-3L13.5 12V21H22V8.5l-3-1z"/></svg>
                        Terapkan Override
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
    (function () {
        const selDiganti = document.getElementById('selectDiganti');
        const selBaru    = document.getElementById('selectBaru');
        const infoSwap   = document.getElementById('infoSwap');
        const preview    = document.getElementById('previewSwap');
        const previewTeks= document.getElementById('previewTeks');
        const form       = document.getElementById('formOverride');

        // Setiap kali kolom 1 berubah, update disable di kolom 2
        selDiganti.addEventListener('change', function () {
            const idDiganti = parseInt(this.value);
            const opts = selBaru.querySelectorAll('option.opt-pengganti');

            opts.forEach(opt => {
                const id = parseInt(opt.dataset.id);
                opt.disabled = (id === idDiganti);
                if (id === idDiganti) opt.selected = false;
            });

            if (parseInt(selBaru.value) === idDiganti) {
                selBaru.value = '';
            }

            updatePreview();
        });

        selBaru.addEventListener('change', updatePreview);

        function updatePreview() {
            const idDiganti  = parseInt(selDiganti.value);
            const idBaru     = parseInt(selBaru.value);

            if (!idDiganti || !idBaru) {
                preview.classList.add('hidden');
                infoSwap.classList.add('hidden');
                return;
            }

            const mDiganti = top5Data.find(m => m.id === idDiganti);
            const mBaru    = semuaUsulan.find(m => m.id === idBaru);
            const mBaruTop5= top5Data.find(m => m.id === idBaru);

            if (!mDiganti || !mBaru) return;

            let teks = '';
            if (mBaruTop5) {
                teks = `✅ <strong>${mBaru.nama}</strong> (saat ini #${mBaruTop5.ranking}) akan naik ke posisi <strong>#${mDiganti.ranking}</strong>, 
                        dan <strong>${mDiganti.nama}</strong> akan turun ke posisi <strong>#${mBaruTop5.ranking}</strong>.`;
                infoSwap.textContent = `↔ Tukar posisi #${mDiganti.ranking} ↔ #${mBaruTop5.ranking}`;
                infoSwap.className = 'text-xs mt-1 text-blue-600 font-semibold';
            } else {
                teks = `✅ <strong>${mBaru.nama}</strong> (saat ini #${mBaru.ranking}) akan naik pesat ke posisi <strong>#${mDiganti.ranking}</strong>. 
                        <strong>${mDiganti.nama}</strong> keluar dari Top 5.`;
                infoSwap.textContent = `↑ Mitra #${mBaru.ranking} masuk ke posisi #${mDiganti.ranking}`;
                infoSwap.className = 'text-xs mt-1 text-amber-600 font-semibold';
            }

            previewTeks.innerHTML = teks;
            preview.classList.remove('hidden');
            infoSwap.classList.remove('hidden');
        }

form.addEventListener('submit', function (e) {
            e.preventDefault();
            const idDiganti  = parseInt(selDiganti.value);
            const idBaru     = parseInt(selBaru.value);
            const mDiganti   = top5Data.find(m => m.id === idDiganti);
            const mBaru      = semuaUsulan.find(m => m.id === idBaru);
            const mBaruTop5  = top5Data.find(m => m.id === idBaru);

            // --- GANTI BAGIAN INI ---
            let msg = mBaruTop5
                ? `Anda akan menukar posisi <strong>${mDiganti?.nama}</strong> (#${mDiganti?.ranking}) dengan <strong>${mBaru?.nama}</strong> (#${mBaruTop5.ranking}).<br><br><strong style="color:#0284c7">Tindakan ini hanya mengubah draf urutan sementara (belum final).</strong>`
                : `Anda akan menempatkan <strong>${mBaru?.nama}</strong> (#${mBaru?.ranking}) ke posisi <strong>#${mDiganti?.ranking}</strong> menggantikan <strong>${mDiganti?.nama}</strong>.<br><br><strong style="color:#0284c7">Tenang, aksi ini hanya mengubah draf urutan. Anda masih bisa mengubahnya lagi sebelum menekan tombol hijau Konfirmasi Final.</strong>`;
            // ------------------------

            if (typeof amsConfirm === 'function') {
                amsConfirm({
                    title: 'Lakukan Override Ranking?',
                    message: msg,
                    type: 'warning',
                    confirmText: 'Ya, Terapkan',
                    cancelText: 'Batal',
                    onConfirm: () => form.submit()
                });
            } else {
                form.submit();
            }
        });
    })();
    </script>
    @endif

    @endif
</div>

@endsection