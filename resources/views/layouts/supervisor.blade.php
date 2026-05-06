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
        .menu-item.active { background:#10b981; color:#fff; font-weight:600; }
        .menu-item svg { width:18px; height:18px; flex-shrink:0; }
        .menu-section { font-size:10px; font-weight:600; color:#64748b; text-transform:uppercase; letter-spacing:.08em; padding:0 12px; margin:16px 0 6px; }
    </style>
@stack('styles')
</head>
<body class="bg-gray-100 font-sans">
<div class="flex h-screen overflow-hidden">
    <aside class="sidebar w-64 flex flex-col flex-shrink-0 overflow-y-auto">
        <div class="p-5 flex items-center gap-3 border-b border-slate-700">
            <div class="w-10 h-10 flex-shrink-0">
                <img src="{{ asset('images/logo_bps.png') }}" alt="Logo BPS" class="w-10 h-10 object-contain">
            </div>
            <div>
                <p class="text-white font-bold text-sm leading-tight">BPS Kota Padang</p>
                <p class="text-slate-400 text-xs">Kepala BPS</p>
            </div>
        </div>

        <nav class="flex-1 p-3">
            <a href="{{ route('supervisor.dashboard') }}"
               class="menu-item {{ request()->routeIs('supervisor.dashboard') ? 'active' : '' }}">
                <svg fill="currentColor" viewBox="0 0 24 24"><path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/></svg>
                <span>Dashboard</span>
            </a>

            <p class="menu-section">Hasil</p>
            <a href="{{ route('supervisor.ranking') }}"
               class="menu-item {{ request()->routeIs('supervisor.ranking*') ? 'active' : '' }}">
                <svg fill="currentColor" viewBox="0 0 24 24"><path d="M19 5h-2V3H7v2H5c-1.1 0-2 .9-2 2v1c0 2.55 1.92 4.63 4.39 4.94A5.01 5.01 0 0011 15.9V18H9v2h6v-2h-2v-2.1a5.01 5.01 0 003.61-2.96C19.08 12.63 21 10.55 21 8V7c0-1.1-.9-2-2-2z"/></svg>
                <span>Ranking & Konfirmasi</span>
            </a>

            <a href="{{ route('supervisor.sensitivitas') }}"
               class="menu-item {{ request()->routeIs('supervisor.sensitivitas') ? 'active' : '' }}">
                <svg fill="currentColor" viewBox="0 0 24 24"><path d="M10 18h4v-2h-4v2zM3 6v2h18V6H3zm3 7h12v-2H6v2z"/></svg>
                <span>Simulasi Ranking</span>
            </a>

            <a href="{{ route('supervisor.riwayat') }}"
               class="menu-item {{ request()->routeIs('supervisor.riwayat*') ? 'active' : '' }}">
                <svg fill="currentColor" viewBox="0 0 24 24"><path d="M13 3a9 9 0 0 0-9 9H1l3.89 3.89.07.14L9 12H6c0-3.87 3.13-7 7-7s7 3.13 7 7-3.13 7-7 7c-1.93 0-3.68-.79-4.94-2.06l-1.42 1.42A8.954 8.954 0 0 0 13 21a9 9 0 0 0 0-18zm-1 5v5l4.28 2.54.72-1.21-3.5-2.08V8H12z"/></svg>
                <span>Riwayat Pemilihan</span>
            </a>

        </nav>

        <div class="p-3 border-t border-slate-700">
            <div class="flex items-center gap-3 px-2 py-2 mb-2">
                <div class="w-9 h-9 bg-green-600 rounded-full flex items-center justify-center text-white text-sm font-bold flex-shrink-0">
                    {{ strtoupper(substr(Auth::user()->nama, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-white text-sm font-semibold truncate">{{ Auth::user()->nama }}</p>
                    <p class="text-slate-400 text-xs">Kepala BPS</p>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-semibold" style="background:#ef4444; color:white;">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z"/></svg>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 overflow-y-auto flex flex-col">
        <div class="bg-white border-b border-gray-200 px-6 py-3 flex items-center justify-between flex-shrink-0">
            <div class="flex items-center gap-2 text-sm text-gray-500">
                <span>Kepala BPS</span>
            </div>
            
            <div class="flex items-center gap-4">
                {{-- Ikon Pesan --}}
                <a href="{{ route('messages.index') }}" 
                   class="relative p-2 text-gray-500 hover:bg-gray-100 rounded-full transition focus:outline-none">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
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
                        <div class="w-8 h-8 bg-green-600 rounded-full flex items-center justify-center text-white text-sm font-bold overflow-hidden border border-green-700 shadow-sm">
                            @if(Auth::user()->foto)
                                <img src="{{ asset('storage/' . Auth::user()->foto) }}" class="w-full h-full object-cover">
                            @else
                                {{ strtoupper(substr(Auth::user()->nama, 0, 1)) }}
                            @endif
                        </div>
                        <span class="text-sm font-medium text-gray-700">{{ Auth::user()->nama }}</span>
                        <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M7 10l5 5 5-5z"/></svg>
                    </button>
                    <div x-show="open" @click.outside="open = false"
                         class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-100 py-1 z-50" style="display:none;">
                        <a href="{{ route('profile.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded-lg">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/></svg>
                            Profil Saya
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="flex-1 p-6">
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