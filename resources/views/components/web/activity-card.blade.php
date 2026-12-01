{{-- Props: title, image (URL foto), href (wajib); category (nama kategori, opsional), summary (ringkasan, opsional). Kartu foto penuh yang sama dengan kartu carousel Beranda: foto sebagai latar, teks bertumpu pada gradasi navy dari bawah, tanpa ikon. --}}
@props(['title', 'image', 'href', 'category' => null, 'summary' => null])
<li {{ $attributes->class('group relative isolate overflow-hidden bg-navy-dark') }}>
    <a href="{{ $href }}" title="{{ $title }}" class="relative flex aspect-[4/5] w-full flex-col justify-end focus-visible:outline-2 focus-visible:-outline-offset-4 focus-visible:outline-brand">
        {{-- Foto PLACEHOLDER sementara (Picsum/Unsplash, bebas pakai). Ganti dengan foto resmi perusahaan bila tersedia. --}}
        <img src="{{ $image }}" alt="" width="640" height="800" loading="lazy" referrerpolicy="no-referrer" draggable="false"
             class="absolute inset-0 -z-20 size-full object-cover transition-transform duration-700 group-hover:scale-105">
        <div class="absolute inset-x-0 bottom-0 -z-10 h-4/5 bg-gradient-to-t from-navy-dark via-navy-dark/85 to-navy-dark/0" aria-hidden="true"></div>

        {{-- Kategori terkunci di pojok kiri atas agar sejajar di semua kartu, berapa pun panjang judulnya. --}}
        @if ($category)
            <span class="absolute left-0 top-6 max-w-[calc(100%-1.5rem)] border-l-4 border-brand bg-navy-dark/90 py-1.5 pl-3 pr-4 text-[11px] font-bold uppercase leading-snug tracking-[0.14em] text-white">{{ $category }}</span>
        @endif

        {{-- Judul maksimal 3 baris, ringkasan 2 baris (tinggi minimum dijaga) agar ringkasan selalu sejajar di dasar kartu. --}}
        <div class="px-6 pb-7">
            <h3 class="line-clamp-3 font-display text-lg font-bold leading-snug tracking-tight text-white sm:text-xl">{{ $title }}</h3>
            @if ($summary)
                <p class="mt-3 line-clamp-2 min-h-[2lh] text-sm leading-6 text-white/75">{{ $summary }}</p>
            @endif
        </div>

        <span class="sr-only">Lihat detail: {{ $title }}</span>

        {{-- Garis merah di dasar kartu yang melebar saat hover. --}}
        <div class="absolute inset-x-0 bottom-0 h-1 origin-left scale-x-0 bg-brand transition-transform duration-500 group-hover:scale-x-100" aria-hidden="true"></div>
    </a>
</li>
