@extends('layouts.public')


@section('title', 'Kontak')
@section('description', $content('seo_description'))
@section('share_image', $content->image('hero_image'))
@section('nav', 'transparent')

{{-- Susunan mengikuti halaman kontak proyek Baliyoni Saguna: hero, informasi kontak + formulir, lalu peta. Hanya data yang dikonfirmasi (config/company.php). --}}
@section('content')
    <div{{ $content->mark('hero') }}>
    <x-web.hero :eyebrow="$content('hero_eyebrow')" :image="$content->image('hero_image')">
        <x-slot:title>{{ $content->rich('hero_title', 'text-brand-bright') }}</x-slot:title>
        {{ $content('hero_description') }}
        <x-slot:actions>
            <x-ui.button href="#informasi-kontak">
                {{ $content('hero_button_form') }}
                <x-ui.icon name="chevron-down" class="size-4" />
            </x-ui.button>
            <x-ui.button href="#lokasi" variant="outline-light">
                <x-ui.icon name="map-pin" class="size-4" />
                {{ $content('hero_button_map') }}
            </x-ui.button>
        </x-slot:actions>
        {{-- Ilustrasi dekoratif: amplop garis tipis berlapis (tumpukan surat) dengan lipatan merah; lencana ikon telepon dan surat menimpa pojok kanan bawah. Tanpa informasi. --}}
        <x-slot:aside>
            <div class="hidden pr-6 lg:block" aria-hidden="true">
                <svg class="ml-auto h-auto w-full max-w-[34rem] translate-x-6 overflow-visible xl:translate-x-12 2xl:translate-x-20 min-[1800px]:translate-x-28" viewBox="0 0 480 360" fill="none">
                    <rect x="120" y="20" width="360" height="220" stroke="#fff" stroke-opacity=".07"/>
                    <rect x="90" y="50" width="360" height="220" stroke="#fff" stroke-opacity=".12"/>
                    <rect x="60" y="80" width="360" height="220" stroke="#fff" stroke-opacity=".3" fill="#fff" fill-opacity=".03"/>
                    <path d="M60 300 190 180M420 300 290 180" stroke="#fff" stroke-opacity=".16"/>
                    <path d="M60 80 240 210 420 80" stroke="#ff3535" stroke-opacity=".85" stroke-width="1.5"/>
                    <circle cx="424" cy="300" r="50" stroke="#fff" stroke-opacity=".35"/>
                    <circle cx="424" cy="300" r="40" fill="#d42a2a"/>
                    <g transform="translate(406 282) scale(1.5)" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2Z"/>
                    </g>
                    <circle cx="470" cy="254" r="26" fill="#0a1650" stroke="#fff" stroke-opacity=".7"/>
                    <g transform="translate(458 242)" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="5" width="18" height="14" rx="2"/>
                        <path d="m3 7 9 6 9-6"/>
                    </g>
                </svg>
            </div>
        </x-slot:aside>
    </x-web.hero>
    </div>

    {{-- Informasi kontak di kiri, formulir di kanan. --}}
    <section id="informasi-kontak"{{ $content->mark('info') }} class="scroll-mt-24 bg-white py-16 sm:py-20 lg:py-28" aria-labelledby="judul-informasi">
        <div class="container-site grid gap-14 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-5">
                <span class="text-xs font-bold uppercase tracking-[0.18em] text-brand">{{ $content('info_eyebrow') }}</span>
                <h2 id="judul-informasi" class="mt-5 text-3xl font-extrabold leading-[1.1] tracking-tight text-navy sm:text-4xl">{{ $content->rich('info_title') }}</h2>
                <ul class="mt-8 divide-y divide-navy/10 border-y border-navy/10">
                    <x-web.contact-card icon="phone" title="Telepon" :value="$company['phone']" :href="'tel:'.$company['phone_href']" />
                    <x-web.contact-card icon="mail" title="Email" :value="$company['email']" :href="'mailto:'.$company['email']" />
                    <x-web.contact-card icon="map-pin" title="Alamat" :value="$company['address']" :href="$company['maps_url']" external />
                </ul>
            </div>
            <div class="lg:col-span-7">
                <x-web.contact-form :to="$company['email']" :subject="$subject" />
            </div>
        </div>
    </section>

    {{-- Peta lokasi: peta tertanam dari alamat yang terkonfirmasi, dengan tautan ke Google Maps. --}}
    <section id="lokasi"{{ $content->mark('location') }} class="scroll-mt-24 bg-surface py-16 sm:py-20 lg:py-24" aria-labelledby="judul-lokasi">
        <div class="container-site">
            <div class="mx-auto max-w-2xl text-center">
                <span class="text-xs font-bold uppercase tracking-[0.18em] text-brand">{{ $content('location_eyebrow') }}</span>
                <h2 id="judul-lokasi" class="mt-5 text-3xl font-extrabold leading-[1.1] tracking-tight text-navy sm:text-4xl">{{ $content->rich('location_title') }}</h2>
            </div>
            <div class="mt-10 overflow-hidden border border-navy/10 bg-white shadow-sm shadow-navy/5 sm:mt-12">
                <iframe src="{{ $company['maps_embed_url'] }}" title="Lokasi {{ $company['name'] }}" loading="lazy" allowfullscreen referrerpolicy="no-referrer-when-downgrade"
                        class="aspect-[4/3] w-full lg:aspect-[16/7]"></iframe>
            </div>
            <div class="mt-6 text-center">
                <a href="{{ $company['maps_url'] }}" target="_blank" rel="noopener" class="group inline-flex items-center gap-2 text-sm font-semibold text-navy transition-colors hover:text-brand">
                    {{ $content('location_link') }}
                    <x-ui.icon name="arrow-right" class="size-4 transition-transform group-hover:translate-x-1" />
                </a>
            </div>
        </div>
    </section>
@endsection
