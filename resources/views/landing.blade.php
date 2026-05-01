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
<nav class="fixed top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-sm border-b border-gray-200 shadow-sm">
    <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
        <div class="flex items-center gap-3">
            {{-- Tambahan: Logo UNAND di samping BPS --}}
            <div class="flex items-center -space-x-2">
                <img src="{{ asset('images/logo_bps.png') }}" alt="Logo BPS" class="w-10 h-10 object-contain relative z-10">
                <img src="{{ asset('images/logo_unand.png') }}" alt="Logo UNAND" class="w-9 h-9 object-contain" onerror="this.style.display='none'">
            </div>
            <div>
                <p class="font-bold text-gray-900 text-sm leading-tight">BPS Kota Padang</p>
                <p class="text-gray-400 text-xs">Sistem AMS</p>
            </div>
        </div>
        <div class="hidden md:flex items-center gap-6 text-sm text-gray-600">
            <a href="#tentang" class="nav-link hover:text-blue-700">Tentang</a>
            <a href="#fitur" class="nav-link hover:text-blue-700">Fitur</a>
            <a href="#alur" class="nav-link hover:text-blue-700">Alur Sistem</a>
            <a href="#kriteria" class="nav-link hover:text-blue-700">Kriteria</a>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('publik.hasil') }}"
               class="px-4 py-2 text-sm text-blue-700 border border-blue-300 rounded-lg hover:bg-blue-50 transition font-medium">
                🏆 Hasil AMS
            </a>
            <a href="{{ route('login') }}"
               class="px-4 py-2 text-sm text-white rounded-lg font-medium transition"
               style="background:#002b6a">
                Masuk
            </a>
        </div>
    </div>
</nav>

