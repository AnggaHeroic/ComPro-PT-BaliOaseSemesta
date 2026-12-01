{{-- Props: size (kelas ukuran Tailwind, default size-10). $logoUrl diisi View composer (AppServiceProvider) dari Isi Halaman > Umum. --}}
@props(['size' => 'size-10'])
<img src="{{ $logoUrl }}" alt="" width="40" height="40" {{ $attributes->class([$size, 'shrink-0 object-contain']) }}>
