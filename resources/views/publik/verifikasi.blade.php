<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Verifikasi Sertifikat — BPS Kota Padang</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #f8fafc; 
        }
        .bps-gradient { 
            background: linear-gradient(135deg, #002b6a 0%, #0057c8 100%); 
        }
        .bg-pattern {
            background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
            background-size: 20px 20px;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col items-center justify-center p-4 sm:p-6 lg:p-8 bg-pattern">

    <div class="w-full max-w-md lg:max-w-4xl bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100 flex flex-col lg:flex-row">
        
        {{-- Header / Sidebar --}}
        <div class="bps-gradient px-6 py-8 lg:p-12 text-center relative overflow-hidden lg:w-2/5 flex flex-col justify-center items-center">
            {{-- Aksen lingkaran dekoratif di latar header --}}
            <div class="absolute -top-10 -right-10 w-32 h-32 lg:w-64 lg:h-64 bg-white opacity-5 rounded-full blur-xl lg:blur-3xl"></div>
            <div class="absolute -bottom-10 -left-10 w-32 h-32 lg:w-64 lg:h-64 bg-blue-300 opacity-10 rounded-full blur-xl lg:blur-3xl"></div>
            
            <div class="w-16 h-16 lg:w-24 lg:h-24 bg-white rounded-2xl flex items-center justify-center mb-4 shadow-lg relative z-10 p-2 lg:p-4">
                <img src="{{ asset('images/logo_bps.png') }}" alt="Logo BPS" class="w-full h-full object-contain">
            </div>
            <h1 class="text-xl sm:text-2xl lg:text-3xl font-extrabold text-white tracking-tight relative z-10">Verifikasi Sertifikat</h1>
            <p class="text-blue-100 text-xs sm:text-sm lg:text-base mt-1.5 lg:mt-3 font-medium relative z-10">Sistem Anugerah Mitra Statistik<br class="hidden lg:block">BPS Kota Padang</p>
        </div>

        {{-- Konten Utama --}}
        <div class="lg:w-3/5 flex flex-col">
            <div class="p-6 sm:p-8 lg:p-10 flex-1">
                
                {{-- Nomor Sertifikat --}}
                <div class="text-center lg:text-left mb-6 lg:mb-8 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
                    <div>
                        <p class="text-xs text-gray-400 font-medium uppercase tracking-wider mb-1">Nomor Sertifikat</p>
                        <div class="bg-gray-50 border border-gray-100 py-2 px-3 rounded-xl inline-block shadow-inner">
                            <p class="font-mono font-bold text-gray-700 text-sm sm:text-base tracking-tight">{{ $nomor }}</p>
                        </div>
                    </div>
                    
                    {{-- Status Badge (Desktop only here, mobile integrated below) --}}
                    @if($valid)
                    <div class="hidden lg:flex items-center gap-2 bg-green-50 px-4 py-2 rounded-full border border-green-200">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                        <span class="font-bold text-green-600 text-sm">Terverifikasi</span>
                    </div>
                    @else
                    <div class="hidden lg:flex items-center gap-2 bg-red-50 px-4 py-2 rounded-full border border-red-200">
                        <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                        <span class="font-bold text-red-600 text-sm">Tidak Valid</span>
                    </div>
                    @endif
                </div>

                @if($valid)
                    {{-- TAMPILAN JIKA VALID --}}
                    <div class="flex flex-col items-center lg:hidden mb-8">
                        <div class="w-16 h-16 bg-green-50 border-2 border-green-200 rounded-full flex items-center justify-center mb-3 shadow-[0_0_15px_rgba(34,197,94,0.2)]">
                            <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <h2 class="text-2xl font-extrabold text-green-600">Terverifikasi Asli</h2>
                        <p class="text-gray-500 text-xs sm:text-sm mt-1.5 text-center leading-relaxed px-2">Dokumen resmi yang diterbitkan oleh Badan Pusat Statistik Kota Padang.</p>
                    </div>

                    <div class="space-y-5 border-t border-gray-100 pt-6 lg:pt-0 lg:border-t-0">
                        <div class="bg-gray-50 rounded-2xl p-5 border border-gray-100">
                            <p class="text-[10px] sm:text-xs text-gray-400 uppercase tracking-widest font-bold mb-1.5">Diberikan Kepada</p>
                            <p class="text-lg sm:text-xl lg:text-2xl font-bold text-gray-900 leading-tight mb-1">{{ $konfirmasi->mitra->nama }}</p>
                            <p class="text-xs sm:text-sm font-mono text-[#002b6a] font-medium">{{ $konfirmasi->mitra->kode_mitra }}</p>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-blue-50/50 rounded-2xl p-4 lg:p-5 border border-blue-100/50">
                                <p class="text-[10px] sm:text-xs text-blue-400 uppercase tracking-widest font-bold mb-1">Peringkat</p>
                                <p class="text-lg sm:text-2xl font-extrabold text-[#002b6a]">Top {{ $konfirmasi->ranking_final }}</p>
                            </div>
                            <div class="bg-gray-50 rounded-2xl p-4 lg:p-5 border border-gray-100">
                                <p class="text-[10px] sm:text-xs text-gray-400 uppercase tracking-widest font-bold mb-1">Tahun</p>
                                <p class="text-lg sm:text-2xl font-extrabold text-gray-900">{{ $periode->tahun }}</p>
                            </div>
                        </div>

                        <div class="pt-2 lg:pt-4">
                            <p class="text-[10px] sm:text-xs text-gray-400 uppercase tracking-widest font-bold mb-2">Disahkan Oleh</p>
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center border border-gray-200">
                                    <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                                </div>
                                <div>
                                    <p class="text-sm lg:text-base font-bold text-gray-800">{{ $konfirmasi->konfirmator->nama ?? $konfirmasi->konfirmator->name ?? 'Supervisor BPS' }}</p>
                                    <p class="text-[10px] sm:text-xs text-gray-500 font-medium mt-0.5">Tgl: {{ \Carbon\Carbon::parse($konfirmasi->confirmed_at)->locale('id')->translatedFormat('d F Y') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                @else
                    {{-- TAMPILAN JIKA TIDAK VALID --}}
                    <div class="flex flex-col items-center py-8 lg:py-16 border-t lg:border-t-0 border-gray-100">
                        <div class="w-20 h-20 bg-red-50 border-2 border-red-200 rounded-full flex items-center justify-center mb-5 shadow-[0_0_15px_rgba(239,68,68,0.2)]">
                            <svg class="w-10 h-10 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </div>
                        <h2 class="text-2xl lg:text-3xl font-extrabold text-red-600 mb-3">Tidak Ditemukan</h2>
                        <p class="text-gray-500 text-sm lg:text-base text-center leading-relaxed px-4 lg:px-10">Nomor sertifikat ini tidak terdaftar di dalam sistem kami. Pastikan nomor yang dimasukkan atau di-scan sudah benar.</p>
                    </div>
                @endif

            </div>

            {{-- Footer --}}
            <div class="bg-gray-50 p-5 lg:p-6 text-center border-t border-gray-100 flex flex-col items-center justify-center">
                <a href="{{ route('publik.hasil') }}" class="inline-flex items-center gap-2 text-[#002b6a] bg-white border border-blue-100 hover:bg-blue-50 px-5 py-2.5 rounded-full text-sm font-bold transition-colors shadow-sm">
                    Lihat Klasemen Lengkap
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>
        </div>
    </div>

    <div class="mt-6 lg:mt-8 text-center text-gray-400 text-xs font-medium">
        &copy; {{ date('Y') }} Badan Pusat Statistik Kota Padang
    </div>

</body>
</html>
