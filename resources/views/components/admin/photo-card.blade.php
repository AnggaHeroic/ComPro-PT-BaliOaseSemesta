{{-- Props: photo (model Gallery, wajib), number (nomor urut tampil, wajib). Kartu satu foto: pratinjau besar (klik foto), keterangan, ganti foto, simpan (muncul bila ada perubahan), dan hapus. --}}
@props(['photo', 'number'])
@php($formId = 'photo-'.$photo->id)
<div x-data="{ changed: false, file: '' }" class="flex flex-col overflow-hidden border border-navy/10 bg-white">
    {{-- Form ubah dipisah dari tombol hapus (yang memuat form sendiri) agar tidak bersarang; kontrol di bawah memakai atribut form. --}}
    <form id="{{ $formId }}" method="POST" action="{{ route('admin.galleries.update', $photo) }}" enctype="multipart/form-data" class="flex-1">
        @csrf
        @method('PUT')
        <div class="group relative aspect-[4/3] bg-navy-tint">
            {{-- Klik foto untuk pratinjau ukuran besar (lightbox x-web.img-lightbox di halaman ini; urutan foto = nomor tampil). --}}
            <button type="button" @click="$dispatch('documentation-open', { index: {{ $number - 1 }} })" aria-haspopup="dialog" aria-label="Lihat foto {{ $number }} ukuran besar"
                    class="relative block size-full overflow-hidden text-left focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-brand">
                <img src="{{ $photo->image_url }}" alt="{{ $photo->title }}" class="size-full object-cover transition-transform duration-500 group-hover:scale-105" loading="lazy" referrerpolicy="no-referrer">
                {{-- Kaca pembesar saat disorot: lingkaran putih kecil di tengah dan foto menggelap tipis. --}}
                <span class="pointer-events-none absolute inset-0 flex items-center justify-center bg-black/0 transition-colors duration-300 group-hover:bg-black/25 group-focus-within:bg-black/25" aria-hidden="true">
                    <span class="flex size-10 scale-90 items-center justify-center rounded-full bg-white/90 text-navy opacity-0 shadow-sm transition-all duration-300 group-hover:scale-100 group-hover:opacity-100 group-focus-within:scale-100 group-focus-within:opacity-100">
                        <x-ui.icon name="zoom-in" class="size-5" />
                    </span>
                </span>
            </button>
            <span class="pointer-events-none absolute left-2 top-2 bg-black/60 px-2 py-0.5 text-xs font-semibold text-white">{{ $number }}</span>
        </div>
        <div class="p-3">
            <label for="{{ $formId }}-title" class="sr-only">Keterangan foto {{ $number }}</label>
            <textarea id="{{ $formId }}-title" name="title" rows="2" maxlength="255" placeholder="Keterangan singkat foto..." @input="changed = true"
                      class="block w-full border border-navy/20 bg-white px-3 py-2 text-[13px] text-ink focus:border-navy focus:outline-none focus:ring-1 focus:ring-navy">{{ $photo->title }}</textarea>
            <p x-show="file" x-cloak class="mt-2 text-xs text-amber-700">Foto pengganti: <span x-text="file"></span>. Tekan Simpan untuk menerapkan.</p>
        </div>
    </form>

    <div class="flex items-center gap-2 px-3 pb-3">
        <label class="inline-flex h-8 cursor-pointer items-center border border-navy/20 px-3 text-xs font-semibold text-navy transition-colors hover:bg-navy-tint">
            Ganti
            <input type="file" name="image" form="{{ $formId }}" accept="image/jpeg,image/png,image/webp" class="sr-only"
                   @change="file = $event.target.files[0]?.name ?? ''; changed = changed || file !== ''">
        </label>
        <x-ui.confirm-delete :action="route('admin.galleries.destroy', $photo)" message="Foto ini akan dihapus beserta filenya. Lanjutkan?" />
        <button type="submit" form="{{ $formId }}" x-show="changed" x-cloak class="ml-auto inline-flex h-8 items-center bg-brand px-3 text-xs font-semibold text-white transition-colors hover:bg-brand-dark">Simpan</button>
    </div>
</div>
