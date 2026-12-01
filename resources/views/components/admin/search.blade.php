{{-- Props: name (default q), value, placeholder. Kolom cari dengan tombol "Cari"; dipakai di dalam form GET filter daftar. --}}
@props(['name' => 'q', 'value' => '', 'placeholder' => 'Cari...'])
<div class="flex w-full sm:w-auto">
    <label for="{{ $name }}" class="sr-only">{{ $placeholder }}</label>
    <input type="search" id="{{ $name }}" name="{{ $name }}" value="{{ $value }}" placeholder="{{ $placeholder }}" maxlength="100"
           class="min-h-10 w-full min-w-0 border border-navy/20 bg-white px-3 text-sm text-ink focus:border-navy focus:outline-none focus:ring-1 focus:ring-navy sm:w-72">
    <button type="submit" class="inline-flex min-h-10 items-center bg-navy px-4 text-sm font-semibold text-white transition-colors hover:bg-brand">Cari</button>
</div>
