{{-- Props: variant (full|services|profile|plain|detail), eyebrow, title (wajib), actions (slot), aside (slot), image (URL; varian full, services, profile, plain, dan detail), breadcrumb (slot, varian detail) --}}
@props(['variant' => 'plain', 'eyebrow' => null, 'title', 'actions' => null, 'aside' => null, 'image' => null, 'breadcrumb' => null])
{{--
    Satu komponen untuk semua hero.
      full    : memenuhi layar, foto latar (Beranda); mendukung slot `actions` untuk tombol.
      services: memenuhi layar, rata tengah: foto (prop `image`) di bawah lapisan navy merata, kisi halus yang memudar dari tengah, label berapit garis, judul, paragraf, tombol (`actions`) di tengah, pendar biru di belakang judul, bingkai sudut tipis di sekeliling teks, dan hamparan sarang lebah di dasar yang memudar ke atas (gugusan tujuh: yang tengah merah) (halaman Layanan & Jasa; butuh @section('nav', 'transparent')).
      profile : memenuhi layar seperti varian full: foto di latar kiri yang memudar halus ke navy di kanan, kisi halus, panel miring tipis, dan garis kotak bertumpuk di kanan; teks di kiri dengan garis aksen merah, slot `aside` (emblem) di kanan  (halaman Tentang Kami; butuh @section('nav', 'transparent')).
      plain   : memenuhi layar seperti hero lain, murni pembuka. Dengan `image`: foto di sisi kiri (desktop) bertepi ">" dengan garis merah, titik halus dan pendar biru di sisi kanan; di mobile foto memenuhi hero. Tanpa `image`: titik halus, pendar biru, dan garis vertikal tipis bertanda merah. Judul satu baris (truncate), teks setengah lebar, slot `aside` (ilustrasi dekoratif, tampil mulai lg) mengisi sisanya; `actions` untuk tombol (halaman Kontak; butuh @section('nav', 'transparent')).
      detail  : ringkas (tinggi mengikuti isi), bersih: foto aktivitas (prop `image`) hanya sebagai latar yang digelapkan navy merata; slot `breadcrumb` di atas judul, lalu judul dan paragraf pengantar, strip merah di dasar (detail aktivitas; butuh @section('nav', 'transparent')).
    Slot: `title` (boleh berisi markup), slot utama = paragraf pengantar, `actions` = tombol (opsional), `aside` = elemen kanan (varian profile dan plain).
    Varian full dan split membutuhkan @section('nav', 'transparent') agar navbar menyatu dengan hero.
--}}
@php
    $photo = $variant === 'full';
    $s = [
        'full' => [
            'image' => 'https://picsum.photos/id/1076/1920/1080',
            'top' => 'h-44',
            'container' => 'py-28 sm:py-32',
            'title' => 'mt-4 text-4xl font-extrabold leading-tight sm:text-5xl lg:whitespace-nowrap xl:text-[3.5rem]',
            'text' => 'mt-6 max-w-2xl text-lg leading-relaxed text-white/80',
        ],
        'services' => [
            'container' => 'pb-44 pt-28 sm:pb-52 sm:pt-32',
            'title' => 'mt-6 text-4xl font-black leading-[1.05] tracking-tight sm:text-5xl lg:text-6xl xl:text-7xl',
            'text' => 'mt-7 max-w-2xl text-base leading-relaxed text-white/80 sm:text-lg',
        ],
        'plain' => [
            'container' => 'py-28 sm:py-32',
            'title' => 'mt-5 truncate text-3xl font-black leading-tight tracking-tight sm:text-5xl lg:text-[2.75rem] xl:text-5xl 2xl:text-6xl',
            'text' => 'mt-6 max-w-md text-base leading-relaxed text-white/80 sm:text-lg',
        ],
        'profile' => [
            'container' => 'py-28 sm:py-32',
            'title' => 'mt-5 text-4xl font-black leading-[1.05] tracking-tight sm:text-5xl',
            'text' => 'mt-6 max-w-xl text-base leading-relaxed text-white/80 sm:text-lg',
        ],
        'detail' => [
            'container' => 'pb-14 pt-36 sm:pb-16 lg:pb-20',
            'title' => 'mt-4 max-w-2xl text-3xl font-extrabold leading-[1.15] tracking-tight sm:text-4xl lg:text-[2.5rem]',
            'text' => 'mt-6 max-w-2xl text-base leading-relaxed text-white/80 sm:text-lg',
        ],
    ][$variant];
