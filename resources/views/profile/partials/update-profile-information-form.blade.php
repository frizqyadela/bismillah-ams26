<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            Informasi Profil
        </h2>
        <p class="mt-1 text-sm text-gray-600">
            Perbarui informasi profil akun dan foto profil Anda.
        </p>
    </header>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6" enctype="multipart/form-data">
        @csrf
        @method('patch')

        {{-- Foto Profil --}}
        <div class="flex items-center gap-6">
            <div class="relative group">
                <div class="w-24 h-24 rounded-full overflow-hidden border-4 border-gray-100 shadow-sm bg-blue-100 flex items-center justify-center text-blue-700 text-3xl font-bold" id="profile-preview-container">
                    @if($user->foto)
                        <img src="{{ asset('storage/' . $user->foto) }}" class="w-full h-full object-cover" id="profile-preview">
                    @else
                        <span id="initials-preview">{{ strtoupper(substr($user->nama, 0, 1)) }}</span>
                        <img src="" class="w-full h-full object-cover hidden" id="profile-preview">
                    @endif
                </div>
                <label for="foto" class="absolute bottom-0 right-0 bg-blue-600 text-white p-1.5 rounded-full shadow-lg cursor-pointer hover:bg-blue-700 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    <input type="file" name="foto" id="foto" class="hidden" accept="image/*" onchange="previewImage(this)">
                </label>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-700">Foto Profil</p>
                <p class="text-xs text-gray-500">Klik ikon kamera untuk mengubah foto. Maksimal 2MB.</p>
            </div>
        </div>

        <div>
            <x-input-label for="nama" value="Nama Lengkap" />
            <x-text-input id="nama" name="nama" type="text" class="mt-1 block w-full" :value="old('nama', $user->nama)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('nama')" />
        </div>

        <div>
            <x-input-label for="username" value="Username" />
            <x-text-input id="username" name="username" type="text" class="mt-1 block w-full" :value="old('username', $user->username)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('username')" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>Simpan Perubahan</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-green-600 font-medium"
                >Berhasil disimpan.</p>
            @endif
        </div>
    </form>

    <script>
        function previewImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('profile-preview');
                    const initials = document.getElementById('initials-preview');
                    
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    if(initials) initials.classList.add('hidden');
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</section>
