<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">

    <title>@yield('title', 'Masuk') — {{ config('app.name') }}</title>

    <x-ui.favicon />
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

{{-- Layout halaman tamu (login): latar navy bergaya hero situs publik, kartu form di tengah. Konten kartu lewat @section('content'). --}}
<body class="relative isolate flex min-h-screen flex-col items-center justify-center overflow-hidden bg-gradient-to-br from-[#0e1d63] via-navy to-navy-dark px-5 py-10 text-white">
    <div class="pattern-grid absolute inset-0 -z-10 [mask-image:radial-gradient(ellipse_at_center,black,transparent_75%)]" aria-hidden="true"></div>
    <div class="absolute left-1/2 top-1/2 -z-10 size-[40rem] -translate-x-1/2 -translate-y-1/2 rounded-full bg-[#3a5cc4]/25 blur-3xl" aria-hidden="true"></div>
    <svg class="absolute -bottom-32 -right-32 -z-10 hidden size-[32rem] sm:block" viewBox="0 0 400 400" fill="none" stroke="white" aria-hidden="true">
        <rect x="140" y="140" width="120" height="120" stroke-opacity=".2"/>
        <rect x="95" y="95" width="210" height="210" stroke="#ff3535" stroke-opacity=".5"/>
        <rect x="50" y="50" width="300" height="300" stroke-opacity=".15"/>
        <rect x="5" y="5" width="390" height="390" stroke-opacity=".1"/>
    </svg>
    <svg class="absolute -left-32 -top-32 -z-10 hidden size-[26rem] sm:block" viewBox="0 0 400 400" fill="none" stroke="white" aria-hidden="true">
        <rect x="95" y="95" width="210" height="210" stroke-opacity=".12"/>
        <rect x="50" y="50" width="300" height="300" stroke-opacity=".1"/>
        <rect x="5" y="5" width="390" height="390" stroke-opacity=".07"/>
    </svg>
    <div class="absolute inset-x-0 bottom-0 h-0.5 bg-brand" aria-hidden="true"></div>

    <a href="{{ route('home') }}" class="mb-8 flex flex-col items-center gap-3 text-center" aria-label="Ke beranda situs">
        <x-ui.application-logo size="size-16" class="rounded-full bg-white p-0.5" />
        <span class="font-display text-sm font-extrabold uppercase tracking-widest">Bali Oase <span class="text-brand-bright">Semesta</span></span>
    </a>

    <div class="w-full max-w-md border-t-4 border-brand bg-white p-6 text-ink shadow-2xl shadow-navy-dark/50 sm:p-8">
        <x-ui.flash-message />

        @yield('content')
    </div>

    <a href="{{ route('home') }}" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-white/70 transition-colors hover:text-white">
        <x-ui.icon name="arrow-left" class="size-4" /> Kembali ke situs
    </a>
    <p class="mt-4 text-xs text-white/40">&copy; {{ date('Y') }} {{ config('company.name') }}</p>
</body>
</html>
