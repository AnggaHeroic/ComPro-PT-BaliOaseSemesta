@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    {{-- Pita sambutan bergaya hero situs publik. --}}
    <section class="relative isolate overflow-hidden bg-gradient-to-br from-[#0e1d63] via-navy to-navy-dark p-6 text-white sm:p-8">
        <div class="pattern-grid absolute inset-0 -z-10 [mask-image:linear-gradient(to_left,black,transparent_80%)]" aria-hidden="true"></div>
        <div class="absolute -right-24 -top-24 -z-10 size-72 rounded-full bg-[#3a5cc4]/30 blur-3xl" aria-hidden="true"></div>
        <div class="absolute inset-x-0 bottom-0 h-0.5 bg-brand" aria-hidden="true"></div>
        <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
            <div class="border-l-4 border-brand-bright pl-5">
                <p class="text-sm font-bold uppercase tracking-widest text-brand-bright">Dashboard</p>
                <h1 class="mt-2 font-display text-2xl font-black sm:text-3xl">Selamat datang, {{ auth()->user()->name }}</h1>
                <p class="mt-2 max-w-xl text-white/75">Ringkasan konten situs {{ config('company.name') }} dan perubahan terakhir.</p>
            </div>
            <x-ui.button :href="route('home')" variant="outline-light" target="_blank" rel="noopener">
                Lihat situs <x-ui.icon name="external" class="size-4" />
            </x-ui.button>
        </div>
    </section>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($stats as $stat)
            <x-admin.stat-card :label="$stat['label']" :value="$stat['value']" :icon="$stat['icon']" :href="$stat['href']" :hint="$stat['hint']" />
        @endforeach
    </div>

    {{-- Pintasan: aksi tambah cepat dan akses langsung ke isi tiap halaman publik. --}}
    <section class="border border-navy/10 bg-white" aria-labelledby="pintasan">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-navy/10 px-5 py-4">
            <h2 id="pintasan" class="font-display text-base font-bold text-navy">Pintasan</h2>
            <p class="text-xs text-muted">Langsung ke pekerjaan yang paling sering dilakukan.</p>
        </div>

        <div class="grid gap-px bg-navy/10 lg:grid-cols-3">
            @foreach ($shortcuts['create'] as $item)
                <a href="{{ $item['href'] }}" class="group flex items-center gap-4 bg-white px-5 py-4 transition-colors hover:bg-navy-tint">
                    <span class="grid size-11 shrink-0 place-items-center bg-brand text-white transition-colors group-hover:bg-brand-dark">
                        <x-ui.icon :name="$item['icon']" class="size-5" />
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="block text-sm font-bold text-navy">{{ $item['label'] }}</span>
                        <span class="block truncate text-xs text-muted">{{ $item['hint'] }}</span>
                    </span>
                    <x-ui.icon name="plus" class="size-4 shrink-0 text-navy/30 transition-colors group-hover:text-brand" />
                </a>
            @endforeach
        </div>

        <div class="border-t border-navy/10 px-5 pb-1 pt-4">
            <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-muted">Ubah isi halaman</p>
        </div>
        <div class="grid gap-px border-t border-navy/10 bg-navy/10 sm:grid-cols-2 lg:grid-cols-5">
            @foreach ($shortcuts['pages'] as $item)
                <a href="{{ $item['href'] }}" class="group flex flex-col bg-white p-5 transition-colors hover:bg-navy-tint">
                    <span class="flex items-center justify-between">
                        <span class="grid size-10 place-items-center rounded-full bg-navy-tint text-navy transition-colors group-hover:bg-navy group-hover:text-white">
                            <x-ui.icon :name="$item['icon']" class="size-5" />
                        </span>
                        <x-ui.icon name="arrow-right" class="size-4 text-navy/30 transition-all group-hover:translate-x-1 group-hover:text-brand" />
                    </span>
                    <span class="mt-4 text-sm font-bold text-navy">{{ $item['label'] }}</span>
                    <span class="mt-1 line-clamp-3 text-xs leading-5 text-muted">{{ $item['hint'] }}</span>
                </a>
            @endforeach
        </div>
    </section>

    <div class="grid gap-6 lg:grid-cols-5">
        <section class="min-w-0 border border-navy/10 bg-white lg:col-span-3">
            <div class="flex items-center justify-between border-b border-navy/10 px-5 py-4">
                <h2 class="font-display text-base font-bold text-navy">Aktivitas usaha terbaru</h2>
                <a href="{{ route('admin.activities.index') }}" class="text-sm font-semibold text-brand hover:text-brand-dark">Kelola aktivitas</a>
            </div>
            @forelse ($latest_activities as $activity)
                <div class="flex items-center gap-4 border-b border-navy/10 px-5 py-3 last:border-b-0">
                    <img src="{{ $activity->image_url }}" alt="" class="size-14 shrink-0 border border-navy/10 object-cover">
                    <div class="min-w-0 flex-1">
                        <p class="truncate font-semibold text-navy">{{ $activity->name }}</p>
                        <p class="truncate text-xs text-muted">{{ $activity->category?->name ?? 'Tanpa kategori' }} &middot; diperbarui {{ \App\Helpers\DateHelper::local($activity->updated_at)->translatedFormat('d M Y') }}</p>
                    </div>
                    <x-ui.badge :variant="$activity->is_published ? 'success' : 'warning'" class="hidden sm:inline-flex">{{ $activity->is_published ? 'Terbit' : 'Draft' }}</x-ui.badge>
                    <a href="{{ route('admin.activities.edit', $activity) }}" class="text-sm font-semibold text-navy hover:text-brand">Ubah</a>
                </div>
            @empty
                <div class="px-5 py-10 text-center">
                    <p class="text-muted">Belum ada aktivitas usaha.</p>
                    <x-ui.button :href="route('admin.activities.create')" class="mt-4">Tambah Aktivitas</x-ui.button>
                </div>
            @endforelse
        </section>

        <section class="min-w-0 border border-navy/10 bg-white lg:col-span-2">
            <div class="flex items-center justify-between border-b border-navy/10 px-5 py-4">
                <h2 class="font-display text-base font-bold text-navy">Aktivitas terbaru</h2>
                <a href="{{ route('admin.activity-logs.index') }}" class="text-sm font-semibold text-brand hover:text-brand-dark">Semua</a>
            </div>
            @forelse ($latest_logs as $log)
                @php([$main] = $log->detailLines())
                <div class="flex items-start gap-3 border-b border-navy/10 px-5 py-3 text-sm last:border-b-0">
                    <span class="mt-0.5 inline-flex w-16 shrink-0 justify-center px-2 py-0.5 text-[11px] font-bold uppercase tracking-wider {{ $log->actionClass() }}">{{ $log->actionLabel() }}</span>
                    <div class="min-w-0">
                        <p class="truncate text-ink" title="{{ $main }}">{{ $main }}</p>
                        <p class="mt-0.5 text-xs text-muted">{{ $log->user?->name ?? 'Sistem' }} &middot; {{ \App\Helpers\DateHelper::local($log->created_at)->diffForHumans() }}</p>
                    </div>
                </div>
            @empty
                <p class="px-5 py-10 text-center text-muted">Belum ada aktivitas tercatat.</p>
            @endforelse
        </section>
    </div>

@endsection
