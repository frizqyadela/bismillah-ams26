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
    <style>
    @media print {
        aside, nav, .no-print { display: none !important; }
        main { padding: 0 !important; }
        .space-y-6 > *:not(.print-area) { display: none !important; }
        .print-area { display: block !important; }
    }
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
            <a href="{{ route('tim-keuangan.dashboard') }}"
               class="menu-item {{ request()->routeIs('tim-keuangan.dashboard') ? 'active' : '' }}">
                <svg fill="currentColor" viewBox="0 0 24 24"><path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/></svg>
                <span>Dashboard</span>
            </a>

            <p class="menu-section">Penilaian</p>
            <a href="{{ route('tim-keuangan.penilaian') }}"
               class="menu-item {{ request()->routeIs('tim-keuangan.penilaian*') ? 'active' : '' }}">
                <svg fill="currentColor" viewBox="0 0 24 24"><path d="M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm2 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
                <span>Input Nilai Administrasi</span>
            </a>
            <a href="{{ route('tim-keuangan.rekap') }}"
               class="menu-item {{ request()->routeIs('tim-keuangan.rekap*') ? 'active' : '' }}">
                <svg fill="currentColor" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z"/></svg>
                <span>Rekap Nilai</span>
            </a>

        </nav>

        <div class="p-3 border-t border-slate-700">
            <div class="flex items-center gap-3 px-2 py-2 mb-2">
                <div class="w-9 h-9 bg-yellow-500 rounded-full overflow-hidden flex items-center justify-center text-white text-sm font-bold flex-shrink-0 border border-slate-600 shadow-sm">
                    @if(Auth::user()->foto)
                        <img src="{{ asset('storage/' . Auth::user()->foto) }}" class="w-full h-full object-cover">
                    @else
                        {{ strtoupper(substr(Auth::user()->nama, 0, 1)) }}
                    @endif
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-white text-sm font-semibold truncate">{{ Auth::user()->nama }}</p>
                    <p class="text-slate-400 text-xs">Tim Keuangan</p>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-lg text-sm font-semibold hover:bg-red-600 transition"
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
                <span class="font-medium text-gray-700">Tim Keuangan</span>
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
                                <div class="px-4 py-3 border-b border-gray-50 {{ $notif->read_at === null ? 'bg-blue-50/30' : '' }} hover:bg-gray-50 transition"
                                     :class="!hasUnread ? 'bg-transparent' : ''"> {{-- Hapus warna biru muda saat diklik --}}
                                    <p class="text-xs font-bold text-gray-800">{{ $notif->data['title'] ?? 'Pemberitahuan' }}</p>
                                    <p class="text-xs text-gray-600 mt-1 leading-relaxed">{{ $notif->data['message'] ?? '' }}</p>
                                    <p class="text-[10px] text-gray-400 mt-1.5">{{ $notif->created_at->diffForHumans() }}</p>
                                </div>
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
                    <button @click="open = !open" class="flex items-center gap-2 focus:outline-none focus:ring-0 focus:ring-offset-0 active:scale-95 transition-transform">
                        <div class="w-8 h-8 bg-pink-600 rounded-full overflow-hidden flex items-center justify-center text-white text-sm font-bold shadow-sm border border-pink-700">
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
                         class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-100 py-1 z-50" style="display: none;">
                        <a href="{{ route('profile.index') }}"
                           class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded-lg">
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