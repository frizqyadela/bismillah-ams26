@extends('layouts.' . match(Auth::user()->role) {
    'admin' => 'app',
    'supervisor' => 'supervisor',
    'ketua_tim' => 'ketua',
    'tim_keuangan' => 'keuangan',
    default => 'app'
})

@section('title', 'Profil Saya')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold text-gray-900">Pengaturan Profil</h2>
    </div>

    <div class="grid grid-cols-1 gap-6">
        <div class="p-6 bg-white shadow-sm border border-gray-200 rounded-2xl">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="p-6 bg-white shadow-sm border border-gray-200 rounded-2xl">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        @if(Auth::user()->role !== 'admin')
        <div class="p-6 bg-white shadow-sm border border-gray-200 rounded-2xl">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
