@extends('layouts.app')

@section('title', 'Tempat Sampah')

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-4">
        <div class="w-12 h-12 bg-rose-100 text-rose-600 rounded-2xl flex items-center justify-center shadow-sm">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
            </svg>
        </div>
        <div>
            <h1 class="text-2xl font-bold text-gray-900 leading-tight">Tempat Sampah</h1>
            <p class="text-gray-500 text-sm">Kelola data yang telah dihapus (Soft Deletes)</p>
        </div>
    </div>

    @if(session('success'))
    <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl flex items-center gap-3 shadow-sm">
        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
        <span class="font-medium text-sm">{{ session('success') }}</span>
    </div>
    @endif

    @if(session('error'))
    <div class="p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-xl flex items-center gap-3 shadow-sm">
        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
        <span class="font-medium text-sm">{{ session('error') }}</span>
    </div>
    @endif

    {{-- Tabs --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="flex border-b border-gray-100 bg-gray-50/50">
            @foreach(['mitra' => '👥 Mitra', 'tim' => '🛡️ Tim', 'kegiatan' => '📋 Kegiatan'] as $key => $label)
            <a href="?tab={{ $key }}" 
               class="px-6 py-4 text-sm font-bold transition-all {{ $tab === $key ? 'text-blue-600 border-b-2 border-blue-600 bg-white' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-100/50' }}">
                {{ $label }}
                <span class="ml-2 px-2 py-0.5 text-[10px] bg-gray-100 text-gray-500 rounded-full font-black">
                    {{ ${$key}->count() }}
                </span>
            </a>
            @endforeach
        </div>

        <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-center gap-4 bg-gray-50/30">
            <div class="text-sm text-gray-500">
                Menampilkan <span class="font-bold text-gray-900">{{ ${$tab}->count() }}</span> data {{ $tab }} yang terhapus
            </div>
            @if(${$tab}->count() > 0)
            <div class="flex gap-3">
                <form action="{{ route('admin.trash.restore-all', $tab) }}" method="POST">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-xl text-xs font-bold hover:bg-blue-700 transition shadow-sm flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                        Pulihkan Semua
                    </button>
                </form>
                <button type="button" 
                        onclick="confirmEmptyTrash('{{ $tab }}')"
                        class="px-4 py-2 bg-white border border-rose-200 text-rose-600 rounded-xl text-xs font-bold hover:bg-rose-50 transition shadow-sm flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    Kosongkan Sampah
                </button>
            </div>
            @endif
        </div>

        <div class="p-0">
@php $currentData = ${$tab}; @endphp
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-[10px] uppercase tracking-wider text-gray-400 font-black bg-gray-50/50 border-b border-gray-100">
                        <tr>
                            <th class="px-6 py-4">Data</th>
                            <th class="px-6 py-4">Dihapus Pada</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($currentData as $item)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-900 text-base">
                                    {{ $item->nama ?? $item->nama_periode ?? $item->nama_tim ?? $item->nama_kegiatan }}
                                </div>
                                @if(isset($item->kode_mitra))
                                <div class="text-[10px] text-gray-400 font-mono mt-0.5">
                                    Kode: {{ $item->kode_mitra }}
                                </div>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-gray-500 font-medium italic">
                                {{ $item->deleted_at->translatedFormat('d M Y, H:i') }}
                                <span class="block text-[10px] text-gray-400 not-italic">{{ $item->deleted_at->diffForHumans() }}</span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-2">
                                    <form action="{{ route('admin.trash.restore', [$tab, $item->getKey()]) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 bg-blue-50 text-blue-600 rounded-lg text-xs font-bold hover:bg-blue-600 hover:text-white transition flex items-center gap-1.5 shadow-sm border border-blue-100">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                                            Restore
                                        </button>
                                    </form>
                                    <button type="button" 
                                            onclick="confirmPermanentDelete('{{ $tab }}', '{{ $item->getKey() }}', '{{ $item->nama ?? $item->nama_periode ?? $item->nama_tim ?? $item->nama_kegiatan }}')"
                                            class="px-3 py-1.5 bg-rose-50 text-rose-600 rounded-lg text-xs font-bold hover:bg-rose-600 hover:text-white transition flex items-center gap-1.5 shadow-sm border border-rose-100">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        Hapus Permanen
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-16 h-16 bg-gray-50 text-gray-200 rounded-full flex items-center justify-center mb-3">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </div>
                                    <p class="text-gray-400 font-medium">Tempat sampah kosong</p>
                                    <p class="text-xs text-gray-300 mt-1">Tidak ada data {{ $tab }} yang terhapus</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal Konfirmasi Hapus Permanen --}}
