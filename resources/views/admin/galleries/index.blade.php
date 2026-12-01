@extends('layouts.app')

@section('title', 'Galeri')

@section('content')
    <x-admin.page-header eyebrow="Konten" title="Galeri" description="Pilih aktivitas usaha untuk mengelola foto dokumentasinya." />

    <div class="border border-navy/10 bg-white">
        <form method="GET" class="flex flex-wrap items-center gap-3 border-b border-navy/10 bg-navy-tint/50 px-4 py-3">
            <label for="category" class="sr-only">Kategori</label>
            <select id="category" name="category" onchange="this.form.submit()"
                    class="min-h-10 w-full border border-navy/20 bg-white px-3 text-sm text-ink focus:border-navy focus:outline-none focus:ring-1 focus:ring-navy sm:w-56">
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(($filters['category'] ?? null) == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            <x-admin.search :value="$filters['q'] ?? ''" placeholder="Cari nama aktivitas" />
            @if ($filters)
                <a href="{{ route('admin.galleries.index') }}" class="text-sm font-semibold text-muted hover:text-brand">Reset</a>
            @endif
            <span class="text-sm text-muted">{{ $activities->total() }} aktivitas</span>
        </form>

        <x-admin.table :bare="true" :headers="['Aktivitas', 'Kategori', 'Foto', 'Aksi']">
            @forelse ($activities as $activity)
                <tr>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <img src="{{ $activity->image_url }}" alt="" class="h-11 w-16 shrink-0 border border-navy/10 object-cover" loading="lazy" referrerpolicy="no-referrer">
                            <div class="min-w-0">
                                <p class="max-w-md truncate font-semibold text-navy">{{ $activity->name }}</p>
                                @unless ($activity->is_published)
                                    <x-ui.badge variant="warning">Draft</x-ui.badge>
                                @endunless
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3">
                        <span class="inline-flex bg-navy-tint px-2 py-0.5 text-xs text-ink">{{ $activity->category?->name ?? '—' }}</span>
                    </td>
                    <td class="px-4 py-3">
                        @if ($activity->galleries_count > 0)
                            <span class="inline-flex items-center gap-1.5 bg-navy-tint px-2 py-0.5 text-xs font-bold text-navy">
                                <x-ui.icon name="image" class="size-3.5" /> {{ $activity->galleries_count }} / {{ $max }}
                            </span>
                        @else
                            <span class="text-xs text-muted">Kosong</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex justify-center">
                            <a href="{{ route('admin.galleries.show', $activity) }}" class="inline-flex min-h-9 items-center gap-2 bg-navy px-3 text-xs font-semibold uppercase tracking-wider text-white transition-colors hover:bg-brand">
                                Kelola galeri <x-ui.icon name="arrow-right" class="size-3.5" />
                            </a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-4 py-14 text-center text-muted">
                        @if ($filters)
                            Tidak ada aktivitas yang cocok dengan pencarian atau filter.
                        @else
                            Belum ada aktivitas usaha. <a href="{{ route('admin.activities.create') }}" class="font-semibold text-brand hover:underline">Tambah aktivitas</a>
                        @endif
                    </td>
                </tr>
            @endforelse
        </x-admin.table>

        @if ($activities->hasPages())
            <div class="border-t border-navy/10 bg-navy-tint px-4 py-3">{{ $activities->links() }}</div>
        @endif
    </div>
@endsection
