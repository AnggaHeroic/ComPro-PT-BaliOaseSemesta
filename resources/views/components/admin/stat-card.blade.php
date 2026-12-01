{{-- Props: label, value (wajib), icon (nama x-ui.icon), href (opsional), hint (keterangan kecil, opsional). Kartu angka ringkas di dashboard. --}}
@props(['label', 'value', 'icon', 'href' => null, 'hint' => null])
@php($tag = $href ? 'a' : 'div')
<{{ $tag }} @if ($href) href="{{ $href }}" @endif class="group relative flex items-center gap-4 border border-navy/10 border-t-2 border-t-navy bg-white p-5 transition-colors {{ $href ? 'hover:border-t-brand' : '' }}">
    <span class="grid size-12 shrink-0 place-items-center rounded-full bg-navy-tint text-navy transition-colors group-hover:bg-navy group-hover:text-white">
        <x-ui.icon :name="$icon" class="size-6" />
    </span>
    <span>
        <span class="block font-display text-3xl font-black leading-none text-navy">{{ $value }}</span>
        <span class="mt-1 block text-sm font-semibold text-ink">{{ $label }}</span>
        @if ($hint)
            <span class="block text-xs text-muted">{{ $hint }}</span>
        @endif
    </span>
</{{ $tag }}>
