@extends('layouts.' . (Auth::user()->role == 'admin' || Auth::user()->role == 'supervisor' ? 'app' : (Auth::user()->role == 'ketua_tim' ? 'ketua' : (Auth::user()->role == 'tim_keuangan' ? 'keuangan' : 'app'))))

@section('title', 'Pesan Internal')

@section('content')
<div class="h-[calc(100vh-140px)] flex bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
    
    {{-- Sidebar Kontak --}}
    <div class="w-1/3 border-r border-gray-200 flex flex-col bg-gray-50/50">
        <div class="p-4 border-b border-gray-200 bg-white">
            <h2 class="text-lg font-bold text-gray-800">Pesan</h2>
            <div class="mt-3 relative">
                <input type="text" id="chat_filter_box" placeholder="Cari kontak..." autocomplete="new-password" readonly 
                       onfocus="this.removeAttribute('readonly');"
                       class="w-full pl-9 pr-4 py-2 bg-gray-100 border-none rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                <svg class="w-4 h-4 absolute left-3 top-2.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
        </div>
        
        <div class="flex-1 overflow-y-auto" id="contactList">
            @foreach($users as $user)
                <a href="{{ route('messages.index', ['user_id' => $user->id]) }}" 
                   class="flex items-center gap-3 p-4 hover:bg-white transition border-b border-gray-100 {{ $selectedUserId == $user->id ? 'bg-white border-l-4 border-l-blue-600' : '' }}">
                    <div class="relative">
                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center text-blue-700 font-bold">
                            {{ strtoupper(substr($user->nama, 0, 1)) }}
                        </div>
                        @if($user->unread_count > 0)
                            <span class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center border-2 border-white">
                                {{ $user->unread_count }}
                            </span>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex justify-between items-start">
                            <p class="text-sm font-semibold text-gray-900 truncate">{{ $user->nama }}</p>
                        </div>
                        <p class="text-xs text-gray-500 truncate">
                            @if($user->role == 'admin') <span class="text-red-500 font-medium">Admin</span>
                            @elseif($user->role == 'ketua_tim') 
                                <span class="text-blue-500 font-medium">
                                    Ketua Tim {{ $user->tim->first() ? '- ' . $user->tim->first()->nama_tim : '' }}
                                </span>
                            @elseif($user->role == 'supervisor') <span class="text-purple-500 font-medium">Supervisor</span>
                            @elseif($user->role == 'tim_keuangan') <span class="text-pink-500 font-medium">Tim Keuangan</span>
                            @else <span class="text-gray-500">{{ ucfirst($user->role) }}</span>
                            @endif
                        </p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>

    {{-- Jendela Chat --}}
    <div class="flex-1 flex flex-col bg-white">
        @if($selectedUserId)
            @php $selectedUser = $users->where('id', $selectedUserId)->first(); @endphp
            {{-- Header Chat --}}
            <div class="p-4 border-b border-gray-200 flex items-center justify-between bg-white z-10">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold shadow-sm">
                        {{ strtoupper(substr($selectedUser->nama, 0, 1)) }}
                    </div>
                    <div>
                        <p class="font-bold text-gray-900">{{ $selectedUser->nama }}</p>
                        <p class="text-xs text-green-500 flex items-center gap-1">
                            <span class="w-2 h-2 bg-green-500 rounded-full"></span> Online
                        </p>
                    </div>
                </div>
            </div>

            {{-- Area Pesan --}}
            <div id="chatWindow" class="flex-1 p-6 overflow-y-auto bg-gray-50/30 flex flex-col">
                @forelse($messages as $msg)
                    @include('messages._bubble', ['msg' => $msg])
                @empty
                    <div class="flex-1 flex flex-col items-center justify-center text-gray-400 space-y-2">
                        <svg class="w-12 h-12 opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                        <p class="text-sm">Belum ada percakapan. Sapa {{ $selectedUser->nama }} sekarang!</p>
                    </div>
                @endforelse
            </div>

            {{-- Input Pesan --}}
            <div class="p-4 border-t border-gray-200 bg-white">
                <form id="chatForm" class="flex items-end gap-2">
                    @csrf
                    <input type="hidden" name="receiver_id" value="{{ $selectedUserId }}">
                    <div class="flex-1 relative">
                        <textarea name="content" id="messageInput" rows="1" placeholder="Tulis pesan..." 
                                  class="w-full pl-4 pr-12 py-3 bg-gray-100 border-none rounded-2xl text-sm focus:ring-2 focus:ring-blue-500 resize-none max-h-32"></textarea>
                    </div>
                    <button type="submit" id="sendBtn" class="w-11 h-11 bg-blue-600 text-white rounded-full flex items-center justify-center hover:bg-blue-700 transition shadow-md disabled:opacity-50">
                        <svg class="w-5 h-5 transform rotate-90" fill="currentColor" viewBox="0 0 24 24"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg>
                    </button>
                </form>
            </div>
        @else
            {{-- Tampilan Kosong --}}
            <div class="flex-1 flex flex-col items-center justify-center text-gray-400 p-12 text-center">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-6">
                    <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Pesan Anda</h3>
                <p class="max-w-xs text-sm leading-relaxed">
                    Pilih salah satu kontak di sebelah kiri untuk memulai percakapan atau melihat riwayat pesan.
                </p>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
@if($selectedUserId)
    const chatWindow = document.getElementById('chatWindow');
    const chatForm = document.getElementById('chatForm');
    const messageInput = document.getElementById('messageInput');
    const sendBtn = document.getElementById('sendBtn');
    const selectedUserId = {{ $selectedUserId }};

    // Scroll ke bawah saat awal
    chatWindow.scrollTop = chatWindow.scrollHeight;

    // Auto-resize textarea
    messageInput.addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = (this.scrollHeight) + 'px';
    });

    // Handle pengiriman pesan
    chatForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const content = messageInput.value.trim();
        if(!content) return;

        sendBtn.disabled = true;
        
        fetch("{{ route('messages.store') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                receiver_id: selectedUserId,
                content: content
            })
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                chatWindow.insertAdjacentHTML('beforeend', data.html);
                messageInput.value = '';
                messageInput.style.height = 'auto';
                chatWindow.scrollTop = chatWindow.scrollHeight;
            }
        })
        .finally(() => {
            sendBtn.disabled = false;
        });
    });

    // Polling untuk pesan baru setiap 5 detik
    setInterval(() => {
        fetch(`/pesan/new/${selectedUserId}`)
        .then(res => res.json())
        .then(data => {
            if(data.count > 0) {
                chatWindow.insertAdjacentHTML('beforeend', data.html);
                chatWindow.scrollTop = chatWindow.scrollHeight;
            }
        });
    }, 5000);

    // Enter untuk kirim (Shift+Enter untuk baris baru)
    messageInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            chatForm.dispatchEvent(new Event('submit'));
        }
    });
@endif

    // Fitur cari kontak
    const searchInput = document.getElementById('chat_filter_box');
    
    // Paksa kosongkan saat load (mengatasi bug autofill browser)
    window.addEventListener('load', () => { 
        searchInput.value = ''; 
    });

    searchInput.addEventListener('input', function(e) {
        const term = e.target.value.toLowerCase();
        const contacts = document.querySelectorAll('#contactList > a');
        contacts.forEach(c => {
            const name = c.querySelector('p.font-semibold').textContent.toLowerCase();
            c.style.display = name.includes(term) ? 'flex' : 'none';
        });
    });
</script>
@endpush