@endphp
@if ($variant === 'detail')
    <section class="relative isolate flex items-center overflow-hidden bg-navy text-white">
        {{-- Foto aktivitas hanya sebagai tekstur latar: digelapkan navy merata agar teks terbaca; gelap di atas untuk navbar transparan. --}}
        <img src="{{ $image }}" alt="" class="absolute inset-0 -z-30 size-full object-cover" fetchpriority="high" referrerpolicy="no-referrer">
        <div class="absolute inset-0 -z-30 bg-gradient-to-r from-navy-dark/95 via-navy/90 to-navy/75" aria-hidden="true"></div>
        <div class="absolute inset-x-0 top-0 -z-20 h-36 bg-gradient-to-b from-navy-dark/80 to-transparent" aria-hidden="true"></div>
        <div class="absolute inset-x-0 bottom-0 h-0.5 bg-brand" aria-hidden="true"></div>

        <div class="container-site {{ $s['container'] }}">
            @if ($breadcrumb)
                <div class="mb-6">{{ $breadcrumb }}</div>
            @endif
            @if ($eyebrow)
                <p class="text-sm font-bold uppercase tracking-widest text-brand-bright">{{ $eyebrow }}</p>
            @endif
            <h1 class="{{ $s['title'] }}">{{ $title }}</h1>
            @if (trim($slot))
                <p class="{{ $s['text'] }}">{{ $slot }}</p>
            @endif
        </div>
    </section>
