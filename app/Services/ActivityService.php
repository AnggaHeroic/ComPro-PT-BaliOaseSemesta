<?php

namespace App\Services;

use App\Models\BusinessActivity;
use App\Models\ServiceCategory;
use Illuminate\Support\Collection;

/**
 * Aktivitas usaha dan kategorinya untuk situs publik. Dibaca dari database (dikelola lewat CMS); hanya yang berstatus terbit.
 * Bentuk datanya sengaja tetap sama dengan masa config agar view tidak berubah.
 */
class ActivityService
{
    // Jumlah bidang ditulis dengan huruf hingga sepuluh, selebihnya angka.
    private const NUMBER_WORDS = [1 => 'Satu', 'Dua', 'Tiga', 'Empat', 'Lima', 'Enam', 'Tujuh', 'Delapan', 'Sembilan', 'Sepuluh'];

    public function categoriesEnabled(): bool
    {
        return (bool) config('company.activity_categories_enabled');
    }

    /** Kategori terbit yang memuat minimal satu aktivitas terbit; kosong bila pengategorian dimatikan. */
    public function categories(): array
    {
        if (! $this->categoriesEnabled()) {
            return [];
        }

        return ServiceCategory::published()->ordered()
            ->with(['activities' => fn ($query) => $query->published()->ordered()])
            ->get()
            ->filter(fn (ServiceCategory $category) => $category->activities->isNotEmpty())
            ->map(fn (ServiceCategory $category) => [
                'slug' => $category->slug,
                'name' => $category->name,
                'description' => $category->description,
                'items' => $category->activities->pluck('id')->all(),
            ])
            ->values()
            ->all();
    }

    public function findCategory(string $slug): ?array
    {
        return collect($this->categories())->firstWhere('slug', $slug);
    }

    /** Judul seluruh aktivitas terbit (untuk footer dan jumlah bidang). */
    public function titles(): array
    {
        return $this->activities()->pluck('name')->all();
    }

    /** Slug seluruh aktivitas terbit (untuk sitemap). */
    public function slugs(): array
    {
        return $this->activities()->pluck('slug')->all();
    }

    /** Aktivitas untuk karusel beranda dan daftar Layanan & Jasa: judul, slug, ringkasan, nama kategori, dan foto (tanpa ikon). */
    public function cards(): array
    {
        return $this->activities()->map(fn (BusinessActivity $activity) => $this->card($activity))->all();
    }

    /**
     * Data halaman daftar Layanan & Jasa. Seluruh aktivitas selalu dikirim; kategori terpilih hanya menentukan keadaan awal
     * (kartu lain disembunyikan, 'hidden'), karena pemilihan kategori berikutnya ditangani di sisi klien tanpa muat ulang.
     */
    public function listing(?array $category): array
    {
        $categories = collect($this->categories())
            ->map(fn (array $item) => $item + ['count' => count($item['items']), 'url' => route('activities.category', $item['slug'])])
            ->all();

        $activities = $this->activities();

        $items = $activities->map(function (BusinessActivity $activity) use ($category) {
            $slug = $this->categorySlug($activity);

            return $this->card($activity) + [
                'category' => $slug,
                'hidden' => $category !== null && $category['slug'] !== $slug,
            ];
        })->all();

        return [
            'sidebar' => $this->categoriesEnabled(),
            'categories' => $categories,
            'active' => $category,
            'items' => $items,
            'total' => $activities->count(),
            'total_label' => self::NUMBER_WORDS[$activities->count()] ?? $activities->count(),
            // Konfigurasi komponen Alpine activityFilter.
            'filter' => [
                'initial' => $category['slug'] ?? null,
                'baseUrl' => route('activities'),
                'company' => config('company.name'),
                'title' => $category ? $category['name'].' — Layanan & Jasa' : 'Layanan & Jasa',
                'categories' => collect($categories)
                    ->map(fn (array $item) => ['slug' => $item['slug'], 'name' => $item['name'], 'description' => $item['description'], 'count' => $item['count'], 'url' => $item['url']])
                    ->all(),
            ],
        ];
    }

    /** Data halaman detail satu aktivitas; null bila slug tidak dikenal atau belum terbit. */
    public function detail(string $slug): ?array
    {
        $activities = $this->activities();
        $index = $activities->search(fn (BusinessActivity $activity) => $activity->slug === $slug);

        if ($index === false) {
            return null;
        }

        /** @var BusinessActivity $activity */
        $activity = $activities[$index];
        $category = collect($this->categories())->firstWhere('slug', $this->categorySlug($activity));

        // Seluruh aktivitas (daftar samping dan navigasi sebelumnya/berikutnya) dalam urutan tampil.
        $all = $activities->map(fn (BusinessActivity $item, int $i) => [
            'title' => $item->name,
            'slug' => $item->slug,
            'current' => $i === $index,
        ])->all();

        return [
            'title' => $activity->name,
            'description' => (string) $activity->summary,
            // Rincian: paragraf dipisah baris kosong.
            'paragraphs' => $activity->detail ? preg_split('/\R{2,}/', trim($activity->detail)) : [],
            'image' => $activity->image_url,
            // Ikon mengikuti kategori; ikon kustom unggahan menggantikan ikon bawaan.
            'icon' => $activity->category?->icon ?? 'building',
            'icon_image' => $activity->category?->icon_image_url,
            'number' => $index + 1,
            'category' => $category,
            // Tautan "kembali": ke kategori aktivitas ini bila pengategorian aktif, selain itu ke daftar lengkap.
            'back_url' => ($category ? route('activities.category', $category['slug']) : route('activities')).'#daftar-aktivitas',
            'all' => $all,
            'previous' => $all[$index - 1] ?? null,
            'next' => $all[$index + 1] ?? null,
            'gallery' => $this->gallery($activity),
            'gallery_per_page' => config('images.gallery_per_page'),
        ];
    }

    /** Aktivitas terbit sesuai urutan tampil (dengan kategorinya). */
    private function activities(): Collection
    {
        return BusinessActivity::published()->ordered()->with('category')->get();
    }

    /** Slug kategori aktivitas; null bila pengategorian dimatikan atau kategorinya tidak terbit. */
    private function categorySlug(BusinessActivity $activity): ?string
    {
        if (! $this->categoriesEnabled() || ! $activity->category?->is_published) {
            return null;
        }

        return $activity->category->slug;
    }

    private function card(BusinessActivity $activity): array
    {
        return [
            'title' => $activity->name,
            'slug' => $activity->slug,
            'summary' => $activity->summary,
            'category_name' => $activity->category?->name,
            'image' => $activity->image_url,
        ];
    }

    /** URL foto galeri dokumentasi aktivitas, dipotong sesuai batas per aktivitas. */
    private function gallery(BusinessActivity $activity): array
    {
        return $activity->galleries()
            ->limit(config('images.gallery_max_per_activity'))
            ->get()
            ->map(fn ($photo) => $photo->image_url)
            ->all();
    }
}
