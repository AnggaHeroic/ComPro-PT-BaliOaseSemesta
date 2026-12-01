{{-- Props: company (array dari CompanyService), general (PageContentSet halaman Umum), variant (card|banner). Ajakan menghubungi dengan teks dari menu Isi Halaman > Umum.
     card  : panel terbagi, kiri navy (ajakan), kanan putih (data kontak); dipakai di Beranda.
     banner: pita navy selebar layar dengan aksen miring; dipakai di Tentang Kami, Layanan & Jasa, dan detail aktivitas. --}}
@props(['company', 'general', 'variant' => 'banner'])
@if ($variant === 'card')
    <section class="bg-surface">
        <div class="container-site py-16 lg:py-20">
            <div class="mx-auto max-w-6xl overflow-hidden border border-navy/15 bg-white shadow-sm shadow-navy/5">
                <div class="grid lg:grid-cols-12">
                    <div class="relative isolate overflow-hidden bg-gradient-to-br from-[#0e1d63] via-navy to-navy-dark p-8 sm:p-10 lg:col-span-7 lg:p-12">
                        {{-- Aksen: kotak tipis saling tumpang tindih dengan ukuran bervariasi. --}}
                        <svg class="absolute -bottom-24 -right-24 -z-10 size-[22rem]" viewBox="0 0 400 400" fill="none" stroke="#ff3535" stroke-width="1" aria-hidden="true">
                            <rect x="150" y="130" width="190" height="190" stroke-opacity=".45"/>
                            <rect x="90" y="40" width="150" height="150" stroke-opacity=".3"/>
                            <rect x="30" y="110" width="130" height="130" stroke-opacity=".22"/>
                            <rect x="205" y="60" width="80" height="80" stroke-opacity=".3"/>
                        </svg>
                        <div class="absolute inset-x-0 bottom-0 h-0.5 bg-brand lg:inset-x-auto lg:inset-y-0 lg:left-0 lg:h-auto lg:w-1" aria-hidden="true"></div>

                        <span class="text-xs font-bold uppercase tracking-[0.18em] text-brand-bright">{{ $general('cta_card_eyebrow') }}</span>
                        <h2 class="mt-5 max-w-xl text-4xl font-bold leading-[1.08] tracking-tight text-white sm:text-5xl">{{ $general->rich('cta_card_title', 'text-brand-bright') }}</h2>
                        <p class="mt-5 max-w-md text-sm leading-7 text-white/75 sm:text-base">{{ $general('cta_card_description') }}</p>
                        <div class="mt-8">
                            <x-ui.button :href="route('contact')">
                                {{ $general('cta_card_button') }}
                                <x-ui.icon name="arrow-right" class="size-4" />
                            </x-ui.button>
                        </div>
                    </div>

                    <div class="p-8 sm:p-10 lg:col-span-5 lg:p-12">
                        <span class="text-xs font-bold uppercase tracking-[0.18em] text-navy">Informasi Kontak</span>

                        <div class="mt-6 space-y-3">
                            <a href="tel:{{ $company['phone_href'] }}" class="group flex items-center gap-4 border border-navy/10 p-4 transition-colors hover:border-brand/40">
                                <span class="flex size-11 shrink-0 items-center justify-center bg-navy text-white transition-colors group-hover:bg-brand">
                                    <x-ui.icon name="phone" class="size-5" />
                                </span>
                                <span class="min-w-0">
                                    <span class="block text-[11px] font-semibold uppercase tracking-[0.14em] text-muted">Telepon</span>
                                    <span class="mt-0.5 block text-sm font-semibold text-navy">{{ $company['phone'] }}</span>
                                </span>
                            </a>
                            <a href="mailto:{{ $company['email'] }}" class="group flex items-center gap-4 border border-navy/10 p-4 transition-colors hover:border-brand/40">
                                <span class="flex size-11 shrink-0 items-center justify-center bg-navy text-white transition-colors group-hover:bg-brand">
                                    <x-ui.icon name="mail" class="size-5" />
                                </span>
                                <span class="min-w-0">
                                    <span class="block text-[11px] font-semibold uppercase tracking-[0.14em] text-muted">Email</span>
                                    <span class="mt-0.5 block break-all text-sm font-semibold text-navy">{{ $company['email'] }}</span>
                                </span>
                            </a>
                            <a href="{{ $company['maps_url'] }}" target="_blank" rel="noopener noreferrer" class="group flex gap-4 border border-navy/10 p-4 transition-colors hover:border-brand/40">
                                <span class="flex size-11 shrink-0 items-center justify-center bg-navy text-white transition-colors group-hover:bg-brand">
                                    <x-ui.icon name="map-pin" class="size-5" />
                                </span>
                                <span class="min-w-0">
                                    <span class="block text-[11px] font-semibold uppercase tracking-[0.14em] text-muted">Alamat <span class="sr-only">(buka di Google Maps, tab baru)</span></span>
                                    <span class="mt-0.5 block text-sm leading-6 text-navy">{{ $company['address'] }}</span>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@else
    <section class="relative isolate overflow-hidden bg-gradient-to-br from-[#0e1d63] via-navy to-navy-dark text-white">
        <div class="absolute inset-y-0 right-0 -z-10 hidden w-1/3 bg-[#3a5cc4]/20 [clip-path:polygon(30%_0,100%_0,100%_100%,0_100%)] lg:block" aria-hidden="true"></div>
        <div class="absolute inset-y-0 right-0 -z-10 hidden w-1/4 bg-gradient-to-b from-brand/70 to-brand/10 [clip-path:polygon(34%_0,100%_0,100%_100%,0_100%)] lg:block" aria-hidden="true"></div>

        <div class="container-site grid items-center gap-10 py-16 lg:grid-cols-12 lg:py-20">
            <div class="lg:col-span-7">
                <span class="text-xs font-bold uppercase tracking-[0.18em] text-brand-bright">{{ $general('cta_banner_eyebrow') }}</span>
                <div class="mt-5">
                    <h2 class="max-w-2xl text-3xl font-extrabold leading-[1.1] tracking-tight sm:text-4xl xl:text-5xl">{{ $general->rich('cta_banner_title', 'text-brand-bright') }}</h2>
                    <p class="mt-5 max-w-xl text-sm leading-7 text-white/75 sm:text-base">{{ $general('cta_banner_description') }}</p>
                </div>
            </div>

            <div class="lg:col-span-5 lg:pl-10 xl:pl-16">
                <x-ui.button :href="route('contact')">
                    {{ $general('cta_banner_button') }}
                    <x-ui.icon name="arrow-right" class="size-4" />
                </x-ui.button>

                <ul class="mt-8 space-y-4 border-t border-white/15 pt-6 text-sm">
                    <li>
                        <a href="tel:{{ $company['phone_href'] }}" class="group inline-flex items-center gap-3 text-white/85 transition-colors hover:text-white">
                            <x-ui.icon name="phone" class="size-5 text-brand-bright" />
                            <span>{{ $company['phone'] }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="mailto:{{ $company['email'] }}" class="group inline-flex items-center gap-3 break-all text-white/85 transition-colors hover:text-white">
                            <x-ui.icon name="mail" class="size-5 shrink-0 text-brand-bright" />
                            <span>{{ $company['email'] }}</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </section>
@endif