@elseif ($variant === 'services')
    <section class="relative isolate flex min-h-[max(100vh,100dvh)] items-center overflow-hidden bg-navy text-white">
        {{-- Foto PLACEHOLDER sementara (Picsum/Unsplash, bebas pakai). Ganti dengan foto resmi perusahaan bila tersedia. --}}
        <img src="{{ $image }}" alt="" class="absolute inset-0 -z-30 size-full object-cover" fetchpriority="high" referrerpolicy="no-referrer">
        {{-- Lapisan navy merata agar teks di tengah terbaca; gelap di atas untuk navbar transparan dan di dasar untuk baris heksagon. --}}
        <div class="absolute inset-0 -z-30 bg-gradient-to-b from-navy/80 via-navy/80 to-navy-dark/95" aria-hidden="true"></div>
        <div class="absolute inset-x-0 top-0 -z-20 h-36 bg-gradient-to-b from-navy-dark/80 to-transparent" aria-hidden="true"></div>
        {{-- Pendar biru lembut di belakang judul untuk kedalaman. --}}
        <div class="absolute left-1/2 top-[44%] -z-20 size-[34rem] -translate-x-1/2 -translate-y-1/2 rounded-full bg-[#3a5cc4]/25 blur-3xl sm:size-[48rem]" aria-hidden="true"></div>
        {{-- Kisi halus yang memudar dari tengah ke tepi. --}}
        <div class="pattern-grid absolute inset-0 -z-20 [mask-image:radial-gradient(ellipse_at_center,black,transparent_75%)]" aria-hidden="true"></div>
        {{-- Aksen: hamparan sarang lebah di dasar hero, memudar ke atas dan terpotong tepi bawah. Heksagon tengah merah, dikelilingi enam tetangga yang lebih terang: gugusan tujuh, satu per bidang usaha. --}}
        <svg class="absolute bottom-0 left-1/2 -z-10 h-auto w-[56rem] max-w-none -translate-x-1/2 translate-y-[24%] [mask-image:linear-gradient(to_top,black_12%,transparent_92%)]" viewBox="-60 -240 744 300" fill="none" aria-hidden="true">
            <defs>
                <polygon id="hex-bidang" points="0,-56 48.5,-28 48.5,28 0,56 -48.5,28 -48.5,-28"/>
            </defs>
            <g fill="#060e38" fill-opacity=".45" stroke="#fff" stroke-opacity=".2">
                <use href="#hex-bidang" x="0" y="0"/>
                <use href="#hex-bidang" x="103.9" y="0"/>
                <use href="#hex-bidang" x="519.5" y="0"/>
                <use href="#hex-bidang" x="623.4" y="0"/>
                <use href="#hex-bidang" x="52" y="-90"/>
                <use href="#hex-bidang" x="155.9" y="-90"/>
                <use href="#hex-bidang" x="467.5" y="-90"/>
                <use href="#hex-bidang" x="571.5" y="-90"/>
                <use href="#hex-bidang" x="0" y="-180"/>
                <use href="#hex-bidang" x="103.9" y="-180"/>
                <use href="#hex-bidang" x="207.8" y="-180"/>
                <use href="#hex-bidang" x="311.7" y="-180"/>
                <use href="#hex-bidang" x="415.6" y="-180"/>
                <use href="#hex-bidang" x="519.5" y="-180"/>
                <use href="#hex-bidang" x="623.4" y="-180"/>
            </g>
            <g fill="#fff" fill-opacity=".07" stroke="#fff" stroke-opacity=".5">
                <use href="#hex-bidang" x="207.8" y="0"/>
                <use href="#hex-bidang" x="415.6" y="0"/>
                <use href="#hex-bidang" x="259.8" y="-90"/>
                <use href="#hex-bidang" x="363.6" y="-90"/>
            </g>
            <use href="#hex-bidang" x="311.7" y="0" fill="#ff3535" fill-opacity=".25" stroke="#ff3535" stroke-opacity=".95"/>
        </svg>
        <div class="absolute inset-x-0 bottom-0 h-0.5 bg-brand" aria-hidden="true"></div>

        <div class="container-site {{ $s['container'] }}">
            <div class="relative mx-auto flex max-w-5xl flex-col items-center px-2 text-center sm:px-12 sm:py-10">
                {{-- Bingkai sudut tipis di sekeliling blok teks (desktop). --}}
                <span class="absolute left-0 top-0 hidden size-7 border-l border-t border-white/40 sm:block" aria-hidden="true"></span>
                <span class="absolute right-0 top-0 hidden size-7 border-r border-t border-white/40 sm:block" aria-hidden="true"></span>
                <span class="absolute bottom-0 left-0 hidden size-7 border-b border-l border-white/40 sm:block" aria-hidden="true"></span>
                <span class="absolute bottom-0 right-0 hidden size-7 border-b border-r border-white/40 sm:block" aria-hidden="true"></span>
                @if ($eyebrow)
                    <p class="flex items-center gap-4 text-sm font-bold uppercase tracking-widest text-brand-bright">
                        <span class="h-px w-8 bg-brand-bright sm:w-12" aria-hidden="true"></span>
                        {{ $eyebrow }}
                        <span class="h-px w-8 bg-brand-bright sm:w-12" aria-hidden="true"></span>
                    </p>
                @endif
                <h1 class="{{ $s['title'] }}">{{ $title }}</h1>
                @if (trim($slot))
                    <p class="{{ $s['text'] }}">{{ $slot }}</p>
                @endif
                @if ($actions)
                    <div class="mt-10 flex flex-col items-center gap-3 sm:flex-row">{{ $actions }}</div>
                @endif
            </div>
        </div>
    </section>
