<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anugrah Mitra Statistik {{ $periode?->tahun }} — BPS Kota Padang</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { background: #f1f5f9; }
        .podium-1 { animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
        @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: .8; } }
    </style>
</head>
<body class="min-h-screen">

    {{-- Navbar --}}
    <nav class="bg-white border-b border-gray-200 shadow-sm">
        <div class="max-w-5xl mx-auto px-4 py-3 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-[#1F4E79] rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
                </div>
                <div>
                    <p class="font-bold text-gray-900 text-sm leading-tight">BPS Kota Padang</p>
                    <p class="text-gray-400 text-xs">Badan Pusat Statistik</p>
                </div>
            </div>
            <a href="{{ route('login') }}"
               class="px-4 py-2 text-sm text-[#1F4E79] border border-[#1F4E79] rounded-lg hover:bg-blue-50 transition font-medium">
                Login Sistem
            </a>
        </div>
    </nav>

    <div class="max-w-5xl mx-auto px-4 py-8 space-y-8">

        @if(!$periode || $teladan->isEmpty())
        {{-- Belum ada hasil --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-16 text-center">
            <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M19 5h-2V3H7v2H5c-1.1 0-2 .9-2 2v1c0 2.55 1.92 4.63 4.39 4.94A5.01 5.01 0 0011 15.9V18H9v2h6v-2h-2v-2.1a5.01 5.01 0 003.61-2.96C19.08 12.63 21 10.55 21 8V7c0-1.1-.9-2-2-2z"/></svg>
            </div>
            <h2 class="text-xl font-bold text-gray-600">Hasil Belum Tersedia</h2>
            <p class="text-gray-400 text-sm mt-2">Hasil Anugrah Mitra Statistik akan ditampilkan setelah periode selesai</p>
        </div>

        @else

        {{-- Header --}}
        <div class="rounded-2xl p-8 text-white text-center shadow-xl overflow-hidden relative"
             style="background: linear-gradient(135deg, #1F4E79 0%, #2E75B6 50%, #1F4E79 100%)">
            <div class="absolute inset-0 opacity-10">
                <div class="absolute top-4 left-8 w-32 h-32 border-4 border-white rounded-full"></div>
                <div class="absolute bottom-4 right-8 w-24 h-24 border-4 border-white rounded-full"></div>
            </div>
            <div class="relative">
                <p class="text-blue-200 text-sm font-medium tracking-widest uppercase mb-2">Badan Pusat Statistik Kota Padang</p>
                <h1 class="text-3xl sm:text-4xl font-bold mb-2">🏆 Anugrah Mitra Statistik</h1>
                <p class="text-2xl font-bold text-yellow-300 mb-3">{{ $periode->tahun }}</p>
                <p class="text-blue-100 text-sm">{{ $teladan->count() }} Mitra Teladan Terpilih dari {{ $totalFinalis }} Finalis</p>
                @if($teladan->first()?->confirmed_at)
                <p class="text-blue-200 text-xs mt-2">
                    Dikonfirmasi: {{ \Carbon\Carbon::parse($teladan->first()->confirmed_at)->format('d M Y') }}
                </p>
                @endif
            </div>
        </div>

        {{-- Podium Top 3 --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-8">
            <h2 class="text-xl font-bold text-gray-900 text-center mb-1">🥇 Top 3 Mitra Terbaik</h2>
            <p class="text-center text-sm text-gray-400 mb-8">Podium 3 teratas mitra teladan terpilih</p>

            <div class="flex items-end justify-center gap-4 sm:gap-8 mb-4">

                {{-- Rank 2 --}}
                @if($teladan->count() >= 2)
                @php $r2 = $teladan->get(1); $hs2 = $hasilSmart->get($r2->id_mitra); @endphp
                <div class="flex flex-col items-center">
                    <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full flex items-center justify-center mb-3 shadow-xl border-4 border-white"
                         style="background: linear-gradient(135deg, #d1d5db, #9ca3af)">
                        <span class="text-3xl sm:text-4xl">🥈</span>
                    </div>
                    <div class="text-center mb-3">
                        <p class="font-bold text-gray-900 text-sm">{{ $r2->mitra->nama }}</p>
                        <p class="text-xs text-gray-400 font-mono">{{ $r2->mitra->kode_mitra }}</p>
                        @if($hs2)
                        <div class="mt-1.5 px-3 py-1 bg-gray-100 rounded-lg">
                            <p class="text-base font-bold text-gray-700">{{ round($hs2->nilai_akhir, 4) }}</p>
                            <p class="text-xs text-gray-400">Skor SMART</p>
                        </div>
                        @endif
                    </div>
                    <div class="w-28 sm:w-36 h-24 rounded-t-xl flex items-center justify-center shadow-lg"
                         style="background: linear-gradient(to top, #9ca3af, #d1d5db)">
                        <span class="text-3xl font-bold text-white">2</span>
                    </div>
                </div>
                @endif

                {{-- Rank 1 --}}
                @if($teladan->count() >= 1)
                @php $r1 = $teladan->get(0); $hs1 = $hasilSmart->get($r1->id_mitra); @endphp
                <div class="flex flex-col items-center -mt-6">
                    <div class="podium-1 w-24 h-24 sm:w-32 sm:h-32 rounded-full flex items-center justify-center mb-3 shadow-2xl border-4 border-white ring-4 ring-yellow-200"
                         style="background: linear-gradient(135deg, #fbbf24, #f59e0b, #d97706)">
                        <span class="text-4xl sm:text-5xl">🥇</span>
                    </div>
                    <div class="text-center mb-3">
                        <p class="font-bold text-gray-900 text-base">{{ $r1->mitra->nama }}</p>
                        <p class="text-xs text-gray-400 font-mono">{{ $r1->mitra->kode_mitra }}</p>
                        @if($hs1)
                        <div class="mt-1.5 px-4 py-2 rounded-lg border-2 border-yellow-400"
                             style="background: linear-gradient(135deg, #fefce8, #fef9c3)">
                            <p class="text-xl font-bold text-yellow-700">{{ round($hs1->nilai_akhir, 4) }}</p>
                            <p class="text-xs text-yellow-600 font-medium">Skor SMART</p>
                        </div>
                        @endif
                    </div>
                    <div class="w-28 sm:w-36 h-36 rounded-t-xl flex items-center justify-center shadow-xl"
                         style="background: linear-gradient(to top, #f59e0b, #fbbf24)">
                        <span class="text-4xl font-bold text-white">1</span>
                    </div>
                </div>
                @endif

                {{-- Rank 3 --}}
                @if($teladan->count() >= 3)
                @php $r3 = $teladan->get(2); $hs3 = $hasilSmart->get($r3->id_mitra); @endphp
                <div class="flex flex-col items-center">
                    <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full flex items-center justify-center mb-3 shadow-xl border-4 border-white"
                         style="background: linear-gradient(135deg, #fb923c, #ea580c)">
                        <span class="text-3xl sm:text-4xl">🥉</span>
                    </div>
                    <div class="text-center mb-3">
                        <p class="font-bold text-gray-900 text-sm">{{ $r3->mitra->nama }}</p>
                        <p class="text-xs text-gray-400 font-mono">{{ $r3->mitra->kode_mitra }}</p>
                        @if($hs3)
                        <div class="mt-1.5 px-3 py-1 bg-orange-50 rounded-lg">
                            <p class="text-base font-bold text-orange-700">{{ round($hs3->nilai_akhir, 4) }}</p>
                            <p class="text-xs text-orange-400">Skor SMART</p>
                        </div>
                        @endif
                    </div>
                    <div class="w-28 sm:w-36 h-16 rounded-t-xl flex items-center justify-center shadow-lg"
                         style="background: linear-gradient(to top, #ea580c, #fb923c)">
                        <span class="text-2xl font-bold text-white">3</span>
                    </div>
                </div>
                @endif
            </div>
        </div>

        {{-- Tabel Top 5 --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-200">
                <div class="flex items-center gap-3">
                    <h2 class="text-lg font-bold text-gray-900">🏆 Top 5 Mitra Teladan Terpilih</h2>
                    <span class="px-3 py-1 bg-yellow-100 text-yellow-800 text-xs font-bold rounded-full">
                        AMS {{ $periode->tahun }}
                    </span>
                </div>
                <p class="text-sm text-gray-400 mt-1">5 mitra terbaik yang terpilih melalui seleksi ketat</p>
            </div>
            <div class="divide-y divide-gray-100">
                @foreach($teladan as $t)
                @php $hs = $hasilSmart->get($t->id_mitra); @endphp
                <div class="flex items-center gap-4 px-6 py-5 hover:bg-gray-50 transition
                    {{ $t->ranking_final == 1 ? 'bg-yellow-50/50' : ($t->ranking_final == 2 ? 'bg-gray-50/50' : ($t->ranking_final == 3 ? 'bg-orange-50/50' : '')) }}">
                    {{-- Rank badge --}}
                    <div class="w-12 h-12 rounded-full flex items-center justify-center font-bold text-lg flex-shrink-0
                        {{ $t->ranking_final == 1 ? 'bg-yellow-400 text-yellow-900' :
                           ($t->ranking_final == 2 ? 'bg-gray-300 text-gray-700' :
                           ($t->ranking_final == 3 ? 'bg-orange-300 text-orange-800' :
                           'bg-blue-100 text-blue-700')) }}">
                        {{ $t->ranking_final <= 3
                            ? ($t->ranking_final == 1 ? '🥇' : ($t->ranking_final == 2 ? '🥈' : '🥉'))
                            : $t->ranking_final }}
                    </div>

                    {{-- Avatar --}}
                    <div class="w-12 h-12 bg-[#1F4E79] rounded-full flex items-center justify-center text-white font-bold text-lg flex-shrink-0">
                        {{ strtoupper(substr($t->mitra->nama, 0, 1)) }}
                    </div>

                    {{-- Info --}}
                    <div class="flex-1">
                        <p class="font-bold text-gray-900">{{ $t->mitra->nama }}</p>
                        <div class="flex flex-wrap items-center gap-2 mt-0.5">
                            <span class="text-xs font-mono text-gray-400">{{ $t->mitra->kode_mitra }}</span>
                            @if($t->mitra->posisi)
                            <span class="text-xs text-gray-400">• {{ $t->mitra->posisi }}</span>
                            @endif
                        </div>
                    </div>

                    {{-- Skor --}}
                    @if($hs)
                    <div class="text-right flex-shrink-0">
                        <p class="text-xl font-bold text-blue-700">{{ round($hs->nilai_akhir, 4) }}</p>
                        <p class="text-xs text-gray-400">Skor SMART</p>
                    </div>
                    @endif

                    {{-- Override note --}}
                    @if($t->catatan)
                    <span class="text-xs bg-orange-100 text-orange-700 px-2 py-1 rounded-full flex-shrink-0">
                        Override
                    </span>
                    @endif
                </div>
                @endforeach
            </div>
        </div>

        {{-- Footer info --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 text-center text-sm text-gray-500">
            <p class="font-medium text-gray-700 mb-1">Sistem Pendukung Keputusan Anugrah Mitra Statistik</p>
            <p>Metode: <strong>AHP</strong> (pembobotan kriteria) + <strong>SMART</strong> (perankingan)</p>
            <p class="mt-1">BPS Kota Padang © {{ $periode->tahun }}</p>
        </div>

        @endif
    </div>
</body>
</html>