@extends('layouts.app')

@section('title', 'Kategori Layanan')

@section('content')
    <x-admin.page-header eyebrow="Konten" title="Kategori Layanan" description="Pengelompokan aktivitas usaha di halaman Layanan &amp; Jasa. Urutan di sini menjadi urutan tampil.">
        <x-ui.button :href="route('admin.categories.create')"><x-ui.icon name="plus" class="size-4" /> Tambah Kategori</x-ui.button>
    </x-admin.page-header>

    <div class="border border-navy/10 bg-white">
        @unless ($reorder)
            <x-admin.status-tabs :tabs="$tabs" />

            <form method="GET" class="flex flex-wrap items-center gap-3 border-b border-navy/10 px-4 py-3">
                @if (! empty($filters['status']))
                    <input type="hidden" name="status" value="{{ $filters['status'] }}">
                @endif
                <x-admin.search :value="$filters['q'] ?? ''" placeholder="Cari nama atau alamat URL" />
                @if (! empty($filters['q']))
                    <a href="{{ route('admin.categories.index', array_filter(['status' => $filters['status'] ?? null])) }}" class="text-sm font-semibold text-muted hover:text-brand">Reset</a>
                @endif
                <span class="text-sm text-muted">{{ $categories->count() }} kategori</span>
                <span class="sm:ml-auto">
                    <x-admin.reorder-toggle :href="route('admin.categories.index', ['reorder' => 1])" :disabled="! $reorderable"
                                            reason="Hapus pencarian atau filter status, dan pastikan ada minimal dua kategori, untuk mengatur urutan." />
                </span>
            </form>
        @endunless

        <x-admin.reorder-list :enabled="$reorder" :action="route('admin.categories.reorder')" :exit-url="route('admin.categories.index')"
                              hint="Seret baris lewat gagang atau pakai tombol panah, lalu tekan Simpan urutan.">
            <x-admin.table :bare="true" :headers="$reorder ? ['Pindah', 'No', 'Kategori', 'Aktivitas', 'Status'] : ['No', 'Kategori', 'Aktivitas', 'Status', 'Aksi']">
                @forelse ($categories as $category)
                    <tr data-id="{{ $category->id }}" data-group="all" data-name="order[]" class="bg-white">
                        @if ($reorder)
                            <td class="px-4 py-3"><x-admin.reorder-handle label="kategori" /></td>
                        @endif
                        <td class="px-4 py-3 font-semibold text-muted" data-position>{{ $loop->iteration }}</td>
                        <td class="max-w-xs px-4 py-3">
                            <p class="truncate font-semibold text-navy">{{ $category->name }}</p>
                            <p class="truncate font-mono text-xs text-muted">/{{ $category->slug }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.activities.index', ['category' => $category->id]) }}" title="Lihat aktivitas kategori ini"
                               class="inline-flex min-w-8 justify-center bg-navy-tint px-2 py-1 text-xs font-bold text-navy transition-colors hover:bg-navy hover:text-white">{{ $category->activities_count }}</a>
                        </td>
                        <td class="px-4 py-3"><x-ui.badge :variant="$category->is_published ? 'success' : 'warning'">{{ $category->is_published ? 'Terbit' : 'Draft' }}</x-ui.badge></td>
                        @unless ($reorder)
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="inline-flex min-h-9 items-center bg-navy px-3 text-xs font-semibold uppercase tracking-wider text-white transition-colors hover:bg-brand">Ubah</a>
                                    <x-ui.confirm-delete :action="route('admin.categories.destroy', $category)" message="Kategori &quot;{{ $category->name }}&quot; akan dihapus. Lanjutkan?" />
                                </div>
                            </td>
                        @endunless
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-14 text-center text-muted">
                            @if ($filters)
                                Tidak ada kategori yang cocok dengan pencarian atau filter.
                            @else
                                Belum ada kategori. <a href="{{ route('admin.categories.create') }}" class="font-semibold text-brand hover:underline">Tambah kategori pertama</a>
                            @endif
                        </td>
                    </tr>
                @endforelse
            </x-admin.table>
        </x-admin.reorder-list>
    </div>
@endsection
