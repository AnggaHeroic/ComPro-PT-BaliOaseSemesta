<?php

namespace App\Services;

use App\Exceptions\ActionBlockedException;
use App\Helpers\OrderHelper;
use App\Helpers\SlugHelper;
use App\Helpers\UploadHelper;
use App\Models\ActivityLog;
use App\Models\ServiceCategory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Throwable;

class ServiceCategoryService
{
    public function __construct(private ActivityLogService $logs) {}

    /** Kategori sesuai urutan tampil dengan jumlah aktivitasnya. Filter: q (nama/slug), status (published|draft). */
    public function all(array $filters = []): Collection
    {
        return ServiceCategory::withCount('activities')
            ->when($filters['q'] ?? null, fn ($query, $q) => $query->where(fn ($inner) => $inner->where('name', 'like', '%'.$q.'%')->orWhere('slug', 'like', '%'.$q.'%')))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('is_published', $status === 'published'))
            ->ordered()
            ->get();
    }

    /** Hitungan untuk tab status: all, published, draft. */
    public function statusCounts(): array
    {
        $published = ServiceCategory::published()->count();
        $all = ServiceCategory::count();

        return ['all' => $all, 'published' => $published, 'draft' => $all - $published];
    }

    public function count(): int
    {
        return ServiceCategory::count();
    }

    public function countPublished(): int
    {
        return ServiceCategory::published()->count();
    }

    /** Simpan kategori baru beserta gambar dan ikon kustom (bila ada); berkas dibersihkan bila penyimpanan gagal. */
    public function store(array $data, ?UploadedFile $image = null, ?UploadedFile $iconImage = null): ServiceCategory
    {
        $paths = $this->storeFiles($image, $iconImage);

        try {
            return ServiceCategory::create([
                ...$data,
                'slug' => SlugHelper::unique(ServiceCategory::class, $data['name']),
                'sort_order' => OrderHelper::next(ServiceCategory::query()),
                ...$paths,
            ]);
        } catch (Throwable $e) {
            foreach ($paths as $path) {
                UploadHelper::delete($path);
            }

            throw $e;
        }
    }

    /**
     * Slug tidak berubah saat nama diganti agar tautan yang sudah beredar tetap berlaku. Gambar/ikon lama dihapus
     * hanya setelah database berhasil, dan hanya bila diganti atau diminta dihapus.
     */
    public function update(ServiceCategory $category, array $data, ?UploadedFile $image = null, ?UploadedFile $iconImage = null, bool $removeImage = false, bool $removeIconImage = false): ServiceCategory
    {
        $paths = $this->storeFiles($image, $iconImage);
        $attributes = [...$data, ...$paths];

        if ($removeImage && ! isset($paths['image'])) {
            $attributes['image'] = null;
        }

        if ($removeIconImage && ! isset($paths['icon_image'])) {
            $attributes['icon_image'] = null;
        }

        // Ikon kustom dan ikon daftar saling menggantikan: memakai salah satunya mengosongkan yang lain.
        if (isset($paths['icon_image']) || ! empty($attributes['icon'])) {
            $attributes['icon_image'] = $paths['icon_image'] ?? ($attributes['icon_image'] ?? null);
        }

        $old = $category->only(array_keys(array_intersect_key($attributes, ['image' => 1, 'icon_image' => 1])));

        try {
            $category->update($attributes);
        } catch (Throwable $e) {
            foreach ($paths as $path) {
                UploadHelper::delete($path);
            }

            throw $e;
        }

        foreach ($old as $column => $path) {
            if ($path !== $category->{$column}) {
                UploadHelper::delete($path);
            }
        }

        return $category;
    }

    public function delete(ServiceCategory $category): void
    {
        $count = $category->activities()->count();

        if ($count > 0) {
            throw new ActionBlockedException("Kategori \"{$category->name}\" masih memiliki {$count} aktivitas. Pindahkan atau hapus aktivitasnya terlebih dahulu.");
        }

        $category->delete();

        UploadHelper::delete($category->image);
        UploadHelper::delete($category->icon_image);
    }

    /** @param  array<int, int|string>  $ids  id kategori dari atas ke bawah */
    public function reorder(array $ids): void
    {
        OrderHelper::apply(ServiceCategory::query(), $ids, 'kategori');
        $this->logs->record(ActivityLog::ACTION_REORDERED, ServiceCategory::class, 0, 'Urutan kategori diubah');
    }

    /** @return array<string, string> path berkas tersimpan: image (lebar maks. 1600) dan icon_image (lebar maks. 256) */
    private function storeFiles(?UploadedFile $image, ?UploadedFile $iconImage): array
    {
        $paths = [];

        try {
            if ($image) {
                $paths['image'] = UploadHelper::storeImage($image, 'categories');
            }

            if ($iconImage) {
                $paths['icon_image'] = UploadHelper::storeImage($iconImage, 'category-icons', 256);
            }
        } catch (Throwable $e) {
            foreach ($paths as $path) {
                UploadHelper::delete($path);
            }

            throw $e;
        }

        return $paths;
    }
}
