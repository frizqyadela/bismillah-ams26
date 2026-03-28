<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SPK AMS') - BPS Kota Padang</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .sidebar { background: #1a2e4a; }
        .menu-item { display:flex; align-items:center; gap:10px; padding:10px 12px; border-radius:8px; color:#94a3b8; font-size:14px; text-decoration:none; margin-bottom:2px; transition:all .15s; }
        .menu-item:hover { background:#243b55; color:#e2e8f0; }
        .menu-item.active { background:#f59e0b; color:#1a2e4a; font-weight:600; }
        .menu-item.active svg { color:#1a2e4a; }
        .menu-item svg { width:18px; height:18px; flex-shrink:0; }
        .menu-section { font-size:10px; font-weight:600; color:#64748b; text-transform:uppercase; letter-spacing:.08em; padding:0 12px; margin:16px 0 6px; }
    </style>
    <style>
    @media print {
        aside, nav, .no-print { display: none !important; }
        main { padding: 0 !important; }
        .space-y-6 > *:not(.print-area) { display: none !important; }
        .print-area { display: block !important; }
    }
</style>
</head>
<body class="bg-gray-100 font-sans">
<div class="flex h-screen overflow-hidden">
    <aside class="sidebar w-64 flex flex-col flex-shrink-0 overflow-y-auto">
        <div class="p-5 flex items-center gap-3 border-b border-slate-700">
            <div class="w-10 h-10 bg-yellow-500 rounded-lg flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/></svg>
            </div>
            <div>
                <p class="text-white font-bold text-sm leading-tight">BPS Kota Padang</p>
                <p class="text-slate-400 text-xs">Sistem AMS</p>
            </div>
        </div>

        <nav class="flex-1 p-3">
            <a href="{{ route('tim-keuangan.dashboard') }}"
               class="menu-item {{ request()->routeIs('tim-keuangan.dashboard') ? 'active' : '' }}">
                <svg fill="currentColor" viewBox="0 0 24 24"><path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/></svg>
                <span>Dashboard</span>
            </a>

            <p class="menu-section">Penilaian</p>
            <a href="{{ route('tim-keuangan.penilaian') }}"
               class="menu-item {{ request()->routeIs('tim-keuangan.penilaian*') ? 'active' : '' }}">
                <svg fill="currentColor" viewBox="0 0 24 24"><path d="M9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4zm2.5 2.1h-15V5h15v14.1zm0-16.1h-15c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h15c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2z"/></svg>
                <span>Input Nilai C5</span>
            </a>
                <a href="{{ route('tim-keuangan.rekap') }}"
            class="menu-item {{ request()->routeIs('tim-keuangan.rekap*') ? 'active' : '' }}">
                <svg fill="currentColor" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z"/></svg>
                <span>Rekap Nilai</span>
            </a>
        </nav>

        <div class="p-3 border-t border-slate-700">
            <div class="flex items-center gap-3 px-2 py-2 mb-2">
                <div class="w-9 h-9 bg-yellow-500 rounded-full flex items-center justify-center text-white text-sm font-bold flex-shrink-0">
                    {{ strtoupper(substr(Auth::user()->nama, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-white text-sm font-semibold truncate">{{ Auth::user()->nama }}</p>
                    <p class="text-slate-400 text-xs">Tim Keuangan</p>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-semibold"
                    style="background:#ef4444; color:white;">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z"/></svg>
                    Keluar
                </button>
            </form>
        </div>
    </aside>


    <main class="flex-1 overflow-y-auto flex flex-col">
        <div class="bg-white border-b border-gray-200 px-6 py-3 flex items-center justify-between flex-shrink-0">
            <div class="flex items-center gap-2 text-sm text-gray-500">
                <span>Tim Keuangan</span>
                <span>•</span>
                @php $periodeAktif = \App\Models\Periode::where('status','aktif')->first(); @endphp
                <span class="font-medium text-gray-800">Periode AMS: {{ $periodeAktif?->tahun ?? date('Y') }}</span>
            </div>
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 bg-yellow-500 rounded-full flex items-center justify-center text-white text-sm font-bold">
                    {{ strtoupper(substr(Auth::user()->nama, 0, 1)) }}
                </div>
                <span class="text-sm font-medium text-gray-700">{{ Auth::user()->nama }}</span>
            </div>
        </div>
        <div class="flex-1 p-6">
            @yield('content')
        </div>
    </main>
</div>
@stack('scripts')
</body>
</html>