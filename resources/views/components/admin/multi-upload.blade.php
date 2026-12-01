{{-- Props: action (URL POST, wajib), max (jumlah foto maksimum sekali unggah, default 10). Form unggah banyak foto (images[]): area klik atau seret dengan pratinjau, lalu tombol Unggah di bawahnya (menampilkan jumlah foto yang dipilih). Logika di resources/js/photo-upload.js. --}}
@props(['action', 'max' => 10])
<form method="POST" action="{{ $action }}" enctype="multipart/form-data" x-data="photoUpload({ max: {{ $max }} })">
    @csrf
    <label for="images" @dragover.prevent="dragging = true" @dragleave.prevent="dragging = false" @drop.prevent="drop($event)"
           :class="dragging ? 'border-brand bg-red-50' : 'border-navy/25 bg-navy-tint hover:border-navy/50'"
           class="flex cursor-pointer flex-col items-center justify-center gap-2 border-2 border-dashed px-6 py-10 text-center transition-colors focus-within:border-navy">
        <span class="flex size-12 items-center justify-center bg-navy text-white"><x-ui.icon name="upload" class="size-6" /></span>
        <span class="text-sm font-bold text-navy">Klik untuk memilih foto, atau seret ke sini</span>
        <span class="text-xs text-muted">JPG, PNG, atau WebP. Maksimal {{ $max }} foto per unggahan, 4 MB per foto.</span>
    </label>
    <input x-ref="input" type="file" id="images" name="images[]" multiple required accept="image/jpeg,image/png,image/webp" class="sr-only" @change="pick($event)">

    <div x-show="previews.length" x-cloak class="mt-4">
        <div class="flex items-center justify-between gap-3">
            <p class="text-sm font-semibold text-navy"><span x-text="previews.length"></span> foto siap diunggah</p>
            <button type="button" @click="clear()" class="text-sm font-semibold text-muted transition-colors hover:text-brand">Kosongkan</button>
        </div>
        <ul class="mt-3 grid grid-cols-3 gap-2 sm:grid-cols-5 lg:grid-cols-8">
            <template x-for="item in previews" :key="item.url">
                <li class="aspect-square overflow-hidden bg-navy-tint"><img :src="item.url" :alt="item.name" class="size-full object-cover"></li>
            </template>
        </ul>
    </div>

    <div class="mt-5 flex flex-wrap items-center gap-3">
        <x-ui.button type="submit" x-bind:disabled="previews.length === 0" class="uppercase tracking-wider disabled:cursor-not-allowed disabled:opacity-50">
            <x-ui.icon name="upload" class="size-4" />
            Unggah foto <span x-show="previews.length > 0" x-cloak>(<span x-text="previews.length"></span>)</span>
        </x-ui.button>
        <p class="text-xs text-muted">Foto yang dipilih tampil di pratinjau sebelum diunggah.</p>
    </div>
</form>
