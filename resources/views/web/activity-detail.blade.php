@extends('layouts.public')

@section('title', $title.' — Layanan & Jasa')
@section('description', $description)
@section('share_image', $image)
@section('nav', 'transparent')

@section('content')
    <x-web.hero variant="detail" :title="$title" :image="$image">
        {{ $description }}
        {{-- Jejak halaman di atas judul. --}}
        <x-slot:breadcrumb>
            <nav aria-label="Jejak halaman">
                <ol class="flex flex-wrap items-center gap-x-2 gap-y-1 text-xs font-semibold uppercase tracking-wider text-white/70">
                    <li><a href="{{ route('home') }}" class="transition-colors hover:text-white">Beranda</a></li>
                    <li aria-hidden="true">/</li>
                    <li><a href="{{ route('activities') }}" class="transition-colors hover:text-white">{{ $company['nav']['activities'] }}</a></li>
                    @if ($category)
                        <li aria-hidden="true">/</li>
                        <li><a href="{{ route('activities.category', $category['slug']) }}" class="transition-colors hover:text-white">{{ $category['name'] }}</a></li>
                    @endif
                </ol>
            </nav>
        </x-slot:breadcrumb>
    </x-web.hero>

    <section class="bg-surface py-12 sm:py-16">
        <div class="container-site grid gap-10 lg:grid-cols-12 lg:gap-12">
            <article class="lg:col-span-8">
                {{-- Foto PLACEHOLDER sementara (Picsum/Unsplash, bebas pakai). Ganti dengan foto resmi perusahaan bila tersedia. --}}
                <div class="relative aspect-[16/9] overflow-hidden bg-navy" aria-hidden="true">
                    <img src="{{ $image }}" alt="" width="1200" height="675" loading="lazy" referrerpolicy="no-referrer" class="size-full object-cover">
                    <div class="absolute inset-x-0 bottom-0 h-1/3 bg-gradient-to-t from-navy-dark/60 to-transparent"></div>
                    <div class="absolute left-0 top-0 h-1 w-24 bg-brand"></div>
                    <div class="absolute right-6 top-6 size-8 border-r-2 border-t-2 border-white/80"></div>
                </div>

                <div class="border border-t-0 border-navy/10 bg-white px-6 pb-8 sm:px-10 sm:pb-10">
                    {{-- Ikon bulat menumpang di sambungan foto dan panel, seperti kartu pada daftar aktivitas. --}}
                    <span class="relative z-10 -mt-8 flex size-16 items-center justify-center rounded-full bg-navy text-white ring-4 ring-white" aria-hidden="true">
                        <x-web.service-icon :name="$icon" :image="$icon_image" accent="stroke-brand-bright" class="size-9 text-white" />
                    </span>

                    {{-- Ringkasan: dua kotak ringkas, bukan tabel. Tanpa kategori, kotak aktivitas memenuhi lebar. --}}
                    <dl class="mt-6 grid gap-3 sm:grid-cols-2">
                        <div @class(['border border-navy/10 bg-surface px-4 py-3', 'sm:col-span-2' => ! $category])>
                            <dt class="text-[11px] font-semibold uppercase tracking-[0.14em] text-brand">Aktivitas Usaha</dt>
                            <dd class="mt-1 font-semibold leading-snug text-navy">{{ $title }}</dd>
                        </div>
                        @if ($category)
                            <div class="border border-navy/10 bg-surface px-4 py-3">
                                <dt class="text-[11px] font-semibold uppercase tracking-[0.14em] text-brand">Kategori Usaha</dt>
                                <dd class="mt-1 font-semibold leading-snug text-navy"><a href="{{ route('activities.category', $category['slug']) }}#daftar-aktivitas" class="transition-colors hover:text-brand">{{ $category['name'] }}</a></dd>
                            </div>
                        @endif
                    </dl>

                    <h2 class="mt-10 text-xs font-bold uppercase tracking-[0.18em] text-brand">Deskripsi Kegiatan Usaha</h2>
                    @if ($description !== '')
                        <p class="mt-4 text-base leading-8 text-muted sm:text-lg">{{ $description }}</p>
                    @endif
                    @foreach ($paragraphs as $paragraph)
                        <p class="mt-4 text-base leading-8 text-muted sm:text-lg">{{ $paragraph }}</p>
                    @endforeach
                </div>

                {{-- Seluruh aktivitas usaha sebagai baris bernomor; yang sedang dibuka ditandai. --}}
                <div class="mt-12 lg:mt-16">
                    <h2 id="judul-aktivitas-lain" class="font-display text-xl font-black text-navy sm:text-2xl">Seluruh Aktivitas Usaha</h2>
                    <ol class="mt-6 divide-y divide-navy/10 border-y border-navy/10 bg-white" aria-labelledby="judul-aktivitas-lain">
                        @foreach ($all as $item)
                            <li>
                                <a href="{{ route('activities.show', $item['slug']) }}" @if ($item['current']) aria-current="page" @endif
                                   @class([
                                       'group flex items-center gap-4 px-4 py-4 transition-colors sm:gap-5 sm:px-6',
                                       'bg-surface shadow-[inset_3px_0_0_var(--color-brand)]' => $item['current'],
                                       'hover:bg-surface' => ! $item['current'],
                                   ])>
                                    <span class="font-display text-sm font-black text-brand">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                    <span @class(['min-w-0 flex-1 text-sm leading-6 transition-colors sm:text-base', 'font-bold text-brand' => $item['current'], 'font-semibold text-navy group-hover:text-brand' => ! $item['current']])>{{ $item['title'] }}</span>
                                    <x-ui.icon name="arrow-right" class="size-4 shrink-0 text-navy/40 transition group-hover:translate-x-1 group-hover:text-brand" />
                                </a>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </article>

            {{-- Sidebar: kartu ajakan dan kartu kategori. Menempel saat scroll di desktop. --}}
            <aside class="space-y-6 lg:col-span-4 lg:sticky lg:top-28 lg:self-start" aria-label="Tindak lanjut">
                <div class="border border-t-4 border-navy/10 border-t-brand bg-white p-6 shadow-sm shadow-navy/5">
                    <h2 class="font-display text-xl font-black leading-snug text-navy">Tertarik dengan aktivitas ini?</h2>
                    <p class="mt-3 text-sm leading-7 text-muted">Hubungi kami untuk informasi lebih lanjut tentang kegiatan usaha ini.</p>
                    <div class="mt-6 flex flex-col gap-3">
                        <x-ui.button :href="route('contact', ['perihal' => $title])" class="w-full">
                            Tanyakan Aktivitas Ini
                            <x-ui.icon name="arrow-right" class="size-4" />
                        </x-ui.button>
                        <x-ui.button :href="$back_url" variant="outline" class="w-full">
                            <x-ui.icon name="arrow-right" class="size-4 rotate-180" />
                            Kembali ke Daftar
                        </x-ui.button>
                    </div>
                </div>

                @if ($category)
                    <a href="{{ route('activities.category', $category['slug']) }}#daftar-aktivitas" class="group block border border-navy/10 bg-surface p-6 transition-colors hover:border-brand/40">
                        <span class="flex items-center gap-3">
                            <x-web.service-icon :name="$icon" :image="$icon_image" accent="stroke-brand" class="size-10 text-navy" />
                            <span class="text-[11px] font-semibold uppercase tracking-[0.14em] text-muted">Kategori</span>
                        </span>
                        <span class="mt-4 block font-display text-base font-bold leading-snug text-navy">{{ $category['name'] }}</span>
                        <span class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-brand">
                            Lihat semua kategori
                            <x-ui.icon name="arrow-right" class="size-4 transition-transform group-hover:translate-x-1" />
                        </span>
                    </a>
                @endif
            </aside>
        </div>

        {{-- Navigasi sebelumnya / berikutnya --}}
        <div class="container-site mt-12">
            <nav class="grid border border-navy/10 bg-white sm:grid-cols-2 sm:divide-x sm:divide-navy/10" aria-label="Navigasi aktivitas">
                @foreach ([['item' => $previous, 'label' => 'Sebelumnya', 'next' => false], ['item' => $next, 'label' => 'Berikutnya', 'next' => true]] as $nav)
                    @if ($nav['item'])
                        <a href="{{ route('activities.show', $nav['item']['slug']) }}"
                           @class(['group flex items-center gap-4 p-6 transition-colors hover:bg-navy hover:text-white sm:p-8', 'flex-row-reverse text-right' => $nav['next'], 'border-t border-navy/10 sm:border-t-0' => $nav['next']])>
                            <x-ui.icon name="arrow-right" @class(['size-5 shrink-0 text-brand transition-transform duration-200', 'rotate-180 group-hover:-translate-x-1' => ! $nav['next'], 'group-hover:translate-x-1' => $nav['next']]) />
                            <span class="min-w-0">
                                <span class="block text-xs font-bold uppercase tracking-[0.18em] text-brand">{{ $nav['label'] }}</span>
                                <span class="mt-1 block text-sm font-semibold leading-6 text-navy group-hover:text-white">{{ $nav['item']['title'] }}</span>
                            </span>
                        </a>
                    @else
                        <div class="hidden sm:block" aria-hidden="true"></div>
                    @endif
                @endforeach
            </nav>
        </div>
    </section>

    {{-- Galeri dokumentasi: paginasi per $gallery_per_page foto dengan tombol panah (Alpine); klik foto membuka lightbox.
         Pola yang sama dengan halaman detail layanan PT. Putra Maju Sukses. Foto masih placeholder. --}}
    @if (count($gallery))
        <section class="bg-white" aria-labelledby="judul-dokumentasi">
            <div class="container-site py-16 sm:py-20"
                 x-data="{
                     currentPage: 0,
                     pages: {{ (int) ceil(count($gallery) / $gallery_per_page) }},
                     nextPage() { if (this.currentPage < this.pages - 1) this.currentPage++ },
                     previousPage() { if (this.currentPage > 0) this.currentPage-- },
                 }">
                <div class="flex flex-col gap-6 border-b border-navy/10 pb-6 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-[0.18em] text-brand">Dokumentasi</span>
                        <h2 id="judul-dokumentasi" class="mt-3 text-3xl font-extrabold leading-tight tracking-tight text-navy sm:text-4xl">
                            Galeri <span class="text-brand">Kegiatan Usaha</span>
                        </h2>
                    </div>

                    <div x-show="pages > 1" x-cloak class="flex items-center gap-3">
                        <span class="text-xs font-bold tracking-[0.15em] text-muted" aria-live="polite">
                            <span x-text="currentPage + 1"></span> / <span x-text="pages"></span>
                        </span>
                        <button type="button" @click="previousPage()" :disabled="currentPage === 0" aria-label="Dokumentasi sebelumnya"
                                class="inline-flex size-11 items-center justify-center border border-navy/20 text-navy transition-colors hover:border-navy hover:bg-navy hover:text-white disabled:pointer-events-none disabled:opacity-30">
                            <x-ui.icon name="arrow-left" class="size-5" />
                        </button>
                        <button type="button" @click="nextPage()" :disabled="currentPage === pages - 1" aria-label="Dokumentasi berikutnya"
                                class="inline-flex size-11 items-center justify-center border border-navy/20 text-navy transition-colors hover:border-navy hover:bg-navy hover:text-white disabled:pointer-events-none disabled:opacity-30">
                            <x-ui.icon name="arrow-right" class="size-5" />
                        </button>
                    </div>
                </div>

                <div class="mt-8">
                    @foreach (array_chunk($gallery, $gallery_per_page, true) as $pageIndex => $pageImages)
                        <div @if ($pageIndex > 0) x-show="currentPage === {{ $pageIndex }}" x-cloak @else x-show="currentPage === 0" @endif
                             class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                            @foreach ($pageImages as $globalIndex => $imageUrl)
                                <button type="button"
                                        @click="$dispatch('documentation-open', { index: {{ $globalIndex }} })"
                                        aria-label="Lihat dokumentasi {{ $globalIndex + 1 }}"
                                        class="group relative aspect-[4/3] overflow-hidden bg-navy-tint text-left focus:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2">
                                    <img src="{{ $imageUrl }}" alt="Dokumentasi {{ $globalIndex + 1 }}" width="1200" height="800" loading="lazy" referrerpolicy="no-referrer"
                                         class="size-full object-cover transition-transform duration-500 group-hover:scale-105">
                                    <span class="absolute inset-0 flex items-center justify-center bg-navy-dark/0 transition-colors duration-300 group-hover:bg-navy-dark/40">
                                        <span class="flex size-11 scale-90 items-center justify-center text-white opacity-0 transition-all duration-300 group-hover:scale-100 group-hover:opacity-100">
                                            <x-ui.icon name="zoom-in" class="size-9 drop-shadow" />
                                        </span>
                                    </span>
                                    <span class="absolute inset-x-0 bottom-0 h-0.5 origin-left scale-x-0 bg-brand transition-transform duration-500 group-hover:scale-x-100" aria-hidden="true"></span>
                                </button>
                            @endforeach
                        </div>
                    @endforeach
                </div>

                <x-web.img-lightbox :images="$gallery" />
            </div>
        </section>
    @endif

    <x-web.cta :company="$company" :general="$general" />
@endsection
