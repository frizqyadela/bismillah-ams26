<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem AMS — BPS Kota Padang</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        html { scroll-behavior: smooth; }
        body { font-family: 'Inter', Arial, sans-serif; }
        .hero-bg {
            background: linear-gradient(135deg, #0f2d4a 0%, #002b6a 40%, #2E75B6 100%);
        }
        .nav-link { transition: color 0.15s; }
        .nav-link:hover { color: #93c5fd; }
        .card-hover { transition: transform 0.2s, box-shadow 0.2s; }
        .card-hover:hover { transform: translateY(-4px); box-shadow: 0 12px 32px rgba(0,0,0,0.12); }
        .feature-icon { background: linear-gradient(135deg, #002b6a, #2E75B6); }
        .step-line::after {
            content: '';
            position: absolute;
            top: 24px;
            left: calc(50% + 24px);
            width: calc(100% - 48px);
            height: 2px;
            background: #e5e7eb;
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(24px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-up { animation: fadeUp 0.6s ease forwards; }
        .delay-1 { animation-delay: 0.1s; opacity: 0; }
        .delay-2 { animation-delay: 0.2s; opacity: 0; }
        .delay-3 { animation-delay: 0.3s; opacity: 0; }
        .delay-4 { animation-delay: 0.4s; opacity: 0; }
    </style>
</head>
<body class="bg-white">

{{-- ═══════ NAVBAR ═══════ --}}
<nav id="navbar" class="fixed w-full z-50 transition-all duration-500 px-4 pt-4">
    <div class="max-w-7xl mx-auto bg-white/70 backdrop-blur-xl border border-white/20 shadow-lg rounded-2xl px-6 py-3 flex items-center justify-between">
        {{-- Logo --}}
        <a href="#" class="flex items-center gap-3 group">
            <img src="{{ asset('images/logo_bps.png') }}" 
                 alt="Logo BPS" 
                 class="w-12 h-auto object-contain group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
            <div>
                <span class="block text-sm font-black text-blue-900 tracking-tight leading-none uppercase">BPS Kota Padang</span>
                <span class="block text-[10px] font-bold text-blue-500/70 tracking-widest uppercase mt-0.5">Sistem AMS</span>
            </div>
        </a>

        {{-- Desktop Menu --}}
        <div class="hidden lg:flex items-center gap-8">
            <a href="#tentang" class="nav-link text-sm font-bold text-blue-900/60 hover:text-[#002b6a] transition relative py-1">Tentang</a>
            <a href="#fitur" class="nav-link text-sm font-bold text-blue-900/60 hover:text-[#002b6a] transition relative py-1">Fitur</a>
            <a href="#alur" class="nav-link text-sm font-bold text-blue-900/60 hover:text-[#002b6a] transition relative py-1">Alur Sistem</a>
            <a href="#kriteria" class="nav-link text-sm font-bold text-blue-900/60 hover:text-[#002b6a] transition relative py-1">Kriteria</a>
        </div>

        {{-- Buttons --}}
        <div class="flex items-center gap-3">
            <a href="{{ route('publik.hasil') }}" 
               class="hidden sm:flex items-center gap-2 px-5 py-2.5 bg-blue-50 text-blue-700 text-xs font-black rounded-xl border border-blue-100 hover:bg-blue-100 transition-all active:scale-95">
                🏆 Hasil AMS
            </a>
            
            <a href="{{ route('login') }}" 
               class="px-6 py-2.5 bg-[#002b6a] text-white text-xs font-black rounded-xl hover:bg-[#001f4f] transition-all shadow-lg shadow-blue-900/20 active:scale-95">
                Masuk
            </a>
        </div>
    </div>
</nav>

<style>
    .nav-link {
        color: rgba(30, 58, 138, 0.6); /* Blue-900 with opacity */
        transition: all 0.3s ease;
    }

    .nav-link:hover, .nav-link:active {
        color: #002b6a !important;
    }

    .nav-link::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 0;
        height: 2px;
        background: #002b6a;
        transition: width 0.3s ease;
        border-radius: 2px;
    }
    .nav-link:hover::after {
        width: 100%;
    }
    
    /* Navbar Scroll Effect */
    .nav-scrolled {
        padding-top: 0 !important;
        padding-left: 0 !important;
        padding-right: 0 !important;
    }
    .nav-scrolled > div {
        border-radius: 0 !important;
        background: rgba(255, 255, 255, 0.9) !important;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05) !important;
        max-width: 100% !important;
    }
</style>

<script>
    window.addEventListener('scroll', function() {
        const nav = document.getElementById('navbar');
        if (window.scrollY > 50) {
            nav.classList.add('nav-scrolled');
        } else {
            nav.classList.remove('nav-scrolled');
        }
    });
</script>

{{-- ═══════ HERO ═══════ --}}
<section class="hero-bg min-h-screen flex items-center pt-24 relative overflow-hidden">
    {{-- Animated Background Shapes --}}
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-[-10%] left-[-5%] w-[40%] h-[40%] bg-blue-400/20 rounded-full blur-[120px] animate-pulse"></div>
        <div class="absolute bottom-[-10%] right-[-5%] w-[40%] h-[40%] bg-blue-600/20 rounded-full blur-[120px] animate-pulse" style="animation-delay: 2s"></div>
        <div class="absolute top-[20%] right-[10%] w-64 h-64 border border-white/10 rounded-full rotate-12 animate-[spin_20s_linear_infinite]"></div>
        <div class="absolute bottom-[20%] left-[10%] w-48 h-48 border border-white/5 rounded-lg -rotate-12 animate-[spin_15s_linear_infinite]"></div>
    </div>

    <div class="max-w-6xl mx-auto px-4 py-16 relative z-10 w-full">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            {{-- Content Left --}}
            <div class="text-white fade-up delay-1">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-white/10 border border-white/20 rounded-full text-xs font-bold text-blue-100 mb-8 backdrop-blur-md">
                    <span class="flex h-2 w-2 relative">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-yellow-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-yellow-500"></span>
                    </span>
                    SISTEM AKTIF
                </div>
                
                <h1 class="text-5xl lg:text-7xl font-extrabold leading-[1.1] mb-6 tracking-tight">
                    <span class="text-white">Anugerah Mitra</span><br>
                    <span class="bg-clip-text text-transparent bg-gradient-to-r from-yellow-400 via-orange-400 to-yellow-400 animate-gradient-x">
                        Statistik
                    </span>
                </h1>
                
                <p class="text-blue-100 text-xl font-medium mb-4 italic opacity-90">Badan Pusat Statistik Kota Padang</p>
                
                <p class="text-blue-200/80 text-lg leading-relaxed mb-10 max-w-lg border-l-2 border-yellow-400/50 pl-6">
                    Mewujudkan pemilihan mitra teladan yang <span class="text-white font-bold underline decoration-yellow-400/50 underline-offset-4">Objektif</span> dan <span class="text-white font-bold underline decoration-yellow-400/50 underline-offset-4">Transparan</span> melalui integrasi metode ilmiah AHP & SMART.
                </p>

                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('publik.hasil') }}"
                       class="group relative inline-flex items-center gap-3 px-8 py-4 bg-yellow-400 text-yellow-950 rounded-2xl font-bold hover:bg-yellow-300 transition-all shadow-[0_0_20px_rgba(250,204,21,0.3)] hover:scale-105 active:scale-95 overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-r from-white/0 via-white/20 to-white/0 -translate-x-full group-hover:translate-x-full transition-transform duration-700"></div>
                        <span class="text-xl">🏆</span>
                        Lihat Hasil AMS
                    </a>
                    <a href="#tentang"
                       class="inline-flex items-center gap-2 px-8 py-4 bg-white/5 border border-white/20 text-white rounded-2xl font-semibold hover:bg-white/10 transition-all backdrop-blur-md hover:border-white/40">
                        Pelajari Sistem
                        <svg class="w-5 h-5 group-hover:translate-y-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </a>
                </div>
            </div>

            {{-- Visual Right: Sophisticated Statistics Dashboard --}}
            <div class="hidden lg:block relative fade-up delay-2">
                <div class="relative w-full aspect-square max-w-[500px] mx-auto">
                    {{-- Decorative Data Nodes Background --}}
                    <div class="absolute inset-0 z-0 opacity-20">
                        <svg class="w-full h-full" viewBox="0 0 400 400">
                            <circle cx="200" cy="200" r="180" stroke="white" stroke-width="0.5" fill="none" stroke-dasharray="4 8" />
                            <circle cx="200" cy="200" r="120" stroke="white" stroke-width="0.5" fill="none" stroke-dasharray="2 4" />
                            <line x1="200" y1="20" x2="200" y2="380" stroke="white" stroke-width="0.5" />
                            <line x1="20" y1="200" x2="380" y2="200" stroke="white" stroke-width="0.5" />
                        </svg>
                    </div>

                    {{-- Main Analytics Card --}}
                    <div class="relative z-10 bg-white/5 backdrop-blur-2xl border border-white/20 rounded-[32px] p-8 shadow-2xl overflow-hidden animate-[float_6s_ease-in-out_infinite]">
                        <div class="flex items-center justify-between mb-8">
                            <div>
                                <h4 class="text-white font-bold text-lg">Real-time Analysis</h4>
                                <p class="text-blue-300 text-[10px] uppercase tracking-widest font-bold">Engine: AHP + SMART</p>
                            </div>
                            <div class="flex gap-1">
                                <div class="w-1.5 h-1.5 rounded-full bg-green-400 animate-ping"></div>
                                <div class="w-1.5 h-1.5 rounded-full bg-green-400"></div>
                            </div>
                        </div>

                        {{-- Radar / Spider Web Chart Simulation --}}
                        <div class="relative h-48 flex items-center justify-center mb-8">
                            <svg class="w-40 h-40 transform -rotate-90">
                                {{-- Pentagons --}}
                                <polygon points="80,10 146,58 121,135 39,135 14,58" fill="none" stroke="white" stroke-width="0.5" opacity="0.3" transform="translate(20,20) scale(1)" />
                                <polygon points="80,10 146,58 121,135 39,135 14,58" fill="none" stroke="white" stroke-width="0.5" opacity="0.2" transform="translate(50,50) scale(0.6)" />
                                {{-- Data Shape --}}
                                <polygon points="80,25 130,65 110,120 50,110 30,70" fill="url(#grad1)" fill-opacity="0.6" stroke="#fbbf24" stroke-width="2" transform="translate(20,20)">
                                    <animate attributeName="points" dur="4s" repeatCount="infinite"
                                        values="80,25 130,65 110,120 50,110 30,70; 80,15 140,50 115,130 45,120 20,60; 80,25 130,65 110,120 50,110 30,70" />
                                </polygon>
                                <defs>
                                    <linearGradient id="grad1" x1="0%" y1="0%" x2="100%" y2="100%">
                                        <stop offset="0%" style="stop-color:#fbbf24;stop-opacity:1" />
                                        <stop offset="100%" style="stop-color:#3b82f6;stop-opacity:1" />
                                    </linearGradient>
                                </defs>
                            </svg>
                            {{-- Labels --}}
                            <span class="absolute top-0 text-[9px] text-white/60 font-bold uppercase">Ketepatan</span>
                            <span class="absolute bottom-0 text-[9px] text-white/60 font-bold uppercase">Sikap</span>
                            <span class="absolute right-0 text-[9px] text-white/60 font-bold uppercase">Kualitas</span>
                            <span class="absolute left-0 text-[9px] text-white/60 font-bold uppercase">Disiplin</span>
                        </div>

                        {{-- Stats Grid --}}
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-white/5 rounded-2xl p-4 border border-white/10 group hover:bg-white/10 transition">
                                <p class="text-blue-200 text-[10px] mb-1 font-bold">PERIODE AKTIF</p>
                                <div class="flex items-end gap-1">
                                    <span class="text-xl font-black text-white">AMS 2026</span>
                                </div>
                            </div>
                            <div class="bg-white/5 rounded-2xl p-4 border border-white/10 group hover:bg-white/10 transition">
                                <p class="text-blue-200 text-[10px] mb-1 font-bold">STATUS AHP</p>
                                <div class="flex items-end gap-1">
                                    <span class="text-xl font-black text-green-400 uppercase">Konsisten</span>
                                    <span class="text-green-500 mb-0.5 ml-1">✓</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Floating Side Widget: Ranking --}}
                    <div class="absolute -right-8 top-1/4 z-20 bg-[#001f4f]/80 backdrop-blur-xl border border-white/20 p-5 rounded-3xl shadow-2xl w-48 animate-[float_8s_ease-in-out_infinite_1s]">
                        <h5 class="text-white text-xs font-bold mb-4 flex items-center gap-2">
                            <span class="w-2 h-2 bg-yellow-400 rounded-full"></span>
                            Live Ranking
                        </h5>
                        <div class="space-y-3">
                            <div class="flex items-center gap-3">
                                <div class="w-6 h-6 rounded-lg bg-yellow-400/20 flex items-center justify-center text-[10px] text-yellow-400 font-bold">1</div>
                                <div class="h-1.5 w-full bg-white/10 rounded-full overflow-hidden">
                                    <div class="h-full bg-yellow-400 w-[95%]"></div>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="w-6 h-6 rounded-lg bg-white/10 flex items-center justify-center text-[10px] text-white/50 font-bold">2</div>
                                <div class="h-1.5 w-full bg-white/10 rounded-full overflow-hidden">
                                    <div class="h-full bg-blue-400 w-[88%]"></div>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="w-6 h-6 rounded-lg bg-white/10 flex items-center justify-center text-[10px] text-white/50 font-bold">3</div>
                                <div class="h-1.5 w-full bg-white/10 rounded-full overflow-hidden">
                                    <div class="h-full bg-blue-400 w-[82%]"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Floating Side Widget: Status --}}
                    <div class="absolute -left-12 bottom-10 z-20 bg-white border border-gray-100 p-5 rounded-3xl shadow-2xl w-44 animate-[float_7s_ease-in-out_infinite_0.5s]">
                        <p class="text-gray-400 text-[10px] font-bold uppercase mb-1">Total Mitra Terdata</p>
                        <h4 class="text-2xl font-black text-[#002b6a]">{{ $totalMitra }}</h4>
                        <div class="mt-2 h-10 flex items-end gap-1">
                            <div class="w-2 h-4 bg-blue-100 rounded-sm"></div>
                            <div class="w-2 h-6 bg-blue-200 rounded-sm"></div>
                            <div class="w-2 h-8 bg-blue-400 rounded-sm"></div>
                            <div class="w-2 h-5 bg-blue-300 rounded-sm"></div>
                            <div class="w-2 h-7 bg-blue-600 rounded-sm animate-pulse"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }
    @keyframes progress {
        from { width: 0; }
    }
