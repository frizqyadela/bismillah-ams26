@php
    $layout = match(auth()->user()->role) {
        'ketua_tim'    => 'layouts.ketua',
        'tim_keuangan' => 'layouts.keuangan',
        'supervisor'   => 'layouts.supervisor',
        default        => 'layouts.app',
    };
@endphp
@extends($layout)
@section('title', 'Profil Saya')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Profil Saya</h1>
            <p class="text-gray-500 text-sm mt-1">Kelola informasi akun dan keamanan Anda</p>
        </div>
        @php
            $dashboardRoute = match(auth()->user()->role) {
                'ketua_tim'    => 'ketua-tim.dashboard',
                'tim_keuangan' => 'tim-keuangan.dashboard',
                'supervisor'   => 'supervisor.dashboard',
                default        => 'admin.dashboard',
            };
        @endphp
        <a href="{{ route($dashboardRoute) }}"
           class="flex items-center gap-2 px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50 transition">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/></svg>
            Kembali ke Dashboard
        </a>
    </div>

    @if(session('success'))
    <div class="flex items-center gap-3 p-4 bg-green-50 border border-green-200 rounded-lg text-green-800 text-sm">
        <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
        {{ session('success') }}
    </div>
    @endif

    {{-- Info Akun --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
        <h2 class="text-base font-bold text-gray-900 mb-4">Informasi Akun</h2>
        <div class="flex items-center gap-4 mb-5">
            <div class="w-16 h-16 bg-[#002b6a] rounded-full flex items-center justify-center text-white text-2xl font-bold flex-shrink-0">
                {{ strtoupper(substr($user->nama, 0, 1)) }}
            </div>
            <div>
                <p class="text-lg font-bold text-gray-900">{{ $user->nama }}</p>
                <p class="text-sm text-gray-500">{{ $user->username }}</p>
                <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-blue-100 text-blue-700 mt-1 inline-block">
                    {{ match($user->role) {
                        'admin'        => 'Administrator',
                        'ketua_tim'    => 'Ketua Tim',
                        'tim_keuangan' => 'Tim Keuangan',
                        'supervisor'   => 'Kepala BPS',
                        default        => $user->role
                    } }}
                </span>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4 text-sm border-t border-gray-100 pt-4">
            <div>
                <p class="text-xs text-gray-400">Nama Lengkap</p>
                <p class="font-medium text-gray-900">{{ $user->nama }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400">Username</p>
                <p class="font-medium text-gray-900">{{ $user->username }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400">Role</p>
                <p class="font-medium text-gray-900">
                    {{ match($user->role) {
                        'admin'        => 'Administrator',
                        'ketua_tim'    => 'Ketua Tim',
                        'tim_keuangan' => 'Tim Keuangan',
                        'supervisor'   => 'Kepala BPS',
                        default        => $user->role
                    } }}
                </p>
            </div>
            <div>
                <p class="text-xs text-gray-400">Bergabung</p>
                <p class="font-medium text-gray-900">{{ $user->created_at->format('d M Y') }}</p>
            </div>
        </div>
    </div>

    {{-- Ganti Password --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
        <h2 class="text-base font-bold text-gray-900 mb-1">Ganti Password</h2>
        <p class="text-gray-400 text-sm mb-5">Gunakan password yang kuat dan unik</p>

        <form action="{{ route('profile.ganti-password') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Password Lama <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input type="password" name="password_lama" id="pass-lama"
                        class="w-full px-3 py-2 pr-10 border {{ $errors->has('password_lama') ? 'border-red-400' : 'border-gray-300' }} rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <button type="button" onclick="togglePass('pass-lama', 'eye-lama')"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                        <svg id="eye-lama" class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5z"/></svg>
                    </button>
                </div>
                @error('password_lama')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Password Baru <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input type="password" name="password_baru" id="pass-baru"
                        class="w-full px-3 py-2 pr-10 border {{ $errors->has('password_baru') ? 'border-red-400' : 'border-gray-300' }} rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <button type="button" onclick="togglePass('pass-baru', 'eye-baru')"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                        <svg id="eye-baru" class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5z"/></svg>
                    </button>
                </div>
                <p class="text-xs text-gray-400 mt-1">Minimal 6 karakter</p>
                @error('password_baru')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Konfirmasi Password Baru <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input type="password" name="password_baru_confirmation" id="pass-konfirm"
                        class="w-full px-3 py-2 pr-10 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <button type="button" onclick="togglePass('pass-konfirm', 'eye-konfirm')"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                        <svg id="eye-konfirm" class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5z"/></svg>
                    </button>
                </div>
            </div>

            <button type="submit"
                class="px-6 py-2.5 bg-[#002b6a] text-white rounded-lg text-sm font-medium hover:bg-[#001f4f] transition">
                Simpan Password Baru
            </button>
        </form>
    </div>

</div>

@push('scripts')
<script>
function togglePass(inputId, iconId) {
    const input = document.getElementById(inputId);
    input.type = input.type === 'password' ? 'text' : 'password';
}
</script>
@endpush

@endsection