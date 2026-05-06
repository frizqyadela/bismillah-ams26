<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Sistem AMS BPS Kota Padang</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
        .input-focus-effect:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        }
        .btn-gradient {
            background: linear-gradient(135deg, #001f4f 0%, #002b6a 100%);
            transition: all 0.3s ease;
        }
        .btn-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(0, 43, 106, 0.4);
        }
        .animate-shake { animation: shake 0.3s ease; }
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-8px); }
            75% { transform: translateX(8px); }
        }
    </style>
</head>
<body class="min-h-screen flex flex-col lg:flex-row bg-[#f8fafc]">

    {{-- Left Panel: Branding & Visual (Hidden on small mobile if needed, or scaled) --}}
    <div class="relative w-full lg:w-1/2 min-h-[320px] lg:min-h-screen flex items-center justify-center overflow-hidden order-1 lg:order-none">
        {{-- Animated Gradient Background --}}
        <div class="absolute inset-0 bg-gradient-to-br from-[#001f4f] via-[#002b6a] to-[#2E75B6]"></div>
        
        {{-- Decorative Elements --}}
        <div class="absolute top-0 left-0 w-full h-full">
            <div class="absolute top-[-10%] left-[-10%] w-[50%] h-[50%] bg-blue-400/20 rounded-full blur-[100px]"></div>
            <div class="absolute bottom-[-10%] right-[-10%] w-[50%] h-[50%] bg-indigo-500/20 rounded-full blur-[100px]"></div>
        </div>

        <div class="relative z-10 text-center px-6 lg:px-12">
            <div class="mb-6 lg:mb-8 inline-block p-4 lg:p-5 bg-white/10 backdrop-blur-xl rounded-[2rem] border border-white/20 animate-float shadow-2xl">
                <img src="{{ asset('images/logo_bps.png') }}" alt="Logo BPS" class="w-20 h-20 lg:w-32 lg:h-32 object-contain">
            </div>
            <h1 class="text-3xl lg:text-5xl font-extrabold text-white mb-3 tracking-tight">Sistem <span class="text-yellow-400">AMS</span></h1>
            <p class="text-blue-100 text-sm lg:text-xl font-light mb-2 tracking-wide uppercase">Anugerah Mitra Statistik</p>
            <div class="h-1 w-16 lg:w-24 bg-yellow-400 mx-auto rounded-full mb-6 lg:mb-8 shadow-lg shadow-yellow-400/20"></div>
            <p class="text-blue-100/70 text-xs lg:text-base max-w-xs lg:max-w-md mx-auto leading-relaxed italic font-light">
                "Wujudkan Penilaian yang Objektif, Transparan, dan Akuntabel untuk Mitra Statistik Terbaik."
            </p>
        </div>
        
        {{-- Floating Badge --}}
        <div class="absolute bottom-6 left-6 hidden lg:flex items-center gap-3 bg-black/20 backdrop-blur-md px-4 py-2 rounded-2xl border border-white/10">
            <div class="w-1.5 h-1.5 bg-green-400 rounded-full animate-pulse"></div>
            <span class="text-white/80 text-[10px] font-bold tracking-widest uppercase">Secured Access</span>
        </div>
    </div>

    <div class="flex-1 flex items-center justify-center p-6 lg:p-12 order-2 relative">
        {{-- Tombol Kembali di Sudut Kanan Bawah Halaman --}}
        <a href="{{ url('/') }}" class="absolute bottom-6 right-6 lg:bottom-10 lg:right-10 flex items-center gap-2 px-5 py-2.5 bg-white border border-slate-200 rounded-full text-slate-500 hover:text-blue-600 hover:border-blue-200 shadow-sm hover:shadow-md transition-all group font-bold text-sm">
            <svg class="w-4 h-4 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Beranda
        </a>

        <div class="w-full max-w-[420px] relative">
            <div class="relative z-10">
                <div class="mb-8 text-center lg:text-left">
                    <h2 class="text-3xl font-bold text-slate-900 mb-1">Selamat Datang</h2>
                    <p class="text-slate-500 text-sm lg:text-base">Silakan masuk ke akun Anda.</p>
                </div>

                @if($errors->any())
                <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-r-xl text-red-700 text-sm flex items-center gap-3 shadow-sm animate-shake">
                    <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                    {{ $errors->first() }}
                </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-5 lg:space-y-6">
                    @csrf

                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-600 ml-1 uppercase tracking-wider">Username</label>
                        <div class="relative group">
                            <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-blue-500 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            </div>
                            <input type="text" name="username" value="{{ old('username') }}" required autofocus
                                class="w-full pl-11 pr-4 py-3.5 bg-white border border-slate-200 rounded-2xl text-slate-700 text-sm outline-none input-focus-effect transition-all"
                                placeholder="Masukkan username">
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <div class="flex justify-between items-center ml-1">
                            <label class="text-xs font-bold text-slate-600 uppercase tracking-wider">Password</label>
                        </div>
                        <div class="relative group">
                            <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-blue-500 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                            </div>
                            <input type="password" name="password" id="password" required
                                class="w-full pl-11 pr-11 py-3.5 bg-white border border-slate-200 rounded-2xl text-slate-700 text-sm outline-none input-focus-effect transition-all"
                                placeholder="••••••••">
                            <button type="button" onclick="togglePassword()" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition">
                                <svg id="eye-icon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center">
                        <input id="remember_me" type="checkbox" name="remember" class="w-4 h-4 text-blue-600 border-slate-300 rounded focus:ring-blue-500">
                        <label for="remember_me" class="ml-2 block text-sm font-bold text-slate-600">Ingat saya</label>
                    </div>

                    <button type="submit" class="w-full py-4 btn-gradient text-white font-bold rounded-2xl shadow-xl active:scale-[0.98] uppercase tracking-widest text-xs">
                        Masuk
                    </button>
                </form>

                <div class="mt-12 text-center">
                    <p class="text-slate-400 text-[10px] font-bold tracking-widest uppercase flex items-center justify-center gap-3">
                        <span class="w-6 h-[1px] bg-slate-200"></span>
                        BPS Kota Padang
                        <span class="w-6 h-[1px] bg-slate-200"></span>
                    </p>
                    <p class="text-slate-400 text-[9px] mt-2 italic font-medium">© {{ date('Y') }} Sistem AMS. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>

    <script>
    function togglePassword() {
        const input = document.getElementById('password');
        input.type = input.type === 'password' ? 'text' : 'password';
    }
    </script>
</body>
</html>