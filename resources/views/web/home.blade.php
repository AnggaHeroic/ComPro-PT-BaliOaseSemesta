@extends('layouts.public')

@section('description', $content('seo_description'))
@section('share_image', $content->image('hero_image'))
@section('schema')
    <x-web.organization-schema />
@endsection
@section('nav', 'transparent')

@section('content')
    <div{{ $content->mark('hero') }}>
        <x-web.hero variant="full" :eyebrow="$content('hero_eyebrow')" :image="$content->image('hero_image')">
            <x-slot:title>{{ $content->rich('hero_title', 'text-brand-bright') }}</x-slot:title>
            {{ $content('hero_description') }}
            <x-slot:actions>
                <x-ui.button :href="route('activities')">{{ $content('hero_button_primary') }}</x-ui.button>
                <x-ui.button :href="route('contact')" variant="outline-light">{{ $content('hero_button_secondary') }}</x-ui.button>
            </x-slot:actions>
        </x-web.hero>
    </div>

    {{-- Pengantar perusahaan --}}
    <section{{ $content->mark('about') }} class="relative isolate overflow-hidden bg-surface">
        {{-- Aksen ringan: cahaya oranye lembut dan pola titik yang memudar ke kiri. --}}
        <div class="absolute -right-24 top-1/2 -z-10 size-[30rem] -translate-y-1/2 rounded-full bg-brand-bright/10 blur-3xl" aria-hidden="true"></div>
        <div class="pattern-dots absolute inset-y-0 right-0 -z-10 w-full lg:w-3/5 [mask-image:linear-gradient(to_left,black,transparent_85%)]" aria-hidden="true"></div>
        <div class="container-site py-24 lg:py-32">
            <div class="grid items-center gap-14 lg:grid-cols-12 lg:gap-12">
                <div class="lg:col-span-8">
                    <span class="text-xs font-bold uppercase tracking-[0.18em] text-brand">{{ $content('about_eyebrow') }}</span>

                    <h2 class="mt-5 text-4xl font-extrabold leading-[1.08] tracking-tight text-navy sm:text-5xl">{{ $content->rich('about_title') }}</h2>

                    <p class="mt-7 max-w-2xl text-base leading-8 text-muted sm:text-lg">
                        {{ $content('about_description') }}
                    </p>

                    <div class="mt-9">
                        <x-ui.button :href="route('about')">
                            {{ $content('about_button') }}
                            <x-ui.icon name="arrow-right" class="size-4" />
                        </x-ui.button>
                    </div>
                </div>

                {{-- Kartu ringkasan: jumlah bidang usaha (dihitung dari data). --}}
                <div class="relative flex flex-col overflow-hidden border border-navy/15 bg-white/60 p-8 shadow-sm backdrop-blur-sm sm:p-10 lg:col-span-4">
                    <span class="text-xs font-bold uppercase tracking-[0.18em] text-muted">{{ $content('about_stat_label') }}</span>
                    <span class="mt-4 font-display text-8xl font-extrabold leading-none tracking-tight text-brand">{{ str_pad(count($company['activities']), 2, '0', STR_PAD_LEFT) }}</span>
                    <span class="mt-6 border-t border-navy/15 pt-6 text-sm leading-6 text-muted">{{ $content('about_stat_description') }}</span>
                    <span class="absolute inset-x-0 bottom-0 h-0.5 bg-brand" aria-hidden="true"></span>
                </div>
            </div>
        </div>
    </section>

    {{-- Bidang usaha --}}
    <section id="layanan-jasa"{{ $content->mark('services') }} class="scroll-mt-24 overflow-hidden">
        {{-- Judul: latar navy --}}
        <div class="relative isolate overflow-hidden bg-gradient-to-br from-[#0e1d63] via-navy to-navy-dark py-16 lg:py-20">
            {{-- Aksen pendukung: kotak tipis bertumpuk (sudut tajam, selaras dengan tombol dan kartu) di kedua sisi, dan strip tipis di dasar. --}}
            <svg class="absolute -left-48 top-1/2 -z-10 size-[26rem] -translate-y-1/2 sm:-left-40 sm:size-[36rem]" viewBox="0 0 400 400" fill="none" stroke="white" stroke-width="1" aria-hidden="true">
                <rect x="140" y="140" width="120" height="120" stroke-opacity=".14"/>
                <rect x="95" y="95" width="210" height="210" stroke-opacity=".12"/>
                <rect x="50" y="50" width="300" height="300" stroke="#ff3535" stroke-opacity=".4"/>
                <rect x="5" y="5" width="390" height="390" stroke-opacity=".08"/>
            </svg>
            <svg class="absolute -right-48 top-1/2 -z-10 size-[26rem] -translate-y-1/2 sm:-right-40 sm:size-[36rem]" viewBox="0 0 400 400" fill="none" stroke="white" stroke-width="1" aria-hidden="true">
                <rect x="140" y="140" width="120" height="120" stroke-opacity=".14"/>
                <rect x="95" y="95" width="210" height="210" stroke="#ff3535" stroke-opacity=".4"/>
                <rect x="50" y="50" width="300" height="300" stroke-opacity=".12"/>
                <rect x="5" y="5" width="390" height="390" stroke-opacity=".08"/>
            </svg>
            <div class="absolute inset-x-0 bottom-0 h-0.5 bg-brand" aria-hidden="true"></div>

            <div class="container-site text-center">
                <span class="text-xs font-bold uppercase tracking-[0.18em] text-brand-bright">{{ $content('services_eyebrow') }}</span>
                <h2 class="mx-auto mt-6 max-w-3xl text-4xl font-bold leading-[1.05] tracking-tight text-white sm:text-5xl lg:text-6xl">{{ $content->rich('services_title', 'text-brand-bright') }}</h2>
                <div class="mt-8">
                    <x-ui.button :href="route('activities')">
                        {{ $content('services_button') }}
                        <x-ui.icon name="arrow-right" class="size-4" />
                    </x-ui.button>
                </div>
            </div>
        </div>

        {{-- Carousel selebar layar (tanpa padding kontainer), latar putih --}}
        <div class="bg-white py-14 lg:py-16">
            <x-web.activity-carousel :activities="$activities" />
        </div>
    </section>

    {{-- Ajakan menghubungi (variasi kartu): teksnya dari Isi Halaman > Umum. --}}
    <x-web.cta :company="$company" :general="$general" variant="card" />
@endsection