@elseif ($variant === 'profile')
    <section class="relative isolate flex min-h-[max(100vh,100dvh)] items-center overflow-hidden bg-gradient-to-br from-[#0e1d63] via-navy to-navy-dark text-white">
        {{-- Foto PLACEHOLDER sementara (Picsum/Unsplash, bebas pakai). Ganti dengan foto resmi perusahaan bila tersedia.
             Mobile: memenuhi lebar. Desktop: 68% lebar dari kiri, memudar ke kanan lewat mask. Lapisan navy di atasnya menjaga teks terbaca. --}}
        <div class="absolute inset-y-0 left-0 -z-30 w-full lg:w-[68%] lg:[mask-image:linear-gradient(to_right,black_50%,transparent)]" aria-hidden="true">
            <img src="{{ $image ?? 'https://picsum.photos/id/1031/1600/1000' }}" alt="" class="size-full object-cover" fetchpriority="high" referrerpolicy="no-referrer">
            <div class="absolute inset-0 bg-gradient-to-r from-navy/90 via-navy/75 to-navy/55"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-navy/60 to-transparent"></div>
        </div>
        {{-- Latar dekoratif: kisi halus yang memudar ke kiri dan panel miring tipis di kanan (bahasa visual yang sama dengan hero Beranda). --}}
        <div class="pattern-grid absolute inset-y-0 right-0 -z-20 w-full [mask-image:linear-gradient(to_left,black,transparent_75%)]" aria-hidden="true"></div>
        <div class="absolute inset-y-0 right-0 -z-20 hidden w-[42%] bg-[#3a5cc4]/10 [clip-path:polygon(28%_0,100%_0,100%_100%,0_100%)] lg:block" aria-hidden="true"></div>
        {{-- Aksen: kotak tipis bertumpuk di kanan (sudut tajam, selaras dengan beranda) dan strip merah di dasar. --}}
        {{-- Mobile: kotak bertumpuk dipindah ke pojok kanan bawah (terlihat sebagian) dengan pendar biru, agar ruang kosong di bawah teks tidak hampa. --}}
        <div class="absolute -bottom-24 -right-28 -z-20 size-[24rem] rounded-full bg-[#3a5cc4]/30 blur-3xl lg:hidden" aria-hidden="true"></div>
        <svg class="absolute -bottom-20 -right-24 -z-10 size-[22rem] lg:-right-40 lg:bottom-auto lg:top-1/2 lg:size-[44rem] lg:-translate-y-1/2" viewBox="0 0 400 400" fill="none" stroke="white" stroke-width="1" aria-hidden="true">
            <rect x="140" y="140" width="120" height="120" stroke-opacity=".2"/>
            <rect x="95" y="95" width="210" height="210" stroke="#ff3535" stroke-opacity=".4"/>
            <rect x="50" y="50" width="300" height="300" stroke-opacity=".12"/>
            <rect x="5" y="5" width="390" height="390" stroke-opacity=".08"/>
        </svg>
        <div class="absolute inset-x-0 bottom-0 h-0.5 bg-brand" aria-hidden="true"></div>

        <div class="container-site {{ $s['container'] }}">
            <div class="grid items-center gap-14 lg:grid-cols-12">
                <div class="border-l-4 border-brand-bright pl-5 sm:pl-8 lg:col-span-7">
                    @if ($eyebrow)
                        <p class="text-sm font-bold uppercase tracking-widest text-brand-bright">{{ $eyebrow }}</p>
                    @endif
                    <h1 class="{{ $s['title'] }}">{{ $title }}</h1>
                    @if (trim($slot))
                        <p class="{{ $s['text'] }}">{{ $slot }}</p>
                    @endif
                </div>
                @if ($aside)
                    <div class="hidden justify-center lg:col-span-5 lg:flex" aria-hidden="true">{{ $aside }}</div>
                @endif
            </div>
        </div>
    </section>
