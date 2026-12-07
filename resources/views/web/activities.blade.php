@extends('layouts.public')


@section('title', $active ? $active['name'].' — Layanan & Jasa' : 'Layanan & Jasa')
@section('description', ($active['description'] ?? null) ?: $content('seo_description'))
@section('share_image', $content->image('hero_image'))
@section('nav', 'transparent')

@section('content')
    <div{{ $content->mark('hero') }}>
        <x-web.hero variant="services" :eyebrow="$content('hero_eyebrow')" :image="$content->image('hero_image')">
            <x-slot:title>{{ $content->rich('hero_title', 'text-brand-bright') }}</x-slot:title>
            {{ $content('hero_description') }}
            <x-slot:actions>
                <x-ui.button href="#daftar-aktivitas">
                    {{ $content('hero_button') }}
                    <x-ui.icon name="chevron-down" class="size-4" />
                </x-ui.button>
            </x-slot:actions>
        </x-web.hero>
    </div>

    <section{{ $content->mark('list') }} class="bg-surface py-16 sm:py-20" @if ($sidebar) x-data="activityFilter(@js($filter))" @popstate.window="restore()" @endif>
        <div class="container-site">
            {{-- Pembuka daftar aktivitas: berganti mengikuti kategori terpilih (diumumkan ke pembaca layar lewat aria-live). --}}
            <div class="mx-auto mb-10 max-w-2xl text-center sm:mb-12" aria-live="polite">
                <div @if ($sidebar) x-show="category === null" @endif @if ($active) style="display: none" @endif>
                    <span class="text-xs font-bold uppercase tracking-[0.18em] text-brand">{{ $content('list_eyebrow') }}</span>
                    <h2 class="mt-4 text-3xl font-extrabold leading-tight tracking-tight text-navy sm:text-4xl">{{ $content->rich('list_title') }}</h2>
                    <p class="mt-4 text-base leading-relaxed text-muted">{{ $content('list_description') }}</p>
                </div>
                @if ($sidebar)
                    <div x-show="category !== null" @unless ($active) style="display: none" @endunless>
                        <span class="text-xs font-bold uppercase tracking-[0.18em] text-brand">Kategori Usaha</span>
                        <h2 class="mt-4 text-3xl font-extrabold leading-tight tracking-tight text-navy sm:text-4xl" x-text="category ? category.name : ''">{{ $active['name'] ?? '' }}</h2>
                        <p class="mt-4 text-base leading-relaxed text-muted" x-text="category ? `${category.count} aktivitas usaha ${company} dalam kategori ini.` : ''">{{ $active ? count($active['items']).' aktivitas usaha '.$company['name'].' dalam kategori ini.' : '' }}</p>
                        <p class="mt-3 text-base leading-relaxed text-muted" x-show="category && category.description" x-text="category ? category.description : ''" @unless (! empty($active['description'])) style="display: none" @endunless>{{ $active['description'] ?? '' }}</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Sidebar kategori (bila diaktifkan) menempel ke tepi kiri layar dan sticky selama daftar masih terlihat;
             kartu di kanan. Seluruh kartu dirender dan disaring di sisi klien tanpa muat ulang (activityFilter).
             Tanpa sidebar: kartu memenuhi kontainer, tiga kolom dengan kartu terakhir di tengah. --}}
        <div id="daftar-aktivitas" @class(['scroll-mt-28', 'lg:grid lg:grid-cols-[17rem_minmax(0,1fr)] xl:grid-cols-[22rem_minmax(0,1fr)]' => $sidebar])>
            @if ($sidebar)
                <x-web.category-sidebar :categories="$categories" :active="$active" :total="$total" />
            @endif

            <div @class(['px-5 lg:px-10' => $sidebar, 'container-site' => ! $sidebar])>
                <ol @class([
                    'mx-auto grid max-w-[68rem] gap-5 sm:grid-cols-2 xl:grid-cols-3' => $sidebar,
                    'mx-auto grid max-w-[68rem] gap-5 md:grid-cols-2 lg:grid-cols-6' => ! $sidebar,
                ])>
                    @foreach ($items as $item)
                        <x-web.activity-card
                            :title="$item['title']"
                            :href="route('activities.show', $item['slug'])"
                            :image="$item['image']"
                            :category="$item['category_name']"
                            :summary="$item['summary']"
                            x-show="matches('{{ $item['category'] }}')"
                            :style="$item['hidden'] ? 'display: none' : null"
                            :class="$sidebar ? '' : ($loop->last ? 'md:col-span-2 lg:col-span-2 lg:col-start-3' : 'lg:col-span-2')" />
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    <x-web.cta :company="$company" :general="$general" />
@endsection
