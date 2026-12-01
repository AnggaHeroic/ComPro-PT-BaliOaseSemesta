{{-- Props: icon, title, value (wajib), href (opsional; bila ada nilai menjadi tautan), external (bool; buka di tab baru). Item daftar kontak, dipakai di dalam <ul>. --}}
@props(['icon', 'title', 'value', 'href' => null, 'external' => false])
<li {{ $attributes->class('group flex gap-4 py-5') }}>
    <span class="flex size-11 shrink-0 items-center justify-center rounded-full bg-navy text-white transition-colors group-hover:bg-brand" aria-hidden="true">
        <x-ui.icon :name="$icon" class="size-5" />
    </span>
    <div class="min-w-0">
        <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-muted">{{ $title }}</p>
        @if ($href)
            <a href="{{ $href }}" @if ($external) target="_blank" rel="noopener" @endif class="mt-1 block break-words text-base font-semibold leading-6 text-navy transition-colors hover:text-brand">{{ $value }}</a>
        @else
            <p class="mt-1 break-words text-base font-semibold leading-6 text-navy">{{ $value }}</p>
        @endif
    </div>
</li>
