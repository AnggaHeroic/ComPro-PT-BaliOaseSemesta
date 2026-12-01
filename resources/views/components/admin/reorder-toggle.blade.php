{{-- Props: href (URL tujuan saat saklar ditekan; wajib), active (bool, mode atur urutan sedang aktif), disabled (bool), reason (alasan saat nonaktif). Saklar "Atur urutan". --}}
@props(['href' => null, 'active' => false, 'disabled' => false, 'reason' => null])
@if ($disabled)
    <span title="{{ $reason }}" class="inline-flex cursor-not-allowed items-center gap-2 text-sm font-semibold text-muted/60" role="switch" aria-checked="false" aria-disabled="true">
        <span class="relative h-5 w-9 bg-navy/15"><span class="absolute left-0.5 top-0.5 size-4 bg-white"></span></span>
        Atur urutan
    </span>
@else
    <a href="{{ $href }}" role="switch" aria-checked="{{ $active ? 'true' : 'false' }}"
       title="{{ $active ? 'Matikan mode atur urutan' : 'Aktifkan mode atur urutan (seret baris untuk mengubah urutan)' }}"
       @if ($active) @click.prevent="leave($el.href)" @endif
       class="inline-flex items-center gap-2 text-sm font-semibold text-navy">
        <span @class(['relative h-5 w-9 transition-colors', 'bg-brand' => $active, 'bg-navy/25' => ! $active])>
            <span @class(['absolute top-0.5 size-4 bg-white transition-all', 'left-[1.125rem]' => $active, 'left-0.5' => ! $active])></span>
        </span>
        Atur urutan
    </a>
@endif
