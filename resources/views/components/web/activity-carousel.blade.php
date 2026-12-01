{{-- Props: activities (array berisi title, slug, summary, category_name, image dari ActivityService::cards()), speed (detik per putaran) --}}
@props(['activities', 'speed' => 35])
<div data-carousel data-carousel-speed="{{ $speed }}" role="region" aria-roledescription="carousel" aria-label="Aktivitas usaha perusahaan" tabindex="-1">
    {{-- Jalur: bergeser pelan ke kiri secara berulang; berhenti saat kursor di atasnya, dan bisa digeser dengan scroll mouse. --}}
    <ol data-carousel-track class="no-scrollbar flex gap-4 overflow-x-auto" tabindex="0" aria-label="Daftar aktivitas, geser untuk melihat lainnya">
        @foreach ($activities as $activity)
            <li data-carousel-item class="shrink-0 basis-[280px] sm:basis-[340px] lg:basis-[380px]">
                {{-- Kartu foto penuh: foto menjadi latar, teks bertumpu pada gradasi navy dari bawah. Tanpa ikon; pembeda antarkartu adalah foto, kategori, dan judul. --}}
                <a href="{{ route('activities.show', $activity['slug']) }}" draggable="false" title="{{ $activity['title'] }}"
                   class="group relative isolate flex aspect-[4/5] w-full flex-col justify-end overflow-hidden bg-navy-dark focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">
                    {{-- Foto PLACEHOLDER sementara (Picsum/Unsplash, bebas pakai). Ganti dengan foto resmi perusahaan bila tersedia. --}}
                    <img src="{{ $activity['image'] }}" alt="" width="640" height="800" loading="lazy" draggable="false" referrerpolicy="no-referrer"
                         class="absolute inset-0 -z-20 size-full select-none object-cover transition-transform duration-700 group-hover:scale-105">
                    <div class="absolute inset-x-0 bottom-0 -z-10 h-4/5 bg-gradient-to-t from-navy-dark via-navy-dark/85 to-navy-dark/0" aria-hidden="true"></div>

                    {{-- Kategori terkunci di pojok kiri atas agar sejajar di semua kartu, berapa pun panjang judulnya. --}}
                    @if ($activity['category_name'])
                        <span class="absolute left-0 top-6 max-w-[calc(100%-1.5rem)] border-l-4 border-brand bg-navy-dark/90 py-1.5 pl-3 pr-4 text-[11px] font-bold uppercase leading-snug tracking-[0.14em] text-white">{{ $activity['category_name'] }}</span>
                    @endif

                    {{-- Judul maksimal 3 baris, ringkasan 2 baris (tinggi minimum dijaga) agar ringkasan selalu sejajar di dasar kartu. --}}
                    <div class="px-6 pb-7">
                        <h3 class="line-clamp-3 font-display text-lg font-bold leading-snug tracking-tight text-white sm:text-xl">{{ $activity['title'] }}</h3>
                        <p class="mt-3 line-clamp-2 min-h-[2lh] text-sm leading-6 text-white/75">{{ $activity['summary'] }}</p>
                    </div>

                    {{-- Garis merah di dasar kartu yang melebar saat hover. --}}
                    <div class="absolute inset-x-0 bottom-0 h-1 origin-left scale-x-0 bg-brand transition-transform duration-500 group-hover:scale-x-100" aria-hidden="true"></div>
                </a>
            </li>
        @endforeach
    </ol>

    {{-- Kontrol manual --}}
    <div class="mt-8 flex justify-center gap-2">
        <button type="button" data-carousel-prev aria-label="Aktivitas sebelumnya"
                class="inline-flex size-11 items-center justify-center border border-navy/25 bg-white text-navy transition-colors hover:bg-navy hover:text-white">
            <x-ui.icon name="arrow-right" class="size-5 rotate-180" />
        </button>
        <button type="button" data-carousel-next aria-label="Aktivitas berikutnya"
                class="inline-flex size-11 items-center justify-center border border-navy/25 bg-white text-navy transition-colors hover:bg-navy hover:text-white">
            <x-ui.icon name="arrow-right" class="size-5" />
        </button>
    </div>
</div>
