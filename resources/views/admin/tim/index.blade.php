@extends('layouts.app')

@section('title', 'Data Tim Kerja')
@section('page-title', 'Data Tim Kerja')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Data Tim Kerja</h1>
            <p class="text-gray-500 text-sm mt-1">{{ $tim->count() }} tim terdaftar</p>
        </div>
        <a href="{{ route('admin.tim.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#002b6a] text-white text-sm font-medium hover:bg-[#001f4f] transition">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
            Tambah Tim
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

    {{-- Info: Ketua Tim Belum Assign --}}
    @php $belumKetua = $tim->whereNull('id_ketua')->count(); @endphp
    @if($belumKetua > 0)
    <div class="flex items-center gap-3 p-4 bg-yellow-50 border border-yellow-200 rounded-lg text-yellow-800 text-sm">
        <svg class="w-5 h-5 text-yellow-600 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/></svg>
        <span>{{ $belumKetua }} tim belum memiliki ketua tim. Assign ketua tim agar bisa menggunakan sistem.</span>
    </div>
    @endif

    {{-- Grid Tim --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($tim as $t)
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 hover:shadow-md transition">
            <div class="flex items-start justify-between mb-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0"
                         style="background: #EFF6FF;">
                        <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900 text-sm leading-tight">{{ $t->nama_tim }}</h3>
                        <p class="text-xs text-gray-400 mt-0.5">ID: {{ $t->id }}</p>
                    </div>
                </div>
                <div class="flex gap-1">
                    <a href="{{ route('admin.tim.edit', $t) }}"
                       class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Edit">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                    </a>
                    <form action="{{ route('admin.tim.destroy', $t) }}" method="POST"
                          onsubmit="event.preventDefault();amsConfirm({title:'Hapus Tim?',message:'Tim <strong>{{ $t->nama_tim }}</strong> akan dihapus permanen.',type:'danger',confirmText:'Ya, Hapus',onConfirm:()=>this.submit()})">
                        @csrf @method('DELETE')
                        <button type="submit"
                            class="p-1.5 text-red-600 hover:bg-red-50 rounded-lg transition" title="Hapus">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/></svg>
                        </button>
                    </form>
                </div>
            </div>

            {{-- Ketua Tim --}}
            <div class="border-t border-gray-100 pt-3">
                @if($t->ketua)
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 bg-[#002b6a] rounded-full flex items-center justify-center flex-shrink-0">
                        <span class="text-white text-xs font-bold">
                            {{ strtoupper(substr($t->ketua->nama, 0, 1)) }}
                        </span>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-900">{{ $t->ketua->nama }}</p>
                        <p class="text-xs text-gray-400">Ketua Tim</p>
                    </div>
                </div>
                @else
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 bg-gray-200 rounded-full flex items-center justify-center flex-shrink-0">
                        <svg class="w-3.5 h-3.5 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                    </div>
                    <div>
                        <p class="text-sm text-gray-400 italic">Belum ada ketua tim</p>
                        <a href="{{ route('admin.tim.edit', $t) }}"
                           class="text-xs text-blue-600 hover:underline">Assign sekarang →</a>
                    </div>
                </div>
                @endif
            </div>
        </div>
        @empty
        <div class="col-span-3 bg-white rounded-xl border border-gray-200 p-12 text-center text-gray-400">
            <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="currentColor" viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
            <p class="font-medium">Belum ada tim terdaftar</p>
            <p class="text-sm mt-1">Tambah tim kerja untuk memulai</p>
        </div>
        @endforelse
    </div>

</div>
@endsection