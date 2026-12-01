<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">

    <title>@hasSection('title')@yield('title') — @endif Admin {{ config('app.name') }}</title>

    <x-ui.favicon />
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

{{-- Layout panel admin (CMS). Konten halaman lewat @section('content'). --}}
<body class="min-h-screen bg-surface">
    <x-admin.sidebar />

    <div class="lg:pl-64">
        <main class="mx-auto max-w-6xl space-y-6 px-5 pb-12 pt-20 lg:px-10 lg:pt-10">
            <x-ui.flash-message />

            @yield('content')
        </main>
    </div>

    <x-ui.confirm-dialog />
    <x-admin.unsaved-guard />
    <x-admin.idle-guard />
</body>
</html>