@else
    <section class="relative isolate flex min-h-[max(100vh,100dvh)] items-center overflow-hidden bg-navy text-white">
        @if ($photo)
            {{-- Foto PLACEHOLDER sementara (Picsum/Unsplash, bebas pakai). Ganti dengan foto resmi perusahaan bila tersedia. --}}
            <img src="{{ $image ?? $s['image'] }}" alt="" class="absolute inset-0 -z-30 size-full object-cover" fetchpriority="high" referrerpolicy="no-referrer">
            {{-- Gradient navy di sisi kiri agar judul tetap terbaca. --}}
            <div class="absolute inset-0 -z-20 bg-gradient-to-r from-navy from-15% via-navy/85 via-50% to-navy/20" aria-hidden="true"></div>
            <div class="absolute inset-0 -z-20 bg-gradient-to-t from-navy/60 to-transparent" aria-hidden="true"></div>
            {{-- Gradient atas agar navbar transparan tetap terbaca di atas foto. --}}
            <div class="absolute inset-x-0 top-0 -z-20 bg-gradient-to-b from-navy/80 to-transparent {{ $s['top'] }}" aria-hidden="true"></div>
            {{-- Efek pendukung: kisi tipis yang memudar ke kiri (halus, selaras dengan halaman Tentang Kami). --}}
            <div class="pattern-grid absolute inset-0 -z-10 [mask-image:linear-gradient(to_left,black,transparent_70%)]" aria-hidden="true"></div>
        @else
            @if ($image)
                {{-- Foto PLACEHOLDER sementara (Picsum/Unsplash, bebas pakai). Ganti dengan foto resmi perusahaan bila tersedia.
                     Desktop: foto di sisi kiri dengan tepi berbentuk ">" (ujung di tengah, menunjuk ke ilustrasi di kanan) dan garis merah di tepinya.
                     Mobile/tablet: foto memenuhi hero di bawah lapisan navy. --}}
                <div class="absolute inset-0 -z-30 lg:[clip-path:polygon(0_0,46%_0,54%_50%,46%_100%,0_100%)]" aria-hidden="true">
                    <img src="{{ $image }}" alt="" class="size-full object-cover" fetchpriority="high" referrerpolicy="no-referrer">
                    <div class="absolute inset-0 bg-gradient-to-r from-navy/90 via-navy/80 to-navy/70"></div>
                    <div class="absolute inset-x-0 top-0 h-36 bg-gradient-to-b from-navy-dark/70 to-transparent"></div>
                </div>
                <svg class="absolute inset-0 -z-20 hidden size-full overflow-visible lg:block" viewBox="0 0 100 100" preserveAspectRatio="none" fill="none" aria-hidden="true">
                    <polyline points="46,0 54,50 46,100" stroke="#ff3535" stroke-width="3" stroke-linejoin="miter" vector-effect="non-scaling-stroke"/>
                    <polyline points="49,0 57,50 49,100" stroke="#fff" stroke-opacity=".22" vector-effect="non-scaling-stroke"/>
                </svg>
                {{-- Titik halus dan pendar biru di sisi kanan (di luar foto), tempat ilustrasi berada. --}}
                <div class="absolute inset-0 -z-20 [background-image:radial-gradient(rgb(255_255_255/0.2)_1.25px,transparent_1.5px)] [background-size:22px_22px] [mask-image:radial-gradient(ellipse_at_85%_85%,black,transparent_70%)] lg:[mask-image:radial-gradient(ellipse_at_78%_50%,black,transparent_65%)]" aria-hidden="true"></div>
                <div class="absolute -bottom-32 -right-32 -z-20 size-[22rem] rounded-full bg-[#3a5cc4]/30 blur-3xl lg:bottom-auto lg:top-1/2 lg:size-[36rem] lg:-translate-y-1/2 lg:bg-[#3a5cc4]/25" aria-hidden="true"></div>
            @else
                {{-- Titik halus yang memudar ke tepi, cahaya biru lembut di belakang judul, dan satu garis vertikal tipis bertanda merah di kiri (desktop). Ilustrasi kanan lewat slot aside. --}}
                <div class="absolute inset-0 -z-10 [background-image:radial-gradient(rgb(255_255_255/0.2)_1.25px,transparent_1.5px)] [background-size:22px_22px] [mask-image:radial-gradient(ellipse_at_30%_50%,black,transparent_75%)]" aria-hidden="true"></div>
                <div class="absolute -left-32 top-1/2 -z-10 size-[28rem] -translate-y-1/2 rounded-full bg-[#3a5cc4]/25 blur-3xl sm:size-[36rem]" aria-hidden="true"></div>
                <div class="absolute inset-y-0 left-16 -z-10 hidden w-px bg-gradient-to-b from-transparent via-brand-bright/60 to-transparent lg:block" aria-hidden="true"></div>
                <span class="absolute left-16 top-1/2 -z-10 -ml-0.5 hidden size-1.5 -translate-y-1/2 bg-brand-bright lg:block" aria-hidden="true"></span>
            @endif
        @endif
        {{-- Strip aksen di tepi bawah. --}}
        <div class="absolute inset-x-0 bottom-0 h-0.5 bg-brand" aria-hidden="true"></div>

        <div @class(['container-site', $s['container'], 'flex flex-col gap-12 lg:flex-row lg:items-center lg:gap-16' => $aside])>
            <div @class(['border-l-4 border-brand-bright pl-5 sm:pl-8', 'min-w-0 lg:w-1/2 lg:shrink-0' => $aside])>
                @if ($eyebrow)
                    <p class="text-sm font-bold uppercase tracking-widest text-brand-bright">{{ $eyebrow }}</p>
                @endif
                <h1 class="{{ $s['title'] }}">{{ $title }}</h1>
                @if (trim($slot))
                    <p class="{{ $s['text'] }}">{{ $slot }}</p>
                @endif
                @if ($actions)
                    <div class="mt-10 flex flex-col gap-3 sm:flex-row sm:flex-wrap">{{ $actions }}</div>
                @endif
            </div>
            @if ($aside)
                <div class="hidden min-w-0 lg:block lg:flex-1">{{ $aside }}</div>
            @endif
        </div>
    </section>
@endif
