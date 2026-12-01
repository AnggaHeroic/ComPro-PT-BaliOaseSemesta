{{-- Props: name (wajib; ikon antarmuka atau ikon aktivitas), accent (kelas stroke untuk detail merah ikon aktivitas) --}}
@props(['name', 'accent' => 'stroke-brand'])
@php
    // Satu komponen untuk semua ikon. Ikon antarmuka (viewBox 24) dan ikon aktivitas usaha (viewBox 48) dipisah di dua peta.
    // Ikon aktivitas: warna utama currentColor; detail merah memakai class stroke-brand yang diganti oleh $accent.
    $ui = [
        'arrow-right' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'settings' => '<path d="M4 7h10M18 7h2M4 17h2M10 17h10"/><circle cx="16" cy="7" r="2"/><circle cx="8" cy="17" r="2"/>',
        'warning' => '<path d="M12 4 2.5 20h19L12 4Z"/><path d="M12 10v4M12 17h.01"/>',
        'check' => '<path d="m5 12 5 5 9-10"/>',
        'upload' => '<path d="M12 16V4M7 9l5-5 5 5"/><path d="M4 16v3a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-3"/>',
        'calendar' => '<rect x="3" y="5" width="18" height="16"/><path d="M3 10h18M8 3v4M16 3v4"/>',
        'chevron-down' => '<path d="m6 9 6 6 6-6"/>',
        'chevron-right' => '<path d="m9 6 6 6-6 6"/>',
        'home' => '<path d="M3 11 12 3l9 8"/><path d="M5 10v10h5v-6h4v6h5V10"/>',
        'building' => '<rect x="5" y="3" width="14" height="18"/><path d="M9 7h2M13 7h2M9 11h2M13 11h2M9 15h2M13 15h2M10 21v-3h4v3"/>',
        'layers' => '<path d="m12 3 9 5-9 5-9-5 9-5Z"/><path d="m3 12 9 5 9-5"/><path d="m3 16 9 5 9-5"/>',
        'arrow-left' => '<path d="M19 12H5M11 6l-6 6 6 6"/>',
        'close' => '<path d="M6 6l12 12M18 6 6 18"/>',
        'zoom-in' => '<circle cx="11" cy="11" r="6.5"/><path d="m20 20-4.2-4.2M11 8v6M8 11h6"/>',
        'zoom-out' => '<circle cx="11" cy="11" r="6.5"/><path d="m20 20-4.2-4.2M8 11h6"/>',
        'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
        'phone' => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2Z"/>',
        'trash' => '<path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/>',
        'chevron-up' => '<path d="m6 15 6-6 6 6"/>',
        'grip' => '<path d="M9 6h.01M15 6h.01M9 12h.01M15 12h.01M9 18h.01M15 18h.01" stroke-width="3"/>',
        'dashboard' => '<rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/>',
        'image' => '<rect x="3" y="4" width="18" height="16"/><circle cx="9" cy="10" r="2"/><path d="m3 17 5-4 4 3 3-2 6 4"/>',
        'history' => '<path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5M12 7v5l3 2"/>',
        'logout' => '<path d="M9 4H5v16h4M16 8l4 4-4 4M20 12H9"/>',
        'external' => '<path d="M14 4h6v6M20 4l-9 9M18 14v6H4V6h6"/>',
        'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'pencil' => '<path d="m4 20 1-5L16 4l4 4L9 19l-5 1Z"/><path d="m14 6 4 4"/>',
        'briefcase' => '<rect x="3" y="7" width="18" height="13"/><path d="M9 7V4h6v3M3 13h18"/>',
        'tag' => '<path d="M3 12V4h8l10 10-8 8L3 12Z"/><circle cx="7.5" cy="8.5" r="1.2"/>',
        'map-pin' => '<path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.5"/>',
    ];
    $art = [
        // Sewa guna usaha: kunci
        'rental' => '<circle cx="17" cy="31" r="7"/><circle cx="17" cy="31" r="2" class="stroke-brand"/><path d="M22 26 38 10"/><path d="m33 15 5 5"/><path d="m37 11 4 4" class="stroke-brand"/>',
        // Reproduksi media rekaman film dan video: rol film
        'film' => '<rect x="6" y="11" width="36" height="26" rx="2"/><path d="M12 11v26M36 11v26"/><path d="M6 18h6M6 24h6M6 30h6M36 18h6M36 24h6M36 30h6"/><path d="m21 18 9 6-9 6z" class="stroke-brand"/>',
        // Perdagangan besar alat tulis dan gambar: pensil dan penggaris
        'stationery' => '<path d="M8 40l3-10L32 9a3 3 0 0 1 4 0l3 3a3 3 0 0 1 0 4L18 37z"/><path d="m28 13 7 7"/><path d="m11 30 7 7"/><rect x="22" y="31" width="20" height="9" rx="1" class="stroke-brand"/><path d="M27 31v4M32 31v5M37 31v4" class="stroke-brand"/>',
        // Perdagangan besar barang percetakan dan penerbitan: printer
        'printing' => '<rect x="8" y="19" width="32" height="14" rx="2"/><path d="M15 19V9h18v10"/><path d="M20 14h8" class="stroke-brand"/><path d="M15 33v7h18v-7"/><path d="M33 25h2"/>',
        // Portal web dan platform digital: jendela peramban dan globe
        'web' => '<rect x="6" y="9" width="36" height="30" rx="2"/><path d="M6 17h36"/><path d="M11 13h.01M15 13h.01M19 13h.01"/><circle cx="24" cy="28" r="7" class="stroke-brand"/><path d="M17 28h14M24 21c-3 3-3 11 0 14M24 21c3 3 3 11 0 14" class="stroke-brand"/>',
        // Penerbitan buku: buku terbuka
        'book' => '<path d="M24 14c-4-3-10-4-17-3v26c7-1 13 0 17 3 4-3 10-4 17-3V11c-7-1-13 0-17 3z"/><path d="M24 14v26"/><path d="M12 19c3 0 6 .5 8 1.5M12 25c3 0 6 .5 8 1.5" class="stroke-brand"/>',
        // Penasihat investasi: diagram batang
        'advisory' => '<path d="M8 8v32h34"/><rect x="14" y="26" width="6" height="14"/><rect x="24" y="18" width="6" height="22"/><rect x="34" y="10" width="6" height="30" class="stroke-brand"/>',
    ];
@endphp
@if (isset($ui[$name]))
    <svg {{ $attributes->class('shrink-0') }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $ui[$name] !!}</svg>
@else
    <svg {{ $attributes->class('shrink-0') }} viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! str_replace('stroke-brand', $accent, $art[$name] ?? '') !!}</svg>
@endif
