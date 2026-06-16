<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anugerah Mitra Statistik {{ $periode?->tahun }} — BPS Kota Padang</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    {{-- Menggunakan font Inter yang standar dan rapi --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #f8fafc; /* Slate-50: Sangat bersih dan ringan */
            color: #1e293b;
        }
        
        /* ─── ANIMASI ─── */
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }
        @keyframes fade-up {
            0% { opacity: 0; transform: translateY(20px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        
        .animate-float { animation: float 4s ease-in-out infinite; }
        .animate-float-delay { animation: float 4s ease-in-out infinite; animation-delay: 2s; }
        
        .fade-in-up { animation: fade-up 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; }
        .delay-100 { animation-delay: 100ms; }
        .delay-200 { animation-delay: 200ms; }
        .delay-300 { animation-delay: 300ms; }
        
        /* ─── KARTU & BAYANGAN (PREMIUM LIGHT THEME) ─── */
        .premium-card {
            background: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.8);
            box-shadow: 0 10px 40px -10px rgba(0, 43, 106, 0.08);
            transition: all 0.3s ease;
        }
        
        .list-card {
            background: #ffffff;
            border: 1px solid #f1f5f9;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            transition: all 0.2s ease;
        }
        .list-card:hover {
            border-color: #cbd5e1;
            box-shadow: 0 10px 15px -3px rgba(0, 43, 106, 0.1);
            transform: translateY(-2px);
        }
        
        /* ─── PODIUM PILLARS ─── */
        /* Menggunakan warna elegan yang tidak norak */
        .podium-1 { background: linear-gradient(to top, #f59e0b, #fbbf24); box-shadow: 0 -4px 20px rgba(245, 158, 11, 0.2); border-top: 2px solid #fcd34d; }
        .podium-2 { background: linear-gradient(to top, #94a3b8, #cbd5e1); box-shadow: 0 -4px 20px rgba(148, 163, 184, 0.2); border-top: 2px solid #e2e8f0; }
        .podium-3 { background: linear-gradient(to top, #d97706, #f59e0b); box-shadow: 0 -4px 20px rgba(217, 119, 6, 0.2); border-top: 2px solid #fbbf24; }
        
        .ring-1-gold { box-shadow: 0 0 0 4px #fff, 0 0 0 8px #fbbf24, 0 10px 20px rgba(245, 158, 11, 0.4); }
        .ring-2-silver { box-shadow: 0 0 0 4px #fff, 0 0 0 8px #cbd5e1, 0 10px 20px rgba(148, 163, 184, 0.3); }
        .ring-3-bronze { box-shadow: 0 0 0 4px #fff, 0 0 0 8px #f59e0b, 0 10px 20px rgba(217, 119, 6, 0.3); }
        
        .bps-gradient {
            background: linear-gradient(135deg, #002b6a 0%, #0057c8 100%);
        }
    </style>
</head>
<body class="antialiased overflow-x-hidden selection:bg-[#002b6a] selection:text-white">

    {{-- Hiasan Latar Belakang Halus --}}
    <div class="fixed top-0 left-0 w-full h-96 bps-gradient opacity-5 rounded-b-[100px] pointer-events-none -z-10"></div>
    <div class="fixed top-20 right-0 w-[500px] h-[500px] bg-blue-100 rounded-full mix-blend-multiply filter blur-[100px] opacity-40 pointer-events-none -z-10"></div>

    {{-- Navbar (Bersih & Elegan) --}}
    <nav class="bg-white/80 backdrop-blur-md border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
            <a href="{{ route('landing') }}" class="flex items-center gap-3 group">
                <img src="{{ asset('images/logo_bps.png') }}" alt="Logo BPS" class="w-10 h-10 object-contain drop-shadow-sm group-hover:scale-105 transition-transform duration-300">
                <div>
                    <h1 class="font-bold text-[#002b6a] text-sm leading-tight group-hover:text-blue-700 transition-colors">BPS Kota Padang</h1>
                    <p class="text-gray-500 text-xs font-medium">Sistem Anugerah Mitra</p>
                </div>
            </a>
            <a href="{{ route('login') }}"
               class="px-5 py-2 text-sm font-medium text-[#002b6a] bg-blue-50 border border-blue-100 hover:bg-[#002b6a] hover:text-white rounded-lg transition-colors duration-300 shadow-sm flex items-center gap-2">
                Login
            </a>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 relative z-10">

        @if(!$periode || $teladan->isEmpty())
        {{-- Kondisi Belum Ada Hasil --}}
        <div class="premium-card rounded-3xl p-16 md:p-24 text-center flex flex-col items-center justify-center min-h-[60vh] fade-in-up mt-8">
            <div class="w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center mb-6 border border-gray-100 shadow-inner">
                <svg class="w-12 h-12 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M19 5h-2V3H7v2H5c-1.1 0-2 .9-2 2v1c0 2.55 1.92 4.63 4.39 4.94A5.01 5.01 0 0011 15.9V18H9v2h6v-2h-2v-2.1a5.01 5.01 0 003.61-2.96C19.08 12.63 21 10.55 21 8V7c0-1.1-.9-2-2-2z"/></svg>
            </div>
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800 mb-3">Penganugerahan Belum Tersedia</h2>
            <p class="text-gray-500 text-base max-w-lg mx-auto">Sistem masih dalam tahap penilaian atau belum ada mitra yang dikonfirmasi sebagai teladan pada periode ini.</p>
        </div>

        @else

        {{-- Hero Header (Ultra Compact Blue Banner) --}}
        <div class="bps-gradient rounded-2xl overflow-hidden mb-6 fade-in-up relative shadow-md border border-[#002b6a]">
            {{-- Aksen Dekoratif --}}
            <div class="absolute top-0 right-0 w-40 h-40 bg-white opacity-5 rounded-full -translate-y-1/2 translate-x-1/4 pointer-events-none blur-xl"></div>
            <div class="absolute bottom-0 left-0 w-24 h-24 bg-white opacity-5 rounded-full translate-y-1/2 -translate-x-1/4 pointer-events-none blur-lg"></div>
            
            <div class="px-6 py-5 md:py-6 flex flex-col items-center text-center relative z-10 text-white">
                <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full bg-white/10 border border-white/20 text-blue-100 text-[9px] sm:text-[10px] font-bold tracking-widest uppercase mb-2 backdrop-blur-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-300 animate-pulse"></span>
                    Pengumuman Resmi
                </div>
                <h1 class="text-xl md:text-2xl lg:text-3xl font-extrabold tracking-tight leading-tight mb-1.5">
                    Anugerah Mitra Statistik <span class="text-yellow-300">{{ $periode->tahun }}</span>
                </h1>
                <p class="text-xs sm:text-sm text-blue-100 max-w-3xl mx-auto font-medium leading-relaxed">
                    Mempersembahkan <strong class="text-white">{{ $teladan->count() }} mitra terbaik</strong> BPS Kota Padang dari total {{ $totalFinalis ?? 'seluruh' }} finalis.
                </p>
                
                @if($teladan->first()?->confirmed_at)
                <div class="mt-2.5 flex items-center gap-1.5 text-[10px] sm:text-xs text-blue-200">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                    Ditetapkan pada: <span class="font-bold text-white">{{ \Carbon\Carbon::parse($teladan->first()->confirmed_at)->locale('id')->translatedFormat('d F Y') }}</span>
                </div>
                @endif
            </div>
        </div>

        {{-- Grid Layout Utama --}}
        <div class="grid grid-cols-1 xl:grid-cols-12 gap-8 items-stretch fade-in-up delay-200">
            
            {{-- BAGIAN KIRI: PODIUM 3D --}}
            <div class="xl:col-span-7 premium-card rounded-3xl p-8 flex flex-col items-center justify-center">
                
                <div class="text-center mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-1">Top 3 Mitra Terbaik</h2>
                    <p class="text-gray-500 text-sm">Podium kehormatan BPS Kota Padang</p>
                </div>

                {{-- Area Podium (Layout Flex Tinggi Dinamis) --}}
                <div class="flex items-end justify-center gap-4 sm:gap-8 w-full mt-8">
                    
                    {{-- Podium Rank 2 --}}
                    @if($teladan->count() >= 2)
                    @php $r2 = $teladan->get(1); $hs2 = $hasilSmart->get($r2->kode_mitra); @endphp
                    <div class="flex flex-col items-center w-32 relative group">
                        {{-- Avatar & Info --}}
                        <div class="flex flex-col items-center animate-float-delay mb-4 relative z-10 w-full">
                            <div class="w-20 h-20 bg-[#002b6a] rounded-full flex items-center justify-center ring-2-silver mb-3 z-10 relative">
                                <span class="text-2xl font-bold text-white">{{ strtoupper(substr($r2->mitra->nama, 0, 1)) }}</span>
                            </div>
                            <div class="bg-white rounded-xl shadow-md border border-gray-100 p-2 w-[120%] text-center z-20">
                                <p class="font-bold text-gray-800 text-sm truncate">{{ $r2->mitra->nama }}</p>
                                @if($hs2)
                                <div class="mt-1 bg-gray-50 rounded text-center py-1 border border-gray-100">
                                    <p class="text-sm font-bold text-[#002b6a]">{{ round($hs2->nilai_akhir, 4) }}</p>
                                    <p class="text-[9px] text-gray-400 font-bold uppercase">Skor</p>
                                </div>
                                @endif
                            </div>
                        </div>
                        {{-- Tiang Podium --}}
                        <div class="w-full h-32 podium-2 rounded-t-2xl flex justify-center items-start pt-4 relative">
                            <span class="text-4xl font-black text-white/70 drop-shadow-sm">2</span>
                        </div>
                    </div>
                    @endif

                    {{-- Podium Rank 1 --}}
                    @if($teladan->count() >= 1)
                    @php $r1 = $teladan->get(0); $hs1 = $hasilSmart->get($r1->kode_mitra); @endphp
                    <div class="flex flex-col items-center w-40 relative group">
                        {{-- Avatar & Info --}}
                        <div class="flex flex-col items-center animate-float mb-4 relative z-20 w-full">
                            <div class="absolute -top-6 -right-3 text-4xl drop-shadow-md z-20">👑</div>
                            <div class="w-24 h-24 bg-[#002b6a] rounded-full flex items-center justify-center ring-1-gold mb-3 z-10 relative">
                                <span class="text-3xl font-bold text-yellow-300">{{ strtoupper(substr($r1->mitra->nama, 0, 1)) }}</span>
                            </div>
                            <div class="bg-white rounded-xl shadow-xl border border-yellow-100 p-3 w-[110%] text-center z-20 ring-1 ring-yellow-400/20">
                                <p class="font-bold text-gray-900 text-base truncate">{{ $r1->mitra->nama }}</p>
                                @if($hs1)
                                <div class="mt-1 bg-yellow-50 rounded-lg text-center py-1.5 border border-yellow-100">
                                    <p class="text-lg font-bold text-yellow-600">{{ round($hs1->nilai_akhir, 4) }}</p>
                                    <p class="text-[10px] text-yellow-600/70 font-bold uppercase tracking-wider">Skor SMART</p>
                                </div>
                                @endif
                            </div>
                        </div>
                        {{-- Tiang Podium --}}
                        <div class="w-full h-48 podium-1 rounded-t-2xl flex justify-center items-start pt-6 relative">
                            <span class="text-6xl font-black text-white/70 drop-shadow-sm">1</span>
                        </div>
                    </div>
                    @endif

                    {{-- Podium Rank 3 --}}
                    @if($teladan->count() >= 3)
                    @php $r3 = $teladan->get(2); $hs3 = $hasilSmart->get($r3->kode_mitra); @endphp
                    <div class="flex flex-col items-center w-32 relative group" style="animation-delay: 1s;">
                        {{-- Avatar & Info --}}
                        <div class="flex flex-col items-center animate-float-delay mb-4 relative z-10 w-full">
                            <div class="w-20 h-20 bg-[#002b6a] rounded-full flex items-center justify-center ring-3-bronze mb-3 z-10 relative">
                                <span class="text-2xl font-bold text-white">{{ strtoupper(substr($r3->mitra->nama, 0, 1)) }}</span>
                            </div>
                            <div class="bg-white rounded-xl shadow-md border border-gray-100 p-2 w-[120%] text-center z-20">
                                <p class="font-bold text-gray-800 text-sm truncate">{{ $r3->mitra->nama }}</p>
                                @if($hs3)
                                <div class="mt-1 bg-gray-50 rounded text-center py-1 border border-gray-100">
                                    <p class="text-sm font-bold text-[#002b6a]">{{ round($hs3->nilai_akhir, 4) }}</p>
                                    <p class="text-[9px] text-gray-400 font-bold uppercase">Skor</p>
                                </div>
                                @endif
                            </div>
                        </div>
                        {{-- Tiang Podium --}}
                        <div class="w-full h-24 podium-3 rounded-t-2xl flex justify-center items-start pt-3 relative">
                            <span class="text-4xl font-black text-white/70 drop-shadow-sm">3</span>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            {{-- BAGIAN KANAN: TABEL KLASEMEN --}}
            <div class="xl:col-span-5 flex flex-col h-full fade-in-up delay-300">
                <div class="premium-card rounded-3xl overflow-hidden flex-1 flex flex-col bg-white">
                    
                    <div class="p-6 md:p-8 border-b border-gray-100 flex items-center justify-between bg-gray-50/50">
                        <div>
                            <h2 class="text-xl font-bold text-gray-900">Klasemen Top 5</h2>
                            <p class="text-gray-500 text-sm mt-0.5">Daftar Peringkat Resmi</p>
                        </div>
                        <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-bold border border-green-200">
                            OFFICIAL
                        </span>
                    </div>
                    
                    <div class="p-4 md:p-6 space-y-3 flex-1 overflow-y-auto">
                        @foreach($teladan as $t)
                        @php $hs = $hasilSmart->get($t->kode_mitra); @endphp
                        <div class="list-card rounded-2xl p-4 flex items-center gap-4 group relative overflow-hidden">
                            
                            {{-- Latar warna-warni saat hover --}}
                            @if($t->ranking_final == 1)
                            <div class="absolute inset-0 bg-yellow-50 opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none"></div>
                            @else
                            <div class="absolute inset-0 bg-blue-50/50 opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none"></div>
                            @endif

                            {{-- Badge Peringkat --}}
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center font-bold text-base flex-shrink-0 z-10 transition-transform duration-300 group-hover:scale-110
                                {{ $t->ranking_final == 1 ? 'bg-yellow-400 text-yellow-900 shadow-md shadow-yellow-200 border border-yellow-500' :
                                   ($t->ranking_final == 2 ? 'bg-gray-200 text-gray-700 shadow-md border border-gray-300' :
                                   ($t->ranking_final == 3 ? 'bg-orange-300 text-orange-900 shadow-md border border-orange-400' :
                                   'bg-gray-50 text-gray-500 border border-gray-200')) }}">
                                {{ $t->ranking_final }}
                            </div>

                            {{-- Info Mitra --}}
                            <div class="flex-1 min-w-0 z-10">
                                <p class="font-bold text-gray-900 text-base truncate group-hover:text-[#002b6a] transition-colors">{{ $t->mitra->nama }}</p>
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="text-xs font-mono text-gray-500 bg-gray-100 px-2 py-0.5 rounded border border-gray-200">{{ $t->mitra->kode_mitra }}</span>
                                </div>
                            </div>

                            {{-- Skor --}}
                            @if($hs)
                            <div class="text-right flex-shrink-0 pl-3 border-l border-gray-200 z-10">
                                <p class="text-xl font-bold {{ $t->ranking_final == 1 ? 'text-yellow-600' : 'text-[#002b6a]' }}">
                                    {{ round($hs->nilai_akhir, 4) }}
                                </p>
                                <p class="text-[9px] font-bold tracking-widest text-gray-400 uppercase mt-0.5">Skor</p>
                            </div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Footer --}}
        <div class="pt-12 pb-6 text-center fade-in-up delay-300">
            <p class="text-gray-500 text-sm font-medium">Sistem Pendukung Keputusan Anugerah Mitra Statistik — BPS Kota Padang © {{ $periode->tahun }}</p>
            <p class="text-gray-400 text-xs mt-1">Dikembangkan menggunakan kombinasi metode AHP & SMART</p>
        </div>

        @endif
    </div>

</body>
</html>