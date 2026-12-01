{{-- Props: enabled (bool; false = hanya menampilkan isi), action (URL PUT simpan urutan), exitUrl (URL daftar tanpa mode atur urutan), hint (petunjuk), fields (input tersembunyi tambahan, mis. ['activity' => 3]). Slot: tabel/daftar berisi baris [data-id]. Logika di resources/js/reorder-list.js. --}}
@props(['enabled' => false, 'action' => null, 'exitUrl' => null, 'hint' => 'Seret baris lewat gagang atau pakai tombol panah, lalu tekan Simpan urutan.', 'fields' => []])
@if ($enabled)
    <div x-data="reorderList"
         @pointerdown="down($event)" @pointermove="drag($event)" @pointerup="up()" @pointercancel="up()"
         class="space-y-4">
        <form x-ref="form" method="POST" action="{{ $action }}" class="hidden">
            @csrf
            @method('PUT')
            @foreach ($fields as $name => $value)
                <input type="hidden" name="{{ $name }}" value="{{ $value }}">
            @endforeach
        </form>

        <div class="flex flex-col gap-3 border border-navy/10 bg-navy-tint px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-wrap items-center gap-3">
                <x-admin.reorder-toggle :active="true" :href="$exitUrl" />
                <p class="text-sm text-ink">{{ $hint }}</p>
            </div>
            <div class="flex items-center gap-3">
                <span x-show="dirty" x-cloak class="text-sm font-semibold text-amber-700">Urutan belum disimpan</span>
                <a href="{{ $exitUrl }}" @click.prevent="leave($el.href)" class="inline-flex min-h-10 items-center border border-navy/20 bg-white px-4 text-sm font-semibold text-navy transition-colors hover:bg-white/70">Batal</a>
                <button type="button" @click="save()" :disabled="! dirty" :class="! dirty && 'opacity-50'"
                        class="inline-flex min-h-10 items-center bg-brand px-4 text-sm font-semibold text-white transition-colors hover:bg-brand-dark disabled:cursor-not-allowed">Simpan urutan</button>
            </div>
        </div>

        {{ $slot }}
    </div>
@else
    {{ $slot }}
@endif
