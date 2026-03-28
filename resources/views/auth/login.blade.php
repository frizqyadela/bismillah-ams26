<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Sistem AMS BPS Kota Padang</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { background: #F0F4F8; }
        .animate-shake { animation: shake 0.3s ease; }
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-8px); }
            75% { transform: translateX(8px); }
        }
        .input-field {
            width: 100%;
            padding: 12px 16px 12px 44px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            transition: all 0.15s;
            background: white;
        }
        .input-field:focus {
            border-color: #2E75B6;
            box-shadow: 0 0 0 3px rgba(46,117,182,0.15);
        }
        .btn-login {
            width: 100%;
            padding: 13px;
            background: #1F4E79;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s;
            box-shadow: 0 4px 14px rgba(31,78,121,0.3);
        }
        .btn-login:hover { background: #2E75B6; box-shadow: 0 6px 18px rgba(46,117,182,0.35); }
        .btn-login:disabled { opacity: 0.6; cursor: not-allowed; }
        .left-panel {
            background: linear-gradient(135deg, #1F4E79 0%, #2E75B6 60%, #1F4E79 100%);
        }
    </style>
</head>
<body class="min-h-screen flex">

    {{-- Panel Kiri --}}
    <div class="left-panel hidden lg:flex lg:w-2/5 p-12 items-center justify-center relative overflow-hidden">
        {{-- Dekorasi --}}
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-10 left-10 w-32 h-32 border-4 border-white rounded-full"></div>
            <div class="absolute bottom-20 right-10 w-48 h-48 border-4 border-white rounded-full"></div>
            <div class="absolute top-1/2 left-1/4 w-24 h-24 border-4 border-white"></div>
        </div>

        <div class="relative z-10 text-white text-center">
            {{-- Logo BPS --}}
            <div class="flex justify-center mb-6">
                <img src="{{ asset('images/logo_bps.png') }}" alt="Logo BPS"
                     class="w-28 h-28 object-contain drop-shadow-xl">
            </div>
            <h1 class="text-3xl font-bold mb-2">Sistem AMS</h1>
            <p class="text-blue-100 text-lg">Anugrah Mitra Statistik</p>
            <p class="text-blue-200 text-base mt-1">BPS Kota Padang</p>
            <div class="mt-8 px-6 py-4 bg-white/10 rounded-xl backdrop-blur-sm">
                <p class="text-blue-100 text-sm leading-relaxed">
                    Sistem Pendukung Keputusan untuk pemilihan Mitra Teladan Statistik terbaik menggunakan metode AHP dan SMART
                </p>
            </div>
        </div>
    </div>

    {{-- Panel Kanan --}}
    <div class="flex-1 flex items-center justify-center p-6 bg-[#F0F4F8]">
        <div class="w-full max-w-md">

            {{-- Logo Mobile --}}
            <div class="lg:hidden text-center mb-8">
                <div class="flex justify-center mb-3">
                    <img src="{{ asset('images/logo_bps.png') }}" alt="Logo BPS" class="w-20 h-20 object-contain">
                </div>
                <h2 class="text-xl font-bold text-gray-900">BPS Kota Padang</h2>
                <p class="text-gray-500 text-sm">Sistem Anugrah Mitra Statistik</p>
            </div>

            {{-- Login Card --}}
            <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100">
                <div class="mb-7">
                    <h2 class="text-2xl font-bold text-gray-900 mb-1">Selamat Datang</h2>
                    <p class="text-gray-500 text-sm">Silakan masuk ke akun Anda</p>
                </div>

                {{-- Error --}}
                @if($errors->any())
                <div class="mb-5 p-3 bg-red-50 border border-red-200 rounded-lg text-red-700 text-sm animate-shake">
                    {{ $errors->first() }}
                </div>
                @endif

                @if(session('status'))
                <div class="mb-5 p-3 bg-green-50 border border-green-200 rounded-lg text-green-700 text-sm">
                    {{ session('status') }}
                </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    {{-- Username --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">
                            Username
                        </label>
                        <div class="relative">
                            <div class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/></svg>
                            </div>
                            <input type="text" name="username" value="{{ old('username') }}"
                                class="input-field @error('username') border-red-400 @enderror"
                                placeholder="Masukkan username"
                                autofocus required>
                        </div>
                        @error('username')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">
                            Password
                        </label>
                        <div class="relative">
                            <div class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/></svg>
                            </div>
                            <input type="password" name="password" id="password"
                                class="input-field @error('password') border-red-400 @enderror"
                                placeholder="Masukkan password"
                                required>
                            <button type="button" onclick="togglePassword()"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition">
                                <svg id="eye-icon" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/></svg>
                            </button>
                        </div>
                        @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Remember me --}}
                    <div class="flex items-center">
                        <input type="checkbox" name="remember" id="remember"
                            class="w-4 h-4 rounded border-gray-300 text-blue-600 mr-2">
                        <label for="remember" class="text-sm text-gray-600">Ingat saya</label>
                    </div>

                    {{-- Submit --}}
                    <button type="submit" class="btn-login">
                        Masuk
                    </button>
                </form>

                {{-- Footer --}}
                <div class="mt-8 pt-5 border-t border-gray-100 text-center">
                    <p class="text-xs text-gray-400">
                        Sistem AMS v1.0 — BPS Kota Padang © {{ date('Y') }}
                    </p>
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