@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <div class="text-center">
        <h1 class="font-display text-2xl font-extrabold text-navy">Masuk ke Admin</h1>
        <p class="mt-1 text-sm text-muted">Gunakan akun admin untuk mengelola konten situs.</p>
    </div>

    {{-- Pesan sistem: keluar otomatis karena tidak aktif (status) dan penguncian setelah terlalu banyak percobaan (lockout). --}}
    @if (session('status'))
        <p role="status" class="mt-6 border-l-4 border-navy bg-navy-tint px-4 py-3 text-sm text-ink">{{ session('status') }}</p>
    @endif
    @error('lockout')
        <div x-data="{ open: true }" x-init="setTimeout(() => open = false, 10000)" x-show="open" role="alert"
             class="mt-6 flex items-start justify-between gap-4 border-l-4 border-brand bg-red-50 px-4 py-3 text-sm text-brand-dark">
            <p>{{ $message }}</p>
            <button type="button" @click="open = false" class="font-bold leading-none" aria-label="Tutup pesan">&times;</button>
        </div>
    @enderror

    <form method="POST" action="{{ route('login') }}" class="mt-7 space-y-5">
        @csrf
        <x-ui.input name="email" type="email" label="Email" :value="old('email')" required autofocus autocomplete="username" />
        <x-ui.input name="password" type="password" label="Kata sandi" required autocomplete="current-password" />

        <x-ui.button type="submit" class="w-full">Masuk</x-ui.button>
    </form>
@endsection
