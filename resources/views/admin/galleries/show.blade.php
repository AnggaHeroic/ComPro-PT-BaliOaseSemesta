@extends('layouts.app')

@section('title', 'Galeri '.$activity->name)

@section('content')
    <x-admin.page-header eyebrow="Galeri" :title="$activity->name"
                         :description="($activity->category?->name ?? 'Tanpa kategori').' · '.$photos->count().' foto (maksimal '.$max.')'">
        <x-ui.button :href="route('admin.activities.edit', $activity)" variant="secondary">Edit aktivitas</x-ui.button>
        @if ($activity->is_published)
            <x-ui.button :href="route('activities.show', $activity->slug)" variant="secondary" target="_blank" rel="noopener">Lihat di situs <x-ui.icon name="external" class="size-4" /></x-ui.button>
        @endif
        <x-ui.button :href="route('admin.galleries.index', array_filter(['category' => $activity->service_category_id]))" variant="outline"><x-ui.icon name="arrow-left" class="size-4" /> Kembali</x-ui.button>
    </x-admin.page-header>

    @if ($errors->any())
        <ul role="alert" class="space-y-1 border-l-4 border-brand bg-red-50 px-4 py-3 text-sm text-brand-dark">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    @unless ($reorder)
        <section class="border border-navy/10 border-t-4 border-t-navy bg-white p-5">
            <h2 class="font-display text-base font-bold text-navy">Tambah foto</h2>
            <div class="mt-4">
                <x-admin.multi-upload :action="route('admin.galleries.store', $activity)" :max="$maxPerUpload" />
            </div>
        </section>
    @endunless

    <section class="space-y-4">
        @unless ($reorder)
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="font-display text-base font-bold text-navy">Foto ({{ $photos->count() }})</h2>
                <x-admin.reorder-toggle :href="route('admin.galleries.show', [$activity, 'reorder' => 1])" :disabled="! $reorderable" reason="Perlu minimal dua foto untuk mengatur urutan." />
            </div>
        @endunless

        @if ($photos->isEmpty())
            <div class="border border-dashed border-navy/25 bg-white px-6 py-14 text-center">
                <p class="font-display text-lg font-bold text-navy">Galeri masih kosong</p>
                <p class="mt-1 text-sm text-muted">Unggah foto dokumentasi aktivitas ini lewat formulir di atas.</p>
            </div>
        @else
            <x-admin.reorder-list :enabled="$reorder" :action="route('admin.galleries.reorder', $activity)" :exit-url="route('admin.galleries.show', $activity)"
                                  hint="Seret foto lewat gagang atau pakai tombol panah. Urutan ini menjadi urutan foto di halaman detail aktivitas.">
                <div data-grid class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($photos as $photo)
                        @if ($reorder)
                            <div data-id="{{ $photo->id }}" data-group="{{ $activity->id }}" data-name="order[]" class="flex flex-col overflow-hidden border border-navy/10 bg-white">
                                <div class="relative aspect-[4/3] bg-navy-tint">
                                    <img src="{{ $photo->image_url }}" alt="{{ $photo->title }}" class="size-full object-cover" loading="lazy" referrerpolicy="no-referrer">
                                    <span data-position class="absolute left-2 top-2 bg-black/60 px-2 py-0.5 text-xs font-semibold text-white">{{ $loop->iteration }}</span>
                                </div>
                                <div class="flex items-center justify-between gap-2 p-3">
                                    <p class="truncate text-xs text-muted">{{ $photo->title ?: 'Tanpa keterangan' }}</p>
                                    <x-admin.reorder-handle label="foto" />
                                </div>
                            </div>
                        @else
                            <x-admin.photo-card :photo="$photo" :number="$loop->iteration" />
                        @endif
                    @endforeach
                </div>
            </x-admin.reorder-list>

            @unless ($reorder)
                {{-- Pratinjau foto ukuran besar (zoom, geser, panah keyboard); dibuka dari kartu foto lewat event documentation-open. --}}
                <x-web.img-lightbox :images="$photos->pluck('image_url')->values()->all()" />
            @endunless
        @endif
    </section>
@endsection
