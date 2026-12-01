@extends('layouts.app')

@section('title', 'Aktivitas Usaha')

@section('content')
    <x-admin.page-header eyebrow="Konten" title="Aktivitas Usaha" description="Bidang usaha yang tampil di halaman Layanan &amp; Jasa. Hanya yang berstatus Terbit tampil di situs.">
        <x-ui.button :href="route('admin.activities.create', $listQuery)"><x-ui.icon name="plus" class="size-4" /> Tambah Aktivitas</x-ui.button>
    </x-admin.page-header>

    @if ($reorder)
        {{-- Mode atur urutan: satu kartu per kategori; aktivitas hanya bisa dipindah di dalam kategorinya. --}}
        <x-admin.reorder-list :enabled="true" :action="route('admin.activities.reorder')" :exit-url="route('admin.activities.index')"
                              hint="Seret baris lewat gagang atau pakai tombol panah. Aktivitas hanya bisa dipindah di dalam kategorinya.">
            <div class="space-y-6">
                @foreach ($groups as $group)
                    @php($groupId = $group['category']->id ?? 0)
                    <section class="border border-navy/10 bg-white">
                        <header class="flex items-center gap-3 border-b border-navy/10 px-4 py-3">
                            <x-ui.icon name="layers" class="size-4 text-brand" />
                            <h2 class="text-xs font-bold uppercase tracking-[0.14em] text-navy">{{ $group['category']->name ?? 'Tanpa kategori' }}</h2>
                            <span class="bg-navy-tint px-2 py-0.5 text-[11px] font-bold text-muted">{{ $group['activities']->count() }}</span>
                        </header>
                        <x-admin.table :bare="true" :headers="['Pindah', 'No', 'Aktivitas', 'Status']">
                            @foreach ($group['activities'] as $activity)
                                <tr data-id="{{ $activity->id }}" data-group="{{ $groupId }}" data-name="orders[{{ $groupId }}][]" class="bg-white">
                                    <td class="px-4 py-3"><x-admin.reorder-handle label="aktivitas" /></td>
                                    <td class="px-4 py-3 font-semibold text-muted" data-position>{{ $loop->iteration }}</td>
                                    <td class="max-w-xs px-4 py-3">
                                        <p class="truncate font-semibold text-navy">{{ $activity->name }}</p>
                                        <p class="truncate font-mono text-xs text-muted">/{{ $activity->slug }}</p>
                                    </td>
                                    <td class="px-4 py-3"><x-ui.badge :variant="$activity->is_published ? 'success' : 'warning'">{{ $activity->is_published ? 'Terbit' : 'Draft' }}</x-ui.badge></td>
                                </tr>
                            @endforeach
                        </x-admin.table>
                    </section>
                @endforeach
            </div>
        </x-admin.reorder-list>
    @else
        <div class="border border-navy/10 bg-white">
            <x-admin.status-tabs :tabs="$tabs" />

            <form method="GET" class="flex flex-wrap items-center gap-3 border-b border-navy/10 px-4 py-3">
                @if (! empty($filters['status']))
                    <input type="hidden" name="status" value="{{ $filters['status'] }}">
                @endif
                <label for="category" class="sr-only">Kategori</label>
                <select id="category" name="category" onchange="this.form.submit()"
                        class="min-h-10 w-full border border-navy/20 bg-white px-3 text-sm text-ink focus:border-navy focus:outline-none focus:ring-1 focus:ring-navy sm:w-56">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(($filters['category'] ?? null) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                <x-admin.search :value="$filters['q'] ?? ''" placeholder="Cari nama atau kategori" />
                @if (! empty($filters['q']) || ! empty($filters['category']))
                    <a href="{{ route('admin.activities.index', array_filter(['status' => $filters['status'] ?? null])) }}" class="text-sm font-semibold text-muted hover:text-brand">Reset</a>
                @endif
                <span class="text-sm text-muted">{{ $total }} aktivitas</span>
                <span class="sm:ml-auto">
                    <x-admin.reorder-toggle :href="route('admin.activities.index', ['reorder' => 1])" :disabled="! $reorderable"
                                            reason="Hapus pencarian atau filter, dan pastikan ada minimal dua aktivitas, untuk mengatur urutan." />
                </span>
            </form>

            <x-admin.table :bare="true" :headers="['No', 'Aktivitas', 'Kategori', 'Status', 'Aksi']">
                @forelse ($activities as $activity)
                    <tr>
                        <td class="px-4 py-3 font-semibold text-muted">{{ $activity->sort_order }}</td>
                        <td class="max-w-xs px-4 py-3">
                            <p class="truncate font-semibold text-navy">{{ $activity->name }}</p>
                            <p class="truncate font-mono text-xs text-muted">/{{ $activity->slug }}</p>
                        </td>
                        <td class="max-w-48 truncate px-4 py-3 text-muted">{{ $activity->category?->name ?? '—' }}</td>
                        <td class="px-4 py-3"><x-ui.badge :variant="$activity->is_published ? 'success' : 'warning'">{{ $activity->is_published ? 'Terbit' : 'Draft' }}</x-ui.badge></td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.activities.edit', [$activity, ...$listQuery]) }}" class="inline-flex min-h-9 items-center bg-navy px-3 text-xs font-semibold uppercase tracking-wider text-white transition-colors hover:bg-brand">Ubah</a>
                                <x-ui.confirm-delete :action="route('admin.activities.destroy', [$activity, ...$listQuery])" message="Aktivitas &quot;{{ $activity->name }}&quot; akan dihapus beserta seluruh foto galerinya. Lanjutkan?" />
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-14 text-center text-muted">
                            @if ($filters)
                                Tidak ada aktivitas yang cocok dengan pencarian atau filter.
                            @else
                                Belum ada aktivitas usaha. <a href="{{ route('admin.activities.create', $listQuery) }}" class="font-semibold text-brand hover:underline">Tambah aktivitas pertama</a>
                            @endif
                        </td>
                    </tr>
                @endforelse
            </x-admin.table>

            @if ($activities->hasPages())
                <div class="border-t border-navy/10 bg-navy-tint px-4 py-3">{{ $activities->links() }}</div>
            @endif
        </div>
    @endif
@endsection
