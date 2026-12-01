<?php

namespace App\Services;

use App\Helpers\OrderHelper;
use App\Helpers\SlugHelper;
use App\Helpers\UploadHelper;
use App\Models\ActivityLog;
use App\Models\BusinessActivity;
use App\Models\ServiceCategory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Throwable;

class BusinessActivityService
{
    public function __construct(private ActivityLogService $logs) {}

    /** Daftar admin dengan filter: q (nama), category (id kategori), status (published|draft). */
    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return BusinessActivity::with('category')->withCount('galleries')
            ->when($filters['q'] ?? null, fn ($query, $q) => $query->where('name', 'like', '%'.$q.'%'))
            ->when($filters['category'] ?? null, fn ($query, $category) => $query->where('service_category_id', $category))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('is_published', $status === 'published'))
            ->ordered()
            ->paginate($perPage)
            ->withQueryString();
    }

    /** Pilihan untuk select (id, nama) dalam urutan tampil. */
    public function options(): array
    {
        return BusinessActivity::ordered()->pluck('name', 'id')->all();
    }

    /** Hitungan untuk tab status: all, published, draft. */
    public function statusCounts(): array
    {
        $published = BusinessActivity::published()->count();
        $all = BusinessActivity::count();

        return ['all' => $all, 'published' => $published, 'draft' => $all - $published];
    }

    /** Aktivitas yang terakhir ditambahkan atau diubah, untuk dashboard. */
    public function latest(int $limit = 4): Collection
    {
        return BusinessActivity::with('category:id,name')->latest('updated_at')->limit($limit)->get();
    }

    public function count(): int
    {
        return BusinessActivity::count();
    }

    public function countPublished(): int
    {
        return BusinessActivity::published()->count();
    }

    public function store(array $data, ?UploadedFile $image = null): BusinessActivity
    {
        $path = $image ? UploadHelper::storeImage($image, 'activities') : null;

        try {
            return BusinessActivity::create([
                ...$data,
                'slug' => SlugHelper::unique(BusinessActivity::class, $data['name']),
                'sort_order' => OrderHelper::next(BusinessActivity::query()),
                'image' => $path,
            ]);
        } catch (Throwable $e) {
            UploadHelper::delete($path); // bersihkan file yatim, lalu lempar ulang
            throw $e;
        }
    }

    /** Slug dipertahankan saat nama berubah (URL halaman detail sudah beredar). */
    public function update(BusinessActivity $activity, array $data, ?UploadedFile $image = null, bool $removeImage = false): BusinessActivity
    {
        $oldPath = $activity->image;
        $newPath = $image ? UploadHelper::storeImage($image, 'activities') : null;

        $attributes = $data;

        // Pindah kategori: taruh di urutan terakhir (nomor urut dipakai global di situs publik).
        if (($data['service_category_id'] ?? null) != $activity->service_category_id) {
            $attributes['sort_order'] = OrderHelper::next(BusinessActivity::query());
        }

        if ($newPath) {
            $attributes['image'] = $newPath;
        } elseif ($removeImage) {
            $attributes['image'] = null;
        }

        try {
            $activity->update($attributes);
        } catch (Throwable $e) {
            UploadHelper::delete($newPath);
            throw $e;
        }

        if ($newPath || $removeImage) {
            UploadHelper::delete($oldPath); // hapus file lama hanya setelah DB berhasil
        }

        return $activity;
    }

    public function delete(BusinessActivity $activity): void
    {
        $files = $activity->galleries()->pluck('image')->push($activity->image)->all();

        $activity->delete(); // foto galerinya ikut terhapus lewat foreign key

        foreach ($files as $file) {
            UploadHelper::delete($file);
        }
    }

    /** Aktivitas dikelompokkan per kategori (untuk mode atur urutan): [['category' => ?ServiceCategory, 'activities' => Collection], ...]. */
    public function groupedByCategory(): array
    {
        $activities = BusinessActivity::ordered()->get()->groupBy(fn (BusinessActivity $activity) => $activity->service_category_id ?? 0);

        $groups = ServiceCategory::ordered()->get()
            ->filter(fn (ServiceCategory $category) => $activities->has($category->id))
            ->map(fn (ServiceCategory $category) => ['category' => $category, 'activities' => $activities[$category->id]])
            ->values()
            ->all();

        if ($activities->has(0)) {
            $groups[] = ['category' => null, 'activities' => $activities[0]];
        }

        return $groups;
    }

    /**
     * Urutan baru per kategori (id kategori => id aktivitas dari atas ke bawah; 0 = tanpa kategori).
     * Aktivitas tidak bisa pindah kategori lewat pengurutan. Satu catatan riwayat menyebut kategori yang urutannya berubah.
     *
     * @param  array<int|string, array<int, int|string>>  $orders
     */
    public function reorder(array $orders): void
    {
        $changed = [];

        DB::transaction(function () use ($orders, &$changed): void {
            foreach ($orders as $categoryId => $ids) {
                $scope = BusinessActivity::where('service_category_id', (int) $categoryId ?: null);
                $before = (clone $scope)->orderBy('sort_order')->orderBy('id')->pluck('id')->all();

                OrderHelper::apply($scope, $ids, 'aktivitas');

                if ($before !== array_map('intval', $ids)) {
                    $changed[] = ServiceCategory::find($categoryId)?->name ?? 'Tanpa kategori';
                }
            }
        });

        if ($changed !== []) {
            sort($changed);
            $this->logs->record(ActivityLog::ACTION_REORDERED, BusinessActivity::class, 0, 'Kategori: '.implode(', ', $changed));
        }
    }
}
