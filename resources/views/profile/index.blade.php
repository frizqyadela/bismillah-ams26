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

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css">
<style>
    .cropper-container { width: 100% !important; }
    .cropper-view-box, .cropper-face { border-radius: 50%; }
</style>
@endpush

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
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6" 
         x-data="{ 
            deleteModalOpen: false,
            cropModalOpen: false,
            closeCropModal() {
                this.cropModalOpen = false;
                if(window.cropper) window.cropper.destroy();
                document.getElementById('foto').value = '';
            }
         }"
         @open-crop.window="cropModalOpen = true"
         @close-crop.window="closeCropModal()">
        
        <h2 class="text-base font-bold text-gray-900 mb-4">Informasi Akun</h2>
        
        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5" id="main-profile-form">
            @csrf
            @method('PATCH')

            <div class="flex flex-col sm:flex-row items-center gap-6 pb-6 border-b border-gray-100">
                <div class="relative">
                    <div class="w-24 h-24 rounded-full overflow-hidden border-4 border-gray-100 shadow-sm bg-blue-100 flex items-center justify-center text-blue-700 text-3xl font-bold" id="profile-preview-container">
                        @if($user->foto)
                            <img src="{{ asset('storage/' . $user->foto) }}" class="w-full h-full object-cover" id="profile-preview">
                        @else
                            <span id="initials-preview">{{ strtoupper(substr($user->nama, 0, 1)) }}</span>
                            <img src="" class="w-full h-full object-cover hidden" id="profile-preview">
                        @endif
                    </div>
                    
                    {{-- Tombol Kamera (Langsung Buka File) --}}
                    <label for="foto_input" class="absolute bottom-0 right-0 bg-blue-600 text-white p-2 rounded-full shadow-lg cursor-pointer hover:bg-blue-700 transition-all hover:scale-110 z-20">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        {{-- Input file asli tanpa 'name' agar tidak dikirim mentah-mentah --}}
                        <input type="file" id="foto_input" class="hidden" accept="image/*" onchange="previewImage(this)">
                    </label>

                    {{-- Input tersembunyi untuk menampung hasil crop (Base64) --}}
                    <input type="hidden" name="foto_cropped" id="foto_cropped">

                    {{-- Tombol Hapus (Kecil di samping jika ada foto) --}}
                    @if($user->foto)
                    <button type="button" @click="deleteModalOpen = true" class="absolute -top-1 -right-1 bg-red-500 text-white p-1.5 rounded-full shadow-md hover:bg-red-600 transition-all z-20">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                    @endif
                </div>

                {{-- Modal Konfirmasi Hapus --}}
                <div x-show="deleteModalOpen" x-cloak class="fixed inset-0 z-[100] overflow-y-auto">
                    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                        <div x-show="deleteModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 transition-opacity" aria-hidden="true">
                            <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm"></div>
                        </div>
                        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                        <div x-show="deleteModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="inline-block align-middle bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-sm sm:w-full">
                            <div class="bg-white px-6 pt-6 pb-4">
                                <div class="sm:flex sm:items-start">
                                    <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                        <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                    </div>
                                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                        <h3 class="text-lg leading-6 font-bold text-gray-900">Hapus Foto Profil?</h3>
                                        <div class="mt-2">
                                            <p class="text-sm text-gray-500">Tindakan ini akan menghapus foto profil Anda secara permanen.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-gray-50 px-6 py-4 sm:flex sm:flex-row-reverse gap-2">
                                <button type="button" @click="document.getElementById('delete-foto-form').submit()" class="w-full inline-flex justify-center rounded-xl border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-bold text-white hover:bg-red-700 focus:outline-none sm:w-auto sm:text-sm transition-colors">
                                    Ya, Hapus Foto
                                </button>
                                <button type="button" @click="deleteModalOpen = false" class="mt-3 w-full inline-flex justify-center rounded-xl border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:w-auto sm:text-sm transition-colors">
                                    Batal
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Modal Cropping Foto --}}
                <div x-show="cropModalOpen" x-cloak class="fixed inset-0 z-[110] overflow-y-auto">
                    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                        <div class="fixed inset-0 bg-gray-900/80 backdrop-blur-md transition-opacity"></div>
                        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                        <div class="inline-block align-middle bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                            <div class="bg-white px-6 pt-6 pb-4">
                                <h3 class="text-lg leading-6 font-bold text-gray-900 mb-4 text-center">Atur Posisi Foto</h3>
                                <div class="max-h-[60vh] overflow-hidden rounded-xl bg-gray-50 flex items-center justify-center">
                                    <img id="cropper-image" src="" class="max-w-full block">
                                </div>
                                <p class="text-[10px] text-gray-500 mt-3 text-center italic">Geser dan sesuaikan agar foto Anda berada di tengah lingkaran.</p>
                            </div>
                            <div class="bg-gray-50 px-6 py-4 flex flex-col sm:flex-row-reverse gap-2">
                                <button type="button" id="crop-button" class="w-full inline-flex justify-center rounded-xl px-6 py-2.5 bg-blue-600 text-sm font-bold text-white hover:bg-blue-700 focus:outline-none transition-all shadow-md">
                                    Terapkan & Simpan
                                </button>
                                <button type="button" @click="closeCropModal()" class="w-full inline-flex justify-center rounded-xl border border-gray-300 px-6 py-2.5 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none transition-all">
                                    Batal
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-center sm:text-left">
                    <p class="text-sm font-bold text-gray-900">Foto Profil</p>
                    <p class="text-xs text-gray-500 mb-2">Klik ikon kamera untuk mengunggah foto baru.</p>
                    <span class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider rounded-full bg-blue-100 text-blue-700">
                        {{ str_replace('_', ' ', $user->role) }}
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="nama" value="{{ old('nama', $user->nama) }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                    <input type="text" name="username" value="{{ old('username', $user->username) }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-xs font-bold hover:bg-blue-700 transition shadow-sm">
                    Simpan Perubahan Profil
                </button>
            </div>
        </form>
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
<script>
let cropper;

function togglePass(inputId, iconId) {
    const input = document.getElementById(inputId);
    input.type = input.type === 'password' ? 'text' : 'password';
}

function previewImage(input) {
    if (input.files && input.files[0]) {
        const file = input.files[0];
        const reader = new FileReader();
        
        reader.onload = function(e) {
            const cropImage = document.getElementById('cropper-image');
            cropImage.src = e.target.result;
            
            // Buka Modal via Event
            window.dispatchEvent(new CustomEvent('open-crop'));

            setTimeout(() => {
                if(cropper) cropper.destroy();
                cropper = new Cropper(cropImage, {
                    aspectRatio: 1,
                    viewMode: 1,
                    autoCropArea: 1,
                    dragMode: 'move',
                    responsive: true,
                    background: false
                });
            }, 250);
        };
        reader.readAsDataURL(file);
    }
}

document.getElementById('crop-button').addEventListener('click', function() {
    console.log('Tombol terapkan diklik');
    if (!cropper) return;

    try {
        const canvas = cropper.getCroppedCanvas({
            width: 500,
            height: 500
        });

        // Ambil data base64
        const dataURL = canvas.toDataURL('image/jpeg', 0.9);
        
        // Simpan ke input hidden
        document.getElementById('foto_cropped').value = dataURL;

        // Tampilkan preview di halaman profil
        const preview = document.getElementById('profile-preview');
        const initials = document.getElementById('initials-preview');
        
        if(preview) {
            preview.src = dataURL;
            preview.classList.remove('hidden');
        }
        if(initials) initials.classList.add('hidden');

        // Tutup Modal via Event
        window.dispatchEvent(new CustomEvent('close-crop'));

        cropper.destroy();
        cropper = null;
    } catch (error) {
        console.error('Terjadi kesalahan saat cropping:', error);
        alert('Maaf, gagal memproses gambar.');
    }
});
</script>
@endpush

{{-- Form Tersembunyi untuk Hapus Foto --}}
<form id="delete-foto-form" action="{{ route('profile.foto.destroy') }}" method="POST" class="hidden">
    @csrf
    @method('DELETE')
</form>

@endsection