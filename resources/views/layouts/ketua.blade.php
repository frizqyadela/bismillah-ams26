<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SPK AMS') - BPS Kota Padang</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .sidebar { background: #002b6a; }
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

{{-- Inisiasi Alpine.js dengan x-data="{ sidebarOpen: false }" --}}
<div class="flex h-screen overflow-hidden" x-data="{ sidebarOpen: false }">

    {{-- Latar belakang gelap (Overlay) saat menu terbuka di HP --}}
    <div x-show="sidebarOpen" 
         x-transition.opacity 
         @click="sidebarOpen = false" 
         class="fixed inset-0 bg-black/50 z-40 md:hidden" style="display: none;">
    </div>

    {{-- ═══════════════════════════════ SIDEBAR ═══════════════════════════════ --}}
    {{-- Ubah class sidebar menjadi fixed di HP dan relative di Layar Besar --}}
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
            <a href="{{ route('ketua-tim.dashboard') }}"
               class="menu-item {{ request()->routeIs('ketua-tim.dashboard') ? 'active' : '' }}">
                <svg fill="currentColor" viewBox="0 0 24 24"><path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/></svg>
                <span>Dashboard</span>
            </a>

            <p class="menu-section">Kegiatan</p>
            <a href="{{ route('ketua-tim.kegiatan') }}"
               class="menu-item {{ request()->routeIs('ketua-tim.kegiatan*') ? 'active' : '' }}">
                <svg fill="currentColor" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2z"/></svg>
                <span>Kegiatan Survei</span>
            </a>
            <a href="{{ route('ketua-tim.pengumpulan') }}"
               class="menu-item {{ request()->routeIs('ketua-tim.pengumpulan*') ? 'active' : '' }}">
                <svg fill="currentColor" viewBox="0 0 24 24"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67V7z"/></svg>
                <span>Pengumpulan Dokumen</span>
            </a>

            <p class="menu-section">Penilaian</p>
            <a href="{{ route('ketua-tim.usulan') }}"
               class="menu-item {{ request()->routeIs('ketua-tim.usulan*') ? 'active' : '' }}">
                <svg fill="currentColor" viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
                <span>Pengusulan Kandidat</span>
            </a>
            <a href="{{ route('ketua-tim.nilai') }}"
               class="menu-item {{ request()->routeIs('ketua-tim.nilai*') ? 'active' : '' }}">
                <svg fill="currentColor" viewBox="0 0 24 24"><path d="M9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4zm2.5 2.1h-15V5h15v14.1zm0-16.1h-15c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h15c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2z"/></svg>
                <span>Input Nilai</span>
            </a>

        </nav>

        <div class="p-3 border-t border-slate-700">
            <div class="flex items-center gap-3 px-2 py-2 mb-2">
                <div class="w-9 h-9 bg-blue-500 rounded-full flex items-center justify-center text-white text-sm font-bold flex-shrink-0">
                    {{ strtoupper(substr(Auth::user()->nama, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-white text-sm font-semibold truncate">{{ Auth::user()->nama }}</p>
                    <p class="text-slate-400 text-xs">Ketua Tim</p>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-semibold hover:bg-red-600 transition"
                    style="background:#ef4444; color:white;">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z"/></svg>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- ═══════════════════════════════ MAIN CONTENT ═══════════════════════════════ --}}
    <main class="flex-1 overflow-y-auto flex flex-col min-w-0 w-full">
        
        {{-- Top Bar --}}
        <div class="bg-white border-b border-gray-200 px-4 md:px-6 py-3 flex items-center justify-between flex-shrink-0 sticky top-0 z-30">
            <div class="flex items-center gap-3 text-sm text-gray-500">
                {{-- Tombol Hamburger (Khusus HP) --}}
                <button @click="sidebarOpen = true" class="md:hidden p-2 -ml-2 text-gray-500 hover:bg-gray-100 rounded-lg transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                <span class="hidden sm:block">Ketua Tim</span>
                <span class="hidden sm:block">•</span>
                @php $timKetua = \App\Models\Tim::where('id_ketua', Auth::id())->first(); @endphp
                <span class="font-medium text-gray-800 truncate max-w-[150px] sm:max-w-xs">{{ $timKetua?->nama_tim ?? 'Tim tidak ditemukan' }}</span>
            </div>

            {{-- GRUP KANAN: Lonceng Notifikasi & Profil --}}
            <div class="flex items-center gap-2 sm:gap-4">
                
                {{-- 0. Ikon Pesan --}}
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

                {{-- 1. Lonceng Notifikasi --}}
                <div class="relative" 
                     x-data="{ 
                        notifOpen: false, 
                        hasUnread: {{ auth()->user()->unreadNotifications->count() > 0 ? 'true' : 'false' }},
                        unreadCount: {{ auth()->user()->unreadNotifications->count() }}
                     }">
                     
                    <button @click="
                            notifOpen = !notifOpen; 
                            if(notifOpen && hasUnread) { 
                                hasUnread = false; 
                                fetch('{{ route('notifikasi.mark-read') }}', { 
                                    method: 'POST', 
                                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } 
                                }); 
                            }
                        " 
                        class="relative p-2 text-gray-500 hover:bg-gray-100 rounded-full transition focus:outline-none">
                        
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        
                        {{-- Badge Angka Merah (Akan hilang seketika saat diklik berkat Alpine.js) --}}
                        <span x-show="hasUnread" style="display: none;" 
                              class="absolute top-1 right-1 inline-flex items-center justify-center w-4 h-4 text-[10px] font-bold text-white bg-red-500 border-2 border-white rounded-full"
                              x-text="unreadCount">
                        </span>
                    </button>

                    {{-- Dropdown Isi Notifikasi --}}
                    <div x-show="notifOpen" @click.outside="notifOpen = false" x-transition.opacity
                         class="absolute right-0 mt-2 w-72 sm:w-80 bg-white border border-gray-200 rounded-xl shadow-lg overflow-hidden z-50" style="display: none;">
                        <div class="px-4 py-3 bg-gray-50 border-b border-gray-100 font-bold text-gray-700 text-sm flex justify-between items-center">
                            <span>Notifikasi</span>
                            <span x-show="hasUnread" class="text-[10px] bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full" x-text="unreadCount + ' Baru'"></span>
                        </div>
                        <div class="max-h-64 overflow-y-auto">
                            @forelse(auth()->user()->notifications->take(5) as $notif)
                                @php
                                    $data = $notif->data;
                                    $icon = $data['icon'] ?? 'bell';
                                    $url = $data['url'] ?? '#';
                                    $type = $data['type'] ?? 'info';
                                    $colorClass = match($type) {
                                        'success' => 'bg-green-100 text-green-600',
                                        'warning' => 'bg-amber-100 text-amber-600',
                                        'danger'  => 'bg-red-100 text-red-600',
                                        default   => 'bg-blue-100 text-blue-600',
                                    };
                                @endphp
                                <a href="{{ $url }}" class="block px-4 py-3 border-b border-gray-50 {{ $notif->read_at === null ? 'bg-blue-50/30' : '' }} hover:bg-gray-50 transition"
                                     :class="!hasUnread ? 'bg-transparent' : ''">
                                    <div class="flex gap-3">
                                        <div class="w-8 h-8 rounded-full flex-shrink-0 flex items-center justify-center {{ $colorClass }}">
                                            @if($icon == 'calendar')
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            @elseif($icon == 'trophy')
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path></svg>
                                            @elseif($icon == 'chart-bar')
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                                            @else
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                                            @endif
                                        </div>
                                        <div class="flex-1">
                                            <p class="text-xs font-bold text-gray-800">{{ $data['title'] ?? 'Pemberitahuan' }}</p>
                                            <p class="text-[11px] text-gray-600 mt-0.5 leading-relaxed">{{ $data['message'] ?? '' }}</p>
                                            <p class="text-[10px] text-gray-400 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                </a>
                            @empty
                                <div class="px-4 py-6 text-center text-xs text-gray-500">
                                    Tidak ada notifikasi baru.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- 2. Profil Pengguna --}}
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center gap-2 hover:opacity-80 transition">
                        <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white text-sm font-bold shadow-sm">
                            {{ strtoupper(substr(Auth::user()->nama, 0, 1)) }}
                        </div>
                        <span class="hidden sm:block text-sm font-medium text-gray-700">{{ Auth::user()->nama }}</span>
                        <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M7 10l5 5 5-5z"/></svg>
                    </button>
                    <div x-show="open" @click.outside="open = false" x-transition.opacity
                         class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-100 py-1 z-50" style="display: none;">
                        <a href="{{ route('profile.index') }}"
                           class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/></svg>
                            Profil Saya
                        </a>
                        <div class="border-t border-gray-100 my-1"></div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z"/></svg>
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex-1 p-4 sm:p-6 w-full max-w-[100vw]">
            @yield('content')
        </div>
    </main>
</div>

<script src="{{ asset('js/confirm.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

@if(session('success'))
<script>document.addEventListener('DOMContentLoaded',()=>amsToast({message:'{{ session('success') }}',type:'success'}));</script>
@endif
@if(session('error'))
<script>document.addEventListener('DOMContentLoaded',()=>amsToast({message:'{{ session('error') }}',type:'error'}));</script>
@endif
@if(session('warning'))
<script>document.addEventListener('DOMContentLoaded',()=>amsToast({message:'{{ session('warning') }}',type:'warning'}));</script>
@endif

@stack('scripts')
</body>
</html>