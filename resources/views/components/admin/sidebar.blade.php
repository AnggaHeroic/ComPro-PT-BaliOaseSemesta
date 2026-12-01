{{-- Props: tidak ada. Sidebar navigasi admin dengan menu berkelompok: Utama, Konten, Isi Halaman, Sistem (desktop tetap, mobile bar atas + panel geser lewat Alpine). --}}
@php
    $groups = [
        'Utama' => [
            ['label' => 'Dashboard', 'icon' => 'dashboard', 'href' => route('admin.dashboard'), 'active' => request()->routeIs('admin.dashboard')],
        ],
        'Konten' => [
            ['label' => 'Kategori Layanan', 'icon' => 'layers', 'href' => route('admin.categories.index'), 'active' => request()->routeIs('admin.categories.*')],
            ['label' => 'Aktivitas Usaha', 'icon' => 'briefcase', 'href' => route('admin.activities.index'), 'active' => request()->routeIs('admin.activities.*')],
            ['label' => 'Galeri', 'icon' => 'image', 'href' => route('admin.galleries.index'), 'active' => request()->routeIs('admin.galleries.*')],
        ],
        // Urutan mengikuti navbar situs; "Umum" adalah data bersama (identitas, kontak, CTA, footer) yang dipakai banyak halaman.
        'Isi Halaman' => [
            ['label' => 'Beranda', 'icon' => 'home', 'href' => route('admin.pages.edit', 'home'), 'active' => request()->is('admin/pages/home')],
            ['label' => 'Tentang Kami', 'icon' => 'building', 'href' => route('admin.pages.edit', 'about'), 'active' => request()->is('admin/pages/about')],
            ['label' => 'Layanan & Jasa', 'icon' => 'briefcase', 'href' => route('admin.pages.edit', 'services'), 'active' => request()->is('admin/pages/services')],
            ['label' => 'Kontak', 'icon' => 'phone', 'href' => route('admin.pages.edit', 'contact'), 'active' => request()->is('admin/pages/contact')],
            ['label' => 'Umum', 'icon' => 'settings', 'href' => route('admin.pages.edit', 'general'), 'active' => request()->is('admin/pages/general')],
        ],
        'Sistem' => [
            ['label' => 'Riwayat Aktivitas', 'icon' => 'history', 'href' => route('admin.activity-logs.index'), 'active' => request()->routeIs('admin.activity-logs.*')],
        ],
    ];
@endphp
<div x-data="{ open: false }" @keydown.escape.window="open = false" x-effect="document.body.classList.toggle('max-lg:overflow-hidden', open)">
    {{-- Bar atas khusus mobile. --}}
    <header class="fixed inset-x-0 top-0 z-40 flex h-14 items-center justify-between border-b-2 border-brand bg-navy-dark px-4 text-white lg:hidden">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 font-display text-sm font-extrabold uppercase tracking-wide">
            <x-ui.application-logo size="size-8" class="rounded-full bg-white p-0.5" />
            Admin
        </a>
        <button type="button" @click="open = true" class="p-2" aria-label="Buka menu admin">
            <x-ui.icon name="menu" class="size-6" />
        </button>
    </header>

    <div x-show="open" x-cloak @click="open = false" class="fixed inset-0 z-40 bg-navy-dark/70 backdrop-blur-[2px] lg:hidden" aria-hidden="true"></div>

    <aside :class="open ? 'translate-x-0' : '-translate-x-full'"
           class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col overflow-hidden bg-navy-dark text-white transition-transform duration-300 lg:translate-x-0"
           aria-label="Navigasi admin">
        <div class="pattern-grid pointer-events-none absolute inset-0 [mask-image:linear-gradient(to_bottom,black,transparent_55%)]" aria-hidden="true"></div>
        <div class="absolute inset-x-0 top-0 h-0.5 bg-brand" aria-hidden="true"></div>

        <div class="relative flex items-center justify-between px-5 pb-5 pt-7">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <x-ui.application-logo size="size-10" class="rounded-full bg-white p-0.5" />
                <span class="leading-tight">
                    <span class="block font-display text-sm font-extrabold uppercase tracking-wide">Bali Oase <span class="text-brand-bright">Semesta</span></span>
                    <span class="block text-xs font-semibold uppercase tracking-widest text-white/50">Panel Admin</span>
                </span>
            </a>
            <button type="button" @click="open = false" class="p-1 text-white/70 hover:text-white lg:hidden" aria-label="Tutup menu admin">
                <x-ui.icon name="close" class="size-5" />
            </button>
        </div>

        <nav class="scrollbar-dark relative flex-1 overflow-y-auto overscroll-contain px-3 pb-4" aria-label="Menu admin">
            @foreach ($groups as $title => $items)
                <p class="{{ $loop->first ? '' : 'mt-6 ' }}mb-2 px-3 text-[11px] font-bold uppercase tracking-[0.25em] text-brand-bright">{{ $title }}</p>
                <div class="space-y-0.5">
                    @foreach ($items as $item)
                        <a href="{{ $item['href'] }}" @if ($item['active']) aria-current="page" @endif
                           class="group flex items-center gap-3 border-l-4 border-transparent px-3 py-2.5 text-sm font-semibold text-white/70 transition-colors hover:bg-white/5 hover:text-white aria-[current=page]:border-brand-bright aria-[current=page]:bg-white/[0.06] aria-[current=page]:text-white">
                            <x-ui.icon :name="$item['icon']" class="size-5 group-aria-[current=page]:text-brand-bright" />
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </div>
            @endforeach
        </nav>

        <div class="relative space-y-3 border-t border-white/10 p-5 text-sm">
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="flex items-center gap-2 text-white/70 transition-colors hover:text-white">
                <x-ui.icon name="external" class="size-4" /> Lihat situs
            </a>
            <div class="flex items-center gap-3">
                <span class="grid size-9 shrink-0 place-items-center rounded-full bg-white/10 font-display text-sm font-bold uppercase" aria-hidden="true">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
                <span class="min-w-0 leading-tight">
                    <span class="block truncate text-sm font-semibold">{{ auth()->user()->name }}</span>
                    <span class="block truncate text-xs text-white/50">{{ auth()->user()->email }}</span>
                </span>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center gap-2 font-semibold text-brand-bright transition-colors hover:text-white">
                    <x-ui.icon name="logout" class="size-4" /> Keluar
                </button>
            </form>
        </div>
    </aside>
</div>
