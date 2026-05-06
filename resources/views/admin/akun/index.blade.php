@extends('layouts.app')
@section('title', 'Kelola Akun')
@section('page-title', 'Kelola Akun Pengguna')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Kelola Akun Pengguna</h1>
            <p class="text-gray-500 text-sm mt-1">{{ $akun->total() }} akun terdaftar</p>
        </div>
        <a href="{{ route('admin.akun.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#002b6a] text-white text-sm font-medium hover:bg-[#001f4f] transition">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
            Tambah Akun
        </a>
    </div>

    {{-- Alert --}}
    @if(session('success'))
    <div class="flex items-center gap-3 p-4 bg-green-50 border border-green-200 rounded-lg text-green-800 text-sm">
        <svg class="w-5 h-5 text-green-600 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="flex items-center gap-3 p-4 bg-red-50 border border-red-200 rounded-lg text-red-800 text-sm">
        <svg class="w-5 h-5 text-red-600 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
        {{ session('error') }}
    </div>
    @endif

    {{-- Filter --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
        <form method="GET" action="{{ route('admin.akun.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1 relative">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M15.5 14h-.79l-.28-.27A6.471 6.471 0 0 0 16 9.5 6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari nama atau username..."
                    class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <select name="role"
                class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">Semua Role</option>
                <option value="admin"        {{ request('role') === 'admin'        ? 'selected' : '' }}>Admin</option>
                <option value="ketua_tim"    {{ request('role') === 'ketua_tim'    ? 'selected' : '' }}>Ketua Tim</option>
                <option value="tim_keuangan" {{ request('role') === 'tim_keuangan' ? 'selected' : '' }}>Tim Keuangan</option>
                <option value="supervisor"   {{ request('role') === 'supervisor'   ? 'selected' : '' }}>Supervisor/Kepala BPS</option>
            </select>
            <button type="submit"
                class="px-4 py-2 bg-[#002b6a] text-white rounded-lg text-sm font-medium hover:bg-[#001f4f] transition">
                Cari
            </button>
            @if(request('search') || request('role'))
            <a href="{{ route('admin.akun.index') }}"
               class="px-4 py-2 border border-gray-300 text-gray-600 rounded-lg text-sm hover:bg-gray-50 transition">
                Reset
            </a>
            @endif
        </form>
    </div>

    {{-- Tabel --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">No</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Nama</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Username</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Role</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Tim</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($akun as $index => $a)
                    @php
                        $roleColors = [
                            'admin'        => 'bg-purple-100 text-purple-700',
                            'ketua_tim'    => 'bg-blue-100 text-blue-700',
                            'tim_keuangan' => 'bg-yellow-100 text-yellow-700',
                            'supervisor'   => 'bg-green-100 text-green-700',
                        ];
                        $roleLabels = [
                            'admin'        => 'Admin',
                            'ketua_tim'    => 'Ketua Tim',
                            'tim_keuangan' => 'Tim Keuangan',
                            'supervisor'   => 'Supervisor',
                        ];
                        $timKetua = \App\Models\Tim::where('id_ketua', $a->id)->first();
                    @endphp
                    <tr class="hover:bg-gray-50 transition {{ $a->id === auth()->id() ? 'bg-blue-50/30' : '' }}">
                        <td class="px-4 py-3 text-sm text-gray-500">
                            {{ ($akun->currentPage() - 1) * $akun->perPage() + $index + 1 }}
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full overflow-hidden flex items-center justify-center flex-shrink-0 border border-gray-100 shadow-sm
                                    {{ $roleColors[$a->role] ?? 'bg-gray-100 text-gray-600' }}">
                                    @if($a->foto)
                                        <img src="{{ asset('storage/' . $a->foto) }}" class="w-full h-full object-cover">
                                    @else
                                        <span class="text-xs font-bold">{{ strtoupper(substr($a->nama, 0, 1)) }}</span>
                                    @endif
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900 {{ !$a->status_aktif ? 'line-through text-gray-400' : '' }}">
                                        {{ $a->nama }}
                                        @if($a->id === auth()->id())
                                            <span class="text-xs text-blue-500">(Anda)</span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <span class="font-mono text-sm {{ !$a->status_aktif ? 'text-gray-400' : 'text-gray-600' }}">{{ $a->username }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $roleColors[$a->role] ?? 'bg-gray-100 text-gray-600' }}">
                                {{ $roleLabels[$a->role] ?? $a->role }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">
                            {{ $timKetua ? $timKetua->nama_tim : '-' }}
                        </td>
                        
                        {{-- Kolom Status Baru --}}
                        <td class="px-4 py-3">
                            @if($a->status_aktif)
                                <span class="px-2 py-1 bg-green-100 text-green-700 border border-green-200 rounded-md text-[10px] font-bold uppercase tracking-wider">Aktif</span>
                            @else
                                <span class="px-2 py-1 bg-red-100 text-red-700 border border-red-200 rounded-md text-[10px] font-bold uppercase tracking-wider">Nonaktif</span>
                            @endif
                        </td>

                        <td class="px-4 py-3">
                            <div class="flex items-center gap-1">
                                {{-- Edit --}}
                                <a href="{{ route('admin.akun.edit', $a) }}"
                                   class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Edit">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                                </a>
                                {{-- Reset Password --}}
                                <button onclick="openResetModal({{ $a->id }}, '{{ $a->nama }}')"
                                    class="p-1.5 text-orange-600 hover:bg-orange-50 rounded-lg transition" title="Reset Password">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/></svg>
                                </button>
                                
                                @if($a->id !== auth()->id())
                                {{-- Toggle Aktif/Nonaktif (Route Baru & Ikon Beda) --}}
                                <form action="{{ route('admin.akun.toggle', $a->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="p-1.5 {{ $a->status_aktif ? 'text-rose-600 hover:bg-rose-50' : 'text-emerald-600 hover:bg-emerald-50' }} rounded-lg transition" 
                                        title="{{ $a->status_aktif ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}">
                                        @if($a->status_aktif)
                                            {{-- Ikon Banned / Lingkaran Coret (Untuk Menonaktifkan) --}}
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
                                        @else
                                            {{-- Ikon Centang (Untuk Mengaktifkan) --}}
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        @endif
                                    </button>
                                </form>

                                {{-- Hapus --}}
                                <form action="{{ route('admin.akun.destroy', $a) }}" method="POST" class="inline"
                                      onsubmit="event.preventDefault();amsConfirm({title:'Hapus Akun?',message:'Akun <strong>{{ $a->nama }}</strong> akan dihapus permanen.',type:'danger',confirmText:'Ya, Hapus',onConfirm:()=>this.submit()})">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                        class="p-1.5 text-red-600 hover:bg-red-50 rounded-lg transition" title="Hapus Permanen">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/></svg>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-12 text-center text-gray-400">
                            <p class="font-medium">Belum ada akun selain admin</p>
                            <p class="text-sm mt-1">Tambah akun untuk ketua tim, tim keuangan, dan supervisor</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($akun->hasPages())
        <div class="px-4 py-3 border-t border-gray-200">
            {{ $akun->links() }}
        </div>
        @endif
    </div>

</div>

{{-- Modal Reset Password --}}
<div id="modal-reset" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-md mx-4">
        <div class="flex items-center justify-between p-6 border-b border-gray-200">
            <h3 class="text-lg font-bold text-gray-900">Reset Password</h3>
            <button onclick="document.getElementById('modal-reset').classList.add('hidden')"
                class="p-1 rounded-lg hover:bg-gray-100 text-gray-500">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>
            </button>
        </div>
        <form id="form-reset" method="POST" class="p-6 space-y-4">
            @csrf @method('PATCH')
            <p class="text-sm text-gray-600">Reset password untuk akun: <span id="reset-nama" class="font-semibold"></span></p>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password Baru <span class="text-red-500">*</span></label>
                <input type="password" name="password"
                    placeholder="Minimal 8 karakter"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password <span class="text-red-500">*</span></label>
                <input type="password" name="password_confirmation"
                    placeholder="Ulangi password baru"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            
            <div id="error-reset" class="hidden p-3 bg-red-50 border border-red-200 rounded-lg text-red-700 text-sm"></div>

            <div class="flex gap-3 pt-2">
                <button type="button"
                    onclick="document.getElementById('modal-reset').classList.add('hidden')"
                    class="flex-1 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit"
                    class="flex-1 py-2 bg-orange-600 text-white rounded-lg text-sm font-medium hover:bg-orange-700">
                    Reset Password
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openResetModal(id, nama) {
    document.getElementById('reset-nama').textContent = nama;
    document.getElementById('form-reset').action = '/admin/akun/' + id + '/reset-password';
    // Reset field setiap kali modal dibuka
    document.querySelector('#form-reset input[name="password"]').value = '';
    document.querySelector('#form-reset input[name="password_confirmation"]').value = '';
    document.getElementById('error-reset').classList.add('hidden');
    document.getElementById('modal-reset').classList.remove('hidden');
}

document.getElementById('form-reset').addEventListener('submit', function(e) {
    const password = document.querySelector('#form-reset input[name="password"]').value;
    const confirm  = document.querySelector('#form-reset input[name="password_confirmation"]').value;
    const errorEl  = document.getElementById('error-reset');

    errorEl.classList.add('hidden');

    if (password.length < 8) {
        e.preventDefault();
        errorEl.textContent = 'Password minimal 8 karakter.';
        errorEl.classList.remove('hidden');
        return;
    }

    if (password !== confirm) {
        e.preventDefault();
        errorEl.textContent = 'Konfirmasi password tidak cocok.';
        errorEl.classList.remove('hidden');
        return;
    }
});
</script>
@endpush

@endsection