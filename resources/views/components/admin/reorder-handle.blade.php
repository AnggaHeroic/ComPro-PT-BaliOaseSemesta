{{-- Props: label (nama data untuk teks tombol, mis. "kategori"). Gagang seret dan tombol panah naik/turun; dipakai di dalam x-admin.reorder-list. --}}
@props(['label' => 'baris'])
<div class="flex items-center gap-1">
    <span data-drag-handle title="Seret untuk memindah" class="grid size-8 cursor-grab touch-none place-items-center text-muted transition-colors hover:bg-navy-tint hover:text-navy active:cursor-grabbing">
        <x-ui.icon name="grip" class="size-5" />
    </span>
    <button type="button" @click="move($event, -1)" class="grid size-8 place-items-center border border-navy/15 bg-white text-navy transition-colors hover:bg-navy-tint" aria-label="Naikkan {{ $label }}">
        <x-ui.icon name="chevron-up" class="size-4" />
    </button>
    <button type="button" @click="move($event, 1)" class="grid size-8 place-items-center border border-navy/15 bg-white text-navy transition-colors hover:bg-navy-tint" aria-label="Turunkan {{ $label }}">
        <x-ui.icon name="chevron-down" class="size-4" />
    </button>
</div>