</style>

{{-- ═══════ STATS ═══════ --}}
<section class="bg-[#002b6a] py-10">
    <div class="max-w-6xl mx-auto px-4">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center text-white">
            <div>
                <p class="text-3xl font-bold text-yellow-300">5</p>
                <p class="text-blue-200 text-sm mt-1">Kriteria Penilaian</p>
            </div>
            <div>
                <p class="text-3xl font-bold text-yellow-300">2</p>
                <p class="text-blue-200 text-sm mt-1">Metode SPK</p>
            </div>
            <div>
                <p class="text-3xl font-bold text-yellow-300">5</p>
                <p class="text-blue-200 text-sm mt-1">Mitra Teladan Terpilih</p>
            </div>
            <div>
                <p class="text-3xl font-bold text-yellow-300">100%</p>
                <p class="text-blue-200 text-sm mt-1">Objektif & Transparan</p>
            </div>
        </div>
    </div>
</section>

{{-- ═══════ TENTANG ═══════ --}}
<section id="tentang" class="py-20 bg-gray-50">
    <div class="max-w-6xl mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-3">Tentang Sistem AMS</h2>
            <p class="text-gray-500 max-w-2xl mx-auto">Sistem digital untuk pemilihan Mitra Teladan BPS Kota Padang yang adil, konsisten, dan berbasis data</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 card-hover text-center">
                <div class="w-14 h-14 feature-icon rounded-xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 4l5 2.18V11c0 3.5-2.33 6.79-5 7.93-2.67-1.14-5-4.43-5-7.93V7.18L12 5z"/></svg>
                </div>
                <h3 class="font-bold text-gray-900 mb-2">Objektif</h3>
                <p class="text-gray-500 text-sm">Penilaian berdasarkan data nyata dan bobot kriteria yang telah disepakati melalui metode AHP</p>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 card-hover text-center">
                <div class="w-14 h-14 feature-icon rounded-xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5z"/></svg>
                </div>
                <h3 class="font-bold text-gray-900 mb-2">Transparan</h3>
                <p class="text-gray-500 text-sm">Hasil ranking dapat dilihat publik dengan nilai hasil perhitungan yang terbuka</p>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 card-hover text-center">
                <div class="w-14 h-14 feature-icon rounded-xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                </div>
                <h3 class="font-bold text-gray-900 mb-2">Akuntabel</h3>
                <p class="text-gray-500 text-sm">Setiap tahap proses tercatat digital dan dapat diaudit, memastikan integritas pemilihan</p>
            </div>
        </div>
    </div>