{{-- ═══════ HERO ═══════ --}}
<section class="hero-bg min-h-screen flex items-center pt-16 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-20 left-10 w-64 h-64 border-4 border-white rounded-full"></div>
        <div class="absolute bottom-10 right-20 w-96 h-96 border-4 border-white rounded-full"></div>
        <div class="absolute top-1/2 right-1/4 w-32 h-32 border-4 border-white"></div>
    </div>
    <div class="max-w-6xl mx-auto px-4 py-20 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="text-white fade-up delay-1">
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/20 rounded-full text-sm text-blue-100 mb-6 backdrop-blur-sm">
                    <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                    Sistem Aktif — AMS {{ date('Y') }}
                </div>
                <h1 class="text-4xl lg:text-5xl font-bold leading-tight mb-4">
                    Anugrah Mitra<br>
                    <span class="text-yellow-300">Statistik</span>
                </h1>
                <p class="text-blue-100 text-lg mb-3">Badan Pusat Statistik Kota Padang</p>
                <p class="text-blue-200 text-base leading-relaxed mb-8 max-w-lg">
                    Sistem Pendukung Keputusan berbasis metode <strong class="text-white">AHP</strong> dan <strong class="text-white">SMART</strong> untuk pemilihan mitra statistik teladan terbaik secara objektif, transparan, dan akuntabel.
                </p>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('publik.hasil') }}"
                       class="inline-flex items-center gap-2 px-6 py-3 bg-yellow-400 text-yellow-900 rounded-xl font-bold hover:bg-yellow-300 transition shadow-lg">
                        🏆 Lihat Hasil AMS {{ date('Y') }}
                    </a>
                    <a href="#tentang"
                       class="inline-flex items-center gap-2 px-6 py-3 bg-white/20 text-white rounded-xl font-medium hover:bg-white/30 transition backdrop-blur-sm">
                        Pelajari Sistem
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M16.59 8.59L12 13.17 7.41 8.59 6 10l6 6 6-6z"/></svg>
                    </a>
                </div>
            </div>
            <div class="hidden lg:flex justify-center fade-up delay-2">
                <div class="relative w-[420px] h-[380px]">

                    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-72 h-72 rounded-full bg-white/5 border border-white/10"></div>
                    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-52 h-52 rounded-full bg-white/5 border border-white/10"></div>

                    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2">
                        <svg width="220" height="220" viewBox="0 0 220 220" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="60" y="140" width="40" height="55" rx="4" fill="#FFD700" opacity="0.9"/>
                            <rect x="25" y="158" width="38" height="37" rx="4" fill="#C0C0C0" opacity="0.85"/>
                            <rect x="97" y="163" width="38" height="32" rx="4" fill="#CD7F32" opacity="0.85"/>
                            <text x="80" y="172" text-anchor="middle" fill="white" font-size="16" font-weight="bold">1</text>
                            <text x="44" y="182" text-anchor="middle" fill="white" font-size="14" font-weight="bold">2</text>
                            <text x="116" y="184" text-anchor="middle" fill="white" font-size="14" font-weight="bold">3</text>
                            <circle cx="80" cy="105" r="16" fill="#FFF3CD"/>
                            <path d="M55 140 Q80 125 105 140" fill="#4CAF50" opacity="0.9"/>
                            <polygon points="80,62 83,72 94,72 85,78 88,89 80,83 72,89 75,78 66,72 77,72" fill="#FFD700"/>
                            <circle cx="44" cy="118" r="13" fill="#FFE4B5"/>
                            <path d="M24 155 Q44 142 64 155" fill="#5C85D6" opacity="0.85"/>
                            <circle cx="116" cy="122" r="13" fill="#FFE4B5"/>
                            <path d="M96 158 Q116 145 136 158" fill="#E57373" opacity="0.85"/>
                            <circle cx="80" cy="82" r="6" fill="#FFD700" opacity="0.6"/>
                        </svg>
                    </div>

                    <div class="absolute top-2 right-0 bg-white rounded-2xl shadow-2xl px-4 py-3 min-w-[130px]">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-yellow-400 text-lg">🏆</span>
                            <span class="text-xs font-bold text-gray-700">Mitra Teladan</span>
                        </div>
                        <p class="text-2xl font-bold text-[#002b6a]">Top 5</p>
                        <p class="text-xs text-gray-400">Terpilih AMS {{ date('Y') }}</p>
                    </div>

                    <div class="absolute top-16 -left-2 bg-white rounded-2xl shadow-2xl px-4 py-3">
                        <p class="text-xs text-gray-400 mb-1">Metode Bobot</p>
                        <p class="text-xl font-bold text-[#002b6a]">AHP</p>
                        <div class="flex gap-1 mt-1">
                            <div class="w-6 h-2 bg-[#002b6a] rounded-full"></div>
                            <div class="w-4 h-2 bg-blue-300 rounded-full"></div>
                            <div class="w-3 h-2 bg-blue-200 rounded-full"></div>
                        </div>
                    </div>

                    <div class="absolute bottom-4 -left-2 bg-white rounded-2xl shadow-2xl px-4 py-3">
                        <p class="text-xs text-gray-400 mb-1">Metode Ranking</p>
                        <p class="text-xl font-bold text-green-600">SMART</p>
                        <div class="flex items-end gap-1 mt-1">
                            <div class="w-2 h-3 bg-green-300 rounded-sm"></div>
                            <div class="w-2 h-5 bg-green-400 rounded-sm"></div>
                            <div class="w-2 h-7 bg-green-600 rounded-sm"></div>
                        </div>
                    </div>

                    <div class="absolute bottom-8 right-0 bg-white rounded-2xl shadow-2xl px-4 py-3">
                        <p class="text-xs text-gray-400 mb-1">Total Mitra</p>
                        <p class="text-2xl font-bold text-[#002b6a]">{{ $totalMitra ?? '199' }}</p>
                        <p class="text-xs text-green-500 font-medium">● Aktif</p>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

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
                ['icon'=>'📊', 'judul'=>'Perhitungan AHP', 'role'=>'Admin', 'desc'=>'Pembobotan kriteria menggunakan Analytic Hierarchy Process dengan uji konsistensi CR ≤ 0.10'],
                ['icon'=>'🎯', 'judul'=>'Metode SMART', 'role'=>'Sistem', 'desc'=>'Simple Multi Attribute Rating Technique untuk perankingan kandidat secara matematis'],
                ['icon'=>'👥', 'judul'=>'Multi Pengguna', 'role'=>'Multi-Role', 'desc'=>'4 role pengguna: Admin, Ketua Tim, Tim Keuangan, dan Kepala BPS dengan akses berbeda'],
                ['icon'=>'📋', 'judul'=>'Pengelolaan Nilai', 'role'=>'Ketua Tim', 'desc'=>'C1 dihitung otomatis sistem, C2/C3 diinput ketua tim, C4 otomatis, C5 diinput tim keuangan'],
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
                ['fase'=>'4a', 'judul'=>'Input Ketepatan Waktu (C1)', 'desc'=>'Ketua tim input tanggal pengumpulan dokumen per mitra, sistem hitung C1 otomatis', 'role'=>'Ketua Tim', 'warna'=>'bg-orange-100 text-orange-700'],
                ['fase'=>'4b', 'judul'=>'Input Nilai C2, C3 & C5', 'desc'=>'Ketua tim input C2/C3, Tim Keuangan input C5, C4 sudah otomatis dari sistem', 'role'=>'Ketua Tim + Keuangan', 'warna'=>'bg-red-100 text-red-700'],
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
                ['kode'=>'C1', 'nama'=>'Ketepatan Waktu', 'desc'=>'Dihitung otomatis sistem dari selisih tanggal pengumpulan dokumen vs deadline. Tepat waktu = 100, telat 1 hari = -10', 'metode'=>'Semi-otomatis', 'warna'=>'border-blue-300 bg-blue-50'],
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
                <p class="text-sm text-gray-500 leading-relaxed">Penilaian kriteria C1 dan C4 dilakukan 100% otomatis oleh sistem berdasarkan data kegiatan, sementara kriteria kualitatif lainnya didukung oleh justifikasi tertulis dari Ketua Tim yang dapat ditinjau oleh pimpinan.</p>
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
                    <img src="{{ asset('images/logo_unand.png') }}" alt="UNAND" class="w-9 h-9 object-contain" onerror="this.style.display='none'">
                    <h3 class="text-white font-bold text-lg">BPS Kota Padang</h3>
                </div>
                <p class="text-sm max-w-sm leading-relaxed">
                    Sistem Pendukung Keputusan Anugrah Mitra Statistik (AMS) — Proyek Penelitian Departemen Sistem Informasi Universitas Andalas.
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