<div id="deleteModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity" aria-hidden="true">
            <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm"></div>
        </div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-middle bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-gray-100">
            <div class="bg-white px-6 pt-6 pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-rose-100 sm:mx-0 sm:h-10 sm:w-10">
                        <svg class="h-6 w-6 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </div>
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                        <h3 id="modalTitle" class="text-lg leading-6 font-bold text-gray-900">Hapus Permanen?</h3>
                        <div class="mt-2">
                            <p id="modalMessage" class="text-sm text-gray-500">Anda yakin ingin menghapus data <span id="targetName" class="font-bold text-rose-600"></span> secara permanen? Data ini tidak akan bisa dikembalikan lagi selamanya.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-6 py-4 sm:flex sm:flex-row-reverse gap-2">
                <form id="deleteForm" method="POST">
                    @csrf
                    <input type="hidden" name="_method" id="methodField" value="DELETE">
                    <button type="submit" id="confirmBtn" class="w-full inline-flex justify-center rounded-xl border border-transparent shadow-sm px-5 py-2 bg-rose-600 text-base font-bold text-white hover:bg-rose-700 focus:outline-none sm:w-auto sm:text-sm transition-all">
                        Ya, Hapus Permanen
                    </button>
                </form>
                <button type="button" onclick="closeDeleteModal()" class="mt-3 w-full inline-flex justify-center rounded-xl border border-gray-300 shadow-sm px-5 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:w-auto sm:text-sm transition-all">
                    Batal
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function confirmPermanentDelete(type, id, name) {
        const modal = document.getElementById('deleteModal');
        const form = document.getElementById('deleteForm');
        const targetName = document.getElementById('targetName');
        const modalTitle = document.getElementById('modalTitle');
        const modalMessage = document.getElementById('modalMessage');
        const methodField = document.getElementById('methodField');
        const confirmBtn = document.getElementById('confirmBtn');
        
        modalTitle.textContent = "Hapus Permanen?";
        modalMessage.innerHTML = `Anda yakin ingin menghapus data <span class="font-bold text-rose-600">${name}</span> secara permanen? Data ini tidak akan bisa dikembalikan lagi selamanya.`;
        confirmBtn.textContent = "Ya, Hapus Permanen";
        confirmBtn.className = "w-full inline-flex justify-center rounded-xl border border-transparent shadow-sm px-5 py-2 bg-rose-600 text-base font-bold text-white hover:bg-rose-700 focus:outline-none sm:w-auto sm:text-sm transition-all";
        
        methodField.value = "DELETE";
        form.action = `/admin/trash/${type}/${id}/force`;
        modal.classList.remove('hidden');
    }

    function confirmEmptyTrash(type) {
        const modal = document.getElementById('deleteModal');
        const form = document.getElementById('deleteForm');
        const modalTitle = document.getElementById('modalTitle');
        const modalMessage = document.getElementById('modalMessage');
        const methodField = document.getElementById('methodField');
        const confirmBtn = document.getElementById('confirmBtn');
        
        modalTitle.textContent = "Kosongkan Sampah?";
        modalMessage.innerHTML = `Anda yakin ingin menghapus <span class="font-bold text-rose-600">SEMUA</span> data ${type} di tempat sampah secara permanen? Tindakan ini tidak bisa dibatalkan.`;
        confirmBtn.textContent = "Ya, Kosongkan Semua";
        confirmBtn.className = "w-full inline-flex justify-center rounded-xl border border-transparent shadow-sm px-5 py-2 bg-rose-600 text-base font-bold text-white hover:bg-rose-700 focus:outline-none sm:w-auto sm:text-sm transition-all";
        
        methodField.value = "DELETE";
        form.action = `/admin/trash/empty/${type}`;
        modal.classList.remove('hidden');
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.add('hidden');
    }
</script>

@endsection