</section>

{{-- ═══════ FITUR (DENGAN LABEL ROLE) ═══════ --}}
<section id="fitur" class="py-20 bg-white">
    <div class="max-w-6xl mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-3">Fitur Utama</h2>
            <p class="text-gray-500 max-w-xl mx-auto">Sistem lengkap yang mengelola seluruh proses pemilihan dari awal hingga pengumuman</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @php
            $fitur = [
                ['icon'=>'📊', 'judul'=>'Perhitungan AHP', 'role'=>'Admin & Sistem', 'desc'=>'Pembobotan kriteria menggunakan Analytic Hierarchy Process dengan uji konsistensi CR ≤ 0.10'],
                ['icon'=>'🎯', 'judul'=>'Metode SMART', 'role'=>'Sistem', 'desc'=>'Simple Multi Attribute Rating Technique untuk perankingan kandidat secara matematis'],
                ['icon'=>'👥', 'judul'=>'Multi Pengguna', 'role'=>'Multi-Role', 'desc'=>'4 role pengguna: Admin, Ketua Tim, Tim Keuangan, dan Kepala BPS dengan akses berbeda'],
                ['icon'=>'📋', 'judul'=>'Pengelolaan Nilai', 'role'=>'Ketua Tim & Keuangan', 'desc'=>'C1 dihitung otomatis sistem, C2/C3 diinput ketua tim, C4 otomatis, C5 diinput tim keuangan'],
                ['icon'=>'🏆', 'judul'=>'Konfirmasi Kepala BPS', 'role'=>'Kepala BPS', 'desc'=>'Kepala BPS dapat meninjau dan mengkonfirmasi Top 5 ranking'],
                ['icon'=>'📈', 'judul'=>'Laporan & Ekspor', 'role'=>'Admin', 'desc'=>'Ekspor laporan dalam format Excel dan PDF lengkap dengan kop surat resmi BPS'],
            ];
            @endphp
            @foreach($fitur as $f)
            <div class="bg-gray-50 rounded-2xl p-6 border border-gray-100 card-hover relative overflow-hidden">
                {{-- Badge Role --}}
                <div class="absolute top-4 right-4 px-2 py-1 bg-blue-100 text-[#002b6a] text-[10px] font-bold rounded uppercase">
                    {{ $f['role'] }}
                </div>
                <div class="text-3xl mb-3">{{ $f['icon'] }}</div>
                <h3 class="font-bold text-gray-900 mb-2">{{ $f['judul'] }}</h3>
                <p class="text-gray-500 text-sm leading-relaxed">{{ $f['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════ ALUR SISTEM ═══════ --}}
<section id="alur" class="py-20 bg-gray-50">
    <div class="max-w-6xl mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-3">Alur Sistem</h2>
            <p class="text-gray-500 max-w-xl mx-auto">8 fase proses pemilihan yang terstruktur dari konfigurasi hingga pengumuman</p>
        </div>
        <div class="space-y-4">
            @php
            $alur = [
                ['fase'=>'0', 'judul'=>'Konfigurasi AHP', 'desc'=>'Admin mengatur bobot kriteria menggunakan matriks perbandingan berpasangan', 'role'=>'Admin', 'warna'=>'bg-purple-100 text-purple-700'],
                ['fase'=>'1', 'judul'=>'Setup Data', 'desc'=>'Import data mitra, buat tim, tambah kegiatan survei untuk periode berjalan', 'role'=>'Admin', 'warna'=>'bg-blue-100 text-blue-700'],
                ['fase'=>'2', 'judul'=>'Pencatatan Kegiatan', 'desc'=>'Ketua tim menandai mitra yang ikut kegiatan survei', 'role'=>'Ketua Tim', 'warna'=>'bg-green-100 text-green-700'],
                ['fase'=>'3', 'judul'=>'Pengusulan Kandidat', 'desc'=>'Ketua tim mengusulkan 5 kandidat terbaik dari timnya', 'role'=>'Ketua Tim', 'warna'=>'bg-yellow-100 text-yellow-700'],
                ['fase'=>'4a', 'judul'=>'Input Ketepatan Waktu', 'desc'=>'Ketua tim input tanggal pengumpulan dokumen per mitra, sistem hitung Nilai Keterlambatan otomatis', 'role'=>'Ketua Tim', 'warna'=>'bg-orange-100 text-orange-700'],
                ['fase'=>'4b', 'judul'=>'Input Nilai Manual', 'desc'=>'Ketua tim dan Tim Keuangan menginput nilai kriteria penilaian berdasarkan hasil observasi dan kualitas dokumen', 'role'=>'Ketua Tim + Keuangan', 'warna'=>'bg-red-100 text-red-700'],
                ['fase'=>'5', 'judul'=>'Perhitungan SMART', 'desc'=>'Sistem menghitung nilai akhir dan ranking menggunakan metode SMART', 'role'=>'Sistem', 'warna'=>'bg-indigo-100 text-indigo-700'],
                ['fase'=>'6', 'judul'=>'Konfirmasi & Pengumuman', 'desc'=>'Kepala BPS mengkonfirmasi Top 5 dan hasil diumumkan ke publik', 'role'=>'Kepala BPS', 'warna'=>'bg-red-100 text-red-700'],
            ];
            @endphp
            @foreach($alur as $a)
            <div class="bg-white rounded-xl border border-gray-200 p-5 flex items-start gap-4 card-hover">
                <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-white flex-shrink-0"
                     style="background:#002b6a">{{ $a['fase'] }}</div>
                <div class="flex-1">
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <h3 class="font-bold text-gray-900">{{ $a['judul'] }}</h3>
                        <span class="px-2 py-0.5 text-xs font-medium rounded-full {{ $a['warna'] }}">
                            {{ $a['role'] }}
                        </span>
                    </div>
                    <p class="text-gray-500 text-sm">{{ $a['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════ KRITERIA ═══════ --}}
<section id="kriteria" class="py-20 bg-white">
    <div class="max-w-6xl mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-3">Kriteria Penilaian</h2>
            <p class="text-gray-500 max-w-xl mx-auto">5 kriteria yang digunakan dalam penilaian mitra statistik teladan</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            @php
            $kriteria = [
                ['kode'=>'C1', 'nama'=>'Ketepatan Waktu', 'desc'=>'Dihitung otomatis dari selisih tanggal pengumpulan dokumen vs deadline. Skor berkurang secara otomatis setiap hari keterlambatan.', 'metode'=>'Semi-otomatis', 'warna'=>'border-blue-300 bg-blue-50'],
                ['kode'=>'C2', 'nama'=>'Kualitas Data', 'desc'=>'Akurasi dan kelengkapan data hasil survei yang dikumpulkan', 'metode'=>'Manual', 'warna'=>'border-green-300 bg-green-50'],
                ['kode'=>'C3', 'nama'=>'Sikap', 'desc'=>'Etika kerja, komunikasi, dan kooperatif selama kegiatan', 'metode'=>'Manual', 'warna'=>'border-purple-300 bg-purple-50'],
                ['kode'=>'C4', 'nama'=>'Jumlah Kegiatan', 'desc'=>'Total kegiatan survei yang diikuti mitra dalam periode', 'metode'=>'Otomatis', 'warna'=>'border-orange-300 bg-orange-50'],
                ['kode'=>'C5', 'nama'=>'Administrasi', 'desc'=>'Kepatuhan dalam melengkapi dokumen administrasi', 'metode'=>'Manual', 'warna'=>'border-pink-300 bg-pink-50'],
            ];
            @endphp
            @foreach($kriteria as $k)
            <div class="rounded-2xl border-2 p-5 {{ $k['warna'] }} card-hover">
                <div class="text-2xl font-bold text-gray-900 mb-1">{{ $k['kode'] }}</div>
                <h3 class="font-bold text-gray-900 text-sm mb-2">{{ $k['nama'] }}</h3>
                <p class="text-gray-500 text-xs leading-relaxed mb-3">{{ $k['desc'] }}</p>
                <span class="text-xs px-2 py-1 bg-white rounded-full border border-gray-200 text-gray-600">
                    {{ $k['metode'] }}
                </span>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════ FAQ SECTION (TAMBAHAN) ═══════ --}}
<section id="faq" class="py-20 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-3">FAQ Sistem</h2>
            <p class="text-gray-500">Pertanyaan yang sering diajukan mengenai metode dan objektivitas sistem</p>
        </div>
        <div class="space-y-4">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h4 class="font-bold text-gray-900 mb-2">Mengapa menggunakan kombinasi AHP dan SMART?</h4>
                <p class="text-sm text-gray-500 leading-relaxed">AHP digunakan untuk menentukan bobot prioritas kriteria berdasarkan perbandingan berpasangan pakar, sedangkan SMART digunakan untuk memberikan skor perankingan pada alternatif mitra secara efisien dan konsisten.</p>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h4 class="font-bold text-gray-900 mb-2">Bagaimana sistem menjamin objektivitas penilaian?</h4>
                <p class="text-sm text-gray-500 leading-relaxed">Penilaian kriteria Kuantitatif (seperti jumlah kegiatan dan keterlambatan) dilakukan 100% otomatis oleh sistem, sementara kriteria Kualitatif lainnya didukung oleh justifikasi tertulis dari Ketua Tim yang dapat ditinjau oleh pimpinan.</p>
            </div>
        </div>
    </div>
</section>

{{-- ═══════ LOKASI & KONTAK ═══════ --}}
<section id="kontak" class="py-20 bg-white border-t border-gray-100">
    <div class="max-w-6xl mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            {{-- Kolom Kiri: Peta --}}
            <div class="rounded-3xl overflow-hidden shadow-2xl border-8 border-gray-50 h-[400px] fade-up relative z-10 order-2 lg:order-1">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4501.356233578011!2d100.38766813338556!3d-0.882447216891708!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2fd4c779f159b009%3A0xf460fd72c079182d!2sBadan%20Pusat%20Statistik%20Kota%20Padang!5e0!3m2!1sid!2sid!4v1777780194127!5m2!1sid!2sid" 
                    width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>

            {{-- Kolom Kanan: Teks --}}
            <div class="fade-up order-1 lg:order-2">
                <h2 class="text-3xl font-bold text-gray-900 mb-6 text-center lg:text-left">Lokasi & Kontak Kami</h2>
                <div class="space-y-6">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center text-blue-600 flex-shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 text-base">Alamat Kantor</h4>
                            <p class="text-gray-500 text-sm leading-relaxed">Jl. By Pass No.KM 13, Kel. Sungai Sapih, Kec. Kuranji, Kota Padang, Sumatera Barat 25159</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center text-emerald-600 flex-shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 text-base">Email & Telepon</h4>
                            <p class="text-gray-500 text-sm">Email: bps1371@bps.go.id</p>
                            <p class="text-gray-500 text-sm">Telp: (0751) 484323</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-xl bg-amber-100 flex items-center justify-center text-amber-600 flex-shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 text-base">Jam Layanan</h4>
                            <p class="text-gray-500 text-sm">Senin - Jumat: 08.00 - 16.00 WIB</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════ CTA ═══════ --}}
<section class="py-16" style="background: linear-gradient(135deg, #002b6a, #2E75B6)">
    <div class="max-w-3xl mx-auto px-4 text-center text-white">
        <h2 class="text-3xl font-bold mb-3">Siap Memulai?</h2>
        <p class="text-blue-200 mb-8">Masuk ke sistem atau lihat hasil pemilihan mitra teladan terkini</p>
        <div class="flex flex-wrap gap-4 justify-center">
            <a href="{{ route('login') }}"
               class="inline-flex items-center gap-2 px-8 py-3.5 bg-white text-blue-800 rounded-xl font-bold hover:bg-blue-50 transition shadow-lg">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M11 7L9.6 8.4l2.6 2.6H2v2h10.2l-2.6 2.6L11 17l5-5-5-5zm9 12h-8v2h8c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2h-8v2h8v14z"/></svg>
                Masuk ke Sistem
            </a>
            <a href="{{ route('publik.hasil') }}"
               class="inline-flex items-center gap-2 px-8 py-3.5 bg-yellow-400 text-yellow-900 rounded-xl font-bold hover:bg-yellow-300 transition shadow-lg">
                🏆 Lihat Hasil AMS
            </a>
        </div>
    </div>
</section>

{{-- ═══════ FOOTER ═══════ --}}
<footer class="bg-gray-900 text-gray-400 py-12">
    <div class="max-w-6xl mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 mb-8">
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <img src="{{ asset('images/logo_bps.png') }}" alt="BPS" class="w-10 h-10 object-contain">
                    <h3 class="text-white font-bold text-lg">BPS Kota Padang</h3>
                </div>
                <p class="text-sm max-w-sm leading-relaxed">
                    Sistem Pendukung Keputusan Anugerah Mitra Statistik (AMS) — Proyek Penelitian Departemen Sistem Informasi Universitas Andalas.
                </p>
            </div>
            <div class="md:text-right">
                <p class="text-white font-semibold mb-3">Kontak & Lokasi</p>
                <p class="text-sm leading-relaxed">
                    Jl. By Pass KM. 13 Kel. Sungai Sapih<br>
                    Kec. Kuranji Padang 25159<br>
                    Email: bps1371@bps.go.id
                </p>
            </div>
        </div>
        <div class="border-t border-gray-800 pt-8 text-center text-xs">
            © {{ date('Y') }} Frizqya Dela Pratiwi — DSI UNAND (2211522003) x BPS Kota Padang.
        </div>
    </div>
</footer>

</body>
</html>