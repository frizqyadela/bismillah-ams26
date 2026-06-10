<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SPK AMS') - BPS Kota Padang</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .sidebar { background: #002b6a; }
        .sidebar-active { background: #f59e0b; color: #002b6a !important; border-radius: 8px; }
        .sidebar-active span { color: #002b6a !important; font-weight: 600; }
        .sidebar-active svg { color: #002b6a !important; }
        .menu-item { display:flex; align-items:center; gap:10px; padding:10px 12px; border-radius:8px; color:#94a3b8; font-size:14px; text-decoration:none; margin-bottom:2px; transition:all .15s; }
        .menu-item:hover { background:#003580; color:#e2e8f0; }
        .menu-item.active { background:#f59e0b; color:#002b6a; font-weight:600; }
        .menu-item.active svg { color:#002b6a; }
        .menu-item svg { width:18px; height:18px; flex-shrink:0; }
        .menu-section { font-size:10px; font-weight:600; color:#64748b; text-transform:uppercase; letter-spacing:.08em; padding:0 12px; margin:16px 0 6px; }
    </style>
@stack('styles')
</head>
<body class="bg-gray-100 font-sans" style="font-family: 'Inter', system-ui, sans-serif;">

<div class="flex h-screen overflow-hidden" x-data="{ sidebarOpen: false }">

    {{-- Overlay --}}
    <div x-show="sidebarOpen" 
         x-transition.opacity 
         @click="sidebarOpen = false" 
         class="fixed inset-0 bg-black/50 z-40 md:hidden" style="display: none;">
    </div>

    {{-- SIDEBAR --}}
    <aside class="sidebar w-64 flex flex-col flex-shrink-0 overflow-y-auto fixed inset-y-0 left-0 z-50 transform transition-transform duration-300 md:relative md:translate-x-0"
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">

        <div class="p-5 flex items-center gap-3 border-b border-slate-700">
            <div class="w-10 h-10 flex-shrink-0">
                <img src="{{ asset('images/logo_bps.png') }}" alt="Logo BPS" class="w-10 h-10 object-contain">
            </div>
            <div>
                <p class="text-white font-bold text-sm leading-tight">BPS Kota Padang</p>
                <p class="text-slate-400 text-xs">Sistem AMS</p>
            </div>
        </div>

        <nav class="flex-1 p-3">
            <a href="{{ route('admin.dashboard') }}" class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <svg fill="currentColor" viewBox="0 0 24 24"><path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/></svg>
                <span>Dashboard</span>
            </a>

            <p class="menu-section">Data Master</p>
            <a href="{{ route('admin.mitra.index') }}" class="menu-item {{ request()->routeIs('admin.mitra*') ? 'active' : '' }}">
                <svg fill="currentColor" viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
                <span>Data Mitra</span>
            </a>
            <a href="{{ route('admin.tim.index') }}" class="menu-item {{ request()->routeIs('admin.tim*') ? 'active' : '' }}">
                <svg fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                <span>Tim Kerja</span>
            </a>
            <a href="{{ route('admin.kegiatan.index') }}" class="menu-item {{ request()->routeIs('admin.kegiatan*') ? 'active' : '' }}">
                <svg fill="currentColor" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 3c1.93 0 3.5 1.57 3.5 3.5S13.93 13 12 13s-3.5-1.57-3.5-3.5S10.07 6 12 6z"/></svg>
                <span>Kegiatan Survei</span>
            </a>
            <a href="{{ route('admin.akun.index') }}" class="menu-item {{ request()->routeIs('admin.akun*') ? 'active' : '' }}">
                <svg fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/></svg>
                <span>Manajemen Akun</span>
            </a>

            <p class="menu-section">Konfigurasi</p>
            <a href="{{ route('admin.periode.index') }}" class="menu-item {{ request()->routeIs('admin.periode*') && !request()->routeIs('admin.periode.proses-ahp') && !request()->routeIs('admin.periode.ahp') ? 'active' : '' }}">
                <svg fill="currentColor" viewBox="0 0 24 24"><path d="M17 12h-5v5h5v-5zM16 1v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2h-1V1h-2zm3 18H5V8h14v11z"/></svg>
                <span>Periode Penilaian</span>
            </a>
            <a href="{{ route('admin.kriteria.index') }}" class="menu-item {{ request()->routeIs('admin.kriteria*') || request()->routeIs('admin.periode.proses-ahp') || request()->routeIs('admin.periode.ahp') ? 'active' : '' }}">
                <svg fill="currentColor" viewBox="0 0 24 24"><path d="M19.14,12.94c0.04-0.3,0.06-0.61,0.06-0.94c0-0.32-0.02-0.64-0.07-0.94l2.03-1.58c0.18-0.14,0.23-0.41,0.12-0.61l-1.92-3.32c-0.12-0.22-0.37-0.29-0.59-0.22l-2.39,0.96c-0.5-0.38-1.03-0.7-1.62-0.94L14.4,2.81c-0.04-0.24-0.24-0.41-0.48-0.41h-3.84c-0.24,0-0.43,0.17-0.47,0.41L9.25,5.35C8.66,5.59,8.12,5.92,7.63,6.29L5.24,5.33c-0.22-0.08-0.47,0-0.59,0.22L2.74,8.87C2.62,9.08,2.66,9.34,2.86,9.48l2.03,1.58C4.84,11.36,4.8,11.69,4.8,12s0.02,0.64,0.07,0.94l-2.03,1.58c-0.18,0.14-0.23,0.41-0.12,0.61l1.92,3.32c0.12,0.22,0.37,0.29,0.59,0.22l2.39-0.96c0.5,0.38,1.03,0.7,1.62,0.94l0.36,2.54c0.05,0.24,0.24,0.41,0.48,0.41h3.84c0.24,0,0.44-0.17,0.47-0.41l0.36-2.54c0.59-0.24,1.13-0.56,1.62-0.94l2.39,0.96c0.22,0.08,0.47,0,0.59-0.22l1.92-3.32c0.12-0.22,0.07-0.47-0.12-0.61L19.14,12.94z M12,15.6c-1.98,0-3.6-1.62-3.6-3.6s1.62-3.6,3.6-3.6s3.6,1.62,3.6,3.6S13.98,15.6,12,15.6z"/></svg>
                <span>Kriteria</span>
            </a>

            <p class="menu-section">Penilaian</p>
            <a href="{{ route('admin.monitoring.nilai') }}" class="menu-item {{ request()->routeIs('admin.monitoring*') ? 'active' : '' }}">
                <svg fill="currentColor" viewBox="0 0 24 24"><path d="M9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z"/></svg>
                <span>Monitoring Nilai</span>
            </a>

            <a href="{{ route('admin.smart.proses') }}" class="menu-item {{ request()->routeIs('admin.smart.proses') ? 'active' : '' }}">
                <svg fill="currentColor" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 3c1.93 0 3.5 1.57 3.5 3.5S13.93 13 12 13s-3.5-1.57-3.5-3.5S10.07 6 12 6zm7 13H5v-.23c0-.62.28-1.2.76-1.58C7.47 15.82 9.64 15 12 15s4.53.82 6.24 2.19c.48.38.76.97.76 1.58V19z"/></svg>
                <span>Proses SMART</span>
            </a>

            <a href="{{ route('admin.smart.sensitivitas') }}" class="menu-item {{ request()->routeIs('admin.smart.sensitivitas') ? 'active' : '' }}">
                <svg fill="currentColor" viewBox="0 0 24 24"><path d="M10 18h4v-2h-4v2zM3 6v2h18V6H3zm3 7h12v-2H6v2z"/></svg>
                <span>Simulasi Ranking</span>
            </a>

            <p class="menu-section">Hasil</p>
            <a href="{{ route('admin.ranking.index') }}" class="menu-item {{ request()->routeIs('admin.ranking*') || (request()->routeIs('admin.laporan*') && !request()->routeIs('admin.laporan.arsip')) ? 'active' : '' }}">
                <svg fill="currentColor" viewBox="0 0 24 24"><path d="M19 5h-2V3H7v2H5c-1.1 0-2 .9-2 2v1c0 2.55 1.92 4.63 4.39 4.94A5.01 5.01 0 0011 15.9V18H9v2h6v-2h-2v-2.1a5.01 5.01 0 003.61-2.96C19.08 12.63 21 10.55 21 8V7c0-1.1-.9-2-2-2z"/></svg>
                <span>Ranking & Laporan</span>
            </a>
            <a href="{{ route('admin.riwayat.index') }}" class="menu-item {{ request()->routeIs('admin.riwayat*') || request()->routeIs('admin.laporan.arsip') ? 'active' : '' }}">
                <svg fill="currentColor" viewBox="0 0 24 24"><path d="M13 3a9 9 0 0 0-9 9H1l3.89 3.89.07.14L9 12H6c0-3.87 3.13-7 7-7s7 3.13 7 7-3.13 7-7 7c-1.93 0-3.68-.79-4.94-2.06l-1.42 1.42A8.954 8.954 0 0 0 13 21a9 9 0 0 0 0-18zm-1 5v5l4.28 2.54.72-1.21-3.5-2.08V8H12z"/></svg>
                <span>Riwayat Pemilihan</span>
            </a>

            <p class="menu-section">Sistem</p>
            <a href="{{ route('admin.trash.index') }}" class="menu-item {{ request()->routeIs('admin.trash*') ? 'active' : '' }}">
                <svg fill="currentColor" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                <span>Tempat Sampah</span>
            </a>

        </nav>

        <div class="p-3 border-t border-slate-700">
            <div class="flex items-center gap-3 px-2 py-2 mb-2">
                <div class="w-9 h-9 bg-blue-500 rounded-full overflow-hidden flex items-center justify-center text-white text-sm font-bold flex-shrink-0 border border-slate-600 shadow-sm">
                    @if(Auth::user()->foto)
                        <img src="{{ asset('storage/' . Auth::user()->foto) }}" class="w-full h-full object-cover">
                    @else
                        {{ strtoupper(substr(Auth::user()->nama, 0, 1)) }}
                    @endif
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-white text-sm font-semibold truncate">{{ Auth::user()->nama }}</p>
                    <p class="text-slate-400 text-xs">{{ ucfirst(str_replace('_', ' ', Auth::user()->role)) }}</p>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-lg text-sm font-semibold hover:bg-red-600 transition" style="background:#ef4444; color:white;">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.89 2 2 2h8v-2H4V5z"/></svg>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 overflow-y-auto flex flex-col min-w-0 w-full">
        <div class="bg-white border-b border-gray-200 px-4 md:px-6 py-3 flex items-center justify-between flex-shrink-0 sticky top-0 z-30">
            <div class="flex items-center gap-3 text-sm text-gray-500">
                <button @click="sidebarOpen = true" class="md:hidden p-2 -ml-2 text-gray-500 hover:bg-gray-100 rounded-lg transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                <span class="hidden sm:block font-medium text-gray-700">{{ ucfirst(str_replace('_', ' ', Auth::user()->role)) }}</span>
            </div>
            
            <div class="flex items-center gap-4">
                {{-- Ikon Pesan --}}
                <a href="{{ route('messages.index') }}" 
                   class="relative p-2 text-gray-500 hover:bg-gray-100 rounded-full transition focus:outline-none">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                    @php $unreadMsg = \App\Models\Message::where('receiver_id', Auth::id())->whereNull('read_at')->count(); @endphp
                    @if($unreadMsg > 0)
                        <span class="absolute top-1 right-1 inline-flex items-center justify-center w-4 h-4 text-[10px] font-bold text-white bg-blue-500 border-2 border-white rounded-full">
                            {{ $unreadMsg }}
                        </span>
                    @endif
                </a>

                {{-- Lonceng Notifikasi --}}
                <div class="relative mr-2" x-data="{ 
                    notifOpen: false, 
                    hasUnread: {{ auth()->user()->unreadNotifications->count() > 0 ? 'true' : 'false' }},
                    unreadCount: {{ auth()->user()->unreadNotifications->count() }} 
                }">
                    <button @click="
                        notifOpen = !notifOpen;
                        if(notifOpen && hasUnread) {
                            hasUnread = false;
                            fetch('{{ route('notifikasi.mark-read') }}', { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } });
                        }
                    " class="p-2 text-gray-500 hover:bg-gray-100 rounded-full transition relative focus:outline-none">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        <span x-show="hasUnread" style="display: none;" class="absolute top-1 right-1 w-4 h-4 bg-red-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center border-2 border-white" x-text="unreadCount"></span>
                    </button>

                    <div x-show="notifOpen" @click.outside="notifOpen = false" x-transition class="absolute right-0 mt-2 w-72 sm:w-80 bg-white border border-gray-200 rounded-xl shadow-lg z-50 overflow-hidden" style="display:none;">
                        <div class="px-4 py-3 bg-gray-50 font-bold text-sm text-gray-700 border-b flex justify-between items-center">
                            <span>Notifikasi</span>
                            <span x-show="hasUnread" class="text-[10px] bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full" x-text="unreadCount + ' Baru'"></span>
                        </div>
                        <div class="max-h-60 overflow-y-auto">
                            @forelse(auth()->user()->notifications->take(5) as $notif)
                                <div class="px-4 py-3 border-b hover:bg-gray-50 transition" :class="!hasUnread ? 'bg-transparent' : '{{ $notif->read_at === null ? 'bg-blue-50/30' : '' }}'">
                                    <p class="text-xs font-bold text-gray-800">{{ $notif->data['title'] ?? 'Pemberitahuan' }}</p>
                                    <p class="text-xs text-gray-600 mt-1 leading-relaxed">{{ $notif->data['message'] ?? '' }}</p>
                                    <p class="text-[10px] text-gray-400 mt-1.5">{{ $notif->created_at->diffForHumans() }}</p>
                                </div>
                            @empty
                                <div class="px-4 py-6 text-center text-xs text-gray-500">Tidak ada pemberitahuan.</div>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- Profil Menu --}}
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center gap-2 focus:outline-none focus:ring-0 focus:ring-offset-0 active:scale-95 transition-transform">
                        <div class="w-8 h-8 bg-blue-600 rounded-full overflow-hidden flex items-center justify-center text-white text-sm font-bold shadow-sm border border-blue-700">
                            @if(Auth::user()->foto)
                                <img src="{{ asset('storage/' . Auth::user()->foto) }}" class="w-full h-full object-cover">
                            @else
                                {{ strtoupper(substr(Auth::user()->nama, 0, 1)) }}
                            @endif
                        </div>
                        <span class="hidden sm:block text-sm font-medium text-gray-700">{{ Auth::user()->nama }}</span>
                        <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M7 10l5 5 5-5z"/></svg>
                    </button>
                    <div x-show="open" @click.outside="open = false" x-transition.opacity
                         class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-100 py-1 z-50" style="display:none;">
                        <a href="{{ route('profile.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition rounded-lg">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/></svg>
                            Profil Saya
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex-1 p-4 sm:p-6 w-full max-w-[100vw]">
            @yield('content')
        </div>
    </main>
</div>

<div id="ams-confirm-modal" class="fixed inset-0 z-[100] hidden overflow-y-auto">
    <div class="fixed inset-0 bg-black/50 backdrop-blur-sm transition-opacity"></div>
    <div class="relative flex min-h-screen items-center justify-center p-4">
        <div class="w-full max-w-md transform rounded-2xl bg-white p-6 shadow-2xl transition-all scale-100">
            <div id="modal-icon-container" class="mx-auto flex h-16 w-16 items-center justify-center rounded-full mb-4"></div>
            <h3 id="modal-title" class="text-center text-xl font-bold text-gray-900 leading-tight"></h3>
            <div id="modal-message" class="mt-3 text-center text-sm text-gray-500"></div>

            <div id="modal-input-wrapper" class="mt-5 hidden">
                <label for="modal-input-field" class="block text-xs font-medium text-gray-700 mb-1.5">Konfirmasi Password Admin</label>
                <input type="password" id="modal-input-field" 
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm p-2.5 border"
                    placeholder="Masukkan password Anda...">
            </div>

            <div class="mt-8 flex flex-col sm:flex-row gap-3">
                <button type="button" onclick="closeAmsConfirm()" 
                    class="inline-flex flex-1 justify-center rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                    Batal
                </button>
                <button type="button" id="modal-confirm-btn"
                    class="inline-flex flex-1 justify-center rounded-xl px-4 py-2.5 text-sm font-semibold text-white transition shadow-md">
                    Konfirmasi
                </button>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('js/confirm.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

<script>
    function amsConfirm({ title, message, type, showInput, onConfirm, confirmText }) {
        const modal = document.getElementById('ams-confirm-modal');
        const titleEl = document.getElementById('modal-title');
        const messageEl = document.getElementById('modal-message');
        const iconContainer = document.getElementById('modal-icon-container');
        const inputWrapper = document.getElementById('modal-input-wrapper');
        const inputField = document.getElementById('modal-input-field');
        const confirmBtn = document.getElementById('modal-confirm-btn');

        titleEl.innerHTML = title;
        messageEl.innerHTML = message;
        confirmBtn.innerText = confirmText || 'Konfirmasi';

        let iconHtml = '';
        let btnColor = 'bg-blue-600 hover:bg-blue-700';
        
        if (type === 'danger' || type === 'reset') {
            iconHtml = '<svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>';
            iconContainer.className = 'mx-auto flex h-16 w-16 items-center justify-center rounded-full mb-4 bg-red-100';
            btnColor = 'bg-red-600 hover:bg-red-700';
        }

        iconContainer.innerHTML = iconHtml;
        confirmBtn.className = `inline-flex flex-1 justify-center rounded-xl px-4 py-2.5 text-sm font-semibold text-white transition shadow-md ${btnColor}`;

        if (showInput) {
            inputWrapper.classList.remove('hidden');
            inputField.value = ''; 
            setTimeout(() => inputField.focus(), 100); 
        } else {
            inputWrapper.classList.add('hidden');
        }

        modal.classList.remove('hidden');

        confirmBtn.onclick = () => {
            const passwordValue = showInput ? inputField.value : true;
            onConfirm(passwordValue); 
            closeAmsConfirm();
        };
    }

    function closeAmsConfirm() {
        document.getElementById('ams-confirm-modal').classList.add('hidden');
    }
</script>

@if(session('success'))
<script>document.addEventListener('DOMContentLoaded',()=>amsToast({message:'{{ session('success') }}',type:'success'}));</script>
@endif
@if(session('error'))
<script>document.addEventListener('DOMContentLoaded',()=>amsToast({message:'{{ session('error') }}',type:'error'}));</script>
@endif
@if(session('warning'))
<script>document.addEventListener('DOMContentLoaded',()=>amsToast({message:'{{ session('warning') }}',type:'warning'}));</script>
@endif
@if(session('trash_duplicate'))
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const data = @json(session('trash_duplicate'));
        
        amsConfirm({
            title: 'Data Ada di Sampah!',
            message: `Gagal menyimpan! ${data.field} ini milik <strong>'${data.nama}'</strong> yang saat ini ada di <strong>Tempat Sampah</strong>.<br><br>Apakah Anda ingin memulihkan data tersebut?`,
            type: 'warning',
            confirmText: 'Ya, Pulihkan Sekarang',
            onConfirm: () => {
                const actionUrl = `{{ url('admin/trash') }}/${data.type}/${data.id}/restore`;
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = actionUrl;
                
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = '{{ csrf_token() }}';
                form.appendChild(csrfInput);
                
                document.body.appendChild(form);
                form.submit();
            }
        });
    });
</script>
@endif

@if(session('trash_import'))
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const data = @json(session('trash_import'));
        const actionUrl = `{{ url('admin/trash/restore-selected') }}/${data.type}`;
        
        amsConfirm({
            title: 'Data Sampah Ditemukan!',
            message: `Ada <strong>${data.count} data</strong> di file Excel Anda yang ternyata sudah ada di <strong>Tempat Sampah</strong>.<br><br>Apakah Anda ingin memulihkan semua data tersebut agar aktif kembali?`,
            type: 'warning',
            confirmText: 'Ya, Pulihkan Semua',
            onConfirm: () => {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = actionUrl;
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = '{{ csrf_token() }}';
                form.appendChild(csrfInput);
                data.ids.forEach(id => {
                    const idInput = document.createElement('input');
                    idInput.type = 'hidden';
                    idInput.name = 'ids[]';
                    idInput.value = id;
                    form.appendChild(idInput);
                });
                document.body.appendChild(form);
                form.submit();
            }
        });
    });
</script>
@endif

@if($errors->any())
<script>
    document.addEventListener('DOMContentLoaded', () => {
        amsToast({ message: '{{ $errors->first() }}', type: 'error' });
    });
</script>
@endif

@stack('scripts')
</body>
</html>